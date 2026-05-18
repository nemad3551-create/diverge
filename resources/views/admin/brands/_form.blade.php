<div class="grid md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">اسم الوكالة *</label>
        <input type="text" name="name" value="{{ old('name', $brand->name ?? '') }}" required class="w-full border rounded-lg px-4 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">الدولة</label>
        <input type="text" name="country" value="{{ old('country', $brand->country ?? '') }}" class="w-full border rounded-lg px-4 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">الموقع الإلكتروني</label>
        <input type="text" name="website" value="{{ old('website', $brand->website ?? '') }}" placeholder="www.example.com" class="w-full border rounded-lg px-4 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">الشعار (Logo)</label>
        <input type="file" name="logo" accept="image/*" class="w-full border rounded-lg px-4 py-2">
        @if(isset($brand) && $brand->logo)
            <img src="{{ $brand->logo_url }}" class="mt-2 w-20 h-20 object-contain">
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">ترتيب العرض</label>
        <input type="number" name="order" value="{{ old('order', $brand->order ?? 0) }}" class="w-full border rounded-lg px-4 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">الوصف</label>
        <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2 flex gap-6 bg-gray-50 p-4 rounded-lg">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active ?? true) ? 'checked' : '' }}>
            <span>نشط</span>
        </label>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $brand->is_featured ?? false) ? 'checked' : '' }}>
            <span>⭐ مميز</span>
        </label>
    </div>
</div>

<div class="flex gap-3 mt-6 pt-6 border-t">
    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">💾 حفظ</button>
    <a href="{{ route('admin.brands.index') }}" class="bg-gray-200 px-6 py-2 rounded-lg">إلغاء</a>
</div>