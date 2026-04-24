<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $activity = trim((string) $request->query('activity'));

        $logs = ActivityLog::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('activity', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%"));
                });
            })
            ->when($activity !== '', fn ($query) => $query->where('activity', $activity))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.activity_logs.index', [
            'logs' => $logs,
            'search' => $search,
            'activity' => $activity,
            'activityOptions' => ActivityLog::query()
                ->select('activity')
                ->distinct()
                ->orderBy('activity')
                ->pluck('activity'),
            'stats' => [
                'total' => ActivityLog::count(),
                'today' => ActivityLog::whereDate('created_at', today())->count(),
                'weeklyLogins' => ActivityLog::where('activity', 'LOGIN')
                    ->where('created_at', '>=', now()->subDays(7))
                    ->count(),
                'weeklyTransactions' => ActivityLog::whereIn('activity', [
                    'BORROWING_CREATED',
                    'BORROWING_UPDATED',
                    'BORROWING_RETURNED',
                    'BORROWING_DELETED',
                    'FINE_CREATED',
                    'FINE_PAID',
                    'FINE_DELETED',
                ])
                    ->where('created_at', '>=', now()->subDays(7))
                    ->count(),
            ],
        ]);
    }
}
