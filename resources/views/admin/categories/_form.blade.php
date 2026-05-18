<div class="grid md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">اسم التصنيف <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-500 @enderror">
        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">الأيقونة (Emoji)</label>
        <input type="text" name="icon" value="{{ old('icon', $category->icon ?? '') }}" placeholder="مثال: 🩺"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">الوصف</label>
        <textarea name="description" rows="3"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" 
                {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                class="w-5 h-5 text-primary-600 rounded focus:ring-primary-500">
            <span class="font-medium text-gray-700">تصنيف نشط</span>
        </label>
    </div>
</div>

<div class="flex gap-3 mt-6 pt-6 border-t">
    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition">
        💾 {{ isset($category) ? 'تحديث' : 'حفظ' }}
    </button>
    <a href="{{ route('admin.categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
        إلغاء
    </a>
</div>
