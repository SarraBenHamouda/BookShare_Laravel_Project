@extends('frontend.layouts.app')

@section('title', 'FAQ - BookShare')

@section('content')
<div class="min-h-screen py-12 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-4xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h1 class="mb-4 text-4xl font-bold text-gray-900 md:text-5xl dark:text-white">
                ❓ Frequently Asked Questions
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                Find answers to common questions about BookShare
            </p>
        </div>
        
        <div class="p-8 bg-white shadow-lg dark:bg-gray-800 rounded-2xl">
            <div class="space-y-6">
                <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">How does BookShare work?</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        BookShare connects readers who want to share physical books. You can list books you're willing to share, 
                        browse books available in your area, and arrange exchanges with other book lovers.
                    </p>
                </div>
                
                <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Is BookShare free to use?</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Yes! BookShare is completely free for all users. Our mission is to promote reading and build community, 
                        not to make money from book lovers.
                    </p>
                </div>
                
                <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">How do I ensure book safety?</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        We recommend meeting in public places for exchanges, and our rating system helps build trust within the community. 
                        Always use common sense when meeting new people.
                    </p>
                </div>
                
                <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Can I create a reading group?</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Absolutely! Our reviews feature allows you to create or join reading groups based on genres, 
                        locations, or specific interests.
                    </p>
                </div>
                
                <div>
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">What if I have more questions?</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Feel free to <a href="{{ route('frontend.contact') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">contact us</a> anytime! 
                        We're always happy to help fellow book lovers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection