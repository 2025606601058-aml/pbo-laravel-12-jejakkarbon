<?php

namespace App\Services;

use App\Exceptions\RewardOutOfStockException;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RewardService
{
    public function __construct(private GreenPointService $points)
    {
    }

    public function redeem(User $user, Reward $reward): Redemption
    {
        return DB::transaction(function () use ($user, $reward) {
            $locked = Reward::whereKey($reward->id)->lockForUpdate()->firstOrFail();

            if (! $locked->is_active) {
                throw new RewardOutOfStockException('Reward sedang tidak aktif.');
            }
            if ($locked->stock < 1) {
                throw new RewardOutOfStockException("Stok {$locked->name} habis.");
            }

            $this->points->spend($user, $locked->points_cost, "Tukar reward: {$locked->name}");
            $locked->decrement('stock');

            return Redemption::create([
                'user_id' => $user->id,
                'reward_id' => $locked->id,
                'points_spent' => $locked->points_cost,
            ]);
        });
    }
}