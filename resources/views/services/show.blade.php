@extends('layouts.app')

@section('title', $service->title . ' - مؤسسة التباعد التجارية')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-bl from-primary-700 via-primary-600 to-primary-800 text-white py-20 overflow-hidden">
    
    <!-- Decorative Background -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-10 right-10 w-72 h-72 bg-yellow-300 rounded-full mix-blend-overlay filter blur-3xl"></div>
        <div class="absolute bottom-10 left-20 w-72 h-72 bg-cyan-300 rounded-full mix-blend-overlay filter blur-3xl"></div>
    </div>

    <!-- Logo Watermark -->
    <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[500px] h-[500px] object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="text-sm mb-6 text-primary-100 bg-white/10 backdrop-blur-md rounded-xl px-4 py-2 inline-flex items-center">
            <a href="{{ route('home') }}" class="hover:text-white transition">الرئيسية</a>
            <span class="mx-3 text-primary-200">⟵</span>
            <!-- <a href="{{ route('services.index') }}" class="hover:text-white transition">الخدمات</a> -->
            <!-- <span class="mx-3 text-primary-200">⟵</span> -->
            <span class="text-white font-bold">{{ $service->title }}</span>
        </nav>

        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl mb-6 animate-fade-in-up">
                <span class="text-6xl">{{ $service->icon ?? '💼' }}</span>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">{{ $service->title }}</h1>
            
            @if($service->full_description)
                <p class="text-lg md:text-xl text-primary-100 leading-relaxed">{{ $service->full_description }}</p>
            @endif
        </div>
    </div>

    <!-- Wave -->
    <svg class="absolute bottom-0 w-full" viewBox="0 0 1440 80" preserveAspectRatio="none">
        <path fill="#f9fafb" d="M0,32L60,37.3C120,43,240,53,360,53.3C480,53,600,43,720,37.3C840,32,960,32,1080,37.3C1200,43,1320,53,1380,58.7L1440,64L1440,80L1380,80C1320,80,1200,80,1080,80C960,80,840,80,720,80C600,80,480,80,360,80C240,80,120,80,60,80L0,80Z"/>
    </svg>
</section>


<!-- Features Section -->
@if($service->features && count($service->features) > 0)
<section class="relative py-20 overflow-hidden" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #f8fafc 100%);">
    
    <div class="absolute top-20 right-10 w-72 h-72 bg-primary-200 rounded-full blur-3xl opacity-30"></div>
    <div class="absolute bottom-20 left-10 w-72 h-72 bg-yellow-200 rounded-full blur-3xl opacity-30"></div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-bold mb-4">
                <span>✨</span>
                <span>مميزاتنا</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">لماذا تختارنا؟</h2>
            <p class="text-gray-600 text-lg">نوفر أفضل الخدمات بأعلى معايير الجودة</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            @foreach($service->features as $index => $feature)
                <div class="group bg-white rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 p-8 text-center border-2 border-transparent hover:border-primary-500"
                     style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                    
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-3xl mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <span class="text-5xl">{{ $feature['icon'] ?? '⭐' }}</span>
                    </div>

                    <h3 class="font-bold text-gray-800 text-xl mb-3 group-hover:text-primary-600 transition">{{ $feature['title'] }}</h3>
                    
                    @if(!empty($feature['description']))
                        <p class="text-gray-600 leading-relaxed">{{ $feature['description'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif


<!-- Gallery Section -->
@if($service->images->count() > 0)
<section class="relative py-20 bg-white overflow-hidden">
    
    <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 50%, rgba(20, 184, 166, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 50%, rgba(34, 211, 238, 0.1) 0%, transparent 50%);"></div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-2 rounded-full text-sm font-bold mb-4">
                <span>📸</span>
                <span>معرض الأعمال</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">من أعمالنا</h2>
            <p class="text-gray-600 text-lg">شاهد نماذج من أعمالنا السابقة</p>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 max-w-7xl mx-auto"
             x-data="{ open: false, currentImage: '', currentCaption: '' }">
            
            @foreach($service->images as $index => $image)
                <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-500 cursor-pointer"
                     style="animation: fadeInUp 0.5s ease-out {{ $index * 0.08 }}s both;"
                     @click="open = true; currentImage = '{{ $image->image_url }}'; currentCaption = '{{ $image->caption }}'">
                    
                    <img src="{{ $image->image_url }}" 
                         alt="{{ $image->caption ?? 'صورة من الأعمال' }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <div class="text-white">
                            @if($image->caption)
                                <p class="font-bold text-sm">{{ $image->caption }}</p>
                            @endif
                            <div class="inline-flex items-center gap-1 text-xs mt-1 bg-white/20 backdrop-blur-sm px-2 py-1 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>عرض</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Lightbox Modal -->
            <div x-show="open" 
                 x-cloak
                 x-transition
                 @click="open = false"
                 @keydown.escape.window="open = false"
                 class="fixed inset-0 bg-black/90 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
                
                <button @click="open = false" class="absolute top-4 left-4 text-white bg-white/10 hover:bg-white/20 rounded-full p-2 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="max-w-5xl max-h-[90vh] relative" @click.stop>
                    <img :src="currentImage" :alt="currentCaption" class="max-w-full max-h-[85vh] object-contain rounded-xl shadow-2xl">
                    <p x-show="currentCaption" x-text="currentCaption" class="text-white text-center mt-4 text-lg font-bold"></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif


<!-- CTA Section -->
<section class="relative py-16 bg-gradient-to-bl from-primary-700 via-primary-600 to-primary-800 text-white overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-300/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-cyan-300/20 rounded-full blur-3xl"></div>
    
    <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4 text-center max-w-3xl">
        <h2 class="text-3xl md:text-4xl font-bold mb-3">هل تحتاج إلى هذه الخدمة؟</h2>
        <p class="text-primary-100 text-lg mb-8">تواصل معنا الآن واحصل على استشارة مجانية من فريقنا المتخصص</p>

        <div class="flex flex-wrap justify-center gap-3">
            <a href="tel:+962798874075" class="bg-white text-primary-600 px-6 py-3 rounded-xl font-bold hover:bg-yellow-300 transition shadow-lg hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <span>📞</span> اتصل الآن
            </a>
            <a href="https://wa.me/962798874075?text=أريد الاستفسار عن خدمة {{ urlencode($service->title) }}" 
               target="_blank"
               class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-bold transition shadow-lg hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <span>💬</span> واتساب
            </a>
            <a href="{{ route('contact') }}" class="bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-6 py-3 rounded-xl font-bold hover:bg-white hover:text-primary-600 transition hover:-translate-y-0.5 transform inline-flex items-center gap-2">
                <span>✉️</span> راسلنا
            </a>
        </div>
    </div>
</section>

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
    [x-cloak] { display: none !important; }
</style>

@endsection