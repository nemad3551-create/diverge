@extends('layouts.app')

@section('title', $brand->name . ' - مؤسسة التباعد التجارية')

@section('content')

<!-- ============================================ -->
<!-- 🎯 Hero Section                                -->
<!-- ============================================ -->
<section class="relative bg-gradient-to-bl from-primary-700 via-primary-600 to-primary-800 text-white py-16 overflow-hidden">
    
    <!-- Decorative Background -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-10 right-10 w-72 h-72 bg-yellow-300 rounded-full mix-blend-overlay filter blur-3xl"></div>
        <div class="absolute bottom-10 left-20 w-72 h-72 bg-cyan-300 rounded-full mix-blend-overlay filter blur-3xl"></div>
    </div>

    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="relative container mx-auto px-4">
        
        <!-- Breadcrumb -->
        <nav class="text-sm mb-6 text-primary-100 bg-white/10 backdrop-blur-md rounded-xl px-4 py-2 inline-flex items-center">
            <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                الرئيسية
            </a>
            <span class="mx-3 text-primary-200">⟵</span>
            <a href="{{ route('brands.index') }}" class="hover:text-white transition">الوكالات</a>
            <span class="mx-3 text-primary-200">⟵</span>
            <span class="text-white font-bold">{{ $brand->name }}</span>
        </nav>

        <!-- Brand Info -->
        <div class="flex flex-col md:flex-row items-center md:items-start gap-8 animate-fade-in-up">
            
            <!-- Logo with decoration -->
            <div class="relative flex-shrink-0">
                <div class="absolute -top-3 -right-3 w-20 h-20 bg-yellow-300/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-3 -left-3 w-20 h-20 bg-cyan-300/30 rounded-full blur-2xl"></div>
                
                <div class="relative bg-white rounded-3xl p-6 w-40 h-40 flex items-center justify-center shadow-2xl border-4 border-white/30">
                    @if($brand->logo)
                        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-7xl">🏭</div>
                    @endif
                </div>

                <!-- Featured Badge -->
                @if($brand->is_featured)
                    <div class="absolute -top-2 -left-2 bg-gradient-to-l from-yellow-400 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-xl flex items-center gap-1">
                        <span>⭐</span>
                        <span>مميز</span>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div class="text-center md:text-right flex-1">
                <h1 class="text-4xl md:text-5xl font-bold mb-3">{{ $brand->name }}</h1>
                
                <div class="flex flex-wrap justify-center md:justify-start items-center gap-4 mb-4">
                    @if($brand->country)
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-sm">
                            <span>📍</span>
                            <span>{{ $brand->country }}</span>
                        </div>
                    @endif
                    
                    @if($brand->website)
                        <a href="https://{{ $brand->website }}" target="_blank" 
                           class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-sm hover:bg-white/20 transition">
                            <span>🌐</span>
                            <span>{{ $brand->website }}</span>
                        </a>
                    @endif

                    @if($brand->activeSections->count() > 0)
                        <div class="inline-flex items-center gap-2 bg-yellow-400/20 backdrop-blur-md border border-yellow-300/30 text-yellow-200 px-4 py-1.5 rounded-full text-sm font-bold">
                            <!-- <span>📚</span> -->
                            <span>{{ $brand->activeSections->count() }} قسم متاح</span>
                        </div>
                    @endif
                </div>

                @if($brand->description)
                    <p class="text-primary-100 text-lg leading-relaxed max-w-3xl">{{ $brand->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Wave -->
    <svg class="absolute bottom-0 w-full" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#f9fafb" d="M0,32L60,37.3C120,43,240,53,360,53.3C480,53,600,43,720,37.3C840,32,960,32,1080,37.3C1200,43,1320,53,1380,58.7L1440,64L1440,80L1380,80C1320,80,1200,80,1080,80C960,80,840,80,720,80C600,80,480,80,360,80C240,80,120,80,60,80L0,80Z"/>
    </svg>
</section>


<!-- ============================================ -->
<!-- 📚 Sections / Catalogs                         -->
<!-- ============================================ -->
<section class="relative py-20 overflow-hidden" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #f8fafc 100%);">
    
    <!-- Decorative -->
    <div class="absolute top-20 right-10 w-72 h-72 bg-primary-200 rounded-full blur-3xl opacity-30"></div>
    <div class="absolute bottom-20 left-10 w-72 h-72 bg-yellow-200 rounded-full blur-3xl opacity-30"></div>

    <div class="relative container mx-auto px-4">
        
        <!-- Section Header -->
        <div class="text-center mb-12 max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-bold mb-4">
                <!-- <span>📚</span> -->
                <span>كتالوجات المنتجات</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">
                الأقسام و
                <span class="text-primary-600 relative">
                    الكتالوجات
                    <svg class="absolute -bottom-2 right-0 w-full" height="6" viewBox="0 0 100 6" preserveAspectRatio="none">
                        <path d="M0,5 Q50,0 100,5" stroke="currentColor" stroke-width="2" fill="none"/>
                    </svg>
                </span>
            </h2>
            <p class="text-gray-600 text-lg">حمّل الكتالوجات والملفات الفنية لكل قسم</p>
        </div>

        @if($brand->activeSections->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                @foreach($brand->activeSections as $index => $section)
                    <div class="group bg-white rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 hover:-translate-y-2"
                         style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                        
                        <!-- Image / Icon -->
                        @if($section->image)
                            <div class="h-48 overflow-hidden bg-gray-100 relative">
                                <img src="{{ $section->image_url }}" 
                                     alt="{{ $section->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-primary-50 via-primary-100 to-primary-50 flex items-center justify-center relative overflow-hidden">
                                <!-- Decorative circles -->
                                <div class="absolute top-5 right-5 w-20 h-20 bg-primary-200 rounded-full blur-2xl opacity-50"></div>
                                <div class="absolute bottom-5 left-5 w-20 h-20 bg-primary-300 rounded-full blur-2xl opacity-30"></div>
                                
                                <div class="relative text-7xl group-hover:scale-110 transition duration-500">
                                    {{ $section->icon ?? '📂' }}
                                </div>
                            </div>
                        @endif

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Title -->
                            <h3 class="font-bold text-gray-800 text-xl mb-2 flex items-center gap-2 group-hover:text-primary-600 transition">
                                <span class="text-2xl">{{ $section->icon }}</span>
                                <span>{{ $section->name }}</span>
                            </h3>

                            <!-- Description -->
                            @if($section->description)
                                <p class="text-sm text-gray-600 mb-4 leading-relaxed min-h-[40px]">{{ $section->description }}</p>
                            @endif

                            <!-- Download Button -->
                            @if($section->pdf_file)
                                <a href="{{ route('brand-sections.download', $section->id) }}" 
                                   class="group/btn relative inline-flex items-center gap-2 bg-gradient-to-l from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white px-4 py-3 rounded-xl font-bold transition-all duration-300 w-full justify-center shadow-md hover:shadow-xl overflow-hidden">
                                    <!-- Shine Effect -->
                                    <span class="absolute inset-0 w-full h-full bg-gradient-to-l from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></span>
                                    
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 relative group-hover/btn:translate-y-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span class="relative">تحميل الكتالوج PDF</span>
                                </a>

                                <!-- File Info -->
                                <div class="mt-3 flex items-center justify-center gap-2 text-xs text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                    </svg>
                                    <span>ملف PDF</span>
                                </div>
                            @else
                                <button disabled class="inline-flex items-center gap-2 bg-gray-100 text-gray-400 px-4 py-3 rounded-xl font-medium cursor-not-allowed w-full justify-center border border-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>قريباً</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 max-w-md mx-auto">
                <div class="relative inline-block mb-6">
                    <div class="absolute inset-0 bg-primary-200 rounded-full blur-2xl opacity-50"></div>
                    <div class="relative text-7xl">📭</div>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">لا توجد أقسام حالياً</h3>
                <p class="text-gray-500 mb-6">لم يتم إضافة أقسام لهذه الوكالة بعد، نعمل على إضافتها قريباً</p>
                <a href="{{ route('brands.index') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-bold transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                    </svg>
                    <span>تصفح وكالات أخرى</span>
                </a>
            </div>
        @endif
    </div>
</section>


<!-- ============================================ -->
<!-- 📢 Help CTA                                   -->
<!-- ============================================ -->
@if($brand->activeSections->count() > 0)
<section class="relative py-16 bg-gradient-to-bl from-primary-700 via-primary-600 to-primary-800 text-white overflow-hidden">
    
    <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-300/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-cyan-300/20 rounded-full blur-3xl"></div>
    
    <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4 text-center max-w-3xl">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-sm font-bold mb-4">
            <span class="w-2 h-2 bg-yellow-300 rounded-full animate-pulse"></span>
            <span>للاستفسار والطلب</span>
        </div>

        <h2 class="text-3xl md:text-4xl font-bold mb-3">
            هل تحتاج معلومات أكثر عن منتجات 
            <span class="text-yellow-300">{{ $brand->name }}؟</span>
        </h2>
        <p class="text-primary-100 text-lg mb-8 leading-relaxed">
            فريقنا المتخصص جاهز للإجابة على كل استفساراتك وتقديم عروض الأسعار
        </p>

        <div class="flex flex-wrap justify-center gap-3">
            <a href="tel:+962798874075" class="bg-white text-primary-600 px-6 py-3 rounded-xl font-bold hover:bg-yellow-300 transition shadow-lg hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <span>📞</span> اتصل الآن
            </a>
            <a href="https://wa.me/962798874075?text=أريد الاستفسار عن منتجات {{ urlencode($brand->name) }}" 
               target="_blank"
               class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                <span>واتساب</span>
            </a>
            <a href="{{ route('contact') }}" class="bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-6 py-3 rounded-xl font-bold hover:bg-white hover:text-primary-600 transition hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <span>✉️</span> راسلنا
            </a>
        </div>
    </div>
</section>
@endif


<!-- ============================================ -->
<!-- Animations CSS                                -->
<!-- ============================================ -->
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fade-in-up 0.6s ease-out; }
</style>

@endsection