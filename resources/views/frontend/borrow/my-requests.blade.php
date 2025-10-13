@extends('frontend.layouts.app')

@section('title', 'My Borrow Requests - BookShare')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                📋 My Borrow Requests
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Track and manage your book borrowing requests. Stay updated on approval status and due dates.
            </p>
        </div>

        <!-- Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-2xl flex items-center">
                <i class="fas fa-check-circle text-xl mr-3"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-2xl flex items-center">
                <i class="fas fa-exclamation-triangle text-xl mr-3"></i>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        @if($borrowRequests->count() > 0)
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                @php
                    $pending = $borrowRequests->where('status', 'pending')->count();
                    $approved = $borrowRequests->where('status', 'approved')->count();
                    $rejected = $borrowRequests->where('status', 'rejected')->count();
                    $total = $borrowRequests->count();
                @endphp

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Requests</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $total }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-xl">
                            <i class="fas fa-list text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pending }}</p>
                        </div>
                        <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-xl">
                            <i class="fas fa-clock text-yellow-600 dark:text-yellow-400 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Approved</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $approved }}</p>
                        </div>
                        <div class="p-3 bg-green-100 dark:bg-green-900 rounded-xl">
                            <i class="fas fa-check text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Rejected</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $rejected }}</p>
                        </div>
                        <div class="p-3 bg-red-100 dark:bg-red-900 rounded-xl">
                            <i class="fas fa-times text-red-600 dark:text-red-400 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Requests Table -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Book Details</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Request Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($borrowRequests as $request)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                                                <i class="fas fa-book text-white text-lg"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $request->book->title }}</div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">by {{ $request->book->author }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 dark:text-white">{{ $request->request_date->format('M d, Y') }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $request->request_date->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusConfig = [
                                                'pending' => ['color' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300', 'icon' => 'clock'],
                                                'approved' => ['color' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300', 'icon' => 'check'],
                                                'rejected' => ['color' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300', 'icon' => 'times']
                                            ];
                                            $config = $statusConfig[$request->status];
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $config['color'] }}">
                                            <i class="fas fa-{{ $config['icon'] }} mr-2"></i>
                                            {{ ucfirst($request->status) }}
                                        </span>
                                        @if($request->transaction)
                                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                Due: {{ $request->transaction->due_date->format('M d, Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('frontend.borrow.show', $request) }}" 
                                               class="bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-600 dark:text-blue-400 px-3 py-2 rounded-lg transition-colors flex items-center"
                                               title="View Details">
                                                <i class="fas fa-eye mr-2"></i>
                                                View
                                            </a>
                                            @if($request->status == 'pending')
                                                <form action="{{ route('frontend.borrow.cancel', $request) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Are you sure you want to cancel this borrow request?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-600 dark:text-red-400 px-3 py-2 rounded-lg transition-colors flex items-center"
                                                            title="Cancel Request">
                                                        <i class="fas fa-times mr-2"></i>
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                    {{ $borrowRequests->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="text-8xl mb-6 text-gray-300 dark:text-gray-600">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                        No Borrow Requests Yet
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8">
                        You haven't made any borrow requests. Start exploring our library to find your next great read!
                    </p>
                    <a href="{{ route('frontend.borrow.index') }}" 
                       class="inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 px-6 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-book mr-3"></i>
                        Browse Available Books
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection