@extends('layouts.admin')

@section('title', 'Coupons - Emoce Admin')

@push('styles')
<!-- DataTables Premium Dark Mode Theme -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.tailwindcss.min.css">
<style>
    table.dataTable.no-footer {
        border-bottom: 1px solid #e2e8f0;
    }
    .dark table.dataTable.no-footer {
        border-bottom: 1px solid #1e293b;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: white !important;
        border-radius: 0.5rem;
        font-weight: bold;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #6366f1 !important;
        border-color: #6366f1 !important;
        color: white !important;
        border-radius: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Header & Stats -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Coupons</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage discount codes and promotions</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('coupons.trash') }}" class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors text-sm font-semibold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Trash
            </a>
            <a href="{{ route('coupons.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors text-sm font-bold shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Add Coupon
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Bulk Actions -->
        <div id="bulk-actions" class="hidden bg-indigo-50 dark:bg-indigo-900/20 border-b border-indigo-100 dark:border-indigo-900/50 px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 text-indigo-700 dark:text-indigo-400 font-semibold text-sm">
                <span id="selected-count">0</span> selected
            </div>
            <form action="{{ route('coupons.bulk-action') }}" method="POST" id="bulk-action-form" class="flex items-center gap-2">
                @csrf
                <select name="action" class="text-sm border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-lg py-1.5 pl-3 pr-8 text-slate-700 dark:text-slate-300 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select Action</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Apply</button>
            </form>
        </div>

        <div class="p-6">
            <table id="couponsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-bold">
                        <th class="pb-3 w-10 text-center"><input type="checkbox" id="select-all" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"></th>
                        <th class="pb-3 font-bold">Code</th>
                        <th class="pb-3 font-bold">Type</th>
                        <th class="pb-3 font-bold">Value</th>
                        <th class="pb-3 font-bold">Status</th>
                        <th class="pb-3 text-right font-bold w-24">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.tailwindcss.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let table = $('#couponsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('coupons.index') }}',
        columns: [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center'},
            {data: 'code', name: 'code', className: 'font-bold text-slate-900 dark:text-white'},
            {data: 'type', name: 'type', className: 'text-slate-500 capitalize'},
            {data: 'value', name: 'value', className: 'font-bold text-emerald-600 dark:text-emerald-400'},
            {data: 'status', name: 'status', orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right'}
        ],
        order: [[1, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search coupons...",
        }
    });

    // Handle Select All
    $('#select-all').on('click', function() {
        $('.row-select').prop('checked', this.checked);
        toggleBulkActions();
    });

    // Handle Row Select
    $('#couponsTable').on('change', '.row-select', function() {
        toggleBulkActions();
    });

    function toggleBulkActions() {
        let count = $('.row-select:checked').length;
        $('#selected-count').text(count);
        if (count > 0) {
            $('#bulk-actions').slideDown(200);
        } else {
            $('#bulk-actions').slideUp(200);
            $('#select-all').prop('checked', false);
        }
    }

    // Handle Bulk Action Form
    $('#bulk-action-form').on('submit', function(e) {
        e.preventDefault();
        let action = $(this).find('select[name="action"]').val();
        if (!action) return;

        Swal.fire({
            title: 'Are you sure?',
            text: "This action will affect multiple items.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Yes, proceed!'
        }).then((result) => {
            if (result.isConfirmed) {
                let ids = [];
                $('.row-select:checked').each(function() {
                    $('<input>').attr({type: 'hidden', name: 'ids[]', value: $(this).val()}).appendTo('#bulk-action-form');
                });
                this.submit();
            }
        });
    });

    // Handle Delete Action
    $('#couponsTable').on('click', '.delete-coupon-btn', function() {
        let id = $(this).data('id');
        let code = $(this).data('code');
        
        Swal.fire({
            title: 'Delete Coupon?',
            text: `Are you sure you want to delete "${code}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $(`#delete-form-${id}`).submit();
            }
        });
    });
});
</script>
@endpush
