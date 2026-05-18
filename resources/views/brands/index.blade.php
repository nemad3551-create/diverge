@extends('layouts.app')

@section('title', 'الوكالات - مؤسسة التباعد التجارية')

@section('content')

<!-- Hero -->
<section class="relative bg-gradient-to-l from-primary-600 to-primary-800 text-white overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center opacity-10">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[500px] h-[500px] object-contain">
    </div>
    <div class="relative container mx-auto px-4 py-16 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">وكالاتنا الحصرية</h1>
        <p class="text-xl text-primary-100">شركاؤنا العالميون في تقديم أفضل الأجهزة الطبية</p>
    </div>
</section>

<!-- Brands Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        @if($brands->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                @foreach($brands as $brand)
                    <a href="{{ route('brands.show', $brand->slug) }}" 
                       class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition overflow-hidden border-2 border-transparent hover:border-primary-500">
                        <div class="bg-gray-50 h-48 flex items-center justify-center p-6">
                            @if($brand->logo)
                                <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain group-hover:scale-110 transition">
                            @else
                                <div class="text-7xl">🏭</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-gray-800 text-xl group-hover:text-primary-600 transition">{{ $brand->name }}</h3>
                            @if($brand->country)
                                <p class="text-sm text-gray-500 mt-1">📍 {{ $brand->country }}</p>
                            @endif
                            @if($brand->description)
                                <p class="text-sm text-gray-600 mt-3 line-clamp-2">{{ $brand->description }}</p>
                            @endif
                            <div class="mt-4 text-primary-600 font-medium text-sm">
                                عرض الأقسام والكتالوجات ←
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <div class="text-6xl mb-4">📭</div>
                <p>لا توجد وكالات حالياً</p>
            </div>
        @endif
    </div>
</section>

@endsection