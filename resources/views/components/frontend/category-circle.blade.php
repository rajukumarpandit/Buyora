@props(['item'])

<a href="#" class="group block text-center cursor-pointer">
    <div class="w-20 h-20 md:w-28 md:h-28 mx-auto rounded-full overflow-hidden border-2 border-transparent group-hover:border-brand-500 transition-all p-1 mb-2">
        <div class="w-full h-full rounded-full overflow-hidden bg-gray-100">
            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>
    </div>
    <span class="text-xs md:text-sm font-semibold text-gray-800 group-hover:text-brand-600 transition-colors">{{ $item['name'] }}</span>
</a>
