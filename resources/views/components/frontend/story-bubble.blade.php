@props(['story'])

<a href="#" class="group block text-center cursor-pointer flex-shrink-0 w-20 md:w-24">
    <div class="relative w-16 h-16 md:w-20 md:h-20 mx-auto rounded-full p-0.5 bg-gradient-to-tr from-yellow-400 via-brand-500 to-purple-500 mb-2 group-hover:scale-105 transition-transform">
        <div class="w-full h-full rounded-full border-2 border-white bg-white overflow-hidden">
            <img src="{{ $story['image'] }}" alt="{{ $story['name'] }}" class="w-full h-full object-cover">
        </div>
    </div>
    <span class="text-[10px] md:text-xs font-semibold text-gray-800 line-clamp-1 group-hover:text-brand-600">{{ $story['name'] }}</span>
</a>
