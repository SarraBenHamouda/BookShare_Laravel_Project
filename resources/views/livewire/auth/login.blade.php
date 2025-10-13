<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('Log in to your account')"
        :description="__('Enter your email and password below to log in')"
    />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-6">
        {{-- Email Address --}}
        @php
            $field_name = "email";
            $filed_label = __("Email Address");
            $field_placeholder = $filed_label;
            $required = "required";
        @endphp

        <x-frontend.form.input
            wire:model="{{ $field_name }}"
            type="email"
            :label="$filed_label"
            :required="$required"
        />

        {{-- Password --}}
        @php
            $field_name = "password";
            $filed_label = __("Password");
            $field_placeholder = $filed_label;
            $required = "required";
        @endphp

        <x-frontend.form.input
            wire:model="{{ $field_name }}"
            type="password"
            :label="$filed_label"
            :required="$required"
        />

        <div class="flex items-center justify-between">
            <!-- Remember Me -->
            <x-frontend.form.checkbox wire:model="remember" :label="__('Remember me')" />

            @if (Route::has("password.request"))
                <x-frontend.link class="text-sm text-teal-600 hover:text-teal-500 dark:text-teal-400 dark:hover:text-teal-300" :href="route('password.request')" wire:navigate>
                    {{ __("Forgot your password?") }}
                </x-frontend.link>
            @endif
        </div>

        <div class="flex items-center justify-end">
            <x-button class="w-full bg-teal-600 hover:bg-teal-700 focus:ring-teal-500" variant="primary" type="submit">
                {{ __("Log in") }}
            </x-button>
        </div>
    </form>

    @if (Route::has("register"))
        <div class="space-x-1 text-sm tracking-widest text-center text-gray-600 dark:text-gray-400">
            {{ __('Don\'t have an account?') }}
            <x-frontend.link class="text-teal-600 hover:text-teal-500 dark:text-teal-400 dark:hover:text-teal-300" :href="route('register')" wire:navigate>{{ __("Sign up") }}</x-frontend.link>
        </div>
    @endif
</div>