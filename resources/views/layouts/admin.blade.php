<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') - Diverge Trading Admin</title>
    
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Cairo', sans-serif; 
        }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1f2937;
        }
        ::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
        
        /* Sidebar Scrollbar */
        aside nav::-webkit-scrollbar {
            width: 4px;
        }
        
        /* Smooth transitions */
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            transform: translateX(-4px);
        }
    </style>

    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    colors: {
                        primary: { 
                            50: '#f0fdfa', 
                            100: '#ccfbf1',
                            500: '#0d9488', 
                            600: '#0f766e', 
                            700: '#115e59', 
                            800: '#134e4a' 
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">

<div class="flex min-h-screen">

    <!-- ============================================ -->
    <!-- 📱 Mobile Overlay                              -->
    <!-- ============================================ -->
    <div x-show="sidebarOpen" 
         x-transition.opacity
         @click="sidebarOpen = false"
         x-cloak
         class="fixed inset-0 bg-black/50 backdrop-blur-sm z-20 lg:hidden"></div>

    <!-- ============================================ -->
    <!-- 🎯 Sidebar                                     -->
    <!-- ============================================ -->
    <aside class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-white w-72 fixed inset-y-0 right-0 transform transition-transform duration-300 z-30 shadow-2xl flex flex-col"
           :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'">
        
        <!-- Logo Header (Fixed Top) -->
        <div class="p-6 border-b border-gray-700/50 bg-gradient-to-l from-primary-700/20 to-transparent flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="relative">
                    <div class="absolute inset-0 bg-primary-500 rounded-full blur-md opacity-50 group-hover:opacity-75 transition"></div>
                    <img src="{{ asset('images/logo.jpeg') }}" 
                         alt="Logo" 
                         class="relative h-12 w-12 object-cover rounded-full border-2 border-primary-500/30 group-hover:scale-110 transition-transform">
                </div>
                <div>
                    <h1 class="font-bold text-lg bg-gradient-to-l from-white to-primary-100 bg-clip-text text-transparent">Diverge Trading</h1>
                    <p class="text-xs text-gray-400">لوحة التحكم</p>
                </div>
            </a>
        </div>

        <!-- Navigation Links (Scrollable Middle) -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-1">
            
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               @click="sidebarOpen = false"
               class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-l from-primary-600 to-primary-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                <span class="text-xl">📊</span> 
                <span class="font-medium">الرئيسية</span>
                @if(request()->routeIs('admin.dashboard'))
                    <span class="mr-auto w-2 h-2 bg-white rounded-full"></span>
                @endif
            </a>

            <!-- 📦 Products Section -->
            <div class="pt-4 mt-3 border-t border-gray-700/50">
                <div class="flex items-center gap-2 px-4 mb-3">
                    <span class="text-xs text-gray-500 font-bold tracking-wider uppercase">المنتجات</span>
                    <div class="flex-1 h-px bg-gradient-to-l from-gray-700 to-transparent"></div>
                </div>
                
                <a href="{{ route('admin.products.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.products.*') ? 'bg-gradient-to-l from-blue-600 to-blue-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">📦</span> 
                    <span class="font-medium">المنتجات</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl mt-1 {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-l from-purple-600 to-purple-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">📂</span> 
                    <span class="font-medium">التصنيفات</span>
                </a>
            </div>

            <!-- 🏭 Brands Section -->
            <div class="pt-4 mt-3 border-t border-gray-700/50">
                <div class="flex items-center gap-2 px-4 mb-3">
                    <span class="text-xs text-gray-500 font-bold tracking-wider uppercase">الوكالات</span>
                    <div class="flex-1 h-px bg-gradient-to-l from-gray-700 to-transparent"></div>
                </div>
                
                <a href="{{ route('admin.brands.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.brands.*') ? 'bg-gradient-to-l from-indigo-600 to-indigo-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">🏭</span> 
                    <span class="font-medium">الوكالات</span>
                </a>
                <a href="{{ route('admin.brand-sections.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl mt-1 {{ request()->routeIs('admin.brand-sections.*') ? 'bg-gradient-to-l from-orange-600 to-orange-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">📑</span> 
                    <span class="font-medium">أقسام الوكالات</span>
                </a>
            </div>

            <!-- 💼 Services Section -->
            <div class="pt-4 mt-3 border-t border-gray-700/50">
                <div class="flex items-center gap-2 px-4 mb-3">
                    <span class="text-xs text-gray-500 font-bold tracking-wider uppercase">الخدمات</span>
                    <div class="flex-1 h-px bg-gradient-to-l from-gray-700 to-transparent"></div>
                </div>
                
                <a href="{{ route('admin.services.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('admin.services.*') ? 'bg-gradient-to-l from-cyan-600 to-cyan-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">💼</span> 
                    <span class="font-medium">الخدمات</span>
                </a>
                <a href="{{ route('admin.service-images.index') }}" 
                   @click="sidebarOpen = false"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl mt-1 {{ request()->routeIs('admin.service-images.*') ? 'bg-gradient-to-l from-pink-600 to-pink-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700/50' }}">
                    <span class="text-xl">📸</span> 
                    <span class="font-medium">صور الخدمات</span>
                </a>
            </div>

            <!-- 🌐 Website -->
            <div class="pt-4 mt-3 border-t border-gray-700/50">
                <a href="{{ route('home') }}" 
                   target="_blank"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-green-600/20 hover:text-green-400 group">
                    <span class="text-xl">🌐</span> 
                    <span class="font-medium">عرض الموقع</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-auto opacity-0 group-hover:opacity-100 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>

        </nav>

        <!-- Logout Button (Fixed Bottom) -->
        <div class="p-4 border-t border-gray-700/50 bg-gray-900/95 backdrop-blur-md flex-shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl bg-red-600/10 hover:bg-red-600 text-red-400 hover:text-white transition-all duration-300 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-12 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="font-bold">تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ============================================ -->
    <!-- 🎯 Main Content                                -->
    <!-- ============================================ -->
    <div class="flex-1 lg:mr-72 min-h-screen flex flex-col">
        
        <!-- Topbar -->
        <header class="bg-white shadow-sm sticky top-0 z-20 border-b border-gray-100">
            <div class="flex items-center justify-between px-4 md:px-6 py-4">
                
                <!-- Mobile Menu Button -->
                <button @click="sidebarOpen = !sidebarOpen" 
                        class="lg:hidden text-gray-600 hover:text-primary-600 hover:bg-gray-100 p-2 rounded-lg transition">
                    <svg x-show="!sidebarOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="sidebarOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <!-- Page Title -->
                <h2 class="text-base md:text-lg font-bold text-gray-800 truncate">@yield('page-title', 'لوحة التحكم')</h2>

                <!-- User Info -->
                <div class="flex items-center gap-2 md:gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs text-gray-500">مرحباً</p>
                        <p class="text-sm font-bold text-gray-800">{{ auth()->user()->name ?? 'Admin' }}</p>
                    </div>
                    <div class="relative" x-data="{ userMenu: false }">
                        <button @click="userMenu = !userMenu" 
                                @click.outside="userMenu = false"
                                class="w-10 h-10 bg-gradient-to-bl from-primary-500 to-primary-700 rounded-full flex items-center justify-center text-white font-bold shadow-md hover:shadow-lg transition cursor-pointer">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </button>

                        <!-- User Dropdown -->
                        <div x-show="userMenu" 
                             x-cloak
                             x-transition
                             class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden z-50">
                            <div class="p-4 bg-gradient-to-l from-primary-50 to-white border-b">
                                <p class="text-xs text-gray-500">مسجل دخول كـ</p>
                                <p class="font-bold text-gray-800">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-700 text-sm">
                                    <span>🌐</span> عرض الموقع
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-red-50 text-red-600 text-sm">
                                        <span>🚪</span> تسجيل الخروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 4000)"
                 x-transition
                 class="mx-4 md:mx-6 mt-4 bg-gradient-to-l from-green-50 to-green-100 border-r-4 border-green-500 text-green-700 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">✅</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-green-600 hover:text-green-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 4000)"
                 x-transition
                 class="mx-4 md:mx-6 mt-4 bg-gradient-to-l from-red-50 to-red-100 border-r-4 border-red-500 text-red-700 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">❌</span>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-red-600 hover:text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Content -->
        <main class="p-4 md:p-6 flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 px-4 md:px-6 py-4 mt-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-2 text-sm text-gray-600">
                <p>
                    &copy; {{ date('Y') }} 
                    <span class="font-bold text-primary-600">Diverge Trading EST</span> 
                    - مؤسسة التباعد التجارية
                </p>
                <p class="text-xs text-gray-500">
                    لوحة التحكم - الإصدار 1.0
                </p>
            </div>
        </footer>
    </div>
</div>

</body>
</html>