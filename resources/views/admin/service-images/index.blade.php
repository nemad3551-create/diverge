@extends('layouts.admin')
@section('title', 'صور الخدمات')
@section('page-title', '📸 صور الخدمات')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex justify-between">
        <h2 class="text-lg font-bold">جميع الصور ({{ $images->total() }})</h2>
        <a href="{{ route('admin.service-images.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">➕ رفع صور</a>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($images as $image)
                <div class="bg-gray-50 rounded-xl overflow-hidden group">
                    <div class="aspect-square overflow-hidden">
                        <img src="{{ $image->image_url }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-3">
                        <p class="text-xs font-bold text-gray-700">{{ $image->service->title }}</p>
                        @if($image->caption)
                            <p class="text-xs text-gray-500 mt-1">{{ $image->caption }}</p>
                        @endif
                        <form action="{{ route('admin.service-images.destroy', $image) }}" method="POST" class="mt-2" onsubmit="return confirm('متأكد؟');">
                            @csrf @method('DELETE')
                            <button class="w-full text-red-600 hover:bg-red-50 text-xs py-1 rounded">🗑 حذف</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-8 text-gray-500">لا توجد صور</div>
            @endforelse
        </div>
        @if($images->hasPages())
            <div class="mt-6">{{ $images->links() }}</div>
        @endif
    </div>
</div>
@endsection