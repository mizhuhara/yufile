@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('admin_title', 'Dashboard')
@section('admin_subtitle', 'Overview aktivitas dan performa YUFILE')

@section('admin_actions')
<a href="{{ route('admin.users.index') }}" class="inline-flex px-4 py-2 rounded-lg bg-primary text-white hover:bg-primary-600 transition-colors text-sm font-medium">Manage Users</a>
@endsection

@section('admin_content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Users</p>
                <p id="totalUsers" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalUsers }}</p>
                <p class="text-xs text-green-600 dark:text-green-400 mt-2">+<span id="newUsersToday">{{ $newUsersToday }}</span> today</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-xl">👥</div>
        </div>
    </div>

    <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Files Processed</p>
                <p id="filesProcessed" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $filesProcessed }}</p>
                <p class="text-xs text-green-600 dark:text-green-400 mt-2">+<span id="processedToday">{{ $processedToday }}</span> today</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-xl">✅</div>
        </div>
    </div>

    <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Failed Jobs</p>
                <p id="failedProcessing" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $failedProcessing }}</p>
                <p class="text-xs text-red-600 dark:text-red-400 mt-2">needs attention</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-xl">⚠️</div>
        </div>
    </div>

    <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">New Contacts</p>
                <p id="newContacts" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $newContacts }}</p>
                <p class="text-xs text-orange-600 dark:text-orange-400 mt-2">last 7 days</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-xl">✉️</div>
        </div>
    </div>
</div>

<!-- Activity Chart -->
<div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm mb-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Weekly Activity</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">File processing activity in the last 7 days</p>
        </div>
    </div>
    <div class="grid grid-cols-7 gap-3 items-end h-48">
        @foreach($weeklyActivity as $day)
            <div class="flex flex-col items-center gap-2 h-full justify-end">
                <div class="w-full rounded-t-lg bg-primary/80 hover:bg-primary transition-colors" style="height: {{ max(8, $day['height']) }}%;"></div>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $day['label'] }}</span>
                <span class="text-xs font-semibold text-gray-900 dark:text-white">{{ $day['count'] }}</span>
            </div>
        @endforeach
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Users</h2>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-primary hover:text-primary-600">View All →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentUsers as $user)
                <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-dark-300 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-semibold text-primary">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 flex-shrink-0">{{ $user->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="text-center py-10">
                    <p class="text-gray-500 dark:text-gray-400">Belum ada user baru.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Quick Actions</h2>
        <div class="space-y-3">
            <a href="{{ route('admin.users.index') }}" class="block p-4 rounded-lg bg-gray-50 dark:bg-dark-300 hover:bg-primary/10 transition-colors">
                <p class="font-medium text-sm text-gray-900 dark:text-white">Manage Users</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Kelola akun pengguna</p>
            </a>
            <a href="{{ route('admin.processing-history.index') }}" class="block p-4 rounded-lg bg-gray-50 dark:bg-dark-300 hover:bg-primary/10 transition-colors">
                <p class="font-medium text-sm text-gray-900 dark:text-white">Processing History</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Cek log pemrosesan</p>
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="block p-4 rounded-lg bg-gray-50 dark:bg-dark-300 hover:bg-primary/10 transition-colors">
                <p class="font-medium text-sm text-gray-900 dark:text-white">View Messages</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Balas pesan user</p>
            </a>
        </div>
    </div>
</div>

<div class="fixed bottom-4 right-4 z-50 px-3 py-2 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-medium shadow-sm">
    Live updates active
</div>
@endsection

@push('scripts')
<script>
function updateAdminStats() {
    fetch('{{ route('admin.stats') }}', {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('totalUsers').textContent = data.totalUsers;
        document.getElementById('newUsersToday').textContent = data.newUsersToday;
        document.getElementById('filesProcessed').textContent = data.filesProcessed;
        document.getElementById('processedToday').textContent = data.processedToday;
        document.getElementById('failedProcessing').textContent = data.failedProcessing;
        document.getElementById('newContacts').textContent = data.newContacts;
    })
    .catch(() => {});
}

setInterval(updateAdminStats, 5000);
updateAdminStats();
</script>
@endpush
