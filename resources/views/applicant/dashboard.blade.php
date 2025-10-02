@extends('layout')

@section('title', 'আবেদনকারী ড্যাশবোর্ড')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold">আবেদনকারী ড্যাশবোর্ড</h1>
            <p class="text-gray-600">স্বাগতম, {{ auth()->user()->name }}</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-file-alt text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">মোট আবেদন</p>
                        <p class="text-2xl font-bold">{{ $applications->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">গৃহীত আবেদন</p>
                        <p class="text-2xl font-bold">{{ $applications->where('status', 'selected')->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-card p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">অপেক্ষমান</p>
                        <p class="text-2xl font-bold">{{ $applications->where('status', 'pending')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold">আপনার আবেদনসমূহ</h2>
                <a href="{{ route('application') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>নতুন আবেদন
                </a>
            </div>

            @if($applications->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">আবেদন নম্বর</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">বিভাগ</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">তারিখ</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">স্ট্যাটাস</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($applications as $application)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $application->application_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->department->getLocalizedName() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status === 'under_review') bg-blue-100 text-blue-800
                                    @elseif($application->status === 'interview_selected') bg-purple-100 text-purple-800
                                    @elseif($application->status === 'interview_completed') bg-indigo-100 text-indigo-800
                                    @elseif($application->status === 'selected') bg-green-100 text-green-800
                                    @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                    @endif">
                                    {{ Application::getStatuses()[$application->status] ?? ucfirst($application->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('status') }}?application_number={{ $application->application_number }}" class="text-primary hover:text-primary-dark">বিস্তারিত</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-file-alt text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">কোনো আবেদন পাওয়া যায়নি</h3>
                <p class="text-gray-500 mb-4">আপনি এখনও কোনো আবেদন করেননি। নতুন আবেদন করতে "নতুন আবেদন" বাটনে ক্লিক করুন।</p>
                <a href="{{ route('application') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>নতুন আবেদন
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection