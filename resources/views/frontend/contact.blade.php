@extends('frontend.layouts.app')

@section('title', 'Contact Us - BookShare')

@section('content')
<div class="min-h-screen py-12 bg-gradient-to-br from-orange-50 to-red-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-4xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="mb-4 text-4xl font-bold text-gray-900 md:text-5xl dark:text-white">
                📞 Contact Us
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                We'd love to hear from you!
            </p>
        </div>
        
        <div class="p-8 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            <div class="mb-8 text-center">
                <div class="mb-4 text-6xl">💌</div>
                <h2 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white">Get In Touch</h2>
                <p class="text-gray-600 dark:text-gray-400">
                    Have questions, suggestions, or just want to say hello? We're here to help!
                </p>
            </div>

            <div class="grid gap-6 text-center md:grid-cols-3">
                <div class="p-4">
                    <div class="mb-2 text-3xl">📧</div>
                    <h3 class="mb-1 font-semibold text-gray-900 dark:text-white">Email</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">hello@bookshare.com</p>
                </div>
                <div class="p-4">
                    <div class="mb-2 text-3xl">🌐</div>
                    <h3 class="mb-1 font-semibold text-gray-900 dark:text-white">Community</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Join our reader forums</p>
                </div>
                <div class="p-4">
                    <div class="mb-2 text-3xl">🕒</div>
                    <h3 class="mb-1 font-semibold text-gray-900 dark:text-white">Response Time</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Usually within 24 hours</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection