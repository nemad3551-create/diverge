<div class="grid md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium mb-2">الوكالة *</label>
        <select name="brand_id" required class="w-full border rounded-lg px-4 py-2">
            <option value="">-- اختر الوكالة --</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ old('brand_id', $brandSection->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">اسم القسم *</label>
        <input type="text" name="name" value="{{ old('name', $brandSection->name ?? '') }}" required class="w-full border rounded-lg px-4 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">الأيقونة (Emoji)</label>
        <input type="text" name="icon" value="{{ old('icon', $brandSection->icon ?? '') }}" placeholder="🐾" class="w-full border rounded-lg px-4 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">ترتيب العرض</label>
        <input type="number" name="order" value="{{ old('order', $brandSection->order ?? 0) }}" class="w-full border rounded-lg px-4 py-2">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">الوصف</label>
        <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2">{{ old('description', $brandSection->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">صورة القسم</label>
        <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-2">
        @if(isset($brandSection) && $brandSection->image)
            <img src="{{ $brandSection->image_url }}" class="mt-2 w-20 h-20 object-cover rounded-lg">
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">ملف PDF (حد أقصى 20 ميجا)</label>
        <input type="file" name="pdf_file" accept="application/pdf" class="w-full border rounded-lg px-4 py-2">
        @if(isset($brandSection) && $brandSection->pdf_file)
            <a href="{{ $brandSection->pdf_url }}" target="_blank" class="mt-2 inline-block text-blue-600 hover:underline">📄 PDF الحالي</a>
        @endif
    </div>

    <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brandSection->is_active ?? true) ? 'checked' : '' }}>
            <span>نشط</span>
        </label>
    </div>
</div>

<div class="flex gap-3 mt-6 pt-6 border-t">
    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">💾 حفظ</button>
    <a href="{{ route('admin.brand-sections.index') }}" class="bg-gray-200 px-6 py-2 rounded-lg">إلغاء</a>
</div>