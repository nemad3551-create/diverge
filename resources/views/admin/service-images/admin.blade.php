<div class="pt-3 mt-3 border-t border-gray-700">
    <p class="text-xs text-gray-500 px-4 mb-2 font-bold">الخدمات</p>
    
    <a href="{{ route('admin.services.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.services.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
        <span>💼</span> الخدمات
    </a>
    <a href="{{ route('admin.service-images.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.service-images.*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
        <span>📸</span> صور الخدمات
    </a>
</div>