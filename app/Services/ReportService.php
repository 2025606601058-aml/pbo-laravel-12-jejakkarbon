<?php

namespace App\Services;

use App\Domain\CarbonBudget;
use App\Domain\CarbonConverter;
use App\Domain\GreenLevel;
use App\Models\EmissionActivity;
use App\Models\OffsetAction;
use App\Models\Redemption;
use App\Models\User;

class ReportService
{
    public function userSummary(User $user, ?string $month = null): array
    {
        $month ??= now()->format('Y-m');
        [$y, $m] = array_map('intval', explode('-', $month));

        $acts = $user->activities()->whereYear('activity_date', $y)->whereMonth('activity_date', $m);
        $total = (float) (clone $acts)->sum('emission_kg');
        $byCategory = (clone $acts)->selectRaw('category, SUM(emission_kg) as total')
            ->groupBy('category')->pluck('total', 'category');
        $offset = (float) $user->offsetActions()
            ->whereYear('action_date', $y)->whereMonth('action_date', $m)->sum('offset_kg');

        $budget = new CarbonBudget((float) $user->monthly_budget_kg, $total);
        $net = max(0, $total - $offset);

        return [
            'month' => $month,
            'total' => $total,
            'byCategory' => $byCategory,
            'offset' => $offset,
            'net' => $net,
            'trees' => CarbonConverter::treesNeeded($net),
            'budgetPct' => $budget->getPercentage(),
            'budgetStatus' => $budget->getStatus(),
            'budgetRemaining' => $budget->getRemainingKg(),
            'budgetLimit' => $budget->getLimitKg(),
            'level' => GreenLevel::fromPoints($user->green_points),
            'nextLevel' => GreenLevel::nextTarget($user->green_points),
        ];
    }

    public function adminSummary(?string $month = null): array
    {
        $month ??= now()->format('Y-m');
        [$y, $m] = array_map('intval', explode('-', $month));

        $perUser = User::where('role', 'user')->get()->map(function (User $u) use ($y, $m) {
            $e = (float) $u->activities()->whereYear('activity_date', $y)->whereMonth('activity_date', $m)->sum('emission_kg');
            $o = (float) $u->offsetActions()->whereYear('action_date', $y)->whereMonth('action_date', $m)->sum('offset_kg');

            return ['name' => $u->name, 'emission' => $e, 'offset' => $o, 'points' => $u->green_points];
        });

        return [
            'month' => $month,
            'perUser' => $perUser,
            'totalEmission' => $perUser->sum('emission'),
            'totalOffset' => $perUser->sum('offset'),
            'users' => User::where('role', 'user')->count(),
            'activities' => EmissionActivity::count(),
            'offsets' => OffsetAction::count(),
            'redemptions' => Redemption::count(),
        ];
    }
}