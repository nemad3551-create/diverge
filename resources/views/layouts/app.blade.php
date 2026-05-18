<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مؤسسة التباعد التجارية - Diverge Trading EST')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Cairo', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#0d9488',
                            600: '#0f766e',
                            700: '#115e59',
                            800: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
    <img src="{{ asset('images/logo.jpeg') }}" alt="مؤسسة التباعد التجارية" class="h-14 w-14 object-contain">
    <div class="hidden sm:block">
        <h1 class="text-xl font-bold text-primary-600">Diverge Trading EST</h1>
        <p class="text-xs text-gray-500">مؤسسة التباعد التجارية</p>
    </div>
</a>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">الرئيسية</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">المنتجات</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">من نحن</a>                
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">اتصل بنا</a>              
               </nav>

                <!-- Search & Account -->
                <div class="flex items-center gap-3">
                    <form action="{{ route('products.index') }}" method="GET" class="hidden md:block">
                        <div class="relative">
                            <input type="text" name="search" placeholder="ابحث عن منتج..." 
                                value="{{ request('search') }}"
                                class="bg-gray-100 border-0 rounded-full px-4 py-2 pr-10 w-64 focus:ring-2 focus:ring-primary-500 focus:bg-white transition">
                            <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </div>
                    </form>

                   @auth
                   <a href="{{ route('admin.dashboard') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                       لوحة التحكم
                     </a>
                   @endauth

                    <!-- Mobile Menu Button -->
                    <button x-data x-on:click="$dispatch('toggle-mobile-menu')" class="md:hidden text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-data="{ open: false }" x-on:toggle-mobile-menu.window="open = !open" x-show="open" x-cloak 
             class="md:hidden bg-white border-t" x-transition>
            <div class="container mx-auto px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-primary-600">الرئيسية</a>
                <a href="{{ route('products.index') }}" class="block py-2 text-gray-700 hover:text-primary-600">المنتجات</a>
                <form action="{{ route('products.index') }}" method="GET" class="pt-2">
                    <input type="text" name="search" placeholder="ابحث..." 
                        class="w-full bg-gray-100 border-0 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500">
                </form>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>
<!-- Footer -->
<footer class="bg-gradient-to-br from-gray-900 to-gray-800 text-gray-300 mt-12">
    <div class="container mx-auto px-4 py-12">
        
        <!-- Grid 3 Columns -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Column 1: About -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/logo.jpeg') }}" 
                         alt="مؤسسة التباعد التجارية" 
                         class="w-14 h-14 rounded-full object-cover border-2 border-primary-500/30 shadow-lg">
                    <div>
                        <h3 class="text-white text-lg font-bold">Diverge Trading EST</h3>
                        <p class="text-xs text-primary-400">مؤسسة التباعد التجارية</p>
                    </div>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary-500 rounded-full"></span>
                    روابط سريعة
                </h4>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="flex items-center gap-2 hover:text-primary-400 transition group">
                            <span class="text-primary-500 group-hover:translate-x-1 transition">←</span>
                            الرئيسية
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="flex items-center gap-2 hover:text-primary-400 transition group">
                            <span class="text-primary-500 group-hover:translate-x-1 transition">←</span>
                            المنتجات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="flex items-center gap-2 hover:text-primary-400 transition group">
                            <span class="text-primary-500 group-hover:translate-x-1 transition">←</span>
                            من نحن
                        </a>
                    </li>
                    <li>
                        <a href="#" @click.prevent="$dispatch('open-contact')" class="flex items-center gap-2 hover:text-primary-400 transition cursor-pointer group">
                            <span class="text-primary-500 group-hover:translate-x-1 transition">←</span>
                            اتصل بنا
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Contact Info -->
            <div>
                <h4 class="text-white font-bold mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-primary-500 rounded-full"></span>
                    تواصل معنا
                </h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="text-primary-500 mt-0.5">📞</span>
                        <div>
                            <p dir="ltr" class="hover:text-white transition">+962 79 887 4075</p>
                            <p dir="ltr" class="hover:text-white transition">+962 78 081 8919</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary-500 mt-0.5">✉️</span>
                        <a href="mailto:Emad_biomed@yahoo.com" class="hover:text-white transition break-all" dir="ltr">
                            Emad_biomed@yahoo.com
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary-500 mt-0.5">📍</span>
                        <p class="leading-relaxed">
                            عمان - الطيبة<br>
                            <span class="text-gray-400 text-xs">مثلث الجمعية - عمارة عماد عمرو - الطابق الأول</span>
                        </p>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Copyright Bar -->
        <div class="border-t border-gray-700 mt-10 pt-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3 text-sm text-gray-400">
                <p>
                    &copy; {{ date('Y') }} 
                    <a href="{{ route('admin.portal') }}" class="font-bold hover:text-primary-400 transition">Diverge Trading EST</a> 
                    - مؤسسة التباعد التجارية. جميع الحقوق محفوظة.
                </p>
                <p class="text-xs text-gray-500">
                    صُمم بـ ❤️ في الأردن
                </p>
            </div>
        </div>
        
    </div>
</footer>