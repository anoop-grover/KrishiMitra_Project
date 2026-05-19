<?php

namespace App\Services;

class WeatherRiskService
{
    public function warningLevel(int $rainfall, float $temperature, int $humidity): string
    {
        if ($rainfall >= 70 || $temperature >= 40) {
            return 'Severe';
        }

        if ($rainfall >= 35 || $temperature >= 36 || $humidity >= 85) {
            return 'High';
        }

        if ($rainfall >= 10 || $temperature >= 32) {
            return 'Moderate';
        }

        return 'Low';
    }

    public function advisoryMessage(string $level): string
    {
        return match ($level) {
            'Severe' => 'Avoid pesticide spraying, keep drainage open, and protect seedlings from weather stress.',
            'High' => 'Increase field inspection and schedule irrigation or drainage based on crop stage.',
            'Moderate' => 'Proceed with field work carefully and monitor updated local forecast.',
            default => 'Normal field operations can continue with routine monitoring.',
        };
    }
}
