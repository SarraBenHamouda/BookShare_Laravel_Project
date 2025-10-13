@extends('frontend.layouts.app')

@section('title', 'Borrow Request Details - BookShare')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <a href="{{ route('frontend.borrow.my-requests') }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 mb-6 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to My Requests
            </a>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                📄 Request Details
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Detailed information about your borrow request
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Request Information -->
            <div class="space-y-6">
                <!-- Main Request Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-file-alt mr-3 text-blue-500"></i>
                        Request Information
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                <i class="fas fa-book mr-3"></i>
                                Book Title
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $borrowRequest->book->title }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                <i class="fas fa-user-edit mr-3"></i>
                                Author
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $borrowRequest->book->author }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                            <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                <i class="fas fa-calendar-day mr-3"></i>
                                Request Date
                            </span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $borrowRequest->request_date->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="flex items-center justify-between py-3">
                            <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                <i class="fas fa-tag mr-3"></i>
                                Status
                            </span>
                            @php
                                $statusConfig = [
                                    'pending' => ['color' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300', 'icon' => 'clock'],
                                    'approved' => ['color' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300', 'icon' => 'check'],
                                    'rejected' => ['color' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300', 'icon' => 'times']
                                ];
                                $config = $statusConfig[$borrowRequest->status];
                            @endphp
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $config['color'] }}">
                                <i class="fas fa-{{ $config['icon'] }} mr-2"></i>
                                {{ ucfirst($borrowRequest->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Next Steps Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-directions mr-3 text-green-500"></i>
                        Next Steps
                    </h2>
                    
                    @if($borrowRequest->status == 'pending')
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-500 rounded-r-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-clock text-yellow-500 text-xl mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-semibold text-yellow-800 dark:text-yellow-200 mb-2">Pending Approval</h4>
                                    <p class="text-yellow-700 dark:text-yellow-300 text-sm">
                                        Your request is currently under review by our library staff. 
                                        You'll receive an email notification once a decision is made, 
                                        typically within 24-48 hours.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($borrowRequest->status == 'approved')
                        <div class="bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 rounded-r-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 text-xl mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-semibold text-green-800 dark:text-green-200 mb-2">Request Approved!</h4>
                                    <p class="text-green-700 dark:text-green-300 text-sm">
                                        Great news! Your borrow request has been approved. 
                                        You can now pick up the book from our library during opening hours.
                                        Don't forget to bring your student ID or library card.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-r-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-times-circle text-red-500 text-xl mt-1 mr-3"></i>
                                <div>
                                    <h4 class="font-semibold text-red-800 dark:text-red-200 mb-2">Request Rejected</h4>
                                    <p class="text-red-700 dark:text-red-300 text-sm">
                                        Unfortunately, your borrow request has been rejected. 
                                        This could be due to various reasons such as book availability 
                                        or previous borrowing history. 
                                        Please contact library support for more information.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Transaction Information -->
            <div class="space-y-6">
                @if($borrowRequest->transaction)
                    <!-- Transaction Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-exchange-alt mr-3 text-purple-500"></i>
                            Transaction Details
                        </h2>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                    <i class="fas fa-play-circle mr-3"></i>
                                    Start Date
                                </span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $borrowRequest->transaction->start_date->format('M d, Y') }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                    <i class="fas fa-flag-checkered mr-3"></i>
                                    Due Date
                                </span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ $borrowRequest->transaction->due_date->format('M d, Y') }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                    <i class="fas fa-undo mr-3"></i>
                                    Return Date
                                </span>
                                <span class="font-semibold text-gray-900 dark:text-white">
                                    @if($borrowRequest->transaction->return_date)
                                        {{ $borrowRequest->transaction->return_date->format('M d, Y') }}
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">Not returned yet</span>
                                    @endif
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between py-3">
                                <span class="text-gray-600 dark:text-gray-400 flex items-center">
                                    <i class="fas fa-tag mr-3"></i>
                                    Transaction Status
                                </span>
                                @php
                                    $txStatusConfig = [
                                        'active' => ['color' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300', 'icon' => 'sync'],
                                        'returned' => ['color' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300', 'icon' => 'check-double'],
                                        'overdue' => ['color' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300', 'icon' => 'exclamation-triangle']
                                    ];
                                    $txConfig = $txStatusConfig[$borrowRequest->transaction->status];
                                @endphp
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $txConfig['color'] }}">
                                    <i class="fas fa-{{ $txConfig['icon'] }} mr-2"></i>
                                    {{ ucfirst($borrowRequest->transaction->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Actions Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fas fa-cogs mr-3 text-gray-500"></i>
                        Actions
                    </h2>
                    
                    <div class="space-y-4">
                        <a href="{{ route('frontend.borrow.my-requests') }}" 
                           class="w-full bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 py-3 px-4 rounded-xl font-semibold transition-all duration-300 text-center flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-3"></i>
                            Back to My Requests
                        </a>
                        
                        @if($borrowRequest->status == 'pending')
                            <form action="{{ route('frontend.borrow.cancel', $borrowRequest) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to cancel this borrow request? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-full bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-600 dark:text-red-400 py-3 px-4 rounded-xl font-semibold transition-all duration-300 text-center flex items-center justify-center">
                                    <i class="fas fa-times mr-3"></i>
                                    Cancel Request
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('frontend.borrow.index') }}" 
                           class="w-full bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-600 dark:text-blue-400 py-3 px-4 rounded-xl font-semibold transition-all duration-300 text-center flex items-center justify-center">
                            <i class="fas fa-book mr-3"></i>
                            Browse More Books
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection