<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessingHistory;
use Illuminate\Http\Request;

class ProcessingHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ProcessingHistory::with('user');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tool_name', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($tool = $request->get('tool')) {
            $query->where('tool_name', $tool);
        }

        if ($date_from = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $date_from);
        }

        if ($date_to = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $date_to);
        }

        $processes = $query->latest()->paginate(20);
        $tool_types = ProcessingHistory::select('tool_name')->distinct()->pluck('tool_name');

        return view('admin.processing-history.index', compact('processes', 'tool_types'));
    }

    public function show(ProcessingHistory $processingHistory)
    {
        $processingHistory->load('user');
        return view('admin.processing-history.show', compact('processingHistory'));
    }

    public function destroy(ProcessingHistory $processingHistory)
    {
        $processingHistory->delete();
        return redirect()->route('admin.processing-history.index')
            ->with('success', 'Processing record deleted successfully.');
    }
}
