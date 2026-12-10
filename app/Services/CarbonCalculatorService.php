<?php

namespace App\Services;

use App\Domain\Emission\EmissionSource;
use App\Domain\Emission\EmissionSourceFactory;
use App\Models\EmissionActivity;
use App\Models\EmissionFactor;
use App\Models\User;

class CarbonCalculatorService
{
    public function calculate(EmissionFactor $factor, float $quantity, array $data = []): EmissionSource
    {
        return EmissionSourceFactory::make(
            $factor->category,
            $quantity,
            (float) $factor->factor,
            $this->options($data)
        );
    }

    public function record(User $user, EmissionFactor $factor, array $data): EmissionActivity
    {
        $source = $this->calculate($factor, (float) $data['quantity'], $data);

        return $user->activities()->create($this->payload($factor, $source->calculate(), $data));
    }

    public function update(EmissionActivity $activity, EmissionFactor $factor, array $data): EmissionActivity
    {
        $source = $this->calculate($factor, (float) $data['quantity'], $data);
        $activity->update($this->payload($factor, $source->calculate(), $data));

        return $activity;
    }

    private function options(array $data): array
    {
        return [
            'passengers' => $data['passengers'] ?? 1,
            'renewable_percent' => $data['renewable_percent'] ?? 0,
        ];
    }

    private function payload(EmissionFactor $factor, float $kg, array $data): array
    {
        return [
            'emission_factor_id' => $factor->id,
            'category' => $factor->category,
            'quantity' => $data['quantity'],
            'emission_kg' => $kg,
            'options' => $this->options($data),
            'activity_date' => $data['activity_date'],
            'notes' => $data['notes'] ?? null,
        ];
    }
}