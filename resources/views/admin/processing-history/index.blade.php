@extends('admin.layouts.app')

@section('title', 'Processing History - Admin')
@section('admin_title', 'Processing History')
@section('admin_subtitle', 'View all file processing logs')

@section('admin_actions')
<a href="{{ route('admin.dashboard') }}" class="inline-flex px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-dark-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-sm font-medium">
    ← Back
</a>
@endsection

@section('admin_content')
<!-- Filters -->
<div class="mb-6 flex flex-col sm:flex-row gap-4">
    <input 
        type="text" 
        placeholder="Search by file name..." 
        class="flex-1 px-4 py-2 rounded-lg border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
        id="historySearchInput"
    >
    <select class="px-4 py-2 rounded-lg border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
        id="historyToolFilter"
    >
        <option value="">All Tools</option>
        <option value="pdf">PDF Tools</option>
        <option value="image">Image Tools</option>
        <option value="office">Office Tools</option>
        <option value="archive">Archive Tools</option>
    </select>
</div>

<!-- Desktop Table -->
<div class="hidden md:block rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 dark:bg-dark-300 border-b border-gray-200 dark:border-dark-300">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">File Name</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Tool</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">User</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Date</th>
            </tr>
        </thead>
        <tbody id="historyTableBody" class="divide-y divide-gray-200 dark:divide-dark-300">
            <!-- Content will be loaded by JavaScript -->
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                    Loading processing history...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div id="historyMobileCards" class="md:hidden space-y-4">
    <!-- Content will be loaded by JavaScript -->
    <div class="p-12 text-center text-gray-500 dark:text-gray-400 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300">
        <p>Loading processing history...</p>
    </div>
</div>

<div class="fixed bottom-4 right-4 z-50 px-3 py-2 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-medium shadow-sm">
    Live updates active
</div>
@endsection

@push('scripts')
<script>
    function updateProcessingHistory() {
        fetch('{{ route('admin.processing-history.latest') }}', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            const tableBody = document.getElementById('historyTableBody');
            const mobileCards = document.getElementById('historyMobileCards');
            
            if (!tableBody || !mobileCards) return; // Exit if elements not found

            tableBody.innerHTML = ''; // Clear existing content
            mobileCards.innerHTML = '';

            if (data.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            No processing history found
                        </td>
                    </tr>
                `;
                mobileCards.innerHTML = `
                    <div class="p-12 text-center text-gray-500 dark:text-gray-400 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300">
                        <p>No processing history found</p>
                    </div>
                `;
                return;
            }

            data.forEach(item => {
                // Desktop Table Row
                let statusClass = '';
                if (item.status === 'success') {
                    statusClass = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400';
                } else if (item.status === 'failed') {
                    statusClass = 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400';
                } else {
                    statusClass = 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400';
                }

                tableBody.innerHTML += `
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-300/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900 dark:text-white truncate">${item.file_name}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                            ${item.tool_name}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                            ${item.user_name}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold ${statusClass}">
                                ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                            ${item.created_at}
                        </td>
                    </tr>
                `;

                // Mobile Card View
                mobileCards.innerHTML += `
                    <div class="p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
                        <div class="mb-3">
                            <p class="font-semibold text-gray-900 dark:text-white">${item.file_name}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">${item.tool_name}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">User</p>
                                <p class="text-gray-900 dark:text-white">${item.user_name}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Date</p>
                                <p class="text-gray-900 dark:text-white">${item.created_at.split(' ')[0]}</p>
                            </div>
                        </div>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold ${statusClass}">
                            ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                        </span>
                    </div>
                `;
            });
        })
        .catch(error => {
            console.error('Error fetching processing history:', error);
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-red-500 dark:text-red-400">
                        Failed to load history. Please try again.
                    </td>
                </tr>
            `;
            mobileCards.innerHTML = `
                <div class="p-12 text-center text-red-500 dark:text-red-400 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300">
                    <p>Failed to load history. Please try again.</p>
                </div>
            `;
        });
    }

    // Initial load
    updateProcessingHistory();

    // Poll every 5 seconds
    setInterval(updateProcessingHistory, 5000);

    // Search and filter logic (existing, ensure compatibility)
    document.getElementById('historySearchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#historyTableBody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
        const cards = document.querySelectorAll('#historyMobileCards > div');
        cards.forEach(card => {
            const text = card.textContent.toLowerCase();
            card.style.display = text.includes(query) ? '' : 'none';
        });
    });

    document.getElementById('historyToolFilter').addEventListener('change', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#historyTableBody tr');
        rows.forEach(row => {
            const toolName = row.children[1].textContent.toLowerCase(); // Tool column
            row.style.display = (filter === '' || toolName.includes(filter)) ? '' : 'none';
        });
        const cards = document.querySelectorAll('#historyMobileCards > div');
        cards.forEach(card => {
            const toolName = card.children[0].children[1].textContent.toLowerCase(); // Tool name in card
            card.style.display = (filter === '' || toolName.includes(filter)) ? '' : 'none';
        });
    });

</script>
@endpush
