@extends('layouts.admin')

@section('title', 'Recycle Bin - Users - Emoce Admin')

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
        margin: 0 8px !important;
    }
    .dark .dataTables_length select {
        border-color: #1e293b !important;
        color: #f8fafc !important;
        background-color: #1e2235 !important;
    }
    .dataTables_info {
        padding: 16px 24px !important;
        font-weight: 600 !important;
        color: #64748b !important;
        font-size: 14px !important;
    }
    .dataTables_paginate {
        padding: 16px 24px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        background-color: white !important;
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
</style>
@endpush

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Breadcrumb & Page Actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Recycle Bin</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <span class="hover:text-indigo-600 dark:hover:text-indigo-400">Users</span>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Recycle Bin</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back to Users
            </a>
        </div>
    </div>

    <!-- Trash List Card -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-150 dark:border-slate-800 shrink-0">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white font-bold">Deleted Users</h2>
        </div>

        <!-- Table Content -->
        <div class="flex-1 overflow-x-auto">
            <table id="trashTable" class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-150 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider select-none">
                        <th class="py-3 px-4 w-12 text-center select-none">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 rounded text-indigo-650 border-slate-300 dark:border-slate-700 cursor-pointer">
                        </th>
                        <th class="py-3 px-4 w-12 text-center">#</th>
                        <th class="py-3 px-4 text-center">Avatar</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Username</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Deleted At</th>
                        <th class="py-3 px-4 text-center w-24">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-305">
                    <!-- Loaded dynamically via Yajra AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Floating Bulk Action Toolbar -->
<div id="bulkActionToolbar" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900/90 dark:bg-slate-950/90 backdrop-blur-md text-white px-6 py-3 rounded-2xl shadow-xl z-50 flex items-center gap-4 transition-all duration-300 translate-y-20 opacity-0 pointer-events-none border border-slate-800">
    <span class="text-sm font-semibold"><span id="selectedCount" class="font-bold text-indigo-400">0</span> selected</span>
    <div class="h-4 w-px bg-slate-700"></div>
    <div class="flex items-center gap-2">
        <button type="button" id="bulkRestoreBtn" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-all cursor-pointer">
            Restore Users
        </button>
        <button type="button" id="bulkForceDeleteBtn" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition-all cursor-pointer">
            Purge Permanently
        </button>
    </div>
</div>

<!-- Hidden Purging form -->
<form id="forceDeleteForm" action="" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#trashTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('users.trash') }}",
            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center w-12' },
                { data: 'id', name: 'id', className: 'text-center text-slate-400 dark:text-slate-600' },
                { data: 'avatar', name: 'avatar', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name', className: 'text-slate-900 dark:text-white font-bold' },
                { data: 'username', name: 'username' },
                { data: 'email', name: 'email' },
                { data: 'deleted_at', name: 'deleted_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            language: {
                processing: '<span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Loading trash...</span>',
                search: "_INPUT_",
                searchPlaceholder: "Search trashed users...",
                lengthMenu: "Show _MENU_ entries"
            }
        });

        // Handle "Select All" checkbox
        $('#selectAll').on('change', function() {
            var checked = this.checked;
            $('#trashTable tbody input.row-select').each(function() {
                this.checked = checked;
                $(this).closest('tr').toggleClass('bg-indigo-50/20 dark:bg-indigo-950/10', checked);
            });
            updateBulkToolbar();
        });

        // Handle individual row select toggles
        $(document).on('change', '#trashTable tbody input.row-select', function() {
            $(this).closest('tr').toggleClass('bg-indigo-50/20 dark:bg-indigo-950/10', this.checked);
            
            var allChecked = $('#trashTable tbody input.row-select').length === $('#trashTable tbody input.row-select:checked').length;
            $('#selectAll').prop('checked', allChecked);
            
            updateBulkToolbar();
        });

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
            $('#trashTable tbody input.row-select:checked').each(function() {
                ids.push($(this).val());
            });
            return ids;
        }

        table.on('draw', function() {
            $('#selectAll').prop('checked', false);
            updateBulkToolbar();
        });

        // Submit bulk operations
        function submitBulkAction(action, title, text, confirmText) {
            var ids = getSelectedIds();
            if (ids.length === 0) return;

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#ef4444',
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancel',
                background: document.documentElement.classList.contains('dark') ? '#161925' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('users.bulk-action') }}",
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            action: action,
                            ids: ids
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message || "Bulk operation completed!");
                                table.ajax.reload(null, false);
                            } else {
                                toastr.error(response.message || "Bulk operation failed.");
                            }
                        },
                        error: function() {
                            toastr.error("Something went wrong!");
                        }
                    });
                }
            });
        }

        $('#bulkRestoreBtn').on('click', function() {
            submitBulkAction('restore', 'Restore selected users?', 'This will return selected users back to active listings.', 'Yes, restore them');
        });

        $('#bulkForceDeleteBtn').on('click', function() {
            submitBulkAction('force-delete', 'Permanently purge selected?', 'This operation is irreversible. Records will be lost forever!', 'Yes, purge permanently');
        });

        // Intercept inline forms submit for restores via AJAX
        $(document).on('submit', '.restore-user-form', function(e) {
            e.preventDefault();
            var form = $(this);
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || "User restored!");
                        table.ajax.reload(null, false);
                    } else {
                        toastr.error(response.message || "Could not restore user.");
                    }
                },
                error: function() {
                    toastr.error("Something went wrong!");
                }
            });
        });

        // Intercept Force Delete clicks and launch SweetAlert2
        $(document).on('click', '.force-delete-user-btn', function(e) {
            e.preventDefault();
            var btn = $(this);
            var userId = btn.data('id');
            var userName = btn.data('name');

            Swal.fire({
                title: 'Irreversible Action!',
                text: `Permanently delete user "${userName}"? This cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete forever!',
                cancelButtonText: 'Cancel',
                background: document.documentElement.classList.contains('dark') ? '#161925' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a'
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('#forceDeleteForm');
                    form.attr('action', `/users/${userId}/force-delete`);
                    
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Purged!',
                                    text: response.message || 'User deleted permanently.',
                                    icon: 'success',
                                    background: document.documentElement.classList.contains('dark') ? '#161925' : '#ffffff',
                                    color: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#0f172a'
                                });
                                table.ajax.reload(null, false);
                            } else {
                                toastr.error(response.message || "Could not delete user.");
                            }
                        },
                        error: function(xhr) {
                            var errorMsg = xhr.responseJSON ? xhr.responseJSON.message : "Something went wrong!";
                            toastr.error(errorMsg);
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
