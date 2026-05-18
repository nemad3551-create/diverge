@extends('layouts.app')

@section('title', 'الرئيسية - مؤسسة التباعد التجارية')

@section('content')

<!-- ============================================ -->
<!-- 🎯 Hero Section - مبهر ومتحرك                 -->
<!-- ============================================ -->
<section class="relative bg-gradient-to-bl from-primary-700 via-primary-600 to-primary-800 text-white overflow-hidden min-h-[600px] flex items-center">
    
    <!-- Animated Background Patterns -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-10 right-10 w-72 h-72 bg-yellow-300 rounded-full mix-blend-overlay filter blur-3xl animate-blob"></div>
        <div class="absolute top-40 left-10 w-72 h-72 bg-cyan-300 rounded-full mix-blend-overlay filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-10 right-1/2 w-72 h-72 bg-pink-300 rounded-full mix-blend-overlay filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <!-- Grid Pattern Overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 50px 50px;"></div>

    <div class="container mx-auto px-4 py-20 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            
            <!-- Right Side: Content -->
            <div class="text-center md:text-right">
                <!-- Badge -->
                <!-- <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-6 animate-fade-in">
                    <span class="w-2 h-2 bg-yellow-300 rounded-full animate-ping"></span>
                    <span>منذ 2017 - خبرة 8+ سنوات</span>
                </div> -->

                <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                    حلول طبية 
                    <span class="block text-yellow-300 mt-2">متكاملة ومبتكرة</span>
                </h1>
                
                <p class="text-lg md:text-xl mb-8 text-primary-50 leading-relaxed max-w-xl md:mr-0 mx-auto">
                    مختصون في 
                    <span class="text-yellow-300 font-bold">أجهزة الأشعة</span>،
                    <span class="text-yellow-300 font-bold">المعايرة</span>،
                    <span class="text-yellow-300 font-bold">الصيانة</span>،
                    والحلول المبتكرة للقطاع الطبي.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <a href="{{ route('products.index') }}" 
                       class="group relative bg-white text-primary-600 px-8 py-4 rounded-2xl font-bold hover:bg-yellow-300 transition-all duration-300 shadow-2xl hover:shadow-yellow-300/50 hover:-translate-y-1">
                        <span class="flex items-center gap-2">
                            تسوق المنتجات
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('about') }}" 
                       class="group bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-8 py-4 rounded-2xl font-bold hover:bg-white hover:text-primary-600 transition-all duration-300 hover:-translate-y-1">
                        <span class="flex items-center gap-2">
                            من نحن
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-4 mt-12 max-w-md mx-auto md:mx-0">
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-yellow-300">7+</div>
                        <div class="text-xs md:text-sm text-primary-100 mt-1">وكالة عالمية</div>
                    </div>
                    <div class="text-center border-x border-white/20">
                        <div class="text-3xl md:text-4xl font-bold text-yellow-300">10+</div>
                        <div class="text-xs md:text-sm text-primary-100 mt-1">مراكز استثمارية</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl md:text-4xl font-bold text-yellow-300">100%</div>
                        <div class="text-xs md:text-sm text-primary-100 mt-1">جودة مضمونة</div>
                    </div>
                </div>
            </div>

            <!-- Left Side: Logo -->
            <div class="hidden md:flex justify-center items-center">
                <div class="relative">
                    <!-- Floating Decoration -->
                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-yellow-300/30 rounded-full blur-2xl animate-pulse"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-cyan-300/30 rounded-full blur-2xl animate-pulse animation-delay-2000"></div>
                    
                    <!-- Logo Container -->
                    <div class="relative bg-white/10 backdrop-blur-md p-8 rounded-full border-4 border-white/30 shadow-2xl">
                        <img src="{{ asset('images/logo.jpeg') }}" 
                             alt="مؤسسة التباعد التجارية" 
                             class="w-72 h-72 object-cover rounded-full shadow-2xl"
                             style="animation: float 6s ease-in-out infinite;">
                    </div>

                    <!-- Floating Icons -->
                    <div class="absolute top-0 right-0 bg-white text-primary-600 w-14 h-14 rounded-2xl shadow-2xl flex items-center justify-center text-3xl animate-bounce">
                        🩺
                    </div>
                    <div class="absolute bottom-0 left-0 bg-yellow-300 text-primary-800 w-14 h-14 rounded-2xl shadow-2xl flex items-center justify-center text-3xl animate-bounce animation-delay-1000">
                        ⚕️
                    </div>
                    <div class="absolute top-1/2 -left-8 bg-cyan-300 text-primary-800 w-12 h-12 rounded-2xl shadow-2xl flex items-center justify-center text-2xl animate-bounce animation-delay-2000">
                        🔬
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Decoration -->
    <svg class="absolute bottom-0 w-full" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path fill="#f9fafb" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,53.3C1120,53,1280,75,1360,85.3L1440,96L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"/>
    </svg>
