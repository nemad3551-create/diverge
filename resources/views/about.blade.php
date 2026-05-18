@extends('layouts.app')

@section('title', 'من نحن - مؤسسة التباعد التجارية')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-l from-primary-600 to-primary-800 text-white overflow-hidden">
    <!-- Logo Background Fade -->
    <div class="absolute inset-0 flex items-center justify-center opacity-10">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[600px] h-[600px] object-contain">
    </div>

    <div class="relative container mx-auto px-4 py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">من نحن</h1>
        <p class="text-xl text-primary-100">مؤسسة التباعد التجارية - Diverge Trading EST</p>
        <div class="w-24 h-1 bg-yellow-300 mx-auto mt-6 rounded-full"></div>
    </div>
</section>

<!-- المقدمة الملهمة -->
<section class="relative py-16 overflow-hidden">
    <!-- Logo Fade Effect -->
    <div class="absolute top-10 left-10 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 border-r-4 border-primary-600">
            <h2 class="text-3xl font-bold text-primary-600 mb-6 flex items-center gap-3">
                <span class="text-4xl">✨</span> المقدمة الملهمة
            </h2>
            <div class="space-y-4 text-gray-700 leading-loose text-lg">
                <p>"في عالم يتسارع فيه التطور الطبي ويزداد فيه الطلب على الجودة والابتكار، تأتي <strong class="text-primary-600">مؤسسة التباعد</strong> كشعلة تضيء طريق التميز في القطاع الطبي. نحن لا نقدم فقط خدمات ومنتجات، بل نخلق قيمة مضافة لكل شريك نعمل معه، ولكل مجتمع نخدمه.</p>
                <p>قصتنا ليست مجرد رحلة في عالم التجارة والصيانة الطبية؛ إنها التزام عميق بتحقيق الأفضل، ورؤية مستقبلية تهدف إلى تحويل التحديات إلى فرص، والأفكار إلى إنجازات.</p>
                <p>إن شراكتك معنا ليست خطوة نحو النجاح فحسب، بل هي شراكة مع <strong class="text-primary-600">مؤسسة تتنفس التميز</strong> وتسعى دائماً إلى القمة، انضم إلينا في هذه الرحلة نحو المستقبل الطبي المتجدد، حيث الجودة ليست مجرد هدف، بل هي وعد نعيشه كل يوم".</p>
            </div>
        </div>
    </div>
</section>

<!-- نبذة تعريفية -->
<section class="relative py-16 bg-gray-50 overflow-hidden">
    <div class="absolute bottom-0 right-0 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[500px] h-[500px] object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">نبذة تعريفية عن المؤسسة</h2>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition border-t-4 border-primary-600">
                <div class="text-5xl mb-4">📅</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">التأسيس</h3>
                <p class="text-gray-600">تأسست عام 2017 لتقديم حلول طبية مبتكرة ومتنوعة.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition border-t-4 border-primary-600">
                <div class="text-5xl mb-4">⚙️</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">التخصص</h3>
                <p class="text-gray-600">متخصصون في التجارة، الصيانة، والخدمات الطبية.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition border-t-4 border-primary-600">
                <div class="text-5xl mb-4">🎯</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">هدفنا</h3>
                <p class="text-gray-600">نسعى لأن نكون الخيار الأول للمؤسسات الصحية من خلال الجودة والاحترافية.</p>
            </div>
        </div>
    </div>
</section>

