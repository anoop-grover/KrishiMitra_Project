<?php

namespace App\Services;

use App\Models\Crop;
use Illuminate\Support\Collection;

class CropRecommendationService
{
    public function recommend(array $data, int $limit = 5): Collection
    {
        return Crop::query()
            ->get()
            ->map(fn (Crop $crop) => [
                'crop' => $crop,
                'score' => $this->score($crop, $data),
                'reason' => $this->reason($crop, $data),
            ])
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    public function score(Crop $crop, array $data): int
    {
        $score = 0;
        $score += ($crop->soil_type === ($data['soil_type'] ?? null)) ? 25 : 8;
        $score += ($crop->season === ($data['season'] ?? null)) ? 20 : 5;
        $score += (($data['rainfall_mm'] ?? 0) >= $crop->min_rainfall && ($data['rainfall_mm'] ?? 0) <= $crop->max_rainfall) ? 30 : 10;
        $score += (($data['temperature_c'] ?? 0) >= $crop->min_temperature && ($data['temperature_c'] ?? 0) <= $crop->max_temperature) ? 25 : 8;

        return min(100, $score);
    }

    private function reason(Crop $crop, array $data): string
    {
        if ($crop->soil_type === ($data['soil_type'] ?? null) && $crop->season === ($data['season'] ?? null)) {
            return 'Strong match for soil type and season with suitable weather range.';
        }

        return 'Partial match. Review water, temperature, and pest precautions before sowing.';
    }
}
