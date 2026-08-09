@extends('layouts.admin')

@section('title', 'Product List - Emoce Admin')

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
        margin-left: 8px !important;
    }
    .dark .dataTables_length select {
        border-color: #1e293b !important;
        color: #f8fafc !important;
        background-color: #1e2235 !important;
    }

    .dataTables_paginate {
        padding: 16px 24px 0 24px !important;
    }
    .dataTables_info {
        padding: 16px 24px 0 24px !important;
        font-weight: 600 !important;
        color: #64748b !important;
        font-size: 14px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #cbd5e1 !important;
        background-color: transparent !important;
        color: #64748b !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        padding: 6px 12px !important;
        transition: all 0.15s ease-in-out;
        margin-right: 4px !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-color: #1e293b !important;
        color: #cbd5e1 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
    .dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #1e293b !important;
        color: #white !important;
        border-color: #1e293b !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background-color: #4f46e5 !important;
        color: white !important;
        border-color: #4f46e5 !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Products</h1>
            <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Manage e-commerce products, variants, and stock thresholds.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.trash') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Recycle Bin
            </a>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Product
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 shrink-0">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Product list</h2>
        </div>

        <!-- Table Content -->
        <div class="flex-1 overflow-x-auto">
            <table id="productsTable" class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider select-none">
                        <th class="py-3 px-4 w-12 text-center select-none">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 rounded text-indigo-600 border-slate-300 dark:border-slate-700 cursor-pointer">
                        </th>
                        <th class="py-3 px-4 w-16 text-center">Image</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4 w-24 text-center">Type</th>
                        <th class="py-3 px-4">Price</th>
                        <th class="py-3 px-4 text-center">Stock</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Brand</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Featured</th>
                        <th class="py-3 px-4 text-center w-24">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                    <!-- Dynamic Yajra Rows -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Floating Bulk Action Toolbar -->
<div id="bulkActionToolbar" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900/90 dark:bg-slate-950/90 backdrop-blur-md text-white px-6 py-3 rounded-2xl shadow-xl z-50 flex items-center gap-4 transition-all duration-300 translate-y-20 opacity-0 pointer-events-none border border-slate-800">
    <span class="text-sm font-semibold"><span id="selectedCount" class="font-bold text-indigo-400">0</span> selected</span>
    <div class="h-4 w-px bg-slate-700"></div>
    <button type="button" id="bulkDeleteBtn" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition-all cursor-pointer">
        Move to Trash
    </button>
</div>

<!-- Hidden Delete Form -->
<form id="deleteProductForm" action="" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#productsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('products.index') }}",
            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center w-12' },
                { data: 'image', name: 'image', orderable: false, searchable: false, className: 'text-center w-16' },
                { data: 'name', name: 'name', className: 'text-slate-900 dark:text-white font-bold' },
                { data: 'type', name: 'type', className: 'text-center' },
                { data: 'price', name: 'price' },
                { data: 'quantity', name: 'quantity', className: 'text-center' },
                { data: 'category', name: 'category.name' },
                { data: 'brand', name: 'brand.name' },
                { data: 'status', name: 'status', className: 'text-center' },
                { data: 'is_featured', name: 'is_featured', className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                processing: '<span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Loading products...</span>',
                search: "_INPUT_",
                searchPlaceholder: "Search products...",
                lengthMenu: "Show _MENU_ entries"
            }
        });

        // Select all check toggle
        $('#selectAll').on('change', function() {
            var checked = this.checked;
            $('.row-select').prop('checked', checked);
            toggleBulkToolbar();
        });

        $(document).on('change', '.row-select', function() {
            var allChecked = $('.row-select:checked').length === $('.row-select').length;
            $('#selectAll').prop('checked', allChecked);
            toggleBulkToolbar();
        });

        function toggleBulkToolbar() {
            var checkedCount = $('.row-select:checked').length;
            if (checkedCount > 0) {
                $('#selectedCount').text(checkedCount);
                $('#bulkActionToolbar').removeClass('translate-y-20 opacity-0 pointer-events-none');
            } else {
                $('#bulkActionToolbar').addClass('translate-y-20 opacity-0 pointer-events-none');
            }
        }

        // Bulk Delete Action
        $('#bulkDeleteBtn').on('click', function() {
            var selectedIds = $('.row-select:checked').map(function() {
                return this.value;
            }).get();

            if (selectedIds.length === 0) return;

            if (confirm('Are you sure you want to move selected products to Trash?')) {
                $.ajax({
                    url: "{{ route('products.bulk-action') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        action: "delete",
                        ids: selectedIds
                    },
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            $('#selectAll').prop('checked', false);
                            toggleBulkToolbar();
                        } else {
                            alert(response.message || 'Bulk delete failed.');
                        }
                    },
                    error: function(xhr) {
                        alert(xhr.responseJSON?.message || 'Error occurred during bulk action.');
                    }
                });
            }
        });

        // Individual Delete
        $(document).on('click', '.delete-product-btn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            if (confirm('Are you sure you want to move "' + name + '" to Trash?')) {
                var actionUrl = '/products/' + id;
                $('#deleteProductForm').attr('action', actionUrl).submit();
            }
        });
    });
</script>
@endpush
