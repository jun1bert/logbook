<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Services\SiasService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentLookupController extends Controller
{
    public function __invoke(
        Request $request,
        SiasService $sias
    ): JsonResponse {
        $request->session()->forget('verified_student');

        $validated = $request->validate([
            'id_number' => ['required', 'string', 'max:50'],
            'location_slug' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        $idNumber = trim($validated['id_number']);

        try {
            $student = $sias->findStudent($idNumber);

            if (
                ! $student ||
                (string) ($student['code'] ?? '') !== $idNumber
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid student ID number.',
                ], 404);
            }

            $studentData = [
                'id' => $student['id'],
                'code' => $student['code'],
                'name' => $student['name'],
                'college' => $student['college'],
                'course' => $student['course'],
            ];

            $visitToken = Str::random(40);
            $request->session()->put('verified_student', [
                'code' => $idNumber,
                'sias_id' => filter_var($studentData['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null,
                'location_slug' => $validated['location_slug'] ?? null,
                'visit_token' => $visitToken,
                'verified_at' => now()->timestamp,
            ]);

            return response()->json([
                'success' => true,
                'visit_token' => $visitToken,
                'message' => 'Student verified successfully.',
                'student' => [
                    'code' => $studentData['code'],
                    'name' => $studentData['name'],
                    'college' => $studentData['college'],
                    'course' => $studentData['course'],
                ],
            ])->header('Cache-Control', 'no-store');

        } catch (ConnectionException|RequestException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to SIAS. Please try again.',
            ], 503);
        }
    }
}