<!-- الرؤية والرسالة والقيم -->
<section class="relative py-16 overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[700px] h-[700px] object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">رؤيتنا ورسالتنا وقيمنا</h2>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto mb-8">
            <div class="bg-gradient-to-br from-primary-600 to-primary-800 text-white rounded-2xl p-8 shadow-lg">
                <div class="text-5xl mb-4">👁️</div>
                <h3 class="text-2xl font-bold mb-3">الرؤية</h3>
                <p class="text-primary-50 leading-relaxed">الريادة في تقديم خدمات طبية شاملة ومتميزة محلياً وإقليمياً.</p>
            </div>
            <div class="bg-white border-2 border-primary-600 rounded-2xl p-8 shadow-lg">
                <div class="text-5xl mb-4">🚀</div>
                <h3 class="text-2xl font-bold text-primary-600 mb-3">الرسالة</h3>
                <p class="text-gray-700 leading-relaxed">تقديم حلول مبتكرة تلبي احتياجات السوق الطبي، مع الالتزام بالجودة وخدمة العملاء.</p>
            </div>
        </div>

        <!-- القيم -->
        <div class="max-w-5xl mx-auto">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">القيم 💎</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex gap-3">
                    <div class="text-3xl">⭐</div>
                    <div>
                        <h4 class="font-bold text-primary-600 mb-1">الجودة والابتكار</h4>
                        <p class="text-sm text-gray-600">تقديم منتجات وخدمات طبية بمعايير عالمية.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex gap-3">
                    <div class="text-3xl">🤝</div>
                    <div>
                        <h4 class="font-bold text-primary-600 mb-1">الالتزام والشفافية</h4>
                        <p class="text-sm text-gray-600">التعامل بوضوح ومصداقية مع العملاء والشركاء.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex gap-3">
                    <div class="text-3xl">🎓</div>
                    <div>
                        <h4 class="font-bold text-primary-600 mb-1">الاحترافية</h4>
                        <p class="text-sm text-gray-600">فريق عمل مؤهل لتقديم أفضل الحلول التقنية والطبية.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex gap-3">
                    <div class="text-3xl">🌱</div>
                    <div>
                        <h4 class="font-bold text-primary-600 mb-1">الاستدامة</h4>
                        <p class="text-sm text-gray-600">التركيز على تقديم حلول تدعم الكفاءة البيئية والاقتصادية.</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition flex gap-3">
                    <div class="text-3xl">❤️</div>
                    <div>
                        <h4 class="font-bold text-primary-600 mb-1">رضا العملاء</h4>
                        <p class="text-sm text-gray-600">العمل على بناء علاقات طويلة الأمد مبنية على الثقة والرضا.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- الخدمات المقدمة -->
<section class="relative py-16 bg-gray-50 overflow-hidden">
    <div class="absolute top-10 right-10 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">الخدمات المقدمة</h2>
            <p class="text-gray-600">حلول متكاملة لكل احتياجاتك الطبية</p>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">🏥</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">تجارة الأجهزة الطبية</h3>
                <p class="text-gray-600 text-sm">وكالات حصرية من أفضل الشركات العالمية.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">🔧</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">صيانة الأجهزة الطبية</h3>
                <p class="text-gray-600 text-sm">فريق مهندسين متخصص وقطع غيار أصلية.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">📷</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">تجارة أفلام تصوير الأشعة</h3>
                <p class="text-gray-600 text-sm">شراكات مع أفضل الشركات الصانعة عالمياً.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">📊</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">خدمات معايرة الأجهزة الطبية</h3>
                <p class="text-gray-600 text-sm">خبراء متخصصون وأحدث أدوات القياس.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">💼</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">الاستثمار في عيادات تصوير الأشعة</h3>
                <p class="text-gray-600 text-sm">مراكز متميزة في مواقع استراتيجية.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">🔄</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">تأجير الأجهزة الطبية</h3>
                <p class="text-gray-600 text-sm">حلول مرنة لاحتياجاتك الطبية.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-xl transition group md:col-span-2 lg:col-span-3 md:max-w-md md:mx-auto">
                <div class="text-5xl mb-4 group-hover:scale-110 transition">♻️</div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">تجديد وصيانة الأجهزة المستعملة</h3>
                <p class="text-gray-600 text-sm">شراء، بيع، وتجديد الأجهزة بقيمة مضافة.</p>
            </div>
        </div>
    </div>
</section>

<!-- الشركاء العالميون -->
<section class="relative py-16 overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">شركاؤنا العالميون</h2>
            <p class="text-gray-600">وكالات حصرية من أفضل الشركات العالمية</p>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🌟</div>
                <h3 class="font-bold text-primary-600 text-lg">Allengers</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🌟</div>
                <h3 class="font-bold text-primary-600 text-lg">Kiran</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🌟</div>
                <h3 class="font-bold text-primary-600 text-lg">Ysenmed</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🌟</div>
                <h3 class="font-bold text-primary-600 text-lg">Crestal</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🎞️</div>
                <h3 class="font-bold text-primary-600 text-lg">Carestream</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🎞️</div>
                <h3 class="font-bold text-primary-600 text-lg">Agfa</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🎞️</div>
                <h3 class="font-bold text-primary-600 text-lg">Fuji</h3>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-lg transition border-2 border-transparent hover:border-primary-500">
                <div class="text-3xl mb-2">🎞️</div>
                <h3 class="font-bold text-primary-600 text-lg">Crestal</h3>
            </div>
        </div>
    </div>
