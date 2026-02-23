<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ta'lim Boshqaruv Platformasi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .pattern-bg {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230f766e' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="pattern-bg min-h-screen flex flex-col items-center justify-center text-slate-800">

    <div class="w-full max-w-4xl px-6 py-12 lg:py-24 text-center">
        <!-- Decoration Line -->
        <div class="w-24 h-1 bg-amber-500 mx-auto mb-8 rounded-full"></div>

        <!-- Main Title -->
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-teal-900 mb-6 uppercase">
            Ta'lim Boshqaruv<br/>Platformasi
        </h1>

        <!-- Subtitle/Description -->
        <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
            Zamonaviy ta'lim jarayonlarini boshqarish uchun ishonchli, qulay va xavfsiz tizim.
            O‘quv jarayonlarini raqamlashtirish va samaradorlikni oshirish uchun maxsus ishlab chiqilgan.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-8 py-3 bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg shadow-lg transition-all duration-300 flex items-center justify-center gap-2 group">
                        Kabinetga kirish
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3 bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                        Kirish
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3 bg-white text-teal-700 border-2 border-teal-700 hover:bg-teal-50 font-semibold rounded-lg shadow-md transition-all duration-300 text-center">
                            Ro‘yxatdan o‘tish
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <!-- Footer Info -->
        <div class="mt-16 text-sm text-slate-500">
            &copy; {{ date('Y') }} Ta'lim Boshqaruv Tizimi. Barcha huquqlar himoyalangan.
        </div>
    </div>

</body>
</html>
