<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Portfolio & Keahlian') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Lengkapi profilmu agar mudah ditemukan.
        </p>
    </header>

    <form method="post" action="{{ route('profile.skills.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_available" name="is_available" value="1" 
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                {{ $user->is_available ? 'checked' : '' }}>
            <label for="is_available" class="text-sm font-medium text-gray-700">
                Status: Mencari Tim (Open for Collaboration)
            </label>
        </div>

        <div>
            <x-input-label for="bio" :value="__('Bio Singkat')" />
            <textarea id="bio" name="bio" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div>
            <h3 class="block font-medium text-sm text-gray-700 mb-2">Pilih Keahlian:</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($skills as $skill)
                    <div class="flex items-center p-3 border rounded-lg hover:bg-gray-50">
                        <input type="checkbox" 
                               id="skill_{{ $skill->id }}" 
                               name="skills[]" 
                               value="{{ $skill->id }}"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm"
                               {{ $user->skills->contains($skill->id) ? 'checked' : '' }}>
                        <label for="skill_{{ $skill->id }}" class="ml-2 text-sm text-gray-600 cursor-pointer w-full">
                            {{ $skill->name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>