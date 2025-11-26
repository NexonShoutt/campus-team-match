<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-6 border border-gray-100">
                <div class="p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="h-20 w-20 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-3xl">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Halo, {{ Auth::user()->name }}! 👋</h3>
                            <p class="text-gray-500 mt-1">Siap mencari partner tim hari ini?</p>
                            <div class="mt-3 flex gap-2">
                                <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-medium">Akun Aktif</span>
                                <span class="bg-indigo-50 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium">{{ Auth::user()->nim ?? 'NIM belum diisi' }}</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                            <i class="fas fa-search mr-2"></i> Cari Partner Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-gray-800">Status Profil</h4>
                        <i class="fas fa-user-circle text-indigo-200 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500 mb-6">Kelengkapan profil membantu orang lain menemukanmu.</p>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1">
                                <span>Kelengkapan</span>
                                <span class="text-indigo-600">80%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: 80%"></div>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="text-indigo-600 text-sm font-medium hover:underline flex items-center">
                            Lengkapi Profil <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-gray-800">Skill Saya</h4>
                        <i class="fas fa-code text-indigo-200 text-2xl"></i>
                    </div>
                    <div class="flex flex-wrap gap-2 mb-6">
                        @if(Auth::user()->skills && Auth::user()->skills->count() > 0)
                            @foreach(Auth::user()->skills as $skill)
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-md text-sm font-medium">{{ $skill->name }}</span>
                            @endforeach
                        @else
                            <span class="text-gray-400 text-sm italic">Belum ada skill ditambahkan.</span>
                        @endif
                    </div>
                    <button class="text-gray-500 hover:text-indigo-600 text-sm font-medium transition flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Tambah Skill Baru
                    </button>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-gray-800">Informasi Kontak</h4>
                        <i class="fab fa-whatsapp text-green-200 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">Nomor WhatsApp yang tampil di publik:</p>
                    <div class="bg-green-50 p-3 rounded-lg flex items-center gap-3">
                        <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                        <span class="font-mono text-green-800 font-bold">+{{ Auth::user()->wa_number ?? '-' }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Pastikan nomor aktif agar mudah dihubungi.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>