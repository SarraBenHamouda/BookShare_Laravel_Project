@extends('frontend.layouts.app')

@section('title', 'Request to Borrow - BookShare')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
         
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                📖 Request to Borrow
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Complete the form below to request borrowing "{{ $book->title }}"
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Book Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 sticky top-6">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $book->title }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">by {{ $book->author }}</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-gray-600 dark:text-gray-400">Available Copies</span>
                            <span class="font-semibold text-green-600 dark:text-green-400">{{ $book->quantity }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-gray-600 dark:text-gray-400">Borrowing Period</span>
                            <span class="font-semibold text-blue-600 dark:text-blue-400">14 days</span>
                        </div>

                        @if($book->moral)
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mt-4">
                                <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2"></i>Moral Insight
                                </h4>
                                <p class="text-blue-700 dark:text-blue-300 text-sm">{{ $book->moral }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Request Form -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <i class="fas fa-edit mr-3"></i>
                            Borrowing Request Form
                        </h2>
                    </div>

                    <form action="{{ route('frontend.borrow.store', $book) }}" method="POST" class="p-6">
                        @csrf

                        <!-- Date Selection -->
                        <div class="mb-8">
                            <label for="request_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                                <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
                                Preferred Pickup Date *
                            </label>
                            <div class="relative">
                                <input type="date" 
                                       id="request_date"
                                       name="request_date" 
                                       value="{{ old('request_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-700 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:bg-gray-800 dark:text-white transition-all duration-300 @error('request_date') border-red-500 @enderror"
                                       required>
                                <i class="fas fa-calendar absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                            @error('request_date')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                </p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Select when you'd like to pick up the book from our library.
                            </p>
                        </div>

                        <!-- Important Information -->
                        <div class="bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 rounded-r-lg p-6 mb-8">
                            <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-4 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Important Information
                            </h4>
                            <ul class="space-y-3 text-blue-700 dark:text-blue-300">
                                <li class="flex items-start">
                                    <i class="fas fa-clock mt-1 mr-3 text-blue-500"></i>
                                    <span>Borrowing period is typically 14 days (2 weeks)</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-bell mt-1 mr-3 text-blue-500"></i>
                                    <span>You'll receive email notifications when your request is approved</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-handshake mt-1 mr-3 text-blue-500"></i>
                                    <span>Please return the book on time to maintain good standing</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-history mt-1 mr-3 text-blue-500"></i>
                                    <span>Track your request status in "My Requests" section</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center shadow-lg">
                                <i class="fas fa-paper-plane mr-3"></i>
                                Submit Request
                            </button>
                            <a href="{{ route('frontend.borrow.index') }}" 
                               class="flex-1 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-300 text-center flex items-center justify-center">
                                <i class="fas fa-times mr-3"></i>
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('request_date').min = today;
    
    // Add some interactive feedback
    const dateInput = document.getElementById('request_date');
    dateInput.addEventListener('focus', function() {
        this.parentElement.classList.add('ring-2', 'ring-blue-200');
    });
    dateInput.addEventListener('blur', function() {
        this.parentElement.classList.remove('ring-2', 'ring-blue-200');
    });
});
</script>

<style>
input[type="date"]::-webkit-calendar-picker-indicator {
    background: transparent;
    bottom: 0;
    color: transparent;
    cursor: pointer;
    height: auto;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    width: auto;
}
</style>
@endsection