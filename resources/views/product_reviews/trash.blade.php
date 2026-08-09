@extends('layouts.admin')

@section('title', 'Trashed Reviews - Emoce Admin')

@push('styles')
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
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Trashed Reviews</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">
                <a href="{{ route('product-reviews.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Reviews</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Trash</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('product-reviews.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back to Reviews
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
            <form action="{{ route('product-reviews.bulk-action') }}" method="POST" id="bulk-action-form" class="flex items-center gap-2">
                @csrf
                <select name="action" class="text-sm border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-lg py-1.5 pl-3 pr-8 text-slate-700 dark:text-slate-300 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select Action</option>
                    <option value="restore">Restore Selected</option>
                    <option value="force-delete">Permanently Delete</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">Apply</button>
            </form>
        </div>

        <div class="p-6">
            <table id="trashedReviewsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-bold">
                        <th class="pb-3 w-10 text-center"><input type="checkbox" id="select-all" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"></th>
                        <th class="pb-3 font-bold">Product</th>
                        <th class="pb-3 font-bold">User</th>
                        <th class="pb-3 font-bold">Deleted At</th>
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
    let table = $('#trashedReviewsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('product-reviews.trash') }}',
        columns: [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center'},
            {data: 'product', name: 'product.name', className: 'font-bold text-slate-900 dark:text-white'},
            {data: 'user', name: 'user.name', className: 'text-slate-600 dark:text-slate-300'},
            {data: 'deleted_at', name: 'deleted_at', className: 'text-slate-500'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right'}
        ],
        order: [[1, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search trashed reviews...",
        }
    });

    // Handle Select All
    $('#select-all').on('click', function() {
        $('.row-select').prop('checked', this.checked);
        toggleBulkActions();
    });

    // Handle Row Select
    $('#trashedReviewsTable').on('change', '.row-select', function() {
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

        let actionText = action === 'restore' ? 'restore' : 'permanently delete';
        
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to ${actionText} the selected items.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'restore' ? '#10b981' : '#ef4444',
            cancelButtonColor: '#64748b',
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

    // Force Delete Action (Individual)
    $('#trashedReviewsTable').on('click', '.force-delete-btn', function() {
        let id = $(this).data('id');
        
        Swal.fire({
            title: 'Permanently Delete?',
            text: `Are you sure you want to permanently delete this review? This action cannot be undone.`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete permanently!'
        }).then((result) => {
            if (result.isConfirmed) {
                $(`<form action="{{ url('product-reviews') }}/${id}/force-delete" method="POST">@csrf @method('DELETE')</form>`).appendTo('body').submit();
            }
        });
    });
});
</script>
@endpush
