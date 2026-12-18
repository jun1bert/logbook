<div class="space-y-3">
    <h3 class="text-sm font-semibold">{{ $title }}</h3>
    @if ($concernTotals->sum('visit_count') > 0)
        @php
            $totalVisits = $concernTotals->sum('visit_count');
            $hasMultipleSlices = $concernTotals->where('visit_count', '>', 0)->count() > 1;
            $sliceStart = 0;
            $chartSlices = $concernTotals->map(function ($concern, $index) use ($totalVisits, &$sliceStart) {
                $sliceEnd = $sliceStart + $concern->visit_count;
                $slice = [
                    'color' => 'hsl('.(($index * 137) % 360).' 65% 73%)',
                    'start' => ($sliceStart / $totalVisits) * 100,
                    'end' => ($sliceEnd / $totalVisits) * 100,
                ];
                $sliceStart = $sliceEnd;

                return $slice;
            });
            $pieStops = $chartSlices
                ->filter(fn ($slice) => $slice['end'] > $slice['start'])
                ->map(function ($slice) use ($hasMultipleSlices) {
                    $width = $slice['end'] - $slice['start'];
                    $divider = $hasMultipleSlices ? min(0.25, $width / 2) : 0;
                    $colorEnd = $slice['end'] - $divider;
                    $colorStop = "{$slice['color']} {$slice['start']}% {$colorEnd}%";

                    return $hasMultipleSlices ? "$colorStop, white {$colorEnd}% {$slice['end']}%" : $colorStop;
                })->implode(', ');
        @endphp
        <div class="flex flex-wrap items-center gap-4">
            <div
                style="width: 144px; height: 144px; flex-shrink: 0; border-radius: 50%; background: conic-gradient({{ $pieStops }});"
                aria-hidden="true"
            ></div>
            <div class="min-w-0 max-w-full space-y-2">
                <p class="text-sm font-semibold">{{ number_format($totalVisits) }} total visits</p>
                <ul class="grid gap-1 text-sm">
                    @foreach ($concernTotals as $index => $concern)
                        <li class="flex items-start gap-2">
                            <span class="mt-1 h-3 w-3 shrink-0 rounded-sm" style="background-color: {{ $chartSlices[$index]['color'] }};" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1 break-words">{{ $concern->concern }}</span>
                            <span class="ml-2 shrink-0 font-semibold tabular-nums">{{ number_format($concern->visit_count) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @else
        <div class="flex flex-wrap items-center gap-4">
            <div
                style="width: 144px; height: 144px; flex-shrink: 0; border-radius: 50%; border: 2px solid #cbd5e1;"
                aria-hidden="true"
            ></div>
            <p class="min-w-0 flex-1 text-sm text-slate-500">{{ $emptyMessage }}</p>
        </div>
    @endif
</div>
