<div class="grid md:grid-cols-2 gap-6">
    <!-- الاسم -->
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">اسم المنتج <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-500 @enderror">
        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- التصنيف -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">التصنيف <span class="text-red-500">*</span></label>
        <select name="category_id" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('category_id') border-red-500 @enderror">
            <option value="">-- اختر التصنيف --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->icon }} {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- العلامة التجارية -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">العلامة التجارية</label>
        <input type="text" name="brand" value="{{ old('brand', $product->brand ?? '') }}"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
    </div>

    <!-- السعر -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">السعر (د.أ) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('price') border-red-500 @enderror">
        @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- سعر الخصم -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">سعر بعد الخصم (اختياري)</label>
        <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}" min="0"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('discount_price') border-red-500 @enderror">
        @error('discount_price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- الكمية -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">الكمية المتوفرة <span class="text-red-500">*</span></label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required min="0"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
    </div>

    <!-- الصورة -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">صورة المنتج</label>
        <input type="file" name="image" accept="image/*"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
        @if(isset($product) && $product->image)
            <div class="mt-2 flex items-center gap-3">
                <img src="{{ $product->image_url }}" class="w-20 h-20 rounded-lg object-cover">
                <span class="text-xs text-gray-500">الصورة الحالية - اختر صورة جديدة لاستبدالها</span>
            </div>
        @endif
    </div>

    <!-- الوصف -->
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">الوصف <span class="text-red-500">*</span></label>
        <textarea name="description" rows="4" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('description') border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- المواصفات -->
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">المواصفات (سطر لكل مواصفة)</label>
        <textarea name="specifications" rows="4" placeholder="مثال:&#10;المادة: ستانلس ستيل&#10;الطول: 15 سم&#10;الضمان: سنتان"
            class="w-full border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">{{ old('specifications', $product->specifications ?? '') }}</textarea>
    </div>

    <!-- خيارات -->
    <div class="md:col-span-2 flex flex-wrap gap-6 bg-gray-50 p-4 rounded-lg">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" 
                {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                class="w-5 h-5 text-primary-600 rounded focus:ring-primary-500">
            <span class="font-medium text-gray-700">منتج نشط</span>
        </label>

        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" 
                {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                class="w-5 h-5 text-primary-600 rounded focus:ring-primary-500">
            <span class="font-medium text-gray-700">⭐ منتج مميز</span>
        </label>
    </div>
</div>

<div class="flex gap-3 mt-6 pt-6 border-t">
    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition">
        💾 {{ isset($product) ? 'تحديث المنتج' : 'حفظ المنتج' }}
    </button>
    <a href="{{ route('admin.products.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
        إلغاء
    </a>
</div>
