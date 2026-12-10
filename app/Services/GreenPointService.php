<?php

namespace App\Services;

use App\Exceptions\InsufficientPointsException;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GreenPointService
{
    public function earn(User $user, int $amount, string $description): void
    {
        if ($amount <= 0) {
            return;
        }

        DB::transaction(function () use ($user, $amount, $description) {
            $user->increment('green_points', $amount);
            $user->pointTransactions()->create([
                'type' => 'earn',
                'amount' => $amount,
                'description' => $description,
            ]);
        });
        $user->refresh();
    }

    public function spend(User $user, int $amount, string $description): void
    {
        if ($amount <= 0) {
            return;
        }

        DB::transaction(function () use ($user, $amount, $description) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($locked->green_points < $amount) {
                throw new InsufficientPointsException($amount, $locked->green_points);
            }

            $locked->decrement('green_points', $amount);
            $locked->pointTransactions()->create([
                'type' => 'spend',
                'amount' => $amount,
                'description' => $description,
            ]);
        });
        $user->refresh();
    }
}