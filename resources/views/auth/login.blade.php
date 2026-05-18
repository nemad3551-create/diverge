<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - MediStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                primary: { 50: '#f0fdfa', 500: '#0d9488', 600: '#0f766e', 700: '#115e59' }
            }}}
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-600 to-primary-800 flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="text-6xl mb-3">🏥</div>
            <h1 class="text-2xl font-bold text-gray-800">MediStore Admin</h1>
            <p class="text-gray-500 text-sm mt-1">سجل دخولك للوصول للوحة التحكم</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded mb-4 text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="admin@medical.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">كلمة المرور</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2.5 rounded-lg font-bold transition">
                تسجيل الدخول
            </button>
        </form>

        <div class="mt-6 pt-6 border-t text-center">
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-primary-600">← العودة للموقع</a>
        </div>

        <div class="mt-4 bg-blue-50 rounded-lg p-3 text-xs text-blue-700">
            <p class="font-bold mb-1">💡 بيانات الدخول التجريبية:</p>
            <p>Email: admin@medical.com</p>
            <p>Password: password</p>
        </div>
    </div>

</body>
</html>
