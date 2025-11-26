<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-indigo-600 mb-2">Verifikasi Email</h2>
        <div class="text-sm text-gray-600 dark:text-gray-400 bg-indigo-50 p-4 rounded-xl border border-indigo-100">
            {{ __('Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan ke email Anda.') }}
        </div>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-sm text-green-600 dark:text-green-400 text-center bg-green-50 p-3 rounded-lg border border-green-100">
            {{ __('Link verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}
        </div>
    @endif

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 rounded-lg py-2.5">
                {{ __('Kirim Ulang Email Verifikasi') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full text-sm text-gray-500 hover:text-red-600 underline focus:outline-none transition-colors">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>   