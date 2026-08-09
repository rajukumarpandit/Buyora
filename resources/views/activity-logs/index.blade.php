@extends('layouts.admin')

@section('title', 'Activity Logs - Buyora Admin')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    .dataTables_wrapper {
        padding: 24px 0 !important;
        font-family: 'Outfit', sans-serif !important;
    }
    table.dataTable {
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        width: 100% !important;
        margin: 12px 0 !important;
        border: none !important;
    }
    table.dataTable thead th {
        background-color: #f8fafc !important;
        color: #64748b !important;
        font-weight: 700 !important;
        font-size: 11px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        padding: 12px 16px !important;
        border-bottom: 1px solid #cbd5e1 !important;
    }
    .dark table.dataTable thead th {
        background-color: #0f111a !important;
        color: #475569 !important;
        border-bottom: 1px solid #1e293b !important;
    }
    table.dataTable tbody td {
        padding: 14px 16px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .dark table.dataTable tbody td {
        color: #cbd5e1 !important;
        border-bottom: 1px solid rgba(51, 65, 85, 0.3) !important;
    }
    table.dataTable tbody tr {
        background-color: transparent !important;
        transition: background-color 0.15s ease-in-out;
    }
    table.dataTable tbody tr:hover {
        background-color: rgba(241, 245, 249, 0.5) !important;
    }
    .dark table.dataTable tbody tr:hover {
        background-color: rgba(30, 41, 59, 0.15) !important;
    }
    
    .dataTables_filter {
        margin-bottom: 16px !important;
        padding: 0 24px !important;
    }
    .dataTables_filter label {
        font-weight: 600 !important;
        color: #64748b !important;
        font-size: 14px !important;
    }
    .dataTables_filter input {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        background-color: transparent !important;
        color: #0f172a !important;
        outline: none !important;
        font-weight: 500 !important;
        transition: border-color 0.15s ease-in-out;
        margin-left: 8px !important;
    }
    .dark .dataTables_filter input {
        border-color: #1e293b !important;
        color: #f8fafc !important;
        background-color: #1e2235 !important;
    }
    .dataTables_filter input:focus {
        border-color: #4f46e5 !important;
    }

    .dataTables_length {
        margin-bottom: 16px !important;
        padding: 0 24px !important;
    }
    .dataTables_length label {
        font-weight: 600 !important;
        color: #64748b !important;
        font-size: 14px !important;
    }
    .dataTables_length select {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px 24px 6px 12px !important;
        background-color: transparent !important;
        color: #0f172a !important;
        outline: none !important;
        font-weight: 500 !important;
        transition: border-color 0.15s ease-in-out;
    }
    .dark .dataTables_length select {
        border-color: #1e293b !important;
        color: #f8fafc !important;
        background-color: #1e2235 !important;
    }
    .dataTables_length select:focus {
        border-color: #4f46e5 !important;
    }

    .dataTables_info {
        padding: 16px 24px !important;
        font-weight: 500 !important;
        color: #64748b !important;
        font-size: 13px !important;
    }
    .dark .dataTables_info {
        color: #94a3b8 !important;
    }

    .dataTables_paginate {
        padding: 16px 24px !important;
    }
    .dataTables_paginate .paginate_button {
        padding: 6px 12px !important;
        margin: 0 4px !important;
        border-radius: 6px !important;
        border: 1px solid transparent !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        color: #475569 !important;
        background: transparent !important;
        transition: all 0.15s ease-in-out;
    }
    .dark .dataTables_paginate .paginate_button {
        color: #cbd5e1 !important;
    }
    .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .dark .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }
    .dataTables_paginate .paginate_button.current,
    .dataTables_paginate .paginate_button.current:hover {
        background: #4f46e5 !important;
        color: white !important;
        border-color: #4f46e5 !important;
    }
    .dataTables_paginate .paginate_button.disabled {
        opacity: 0.5;
        cursor: not-allowed !important;
    }
</style>
@endpush

@section('content')
<div class="px-6 py-8 md:px-8 max-w-7xl mx-auto min-h-screen space-y-8 animate-fade-in-up">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 relative z-10">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-8 h-1 bg-indigo-500 rounded-full"></span>
                <span class="text-xs font-bold text-indigo-500 tracking-wider uppercase">Audit</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Activity Logs</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm md:text-base font-medium">Track user actions and system changes across the platform.</p>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border border-slate-200 dark:border-slate-800 rounded-2xl md:rounded-3xl shadow-sm relative z-10 overflow-hidden">
        
        <!-- Table Section -->
        <div class="overflow-x-auto">
            <table id="activityLogsTable" class="w-full text-left">
                <thead>
                    <tr>
                        <th class="w-16">ID</th>
                        <th>User (Causer)</th>
                        <th>Action</th>
                        <th>Target (Subject)</th>
                        <th>Date & Time</th>
                        <th>Properties</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal for Properties -->
<div id="propertiesModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" id="modalBackdrop"></div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl w-full max-w-lg relative z-10 overflow-hidden border border-slate-200 dark:border-slate-800 scale-95 opacity-0 transition-all duration-200" id="modalContent">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Log Properties</h3>
            <button type="button" id="closeModal" class="text-slate-400 hover:text-slate-500 dark:hover:text-slate-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[60vh]">
            <pre id="propertiesContent" class="text-sm text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 p-4 rounded-lg overflow-x-auto whitespace-pre-wrap"></pre>
        </div>
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 flex justify-end">
            <button type="button" id="closeModalBtn" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-medium hover:bg-slate-300 transition-colors">Close</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        let table = $('#activityLogsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('activity-logs.index') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'causer', name: 'causer', orderable: false },
                { data: 'description', name: 'description' },
                { data: 'subject', name: 'subject', orderable: false },
                { data: 'created_at', name: 'created_at' },
                { data: 'properties', name: 'properties', orderable: false, searchable: false }
            ],
            order: [[4, 'desc']],
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            language: {
                search: "",
                searchPlaceholder: "Search logs...",
                lengthMenu: "Show _MENU_",
                info: "Showing _START_ to _END_ of _TOTAL_ logs",
                infoEmpty: "Showing 0 to 0 of 0 logs",
                infoFiltered: "(filtered from _MAX_ total logs)"
            }
        });

        // Add Tailwind classes to DataTables elements
        $('.dataTables_filter input').addClass('dark:bg-slate-800 dark:border-slate-700');
        $('.dataTables_length select').addClass('dark:bg-slate-800 dark:border-slate-700');

        // Handle properties modal
        $(document).on('click', '.view-properties', function() {
            const properties = $(this).data('properties');
            $('#propertiesContent').text(JSON.stringify(properties, null, 4));
            
            $('#propertiesModal').removeClass('hidden');
            setTimeout(() => {
                $('#modalContent').removeClass('scale-95 opacity-0').addClass('scale-100 opacity-100');
            }, 10);
        });

        const closeModal = () => {
            $('#modalContent').removeClass('scale-100 opacity-100').addClass('scale-95 opacity-0');
            setTimeout(() => {
                $('#propertiesModal').addClass('hidden');
            }, 200);
        };

        $('#closeModal, #closeModalBtn, #modalBackdrop').on('click', closeModal);
    });
</script>
@endpush