</section>

<!-- ============================================ -->
<!-- ✨ Features Section - مزايا المؤسسة            -->
<!-- ============================================ -->
<section class="relative py-20 overflow-hidden" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e0f2fe 100%);">
    
    <!-- Floating Color Blobs -->
    <div class="absolute top-10 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-40 left-10 w-72 h-72 bg-teal-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-30" style="background-image: linear-gradient(rgba(15, 118, 110, 0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(15, 118, 110, 0.05) 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-16 max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-bold mb-4">
                <span>💼</span>
                <span>خدماتنا</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                خدماتنا 
                <span class="text-primary-600">المتميزة</span>
            </h2>
            <p class="text-gray-600 text-lg">حلول طبية متكاملة لكل احتياجاتك</p>
        </div>

        @if($services->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                @foreach($services as $index => $service)
                    <a href="{{ route('services.show', $service->slug) }}" 
                       class="group relative bg-white/80 backdrop-blur-sm rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border-t-4 border-primary-600"
                       style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                        
                        <!-- Decorative Top Gradient -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-primary-100 rounded-full blur-2xl opacity-50 -translate-y-1/2 translate-x-1/2"></div>
                        
                        <div class="relative p-6">
                            <!-- Icon -->
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <span class="text-4xl">{{ $service->icon ?? '💼' }}</span>
                            </div>

                            <!-- Title -->
                            <h3 class="font-bold text-gray-800 text-lg mb-2 group-hover:text-primary-600 transition">
                                {{ $service->short_description ?? $service->title }}
                            </h3>

                            <!-- Description -->
                            <p class="text-sm text-gray-500 mb-4 leading-relaxed line-clamp-2">
                                {{ Str::limit($service->full_description, 80) }}
                            </p>

                            <!-- CTA -->
                            <div class="inline-flex items-center gap-2 text-primary-600 font-bold text-sm group-hover:gap-3 transition-all">
                                <span>اعرف المزيد</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- ============================================ -->
<!-- 🏭 Brands Section - الوكالات الحصرية          -->
<!-- ============================================ -->
<section class="relative py-20 bg-gradient-to-b from-gray-50 via-white to-gray-50 overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-100 rounded-full blur-3xl opacity-30 -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-yellow-100 rounded-full blur-3xl opacity-30 translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[800px] h-[800px] object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-16 max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4 leading-tight">
               موزعون
                <span class="text-primary-600 relative">
                    ووكلاء
                    <svg class="absolute -bottom-2 right-0 w-full" height="6" viewBox="0 0 100 6" preserveAspectRatio="none">
                        <path d="M0,5 Q50,0 100,5" stroke="currentColor" stroke-width="2" fill="none"/>
                    </svg>
                </span>
            </h2>
            <p class="text-gray-600 text-lg leading-relaxed">
                نفتخر بشراكتنا مع أكبر الشركات العالمية لتوفير أحدث الأجهزة الطبية وأفضلها جودة
            </p>
        </div>

        @if($brands->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 md:gap-6 max-w-7xl mx-auto">
                @foreach($brands as $index => $brand)
                    <a href="{{ route('brands.show', $brand->slug) }}" 
                       class="group relative bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2"
                       style="animation: fadeInUp 0.6s ease-out {{ $index * 0.1 }}s both;">
                        
                        <div class="h-1 bg-gradient-to-l from-primary-400 via-primary-600 to-primary-800 transform origin-right scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>

                        @if($brand->is_featured)
                            <div class="absolute top-3 left-3 bg-gradient-to-l from-yellow-400 to-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1 z-10">
                                <span>⭐</span>
                                <span>مميز</span>
                            </div>
                        @endif

                        @if($brand->activeSections && $brand->activeSections->count() > 0)
                            <div class="absolute top-3 right-3 bg-primary-600 text-white text-xs font-bold w-7 h-7 rounded-full flex items-center justify-center shadow-lg z-10">
                                {{ $brand->activeSections->count() }}
                            </div>
                        @endif

                        <div class="relative p-8 pb-4">
                            <div class="aspect-square bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl flex items-center justify-center p-6 group-hover:from-primary-50 group-hover:to-primary-100 transition-all duration-500">
                                @if($brand->logo)
                                    <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="text-6xl group-hover:scale-110 transition-transform duration-500">🏭</div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-6 text-center">
                            <h3 class="font-bold text-gray-800 text-xl group-hover:text-primary-600 transition mb-2">
                                {{ $brand->name }}
                            </h3>
                            @if($brand->country)
                                <div class="flex items-center justify-center gap-1 text-xs text-gray-500 mb-3">
                                    <span>📍 {{ $brand->country }}</span>
                                </div>
                            @endif
                            <div class="inline-flex items-center gap-2 text-primary-600 font-bold text-sm bg-primary-50 group-hover:bg-primary-600 group-hover:text-white px-4 py-2 rounded-full transition-all duration-300">
                                <span>عرض الكتالوجات</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('brands.index') }}" 
                   class="group inline-flex items-center gap-3 bg-white border-2 border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white px-8 py-4 rounded-2xl font-bold transition-all duration-300 shadow-lg hover:shadow-2xl hover:-translate-y-1">
                    <span>استكشف جميع الوكالات</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- ============================================ -->
