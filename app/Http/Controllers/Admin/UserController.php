<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProcessingHistory;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($filter = $request->get('filter')) {
            match ($filter) {
                'admin' => $query->where('is_admin', true),
                'premium' => $query->whereHas('subscription', fn($q) => $q->where('status', 'active')),
                'active' => $query->whereHas('subscription', fn($q) => $q->where('status', 'active')),
                default => null,
            };
        }

        $users = $query->with('subscription')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['subscription', 'files', 'processingHistory' => fn($q) => $q->latest()->limit(20)]);
        $stats = [
            'total_files' => $user->files()->count(),
            'total_processes' => $user->processingHistory()->count(),
            'storage_used' => $user->files()->sum('file_size'),
            'success_rate' => $user->processingHistory()->count() > 0
                ? round(($user->processingHistory()->where('status', 'success')->count() / $user->processingHistory()->count()) * 100)
                : 0,
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'is_admin' => 'boolean',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} updated successfully.");
    }

    public function destroy(User $user)
    {
        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->with('error', 'Cannot delete the last admin user.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} deleted successfully.");
    }
}
