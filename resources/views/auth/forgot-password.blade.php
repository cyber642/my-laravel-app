<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Введите почту аккаунта, чтобы получить ссылку для сброса пароля.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Отправить ссылку') }}
            </x-primary-button>
        </div>
    </form>
    <a class="mt-4 block text-sm text-teal-700" href="{{ route('login') }}">Вернуться ко входу</a>
</x-guest-layout>