<!-- 📂 Categories Section                          -->
<!-- ============================================ -->
<section id="categories" class="py-20 bg-white relative overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-bold mb-4">
                <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                التصنيفات
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">تصفح التصنيفات</h2>
            <p class="text-gray-600 text-lg">اختر من بين تصنيفاتنا المتنوعة لإيجاد ما تبحث عنه</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6 max-w-7xl mx-auto">
            @foreach($categories as $index => $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="group relative bg-gradient-to-br from-white to-gray-50 rounded-2xl p-6 shadow-sm hover:shadow-2xl transition-all duration-300 text-center border-2 border-gray-100 hover:border-primary-500 hover:-translate-y-2"
                   style="animation: fadeInUp 0.5s ease-out {{ $index * 0.08 }}s both;">
                    
                    <!-- Background Glow -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary-500/0 to-primary-500/0 group-hover:from-primary-500/5 group-hover:to-primary-500/10 rounded-2xl transition-all duration-300"></div>
                    
                    <div class="relative">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-md mb-3 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <span class="text-4xl">{{ $category->icon ?? '📦' }}</span>
                        </div>
                        <h3 class="font-bold text-gray-800 group-hover:text-primary-600 transition text-sm md:text-base">{{ $category->name }}</h3>
                        <div class="inline-block mt-2 px-2 py-1 bg-primary-50 text-primary-600 text-xs font-bold rounded-full">
                            {{ $category->products_count }} منتج
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- ⭐ Featured Products                          -->
<!-- ============================================ -->
@if($featuredProducts->count() > 0)
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold mb-3">
                    <span>⭐</span>
                    منتجات مختارة
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">منتجاتنا المميزة</h2>
                <p class="text-gray-600 text-lg">أفضل ما لدينا من منتجات مختارة بعناية</p>
            </div>
            <a href="{{ route('products.index') }}" class="group flex items-center gap-2 text-primary-600 hover:text-primary-700 font-bold transition">
                <span>عرض الكل</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ============================================ -->
<!-- 🆕 Latest Products                            -->
<!-- ============================================ -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold mb-3">
                    <span>🆕</span>
                    وصل حديثاً
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">أحدث الإضافات</h2>
                <p class="text-gray-600 text-lg">آخر المنتجات اللي أضفناها للمتجر</p>
            </div>
            <a href="{{ route('products.index') }}" class="group flex items-center gap-2 text-primary-600 hover:text-primary-700 font-bold transition">
                <span>عرض الكل</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>




<!-- ============================================ -->
<!-- Animations CSS                                -->
<!-- ============================================ -->
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    .animate-fade-in { animation: fade-in 1s ease-out; }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-1000 { animation-delay: 1s; }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }
</style>

@endsection