</section>

<!-- مراكز الاستثمار -->
<section class="relative py-16 bg-gray-50 overflow-hidden">
    <div class="absolute bottom-10 left-10 opacity-5 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-96 h-96 object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">مراكزنا الاستثمارية</h2>
            <p class="text-gray-600">10 مراكز متميزة في مواقع استراتيجية</p>
            <div class="w-24 h-1 bg-primary-600 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">1</div>
                <div>
                    <h4 class="font-bold text-gray-800">مركز ضياء السماء للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 مأدبا</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">2</div>
                <div>
                    <h4 class="font-bold text-gray-800">مركز مأدبا الحديث للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 مأدبا</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">3</div>
                <div>
                    <h4 class="font-bold text-gray-800">عيادة البقعة للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 البقعة</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">4</div>
                <div>
                    <h4 class="font-bold text-gray-800">عيادة أبو علندا لتصوير الأسنان</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">5</div>
                <div>
                    <h4 class="font-bold text-gray-800">عيادة سحاب للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">6</div>
                <div>
                    <h4 class="font-bold text-gray-800">مركز (RAY) للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 الكرك</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">7</div>
                <div>
                    <h4 class="font-bold text-gray-800">مركز البراء الطبي للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">8</div>
                <div>
                    <h4 class="font-bold text-gray-800">عيادة الطيبة لتصوير الأسنان</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">9</div>
                <div>
                    <h4 class="font-bold text-gray-800">عيادة الهناء للأشعة التشخيصية</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition flex items-center gap-3">
                <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">10</div>
                <div>
                    <h4 class="font-bold text-gray-800">مركز المسار الطبي</h4>
                    <p class="text-sm text-gray-500">📍 عمان</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- الفرص الاستثمارية -->
<section class="relative py-16 overflow-hidden bg-gradient-to-l from-primary-700 to-primary-900 text-white">
    <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="w-[600px] h-[600px] object-contain">
    </div>

    <div class="relative container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-3">الفرص الاستثمارية</h2>
            <p class="text-primary-100">معاً نحو شراكة استراتيجية تحقق التميز الطبي</p>
            <div class="w-24 h-1 bg-yellow-300 mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            <div class="bg-white/10 backdrop-blur rounded-2xl p-8 border border-white/20">
                <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span>💡</span> دوافع الاستثمار
                </h3>
                <ul class="space-y-3 text-primary-50">
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> نمو السوق الطبي</li>
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> الخبرة في إدارة العمليات</li>
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> تحقيق عائد مرتفع للشراكات الاستراتيجية</li>
                </ul>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-2xl p-8 border border-white/20">
                <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <span>🤝</span> مجالات الشراكة
                </h3>
                <ul class="space-y-3 text-primary-50">
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> تطوير مراكز الأشعة</li>
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> توسيع خدمات الصيانة والمعايرة</li>
                    <li class="flex gap-2"><span class="text-yellow-300">✓</span> تمويل الأجهزة الطبية الحديثة</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA - تواصل معنا -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8 md:p-12 text-center">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" class="w-24 h-24 mx-auto mb-6 rounded-full object-cover border-4 border-primary-600">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">معاً نحو شراكة استراتيجية</h2>
            <p class="text-gray-600 mb-8 text-lg">دعم مباشر وخدمات استثنائية لشركائنا</p>
            
            <div class="grid md:grid-cols-3 gap-4 max-w-3xl mx-auto">
                <a href="tel:+962798874075" class="bg-primary-50 hover:bg-primary-600 hover:text-white text-primary-600 p-4 rounded-xl transition">
                    <div class="text-3xl mb-2">📞</div>
                    <p class="font-bold text-sm">اتصل بنا</p>
                    <p class="text-xs mt-1">+962 79 887 4075</p>
                </a>
                <a href="mailto:Emad_biomed@yahoo.com" class="bg-primary-50 hover:bg-primary-600 hover:text-white text-primary-600 p-4 rounded-xl transition">
                    <div class="text-3xl mb-2">✉️</div>
                    <p class="font-bold text-sm">راسلنا</p>
                    <p class="text-xs mt-1">Emad_biomed@yahoo.com</p>
                </a>
                <div class="bg-primary-50 text-primary-600 p-4 rounded-xl">
                    <div class="text-3xl mb-2">📍</div>
                    <p class="font-bold text-sm">عنواننا</p>
                    <p class="text-xs mt-1">عمان - شارع سلامة البلوش</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection