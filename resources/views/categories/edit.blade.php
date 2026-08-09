@extends('layouts.admin')

@section('title', 'Edit Category - Emoce Admin')

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- FilePond CSS -->
<link href="https://unpkg.com/filepond/dist/filepond.min.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet" />
<style>
    /* Premium dark mode styling for Select2 */
    .select2-container--default .select2-selection--single {
        background-color: transparent !important;
        border-color: #cbd5e1 !important; /* border-slate-300 */
        height: 42px !important;
        border-radius: 12px !important;
        display: flex;
        align-items: center;
        transition: border-color 0.15s ease-in-out;
    }
    .dark .select2-container--default .select2-selection--single {
        border-color: #1e293b !important; /* border-slate-800 */
        background-color: rgba(15, 23, 42, 0.5) !important; /* bg-slate-900/50 */
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important; /* text-slate-900 */
        font-weight: 600;
        padding-left: 16px !important;
        font-size: 14px;
    }
    .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f8fafc !important; /* text-slate-50 */
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 12px !important;
    }
    .select2-dropdown {
        border-radius: 12px !important;
        border-color: #cbd5e1 !important;
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important;
        overflow: hidden;
    }
    .dark .select2-dropdown {
        background-color: #161925 !important;
        border-color: #1e293b !important;
    }
    .select2-results__option {
        padding: 8px 16px !important;
        font-weight: 600;
        font-size: 14px;
    }
    .dark .select2-results__option {
        color: #94a3b8 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #4f46e5 !important; /* bg-indigo-600 */
        color: white !important;
    }
    .dark .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #1e293b !important;
        color: white !important;
    }

    /* FilePond customization */
    .filepond--root {
        font-family: 'Outfit', sans-serif;
    }
    .filepond--panel-root {
        background-color: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
    }
    .dark .filepond--panel-root {
        background-color: rgba(30, 41, 59, 0.3);
        border-color: #334155;
    }
    .filepond--drop-label {
        color: #64748b;
        font-weight: 600;
    }
    .dark .filepond--drop-label {
        color: #94a3b8;
    }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Category</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('categories.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Categories</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Edit Category</span>
            </nav>
        </div>
        <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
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

    <!-- Form Container -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-8">
        <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Category Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $category->name) }}" placeholder="e.g. Electronics" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 dark:focus:border-indigo-500 transition-colors font-semibold">
            </div>

            <!-- Status (Select2) -->
            <div class="space-y-2">
                <label for="status" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Status</label>
                <select name="status" id="status" class="w-full select2-status" required>
                    <option value="active" {{ old('status', $category->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Featured (Checkbox) -->
            <div class="flex items-center pt-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }} class="w-4.5 h-4.5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                <label for="is_featured" class="ml-2.5 text-sm font-semibold text-slate-500 dark:text-slate-400 select-none">Mark as Featured Category</label>
            </div>

            <!-- Current Category Image -->
            @if($category->image)
                <div class="space-y-2">
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Current Image</p>
                    <img src="{{ asset('storage/' . $category->image) }}" alt="Category image" class="w-32 h-32 rounded-xl object-cover shadow-sm border border-slate-200 dark:border-slate-800">
                </div>
            @endif

            <!-- Category Image (FilePond) -->
            <div class="space-y-2">
                <label for="image" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Change Image (Optional)</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('categories.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Update Category</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- FilePond JS -->
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.min.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2-status').select2({
            minimumResultsForSearch: Infinity, // Hide search box
            width: '100%'
        });

        // Register FilePond plugins
        FilePond.registerPlugin(
            FilePondPluginFileValidateType,
            FilePondPluginImagePreview
        );

        // Initialize FilePond on the file input
        const inputElement = document.querySelector('input[type="file"]');
        const pond = FilePond.create(inputElement, {
            storeAsFile: true, // Submits standard multiform upload
            labelIdle: 'Drag & Drop your category image or <span class="filepond--label-action">Browse</span>',
            acceptedFileTypes: ['image/*'],
            imagePreviewHeight: 150,
            maxFiles: 1
        });
    });
</script>
@endpush
