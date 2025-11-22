<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Team Match</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-indigo-600">
                        <i class="fas fa-users-viewfinder mr-2"></i>TeamMatch
                    </h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-gray-600 text-sm hidden md:block">Halo, {{ Auth::user()->name }}</span>
                    
                    <a href="{{ route('profile.edit') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium flex items-center">
                        <i class="fas fa-user-edit mr-1"></i> Edit Profile
                    </a>

                    <span class="text-gray-300">|</span>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                            Logout <i class="fas fa-sign-out-alt ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-8 text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-extrabold text-gray-900">Cari Partner Terbaikmu</h2>
            <p class="mt-2 text-gray-600 mb-6">Temukan teman satu tim berdasarkan skill yang kamu butuhkan.</p>

            <form action="{{ route('home') }}" method="GET" class="relative">
                <div class="flex shadow-sm rounded-md">
                    <div class="relative flex-grow focus-within:z-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="focus:ring-indigo-500 focus:border-indigo-500 block w-full rounded-l-md pl-10 sm:text-sm border-gray-300 py-3" 
                            placeholder="Cari Nama, NIM, atau Skill (contoh: Laravel)...">
                    </div>
                    <button type="submit" class="relative inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-r-md text-white bg-indigo-600 hover:bg-indigo-700">
                        Cari
                    </button>
                </div>
                @if(request('search'))
                    <div class="mt-2 text-left">
                        <a href="{{ route('home') }}" class="text-sm text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i> Reset pencarian
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($users as $user)
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden border border-gray-100">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xl">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 truncate w-40">{{ $user->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $user->nim }}</p>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">Open</span>
                    </div>

                    <p class="mt-4 text-gray-600 text-sm line-clamp-2 h-10">
                        {{ $user->bio ?? 'Siap berkolaborasi.' }}
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2 min-h-[60px]">
                        @foreach($user->skills as $skill)
                            <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-xs rounded-md font-medium border border-indigo-100">
                                {{ $skill->name }}
                            </span>
                        @endforeach
                        @if($user->skills->isEmpty())
                            <span class="text-gray-400 text-xs italic">Belum input skill</span>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                        <div class="text-xs text-gray-400">
                            <i class="far fa-clock mr-1"></i> Aktif {{ $user->created_at->diffForHumans() }}
                        </div>
                        <a href="https://wa.me/{{ $user->wa_number }}?text=Halo {{ $user->name }}, ayo satu tim!" 
                           target="_blank"
                           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                            <i class="fab fa-whatsapp text-lg"></i> Ajak Tim
                        </a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-span-full text-center py-10">
                    <p class="text-gray-500">Tidak ditemukan data yang sesuai.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $users->links() }}
        </div>
    </div>
</body>
</html>