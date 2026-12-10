<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $report)
    {
        $month = $request->validate([
            'month' => 'nullable|date_format:Y-m',
        ])['month'] ?? now()->format('Y-m');

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('reports.admin', ['s' => $report->adminSummary($month)]);
        }

        return view('reports.user', ['s' => $report->userSummary($user, $month), 'user' => $user]);
    }
}