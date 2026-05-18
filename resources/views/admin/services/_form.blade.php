<div x-data="featuresForm()">
    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium mb-2">الاسم البرمجي (slug) *</label>
            <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}" required placeholder="example: calibration" class="w-full border rounded-lg px-4 py-2">
            <p class="text-xs text-gray-500 mt-1">بالإنجليزية فقط، يستخدم بالرابط</p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">الأيقونة (Emoji)</label>
            <input type="text" name="icon" value="{{ old('icon', $service->icon ?? '') }}" placeholder="📊" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">العنوان الرئيسي للصفحة *</label>
            <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" required class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">وصف قصير (يظهر بالصفحة الرئيسية)</label>
            <input type="text" name="short_description" value="{{ old('short_description', $service->short_description ?? '') }}" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium mb-2">الوصف التفصيلي</label>
            <textarea name="full_description" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('full_description', $service->full_description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">ترتيب العرض</label>
            <input type="number" name="order" value="{{ old('order', $service->order ?? 0) }}" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="flex items-center">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                <span>نشط</span>
            </label>
        </div>
    </div>

    <!-- Features -->
    <div class="mt-8 pt-6 border-t">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold">المميزات (Features)</h3>
            <button type="button" @click="addFeature()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">➕ إضافة ميزة</button>
        </div>

        <template x-for="(feature, index) in features" :key="index">
            <div class="bg-gray-50 p-4 rounded-lg mb-3 border">
                <div class="grid md:grid-cols-12 gap-3">
                    <div class="md:col-span-1">
                        <label class="block text-xs mb-1">أيقونة</label>
                        <input type="text" :name="'feature_icon[]'" x-model="feature.icon" placeholder="⭐" class="w-full border rounded px-2 py-1 text-center">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs mb-1">العنوان *</label>
                        <input type="text" :name="'feature_title[]'" x-model="feature.title" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="md:col-span-6">
                        <label class="block text-xs mb-1">الوصف</label>
                        <input type="text" :name="'feature_description[]'" x-model="feature.description" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="md:col-span-1 flex items-end">
                        <button type="button" @click="removeFeature(index)" class="text-red-600 hover:bg-red-50 p-2 rounded">🗑</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="flex gap-3 mt-6 pt-6 border-t">
        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">💾 حفظ</button>
        <a href="{{ route('admin.services.index') }}" class="bg-gray-200 px-6 py-2 rounded-lg">إلغاء</a>
    </div>
</div>

<script>
function featuresForm() {
    return {
        features: {!! json_encode($service->features ?? []) !!},
        addFeature() {
            this.features.push({ icon: '⭐', title: '', description: '' });
        },
        removeFeature(index) {
            this.features.splice(index, 1);
        }
    };
}
</script>