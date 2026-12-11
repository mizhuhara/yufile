<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ProcessingHistory;
use App\Models\Favorite;
use App\Models\UserFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $totalUploads = UserFile::where('user_id', $user->id)->count();
        $successfulProcessing = ProcessingHistory::where('user_id', $user->id)
            ->where('status', 'success')
            ->count();
        $favoriteCount = Favorite::where('user_id', $user->id)->count();
        $recentActivity = ProcessingHistory::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'totalUploads',
            'successfulProcessing',
            'favoriteCount',
            'recentActivity'
        ));
    }

    public function history()
    {
        return view('user.history');
    }

    public function favorites()
    {
        return view('user.favorites');
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function settings()
    {
        return view('user.settings');
    }
}
