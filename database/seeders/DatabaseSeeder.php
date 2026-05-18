<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\BrandSection;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدم Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@medical.com',
            'password' => Hash::make('password'),
        ]);

        // إنشاء التصنيفات
        $categories = [
            ['name' => 'أدوات جراحية', 'icon' => '🔬', 'description' => 'أدوات الجراحة والعمليات الطبية'],
            ['name' => 'أجهزة تشخيصية', 'icon' => '🩺', 'description' => 'أجهزة التشخيص والفحص الطبي'],
            ['name' => 'أدوات مختبرية', 'icon' => '🧪', 'description' => 'أدوات وأجهزة المختبرات الطبية'],
            ['name' => 'مستلزمات الأسنان', 'icon' => '🦷', 'description' => 'أدوات ومستلزمات طب الأسنان'],
            ['name' => 'أجهزة قياس', 'icon' => '📊', 'description' => 'أجهزة قياس الضغط والسكر والحرارة'],
            ['name' => 'مستلزمات إسعاف', 'icon' => '🚑', 'description' => 'أدوات الإسعاف والطوارئ'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // منتجات تجريبية
        $products = [
            [
                'category_id' => 1,
                'name' => 'مشرط جراحي ستانلس ستيل',
                'description' => 'مشرط جراحي عالي الجودة من الستانلس ستيل، مقاوم للصدأ ومعقم. يستخدم في العمليات الجراحية الدقيقة.',
                'specifications' => "المادة: ستانلس ستيل 316L\nالطول: 15 سم\nمعقم: نعم\nبلد المنشأ: ألمانيا",
                'price' => 45.00,
                'discount_price' => 39.99,
                'brand' => 'MediGerman',
                'stock' => 50,
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'سماعة طبية احترافية',
                'description' => 'سماعة طبية احترافية للفحص السريري، تعطي صوتاً واضحاً ودقيقاً للقلب والرئتين.',
                'specifications' => "النوع: مزدوج الرأس\nالطول: 70 سم\nالضمان: سنتان",
                'price' => 85.00,
                'brand' => 'Littmann',
                'stock' => 30,
                'is_featured' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'جهاز قياس ضغط رقمي',
                'description' => 'جهاز قياس ضغط الدم الرقمي، سهل الاستخدام ودقيق. مناسب للاستخدام المنزلي والطبي.',
                'specifications' => "النوع: رقمي\nالذاكرة: 90 قراءة\nشاشة: LCD كبيرة\nالبطارية: 4xAA",
                'price' => 65.00,
                'discount_price' => 55.00,
                'brand' => 'Omron',
                'stock' => 100,
                'is_featured' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'جهاز قياس السكر',
                'description' => 'جهاز قياس مستوى السكر في الدم بدقة عالية، نتائج فورية خلال 5 ثواني.',
                'specifications' => "وقت القراءة: 5 ثواني\nالذاكرة: 500 قراءة\nيشمل: 50 شريط فحص",
                'price' => 40.00,
                'brand' => 'Accu-Chek',
                'stock' => 75,
            ],
            [
                'category_id' => 3,
                'name' => 'مجهر مختبري احترافي',
                'description' => 'مجهر مختبري بتكبير عالي للاستخدام في المختبرات الطبية والبحثية.',
                'specifications' => "التكبير: 40x-1000x\nالإضاءة: LED\nعدد العدسات: 4",
                'price' => 450.00,
                'brand' => 'Olympus',
                'stock' => 10,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'طقم أدوات أسنان',
                'description' => 'طقم متكامل من أدوات طب الأسنان للفحص والمعالجة، مصنوع من الستانلس ستيل.',
                'specifications' => "عدد القطع: 12\nالمادة: ستانلس ستيل\nيشمل علبة تعقيم",
                'price' => 120.00,
                'brand' => 'DentalPro',
                'stock' => 25,
            ],
            [
                'category_id' => 6,
                'name' => 'حقيبة إسعافات أولية كاملة',
                'description' => 'حقيبة إسعافات أولية متكاملة تحتوي على جميع الأدوات الأساسية للطوارئ.',
                'specifications' => "عدد القطع: 50\nمقاومة للماء: نعم\nمناسبة: المنزل/المكتب/السيارة",
                'price' => 75.00,
                'discount_price' => 65.00,
                'brand' => 'SafeGuard',
                'stock' => 60,
            ],
            [
                'category_id' => 2,
                'name' => 'جهاز قياس الأكسجين',
                'description' => 'جهاز قياس نسبة الأكسجين في الدم ومعدل النبض، صغير الحجم وسهل الحمل.',
                'specifications' => "الدقة: ±2%\nشاشة: OLED\nالبطارية: 30 ساعة",
                'price' => 35.00,
                'brand' => 'PulseOx',
                'stock' => 150,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'ملقط جراحي تشريحي',
                'description' => 'ملقط جراحي للاستخدام في العمليات التشريحية الدقيقة.',
                'specifications' => "الطول: 14 سم\nالمادة: ستانلس ستيل\nمعقم: نعم",
                'price' => 28.00,
                'brand' => 'MediGerman',
                'stock' => 80,
            ],
            [
                'category_id' => 3,
                'name' => 'أنابيب اختبار زجاجية',
                'description' => 'مجموعة من أنابيب الاختبار الزجاجية المعقمة للاستخدام المختبري.',
                'specifications' => "العدد: 100 أنبوب\nالحجم: 15 مل\nالمادة: زجاج بوروسيليكات",
                'price' => 25.00,
                'brand' => 'LabGlass',
                'stock' => 200,
            ],
            [
                'category_id' => 5,
                'name' => 'ميزان حرارة رقمي',
                'description' => 'ميزان حرارة رقمي سريع ودقيق، مناسب لجميع أفراد العائلة.',
                'specifications' => "الدقة: ±0.1°C\nوقت القياس: 10 ثواني\nمقاوم للماء: نعم",
                'price' => 15.00,
                'brand' => 'ThermoMed',
                'stock' => 250,
            ],
            [
                'category_id' => 6,
                'name' => 'جهاز إنعاش يدوي (Ambu Bag)',
                'description' => 'جهاز إنعاش رئوي يدوي للحالات الطارئة، يستخدم في المستشفيات وسيارات الإسعاف.',
                'specifications' => "السعة: 1500 مل\nيشمل قناع للكبار والأطفال\nقابل للتعقيم",
                'price' => 95.00,
                'brand' => 'EmergencyPlus',
                'stock' => 40,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // ============================================
        // 🆕 إنشاء الوكالات (Brands) وأقسامها
        // ============================================
        $brands = [
            [
                'name' => 'Allengers',
                'description' => 'شركة هندية متعددة الجنسيات تأسست عام 1987، متخصصة في الأجهزة الطبية والأشعة. ملتزمة بالجودة والأمان منذ التأسيس.',
                'country' => 'الهند',
                'website' => 'www.allengers.com',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'name' => 'Kiran',
                'description' => 'شركة عالمية رائدة في تصنيع أجهزة الأشعة والمعدات الطبية.',
                'country' => 'الهند',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'name' => 'Ysenmed',
                'description' => 'شركة متخصصة في توفير حلول طبية متكاملة.',
                'country' => 'الصين',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'name' => 'Crestal',
                'description' => 'شركة عالمية في مجال أفلام تصوير الأشعة والأجهزة الطبية.',
                'country' => 'دولي',
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'name' => 'Carestream',
                'description' => 'شركة رائدة في حلول التصوير الطبي والأفلام.',
                'country' => 'أمريكا',
                'order' => 5,
            ],
            [
                'name' => 'Agfa',
                'description' => 'شركة بلجيكية متخصصة في أفلام تصوير الأشعة.',
                'country' => 'بلجيكا',
                'order' => 6,
            ],
            [
                'name' => 'Fuji',
                'description' => 'شركة يابانية رائدة في أفلام تصوير الأشعة الطبية.',
                'country' => 'اليابان',
                'order' => 7,
            ],
        ];

        foreach ($brands as $brand) {
            $createdBrand = Brand::create($brand);

            // إضافة أقسام لوكالة Allengers
            if ($createdBrand->name === 'Allengers') {
                $sections = [
                    ['name' => 'الطب البيطري', 'icon' => '🐾', 'description' => 'أجهزة الأشعة المتخصصة للطب البيطري - Vet X Series'],
                    ['name' => 'الأشعة العامة', 'icon' => '🩻', 'description' => 'أجهزة الأشعة التشخيصية الثابتة والمتنقلة'],
                    ['name' => 'أشعة الأسنان', 'icon' => '🦷', 'description' => 'أجهزة تصوير الأسنان بالأشعة'],
                    ['name' => 'الموجات فوق الصوتية', 'icon' => '📡', 'description' => 'أجهزة السونار والموجات فوق الصوتية'],
                    ['name' => 'C-Arm', 'icon' => '⚕️', 'description' => 'أجهزة C-Arm للجراحة'],
                ];

                foreach ($sections as $index => $section) {
                    $section['brand_id'] = $createdBrand->id;
                    $section['order'] = $index + 1;
                    BrandSection::create($section);
                }
          
            }
        }
        

    }
}