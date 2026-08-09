@extends('layouts.admin')

@section('title', 'Edit Attribute - Emoce Admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Edit Attribute</h1>
            <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Edit attribute settings and manage values.</p>
        </div>
        <a href="{{ route('attributes.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>

    <!-- Form Container -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-8">
        <form action="{{ route('attributes.update', $attribute->id) }}" method="POST" id="attributeForm" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Attribute Name -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Attribute Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $attribute->name) }}" placeholder="e.g. Color, Size" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 dark:focus:border-indigo-500 transition-colors font-semibold">
                @error('name')
                    <p class="text-xs text-red-500 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status (Select2) -->
            <div class="space-y-2">
                <label for="status" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Status</label>
                <select name="status" id="status" class="w-full select2-status" required>
                    <option value="active" {{ old('status', $attribute->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $attribute->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <p class="text-xs text-red-500 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Values Tag Editor -->
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Attribute Values</label>
                <div class="flex gap-2">
                    <input type="text" id="tagInput" placeholder="Add value (e.g. Red, XL) and click Add or press Enter" class="flex-1 px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 dark:focus:border-indigo-500 transition-colors font-semibold">
                    <button type="button" id="addTagBtn" class="px-5 py-2.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 dark:bg-indigo-950/20 dark:hover:bg-indigo-950/40 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 rounded-xl text-sm font-bold transition-all cursor-pointer">
                        Add
                    </button>
                </div>
                
                <!-- Display Container for Added Tags -->
                <div id="tagsWrapper" class="flex flex-wrap gap-2 p-3 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50/50 dark:bg-slate-900/30 min-h-[50px] mt-2">
                    <!-- Dynamic tag items injected here -->
                </div>
                <div id="hiddenInputsWrapper">
                    <!-- Hidden input fields injected here -->
                </div>

                @error('values')
                    <p class="text-xs text-red-500 font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('attributes.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Update Attribute</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tagInput = document.getElementById('tagInput');
        const addTagBtn = document.getElementById('addTagBtn');
        const tagsWrapper = document.getElementById('tagsWrapper');
        const hiddenInputsWrapper = document.getElementById('hiddenInputsWrapper');
        const attributeForm = document.getElementById('attributeForm');

        // Pre-populate tags array from Eloquent model values
        let tags = @json($attribute->values->pluck('value')->toArray());

        // Add a new tag to the values list
        function addTag(value) {
            value = value.trim();
            if (!value) return;

            // Check duplicate tags case-insensitively
            if (tags.some(t => t.toLowerCase() === value.toLowerCase())) {
                tagInput.classList.add('border-rose-500');
                setTimeout(() => tagInput.classList.remove('border-rose-500'), 500);
                return;
            }

            tags.push(value);
            renderTags();
            tagInput.value = '';
            tagInput.focus();
        }

        // Render visual badges and hidden inputs inside wrappers
        function renderTags() {
            tagsWrapper.innerHTML = '';
            hiddenInputsWrapper.innerHTML = '';

            if (tags.length === 0) {
                tagsWrapper.innerHTML = '<span class="text-slate-400 font-medium text-sm self-center">No values added yet.</span>';
                return;
            }

            tags.forEach((tag, index) => {
                // Visual Badge
                const badge = document.createElement('div');
                badge.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-sm font-semibold bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 transition-all hover:scale-105';
                badge.innerHTML = `
                    <span>${tag}</span>
                    <button type="button" class="remove-tag-btn text-indigo-400 hover:text-indigo-600 dark:hover:text-indigo-300 font-bold focus:outline-none transition-colors cursor-pointer" data-index="${index}">&times;</button>
                `;
                tagsWrapper.appendChild(badge);

                // Hidden Input
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'values[]';
                hiddenInput.value = tag;
                hiddenInputsWrapper.appendChild(hiddenInput);
            });
        }

        // Add tag on click event
        addTagBtn.addEventListener('click', () => {
            addTag(tagInput.value);
        });

        // Add tag on enter keypress event
        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag(tagInput.value);
            }
        });

        // Remove tag on button click
        tagsWrapper.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-tag-btn') || e.target.parentElement.classList.contains('remove-tag-btn')) {
                const button = e.target.classList.contains('remove-tag-btn') ? e.target : e.target.parentElement;
                const index = parseInt(button.getAttribute('data-index'));
                tags.splice(index, 1);
                renderTags();
            }
        });

        // Initialize with pre-populated values
        renderTags();
    });
</script>
@endpush
