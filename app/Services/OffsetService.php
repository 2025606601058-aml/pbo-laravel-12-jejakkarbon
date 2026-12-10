<?php

namespace App\Services;

use App\Domain\Offset\OffsetFactory;
use App\Models\OffsetAction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OffsetService
{
    public function __construct(private GreenPointService $points)
    {
    }

    public function record(User $user, string $type, float $quantity, string $date, ?string $notes): OffsetAction
    {
        $offset = OffsetFactory::make($type);
        $kg = $offset->calculateOffset($quantity);
        $pts = $offset->calculatePoints($kg);

        return DB::transaction(function () use ($user, $type, $quantity, $date, $notes, $kg, $pts, $offset) {
            $action = $user->offsetActions()->create([
                'type' => $type,
                'quantity' => $quantity,
                'offset_kg' => $kg,
                'points_earned' => $pts,
                'action_date' => $date,
                'notes' => $notes,
            ]);

            $this->points->earn($user, $pts, 'Aksi offset: ' . $offset->getName());

            return $action;
        });
    }

    public function update(OffsetAction $action, string $type, float $quantity, string $date, ?string $notes): OffsetAction
    {
        $offset = OffsetFactory::make($type);
        $kg = $offset->calculateOffset($quantity);
        $pts = $offset->calculatePoints($kg);
        $diff = $pts - $action->points_earned;

        return DB::transaction(function () use ($action, $type, $quantity, $date, $notes, $kg, $pts, $diff) {
            if ($diff > 0) {
                $this->points->earn($action->user, $diff, 'Koreksi aksi offset (+)');
            }
            if ($diff < 0) {
                $this->points->spend($action->user, abs($diff), 'Koreksi aksi offset (-)');
            }

            $action->update([
                'type' => $type,
                'quantity' => $quantity,
                'offset_kg' => $kg,
                'points_earned' => $pts,
                'action_date' => $date,
                'notes' => $notes,
            ]);

            return $action;
        });
    }

    public function delete(OffsetAction $action): void
    {
        DB::transaction(function () use ($action) {
            $this->points->spend($action->user, $action->points_earned, 'Pembatalan aksi offset');
            $action->delete();
        });
    }
}