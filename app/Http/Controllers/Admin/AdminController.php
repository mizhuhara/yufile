<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProcessingHistory;
use App\Models\Contact;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $newUsersToday = User::whereDate('created_at', today())->count();
        $filesProcessed = ProcessingHistory::count();
        $processedToday = ProcessingHistory::whereDate('created_at', today())->count();
        $failedProcessing = ProcessingHistory::where('status', 'failed')->count();
        $newContacts = Contact::where('created_at', '>=', now()->subDays(7))->count();
        $recentUsers = User::latest('created_at')->take(5)->get();
        $weeklyCounts = ProcessingHistory::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
        $maxCount = max(1, $weeklyCounts->max() ?? 1);
        $weeklyActivity = collect(range(6, 0))->map(function ($daysAgo) use ($weeklyCounts, $maxCount) {
            $date = now()->subDays($daysAgo);
            $count = (int) ($weeklyCounts[$date->toDateString()] ?? 0);

            return [
                'label' => $date->format('D'),
                'count' => $count,
                'height' => ($count / $maxCount) * 100,
            ];
        });

        return view('admin.dashboard', compact(
            'totalUsers',
            'newUsersToday',
            'filesProcessed',
            'processedToday',
            'failedProcessing',
            'newContacts',
            'recentUsers',
            'weeklyActivity'
        ));
    }

    public function getStats()
    {
        return response()->json([
            'totalUsers' => User::count(),
            'newUsersToday' => User::whereDate('created_at', today())->count(),
            'filesProcessed' => ProcessingHistory::count(),
            'processedToday' => ProcessingHistory::whereDate('created_at', today())->count(),
            'failedProcessing' => ProcessingHistory::where('status', 'failed')->count(),
            'newContacts' => Contact::where('created_at', '>=', now()->subDays(7))->count(),
        ]);
    }
}
