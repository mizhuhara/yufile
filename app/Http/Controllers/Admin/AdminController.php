<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProcessingHistory;
use App\Models\Subscription;
use App\Models\UserFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_files' => UserFile::count(),
            'total_processes' => ProcessingHistory::count(),
            'storage_used' => UserFile::sum('file_size'),
            'successful_processes' => ProcessingHistory::where('status', 'success')->count(),
            'failed_processes' => ProcessingHistory::where('status', 'failed')->count(),
            'processing_today' => ProcessingHistory::whereDate('created_at', today())->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'free_users' => User::whereDoesntHave('subscription', fn($q) => $q->where('plan', '!=', 'free'))->count(),
            'premium_users' => User::whereHas('subscription', fn($q) => $q->where('plan', '!=', 'free')->where('status', 'active'))->count(),
        ];

        $recent_users = User::latest()->take(8)->get();
        $recent_processes = ProcessingHistory::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_processes'));
    }
}
