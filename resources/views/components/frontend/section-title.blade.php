@props(['title', 'subtitle' => null, 'actionText' => null, 'actionUrl' => '#'])

<div class="flex items-end justify-between mb-6">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold font-serif text-gray-900 tracking-tight">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-sm text-gray-500 mt-1 font-medium">{{ $subtitle }}</p>
        @endif
    </div>
    @if($actionText)
        <a href="{{ $actionUrl }}" class="hidden sm:inline-flex items-center gap-1 text-sm font-bold text-brand-600 hover:text-brand-800 transition">
            {{ $actionText }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    @endif
</div>
