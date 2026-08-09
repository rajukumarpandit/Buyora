@props(['items', 'type' => 'dark'])

@php
    $bgClass = $type === 'dark' ? 'bg-gray-900 text-white' : 'bg-brand-50 text-brand-700 border-y border-brand-100';
@endphp

<div class="relative flex overflow-x-hidden {{ $bgClass }} py-2.5">
    <div class="py-1 animate-marquee whitespace-nowrap flex items-center gap-8 px-4">
        @foreach($items as $item)
            <span class="text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                @if(is_array($item))
                    {{ $item['text'] ?? $item['title'] }} 
                    @if(isset($item['code']))
                        <span class="bg-white/20 px-2 py-0.5 rounded text-[10px] ml-1 border border-white/30">{{ $item['code'] }}</span>
                    @elseif(isset($item['desc']))
                        <span class="text-brand-300 font-normal ml-1">({{ $item['desc'] }})</span>
                    @endif
                @else
                    {{ $item }}
                @endif
                <span class="mx-4 text-white/30">•</span>
            </span>
        @endforeach
        <!-- Duplicate for seamless scroll -->
        @foreach($items as $item)
            <span class="text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                @if(is_array($item))
                    {{ $item['text'] ?? $item['title'] }} 
                    @if(isset($item['code']))
                        <span class="bg-white/20 px-2 py-0.5 rounded text-[10px] ml-1 border border-white/30">{{ $item['code'] }}</span>
                    @elseif(isset($item['desc']))
                        <span class="text-brand-300 font-normal ml-1">({{ $item['desc'] }})</span>
                    @endif
                @else
                    {{ $item }}
                @endif
                <span class="mx-4 text-white/30">•</span>
            </span>
        @endforeach
    </div>
</div>
