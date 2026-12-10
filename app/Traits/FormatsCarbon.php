<?php

namespace App\Traits;

// Trait: perilaku reusable yang bisa dipakai banyak class
trait FormatsCarbon
{
    public function formatKg(float $value): string
    {
        return number_format($value, 2, ',', '.') . ' kg CO2e';
    }
}