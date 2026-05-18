<div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition overflow-hidden group">
    <div class="relative overflow-hidden bg-gray-100 aspect-square">
        <img src="{{ $product->image_url }}" 
             alt="{{ $product->name }}" 
             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        
        @if($product->discount_price)
            <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                -{{ $product->discount_percentage }}%
            </span>
        @endif

        @if($product->is_featured)
            <span class="absolute top-3 left-3 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">
                ⭐ مميز
            </span>
        @endif

        @if($product->stock <= 0)
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <span class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold">نفد المخزون</span>
            </div>
        @endif
    </div>

    <div class="p-4">
        <span class="text-xs text-primary-600 font-medium">{{ $product->category->name }}</span>
        <h3 class="font-bold text-gray-800 mt-1 mb-2 line-clamp-2 h-12">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary-600 transition">
                {{ $product->name }}
            </a>
        </h3>
        
        @if($product->brand)
            <p class="text-xs text-gray-500 mb-2">العلامة التجارية: {{ $product->brand }}</p>
        @endif

        <div class="flex items-end justify-between mt-3">
            <div>
                @if($product->discount_price)
                    <span class="text-gray-400 text-sm line-through">{{ number_format($product->price, 2) }} د.أ</span>
                    <p class="text-primary-600 font-bold text-lg">{{ number_format($product->discount_price, 2) }} د.أ</p>
                @else
                    <p class="text-primary-600 font-bold text-lg">{{ number_format($product->price, 2) }} د.أ</p>
                @endif
            </div>
            <a href="{{ route('products.show', $product->slug) }}" 
               class="bg-primary-50 hover:bg-primary-600 hover:text-white text-primary-600 p-2 rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </a>
        </div>
    </div>
</div>
