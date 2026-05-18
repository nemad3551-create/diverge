@extends('layouts.app')

@section('title', 'اتصل بنا - مؤسسة التباعد التجارية')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-l from-primary-600 to-primary-800 text-white overflow-hidden">
    <!-- Logo Background Fade -->
    <div class="absolute inset-0 flex items-center justify-center opacity-10">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[600px] h-[600px] object-contain">
    </div>

    <div class="relative container mx-auto px-4 py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">تواصل معنا</h1>
        <p class="text-xl text-primary-100">نحن هنا للإجابة على استفساراتك</p>
        <div class="w-24 h-1 bg-yellow-300 mx-auto mt-6 rounded-full"></div>
    </div>
</section>

<!-- Contact Cards -->
<section class="py-16 relative overflow-hidden">
    <div class="absolute top-10 left-10 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            
            <!-- Phone -->
            <a href="tel:+962798874075" class="bg-white rounded-2xl shadow-sm p-8 text-center hover:shadow-xl transition group border-t-4 border-primary-600">
                <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                    <span class="text-4xl">📞</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">اتصل بنا</h3>
                <p class="text-gray-600 mb-3">متواجدون لخدمتك</p>
                <p class="text-primary-600 font-bold text-lg" dir="ltr">+962 79 887 4075</p>
                <p class="text-primary-600 font-bold text-lg" dir="ltr">+962 78 081 8919</p>
                <p class="text-gray-500 text-sm mt-2" dir="ltr">Tel/Fax: +962 6 412 7475</p>
            </a>

            <!-- Email -->
            <a href="mailto:Emad_biomed@yahoo.com" class="bg-white rounded-2xl shadow-sm p-8 text-center hover:shadow-xl transition group border-t-4 border-primary-600">
                <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                    <span class="text-4xl">✉️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">راسلنا</h3>
                <p class="text-gray-600 mb-3">رد سريع خلال 24 ساعة</p>
                <p class="text-primary-600 font-bold text-base break-all">Emad_biomed@yahoo.com</p>
            </a>

            <!-- Location -->
            <div class="bg-white rounded-2xl shadow-sm p-8 text-center hover:shadow-xl transition group border-t-4 border-primary-600">
                <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                    <span class="text-4xl">📍</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">موقعنا</h3>
                <p class="text-gray-600 mb-3">زرنا في مكتبنا</p>
                <p class="text-primary-600 font-bold">عمان - الأردن</p>
                <p class="text-gray-600 text-sm mt-1">شارع سلامة البلوش</p>
            </div>

        </div>
    </div>
</section>

<!-- Working Hours Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-6">
            
            <!-- Working Hours -->
            <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white rounded-2xl shadow-sm p-8">
                <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span>🕐</span> ساعات العمل
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center border-b border-white/20 pb-2">
                        <span>الأحد - الخميس</span>
                        <span class="font-bold">9:00 ص - 5:00 م</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/20 pb-2">
                        <span>السبت</span>
                        <span class="font-bold">10:00 ص - 2:00 م</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>الجمعة</span>
                        <span class="font-bold text-yellow-300">مغلق</span>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div class="bg-white rounded-2xl shadow-sm p-8 border-t-4 border-primary-600">
                <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span>💡</span> لماذا تختارنا؟
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex gap-3">
                        <span class="text-primary-600 text-xl">✓</span>
                        <span>وكالات حصرية من شركات عالمية</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-primary-600 text-xl">✓</span>
                        <span>فريق مهندسين متخصصين</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-primary-600 text-xl">✓</span>
                        <span>دعم فني على مدار الساعة</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">موقعنا على الخريطة</h2>
            <p class="text-gray-600">عمان - شارع سلامة البلوش</p>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="max-w-5xl mx-auto">
            <!-- الخريطة -->
            <div class="rounded-2xl overflow-hidden shadow-lg relative">
                <iframe 
                    src="https://maps.google.com/maps?q=31.8761597,35.9307251&hl=ar&z=17&output=embed"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- زر فتح بخرائط Google -->
            <div class="mt-4 text-center">
                <a href="https://www.google.com/maps/place/31%C2%B052'34.2%22N+35%C2%B055'50.6%22E/@31.8761597,35.9281502,17z/data=!3m1!4b1!4m4!3m3!8m2!3d31.8761597!4d35.9307251" 
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-bold transition shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    افتح الموقع في خرائط Google
                </a>
            </div>
        </div>
    </div>
</section>



<!-- CTA -->
<section class="py-16 bg-gradient-to-l from-primary-700 to-primary-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[500px] h-[500px] object-contain">
    </div>

    <div class="relative container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">جاهزون لخدمتك</h2>
        <p class="text-primary-100 text-lg mb-8 max-w-2xl mx-auto">
            تواصل معنا الآن واحصل على استشارة مجانية من فريقنا المتخصص
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="tel:+962798874075" class="bg-white text-primary-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition flex items-center gap-2">
                <span>📞</span> اتصل الآن
            </a>
            <a href="mailto:Emad_biomed@yahoo.com" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-primary-600 transition flex items-center gap-2">
                <span>✉️</span> راسلنا
            </a>
        </div>
    </div>
</section>

@endsection