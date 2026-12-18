<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SiasService
{
    public function findStudent(string $idNumber): ?array
    {
        $response = Http::acceptJson()
            ->timeout(10)
            ->withQueryParameters([
                'api_key' => config('services.sias.key'),
                'id_number' => $idNumber,
            ])
            ->post(config('services.sias.url').'/student');

        if ($response->notFound()) {
            return null;
        }

        $response->throw();

        $students = $response->json();

        return $students[0] ?? null;
    }

    /**
     * @param  list<int>  $siasIds
     */
    public function findStudents(array $siasIds): array
    {
        $response = Http::acceptJson()
            ->connectTimeout(3)
            ->timeout(10)
            ->withoutRedirecting()
            ->withHeader('X-API-Key', config('services.sias.key'))
            ->post(config('services.sias.url').'/students', ['id' => $siasIds]);

        if ($response->notFound()) {
            return [];
        }

        $students = $response->throw()->json();

        return is_array($students) && array_is_list($students) ? $students : [];
    }
}
