<x-guest-layout>
    <div class="flex justify-center mb-6">
        <div class="bg-indigo-100 p-4 rounded-full text-indigo-600">
            <i class="fas fa-key text-2xl"></i>
        </div>
    </div>

    <div class="text-center mb-6">
        <h2 class="text-xl font-bold text-gray-900">Lupa Password?</h2>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Masukkan email Anda, kami akan mengirimkan link untuk mereset password Anda.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium"/>
            <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2.5" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 rounded-lg py-3">
                {{ __('Kirim Link Reset') }}
            </x-primary-button>
        </div>
        
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-indigo-600 transition flex items-center justify-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>