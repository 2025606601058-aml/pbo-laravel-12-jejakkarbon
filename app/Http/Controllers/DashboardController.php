<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(ReportService $report)
    {
        /** @var User $user */
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', ['s' => $report->adminSummary()]);
        }

        return view('dashboard.user', ['s' => $report->userSummary($user), 'user' => $user]);
    }
}