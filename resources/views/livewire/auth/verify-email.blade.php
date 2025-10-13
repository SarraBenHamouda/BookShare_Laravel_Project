<div class="flex flex-col gap-6 mt-4">
    <div class="text-center text-gray-600 dark:text-gray-400">
        {{ __("Please verify your email address by clicking on the link we just emailed to you.") }}
    </div>

    @if (session("status") == "verification-link-sent")
        <div class="px-4 py-3 font-medium text-center text-green-600 rounded-lg dark:text-green-400 bg-green-50 dark:bg-green-900/20">
            {{ __("A new verification link has been sent to the email address you provided during registration.") }}
        </div>
    @endif

    <div class="flex flex-col items-center justify-between space-y-3">
        <x-button wire:click="sendVerification" class="w-full bg-teal-600 hover:bg-teal-700 focus:ring-teal-500" variant="primary">
            {{ __("Resend verification email") }}
        </x-button>

        <x-frontend.link class="text-teal-600 hover:text-teal-500 dark:text-teal-400 dark:hover:text-teal-300" wire:click="logout">{{ __("Log out") }}</x-frontend.link>
    </div>
</div>