<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('Forgot password')"
        :description="__('Enter your email to receive a password reset link')"
    />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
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

        <div class="flex items-center justify-end">
            <x-button class="w-full bg-teal-600 hover:bg-teal-700 focus:ring-teal-500" variant="primary" type="submit">
                {{ __("Email password reset link") }}
            </x-button>
        </div>
    </form>

    <div class="space-x-1 text-sm text-center text-gray-600 dark:text-gray-400">
        {{ __("Or, return to") }}
        <x-frontend.link class="text-sm text-teal-600 hover:text-teal-500 dark:text-teal-400 dark:hover:text-teal-300" :href="route('login')" wire:navigate>
            {{ __("log in") }}
        </x-frontend.link>
    </div>
</div>