@extends('layouts.admin')

@section('title', 'Order List - Emoce Admin')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
    /* Styling DataTables to match Category layout */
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
        background-color: #f8fafc !important; /* bg-slate-50 */
        color: #64748b !important; /* text-slate-400 */
        font-weight: 700 !important;
        font-size: 11px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        padding: 12px 16px !important;
        border-bottom: 1px solid #cbd5e1 !important; /* border-slate-150 */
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
    
    /* Search box styling */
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

    /* Length select styling */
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
        margin: 0 8px !important;
    }
    .dark .dataTables_length select {
        border-color: #1e293b !important;
        color: #f8fafc !important;
        background-color: #1e2235 !important;
    }

    /* Info and Pagination styling */
    .dataTables_info {
        padding: 16px 24px !important;
        font-weight: 600 !important;
        color: #64748b !important;
        font-size: 14px !important;
    }
    .dataTables_paginate {
        padding: 16px 24px !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        background-color: white !important;
        transition: all 0.15s ease-in-out !important;
        margin: 0 2px !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-color: #1e293b !important;
        color: #94a3b8 !important;
        background-color: #161925 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #f1f5f9 !important;
        color: #4f46e5 !important;
        border-color: #cbd5e1 !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #1e293b !important;
        color: #38bdf8 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #4f46e5 !important;
        color: white !important;
        border-color: #4f46e5 !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #4f46e5 !important;
        color: white !important;
        border-color: #4f46e5 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
        color: #94a3b8 !important;
        border-color: #e2e8f0 !important;
        background-color: #f8fafc !important;
        cursor: not-allowed !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button.disabled, 
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover, 
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
        color: #475569 !important;
        border-color: #1e293b !important;
        background-color: #0f111a !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Breadcrumb & Page Actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Orders</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <span class="hover:text-indigo-600 dark:hover:text-indigo-400">Dashboard</span>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Order List</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <a href="/" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back
            </a>
            
            <!-- Status Filter moved to right side actions for clean UI -->
            <select id="statusFilter" class="appearance-none bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium px-4 py-2 pr-8 outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors cursor-pointer text-slate-700 dark:text-slate-300 h-9">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="partially_shipped" {{ request('status') == 'partially_shipped' ? 'selected' : '' }}>Partially Shipped</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
    </div>

    <!-- Orders list Card -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 shrink-0">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Orders list</h2>
        </div>

        <!-- Table Content -->
        <div class="flex-1 overflow-x-auto">
            <table id="ordersTable" class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider select-none">
                        <th class="py-3 px-4 w-12 text-center select-none">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 rounded text-indigo-600 border-slate-300 dark:border-slate-700 cursor-pointer">
                        </th>
                        <th class="py-3 px-4 text-center">Order Info</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4 text-center">Date</th>
                        <th class="py-3 px-4 text-center">Total</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center w-24">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                    <!-- Loaded dynamically via Yajra AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Floating Bulk Action Toolbar (Currently hidden, can be wired up later) -->
<div id="bulkActionToolbar" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900/90 dark:bg-slate-950/90 backdrop-blur-md text-white px-6 py-3 rounded-2xl shadow-xl z-50 flex items-center gap-4 transition-all duration-300 translate-y-20 opacity-0 pointer-events-none border border-slate-800">
    <span class="text-sm font-semibold"><span id="selectedCount" class="font-bold text-indigo-400">0</span> selected</span>
    <div class="h-4 w-px bg-slate-700"></div>
    <div class="flex items-center gap-2">
        <button type="button" id="bulkDeleteBtn" class="px-3.5 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-600 dark:text-red-400 hover:text-white rounded-lg text-xs font-bold transition-all cursor-pointer">
            Delete Selected
        </button>
    </div>
</div>
@endsection

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#ordersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('orders.index') }}",
                data: function(d) {
                    d.status = $('#statusFilter').val();
                }
            },
            columns: [
                { 
                    data: 'id', 
                    name: 'id', 
                    orderable: false, 
                    searchable: false, 
                    className: 'text-center w-12',
                    render: function(data, type, row) {
                        return '<input type="checkbox" class="row-select w-4 h-4 rounded text-indigo-600 border-slate-300 dark:border-slate-700 cursor-pointer" value="' + data + '">';
                    }
                },
                { data: 'order_info', name: 'order_number', className: 'text-center' },
                { data: 'customer', name: 'shipping_name' },
                { data: 'date', name: 'created_at', searchable: false, className: 'text-center' },
                { data: 'total', name: 'total', searchable: false, className: 'text-center' },
                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                processing: '<span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Loading orders...</span>',
                search: "_INPUT_",
                searchPlaceholder: "Search orders...",
                lengthMenu: "Show _MENU_ entries"
            }
        });

        $('#statusFilter').on('change', function() {
            table.draw();
        });

        // Handle "Select All" checkbox state
        $('#selectAll').on('change', function() {
            var checked = this.checked;
            $('#ordersTable tbody input.row-select').each(function() {
                this.checked = checked;
                $(this).closest('tr').toggleClass('bg-indigo-50/20 dark:bg-indigo-950/10', checked);
            });
            updateBulkToolbar();
        });

        // Handle individual row select toggles
        $(document).on('change', '#ordersTable tbody input.row-select', function() {
            $(this).closest('tr').toggleClass('bg-indigo-50/20 dark:bg-indigo-950/10', this.checked);
            
            var allChecked = $('#ordersTable tbody input.row-select').length === $('#ordersTable tbody input.row-select:checked').length;
            $('#selectAll').prop('checked', allChecked);
            
            updateBulkToolbar();
        });

        // Helper to update floating toolbar
        function updateBulkToolbar() {
            var selectedIds = getSelectedIds();
            var count = selectedIds.length;
            $('#selectedCount').text(count);
            
            if (count > 0) {
                $('#bulkActionToolbar')
                    .removeClass('translate-y-20 opacity-0 pointer-events-none')
                    .addClass('translate-y-0 opacity-100 pointer-events-auto');
            } else {
                $('#bulkActionToolbar')
                    .removeClass('translate-y-0 opacity-100 pointer-events-auto')
                    .addClass('translate-y-20 opacity-0 pointer-events-none');
                $('#selectAll').prop('checked', false);
            }
        }

        function getSelectedIds() {
            var ids = [];
            $('#ordersTable tbody input.row-select:checked').each(function() {
                ids.push($(this).val());
            });
            return ids;
        }

        // On table redrawing (like pagination, filtering), reset select state
        table.on('draw', function() {
            $('#selectAll').prop('checked', false);
            updateBulkToolbar();
        });
    });
</script>
@endpush
