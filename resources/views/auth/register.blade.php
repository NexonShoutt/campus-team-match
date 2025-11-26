<x-guest-layout>
    <div class="flex justify-center mb-6 mt-6">
        <div class="bg-indigo-600 p-3 rounded-4xl text-white shadow-lg">
            <i class="fas fa-user-plus text-2xl"></i>
        </div>
    </div>

    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-white">Buat Akun Baru</h2>
        <p class="text-gray-500 mt-2 text-sm">Bergabung dengan komunitas TeamMatch.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700 font-medium" />
            <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="text" name="name" :value="old('name')" required autofocus placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <x-input-label for="nim" :value="__('NIM')" class="text-gray-700 font-medium" />
                <x-text-input id="nim" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="text" name="nim" :value="old('nim')" required placeholder="H071..." />
                <x-input-error :messages="$errors->get('nim')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="wa_number" :value="__('WhatsApp')" class="text-gray-700 font-medium" />
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm font-medium border-r border-gray-300 pr-2 my-1 mr-1">+</span>
                    <x-text-input id="wa_number" class="block mt-1 w-full pl-10 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="number" name="wa_number" :value="old('wa_number')" required placeholder="628..." />
                </div>
                <x-input-error :messages="$errors->get('wa_number')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="bio" :value="__('Bio Singkat / Keahlian')" class="text-gray-700 font-medium" />
            <textarea id="bio" name="bio" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm py-2.5 text-sm" rows="2" placeholder="Contoh: Frontend Dev, UI/UX Designer...">{{ old('bio') }}</textarea>
            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
            <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="email" name="email" :value="old('email')" required placeholder="email@kampus.ac.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium" />
                <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="password" name="password" required />
            </div>
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi')" class="text-gray-700 font-medium" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="password" name="password_confirmation" required />
            </div>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

        <div class="mt-8">
            <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg shadow-md hover:shadow-lg transition">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center text-sm text-gray-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-bold hover:underline">
                Masuk disini
            </a>
        </div>
    </form>
</x-guest-layout>