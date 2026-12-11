<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessingHistory;

class ProcessingHistoryController extends Controller
{
    public function index()
    {
        $history = ProcessingHistory::with('user')->latest()->paginate(20);
        return view('admin.processing-history.index', compact('history'));
    }

    public function show(ProcessingHistory $processingHistory)
    {
        return view('admin.processing-history.show', compact('processingHistory'));
    }

    public function getLatest()
    {
        $history = ProcessingHistory::with('user')
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'file_name' => $item->file_name ?? 'N/A',
                    'tool_name' => $item->tool_name ?? 'Unknown',
                    'user_name' => $item->user?->name ?? 'Guest',
                    'status' => $item->status ?? 'pending',
                    'created_at' => $item->created_at->format('M d, Y H:i'),
                ];
            });

        return response()->json($history);
    }
}
