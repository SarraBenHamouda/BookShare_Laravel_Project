<footer class="text-white bg-gray-900">
    <div class="px-4 py-12 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
            <!-- Brand -->
            <div class="md:col-span-2">
                <div class="flex items-center mb-4">
                    <div class="flex items-center justify-center w-10 h-10 mr-3 bg-blue-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">BookShare</span>
                </div>
                <p class="max-w-md text-gray-400">
                    Connect with fellow readers, share physical books, and build a vibrant community around literature.
                </p>
            </div>

            <!-- Links -->
            <div>
                <h3 class="mb-4 text-lg font-semibold">Quick Links</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('frontend.index') }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('frontend.books.index') }}" class="hover:text-white">Browse Books</a></li>
                    <li><a href="{{ route('frontend.reviews.index') }}" class="hover:text-white">reviews</a></li>
                    <li><a href="{{ route('frontend.about') }}" class="hover:text-white">About Us</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h3 class="mb-4 text-lg font-semibold">Support</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('frontend.faq') }}" class="hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('frontend.contact') }}" class="hover:text-white">Contact</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-8 mt-8 border-t border-gray-800">
            <div class="flex flex-col items-center justify-between md:flex-row">
                <p class="text-gray-400">
                    © {{ date('Y') }} BookShare. All rights reserved.
                </p>
                <div class="flex mt-4 space-x-6 md:mt-0">
                    <span class="text-gray-400">{{ \App\Models\User::count() }}+ Readers</span>
                </div>
            </div>
        </div>
    </div>
</footer>