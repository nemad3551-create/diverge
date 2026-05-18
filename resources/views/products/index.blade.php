@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')

<div class="bg-gradient-to-l from-primary-600 to-primary-700 text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold">جميع المنتجات</h1>
        <p class="mt-2 text-primary-100">تصفح مجموعتنا الكاملة من الأدوات الطبية</p>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        <!-- Sidebar Filters -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-20">
                <form action="{{ route('products.index') }}" method="GET">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <!-- التصنيفات -->
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span>📂</span> التصنيفات
                        </h3>
                        <div class="space-y-2">
                            <a href="{{ route('products.index') }}" 
                               class="block py-2 px-3 rounded-lg text-sm transition {{ !request('category') ? 'bg-primary-50 text-primary-600 font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
                                جميع التصنيفات
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                                   class="flex items-center justify-between py-2 px-3 rounded-lg text-sm transition {{ request('category') == $category->slug ? 'bg-primary-50 text-primary-600 font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
                                    <span>{{ $category->icon }} {{ $category->name }}</span>
                                    <span class="text-xs bg-gray-200 px-2 py-0.5 rounded-full">{{ $category->products_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- السعر -->
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <span>💰</span> نطاق السعر
                        </h3>
                        <div class="space-y-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="من" 
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="إلى" 
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2 rounded-lg font-bold transition">
                        تطبيق الفلتر
                    </button>

                    @if(request()->anyFilled(['category', 'search', 'min_price', 'max_price', 'sort']))
                        <a href="{{ route('products.index') }}" class="block text-center mt-2 text-sm text-gray-500 hover:text-red-500">
                            مسح الفلاتر
                        </a>
                    @endif
                </form>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="lg:col-span-3">
            <!-- Sort & Count -->
            <div class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
                <p class="text-gray-600 text-sm">
                    عرض <span class="font-bold text-primary-600">{{ $products->count() }}</span> 
                    من أصل <span class="font-bold">{{ $products->total() }}</span> منتج
                </p>
                <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-2">
                    @foreach(request()->except('sort', 'page') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label class="text-sm text-gray-600">ترتيب حسب:</label>
                    <select name="sort" onchange="this.form.submit()" 
                        class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>السعر: الأقل أولاً</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>السعر: الأعلى أولاً</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>الاسم</option>
                    </select>
                </form>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @include('products.partials.card')
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <div class="text-6xl mb-4">🔍</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">لا توجد نتائج</h3>
                    <p class="text-gray-600">لم نجد أي منتجات تطابق بحثك. جرب تعديل الفلاتر.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
