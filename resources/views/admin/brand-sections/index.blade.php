@extends('layouts.admin')
@section('title', 'أقسام الوكالات')
@section('page-title', '📑 أقسام الوكالات والكتالوجات')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex justify-between">
        <h2 class="text-lg font-bold">جميع الأقسام ({{ $sections->total() }})</h2>
        <a href="{{ route('admin.brand-sections.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">➕ إضافة قسم</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-right text-sm">
                    <th class="px-6 py-3">الوكالة</th>
                    <th class="px-6 py-3">القسم</th>
                    <th class="px-6 py-3">PDF</th>
                    <th class="px-6 py-3">الحالة</th>
                    <th class="px-6 py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($sections as $section)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-bold">{{ $section->brand->name }}</td>
                        <td class="px-6 py-4">{{ $section->icon }} {{ $section->name }}</td>
                        <td class="px-6 py-4">
                            @if($section->pdf_file)
                                <a href="{{ $section->pdf_url }}" target="_blank" class="text-blue-600 hover:underline">📄 عرض</a>
                            @else
                                <span class="text-gray-400">لا يوجد</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($section->is_active)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">نشط</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">معطل</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.brand-sections.edit', $section) }}" class="text-yellow-600 hover:bg-yellow-50 p-2 rounded-lg">✏️</a>
                                <form action="{{ route('admin.brand-sections.destroy', $section) }}" method="POST" class="inline" onsubmit="return confirm('متأكد؟');">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:bg-red-50 p-2 rounded-lg">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-8">لا توجد أقسام</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection