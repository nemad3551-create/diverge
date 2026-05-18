@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6 text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-primary-600">الرئيسية</a>
        <span class="mx-2">←</span>
        <a href="{{ route('products.index') }}" class="hover:text-primary-600">المنتجات</a>
        <span class="mx-2">←</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-primary-600">{{ $product->category->name }}</a>
        <span class="mx-2">←</span>
        <span class="text-gray-800 font-medium">{{ Str::limit($product->name, 40) }}</span>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="grid md:grid-cols-2 gap-8 p-6 md:p-8">

            <!-- Image -->
            <div class="relative bg-gray-50 rounded-xl overflow-hidden aspect-square">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @if($product->discount_price)
                    <span class="absolute top-4 right-4 bg-red-500 text-white font-bold px-3 py-1 rounded-full">
                        خصم {{ $product->discount_percentage }}%
                    </span>
                @endif
            </div>

            <!-- Details -->
            <div>
                <span class="text-primary-600 text-sm font-medium">{{ $product->category->icon }} {{ $product->category->name }}</span>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mt-2 mb-3">{{ $product->name }}</h1>
                
                @if($product->brand)
                    <p class="text-gray-600 mb-4">العلامة التجارية: <span class="font-bold">{{ $product->brand }}</span></p>
                @endif

                <!-- Price -->
                <div class="bg-primary-50 rounded-xl p-4 mb-6">
                    @if($product->discount_price)
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-bold text-primary-600">{{ number_format($product->discount_price, 2) }} د.أ</span>
                            <span class="text-lg text-gray-400 line-through">{{ number_format($product->price, 2) }} د.أ</span>
                            <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                                وفر {{ number_format($product->price - $product->discount_price, 2) }} د.أ
                            </span>
                        </div>
                    @else
                        <span class="text-3xl font-bold text-primary-600">{{ number_format($product->price, 2) }} د.أ</span>
                    @endif
                </div>

                <!-- Stock Status -->
                <div class="mb-6">
                    @if($product->stock > 10)
                        <span class="inline-flex items-center gap-2 text-green-600 font-medium">
                            <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                            متوفر في المخزون ({{ $product->stock }} قطعة)
                        </span>
                    @elseif($product->stock > 0)
                        <span class="inline-flex items-center gap-2 text-orange-600 font-medium">
                            <span class="w-2 h-2 bg-orange-600 rounded-full"></span>
                            كمية محدودة! تبقى {{ $product->stock }} قطع فقط
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 text-red-600 font-medium">
                            <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                            نفد المخزون
                        </span>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h2 class="font-bold text-gray-800 mb-2">الوصف:</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>

                <!-- Specifications -->
                @if($product->specifications)
                    <div class="mb-6">
                        <h2 class="font-bold text-gray-800 mb-2">المواصفات:</h2>
                        <div class="bg-gray-50 rounded-xl p-4 text-gray-700 whitespace-pre-line">{{ $product->specifications }}</div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <!-- <div class="flex gap-3">
                    <button class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-3 rounded-xl font-bold transition flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        أضف للسلة
                    </button>
                    <button class="border-2 border-gray-200 hover:border-primary-500 hover:text-primary-600 text-gray-600 p-3 rounded-xl transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">منتجات ذات صلة</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $product)
                    @include('products.partials.card')
                @endforeach
            </div>
        </section>
    @endif
</div>

@endsection
