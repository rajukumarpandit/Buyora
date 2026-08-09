@extends('layouts.admin')

@section('title', 'Edit Role - Emoce Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Role</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('roles.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Roles</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Edit Role</span>
            </nav>
        </div>
        <a href="{{ route('roles.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-305 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Back
        </a>
    </div>

    <!-- Error Validation -->
    @if ($errors->any())
        <div class="p-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-red-950/20 dark:text-red-400 border border-red-200 dark:border-red-900/50 shadow-sm animate-fade-in" role="alert">
            <ul class="list-disc list-inside space-y-1 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form container -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-8">
        <form action="{{ route('roles.update', $role->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Role Name -->
            <div class="space-y-2 max-w-md">
                <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $role->name) }}" {{ in_array($role->name, ['super-admin', 'admin', 'vendor', 'customer']) ? 'readonly' : '' }} class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                @if(in_array($role->name, ['super-admin', 'admin', 'vendor', 'customer']))
                    <p class="text-xs font-semibold text-slate-450 dark:text-slate-500 mt-1.5">Note: Core role names are read-only to safeguard database consistency.</p>
                @endif
            </div>

            <!-- Select All Checkbox -->
            <div class="flex items-center p-4 bg-slate-55 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                <input type="checkbox" id="checkAllPermissions" class="w-4.5 h-4.5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700 cursor-pointer">
                <label for="checkAllPermissions" class="ml-2.5 text-sm font-bold text-slate-800 dark:text-slate-300 select-none cursor-pointer">Grant All Permissions</label>
            </div>

            <!-- Grouped Permissions Checkbox Grid -->
            <div class="space-y-8">
                @foreach ($groupedPermissions as $module => $perms)
                    <div class="space-y-4 p-6 bg-slate-55 dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80">
                        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                            <h3 class="text-xs font-extrabold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">{{ $module }} Management</h3>
                            <button type="button" class="select-group-btn text-xs font-bold text-slate-400 hover:text-indigo-600 transition-colors" data-group="{{ $module }}">Toggle All</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                            @foreach ($perms as $perm)
                                <div class="flex items-center p-3 rounded-xl border border-slate-200 dark:border-slate-850 bg-white dark:bg-[#161925] hover:border-slate-300 dark:hover:border-slate-700 transition-all duration-200 has-[:checked]:border-indigo-600 dark:has-[:checked]:border-indigo-400 has-[:checked]:bg-indigo-50/30 dark:has-[:checked]:bg-indigo-950/20 cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm_{{ $perm->id }}" data-group="{{ $module }}" {{ in_array($perm->name, $rolePermissions) ? 'checked' : '' }} class="perm-checkbox w-4.5 h-4.5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700 cursor-pointer">
                                    <label for="perm_{{ $perm->id }}" class="ml-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 capitalize select-none cursor-pointer">
                                        {{ str_replace('-', ' ', str_replace('_', ' ', $perm->name)) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('roles.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center font-bold">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer font-bold">Update Role</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Run on load to set grant all state if everything is already checked
        updateGrantAllState();

        // Handle "Grant All Permissions" checkbox
        $('#checkAllPermissions').on('change', function() {
            var checked = this.checked;
            $('.perm-checkbox').prop('checked', checked);
        });

        // Handle group selection toggles
        $('.select-group-btn').on('click', function() {
            var group = $(this).data('group');
            var checkboxes = $('.perm-checkbox[data-group="' + group + '"]');
            var allChecked = checkboxes.length === checkboxes.filter(':checked').length;
            checkboxes.prop('checked', !allChecked);
            updateGrantAllState();
        });

        $('.perm-checkbox').on('change', function() {
            updateGrantAllState();
        });

        function updateGrantAllState() {
            var allChecked = $('.perm-checkbox').length === $('.perm-checkbox:checked').length;
            $('#checkAllPermissions').prop('checked', allChecked);
        }
    });
</script>
@endpush
