<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->currentLocale()) }}" dir="{{ language_direction() }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>@yield('title') | {{ config('app.name', 'BookShare') }}</title>
        <meta name="description" content="Connect with fellow readers, share physical books, and build a vibrant community around literature." />
        
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        @vite(['resources/css/app-frontend.css', 'resources/js/app-frontend.js'])

        @livewireStyles
        @stack('after-styles')
    </head>

    <body class="bg-gray-50 dark:bg-gray-900">
        <x-selected-theme />

        @include('frontend.includes.header')

        <main>
            @yield('content')
        </main>

        @include('frontend.includes.footer')

        @livewireScripts
        @stack('after-scripts')
    </body>
</html>
