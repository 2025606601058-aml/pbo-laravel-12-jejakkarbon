<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientPointsException;
use App\Exceptions\RewardOutOfStockException;
use App\Models\Reward;
use App\Services\RewardService;

class RewardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        return view('rewards.index', [
            'rewards' => Reward::where('is_active', true)->orderBy('points_cost')->get(),
            'history' => $user->redemptions()->with('reward')->latest()->take(10)->get(),
        ]);
    }

    public function redeem(Reward $reward, RewardService $service)
    {
        try {
            $service->redeem(auth()->user(), $reward);
        } catch (InsufficientPointsException | RewardOutOfStockException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Berhasil menukar {$reward->name}!");
    }
}