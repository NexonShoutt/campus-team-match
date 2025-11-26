<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Team Match</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-600 text-white p-2 rounded-lg">
                        <i class="fas fa-users-viewfinder text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">TeamMatch</span>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/home') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition hidden sm:block">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-full font-semibold transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative overflow-hidden bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-20 px-4 sm:px-6 lg:px-8">
                <main class="mt-10 mx-auto max-w-7xl sm:mt-12 md:mt-16 lg:mt-20 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Temukan Partner</span>
                            <span class="block text-indigo-600">Tim Terbaikmu</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Jangan biarkan ide besarmu berhenti karena kekurangan tim. Cari mahasiswa dengan skill yang tepat, hubungi via WhatsApp, dan mulai berkarya bersama.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start gap-3">
                            <div class="rounded-md shadow">
                                <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg transition-all">
                                    Mulai Mencari
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-gray-200 text-base font-medium rounded-lg text-indigo-700 bg-indigo-50 hover:bg-indigo-100 md:py-4 md:text-lg transition-all">
                                    Masuk Akun
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-indigo-50 flex items-center justify-center">
            <div class="text-indigo-200 p-10 text-center">
                <i class="fas fa-people-group text-[15rem] opacity-20 animate-pulse"></i>
            </div>
        </div>
    </div>

    <div class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase">Cara Kerja</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Kolaborasi Jadi Lebih Mudah
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Platform ini menghubungkanmu dengan talenta-talenta di kampus yang siap diajak bekerjasama.
                </p>
            </div>

            <div class="mt-16">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-8 border border-gray-100">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mb-5">
                            <i class="fas fa-search text-xl"></i>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Cari Sesuai Skill</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Butuh Frontend Dev? Atau UI Designer? Filter pencarian berdasarkan keahlian spesifik yang kamu butuhkan.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-8 border border-gray-100">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mb-5">
                            <i class="fab fa-whatsapp text-2xl"></i>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Hubungi Langsung</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Terhubung langsung ke WhatsApp calon partnermu tanpa perantara yang ribet. Cepat dan efisien.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-8 border border-gray-100">
                        <div class="inline-flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mb-5">
                            <i class="fas fa-rocket text-xl"></i>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Bangun Portfolio</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Lengkapi profilmu dengan skill terbaik agar mudah ditemukan oleh orang lain yang membutuhkan keahlianmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-indigo-700">
        <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Siap menemukan tim impian?</span>
                <span class="block">Bergabunglah hari ini gratis.</span>
            </h2>
            <p class="mt-4 text-lg leading-6 text-indigo-200">
                Ribuan mahasiswa menunggu untuk berkolaborasi dalam proyek-proyek hebat berikutnya.
            </p>
            <a href="{{ route('register') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-indigo-600 bg-white hover:bg-indigo-50 sm:w-auto transition-colors">
                Daftar Sekarang
            </a>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 md:flex md:items-center md:justify-between lg:px-8">
            <div class="flex justify-center space-x-6 md:order-2">
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <span class="sr-only">GitHub</span>
                    <i class="fab fa-github text-xl"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Instagram</span>
                    <i class="fab fa-instagram text-xl"></i>
                </a>
            </div>
            <div class="mt-8 md:mt-0 md:order-1">
                <p class="text-center text-base text-gray-400">
                    &copy; {{ date('Y') }} TeamMatch. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>