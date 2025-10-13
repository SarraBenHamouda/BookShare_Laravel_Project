@extends('frontend.layouts.app')

@section('title', 'About BookShare - Connect, Share, Read')

@section('content')
<div class="min-h-screen py-12 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-4xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="mb-4 text-4xl font-bold text-gray-900 md:text-5xl dark:text-white">
                ℹ️ About BookShare
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                Our mission to connect readers worldwide
            </p>
        </div>
        
        <div class="p-8 mb-8 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">Our Story</h2>
            <p class="mb-4 text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                BookShare was born from a simple idea: what if we could create a community where book lovers 
                could share physical books with each other, reducing waste and building connections through 
                the power of literature?
            </p>
            <p class="text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                Today, we're proud to connect thousands of readers across the globe, helping them discover 
                new stories, share their favorite books, and build lasting friendships through their shared 
                love of reading.
            </p>
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            <div class="p-6 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
                <h3 class="mb-3 text-xl font-bold text-gray-900 dark:text-white">🎯 Our Mission</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    To create a sustainable reading ecosystem where books are shared, loved, and enjoyed by multiple readers.
                </p>
            </div>
            <div class="p-6 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
                <h3 class="mb-3 text-xl font-bold text-gray-900 dark:text-white">❤️ Our Values</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    Community, sustainability, accessibility, and the joy of discovering new stories together.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection