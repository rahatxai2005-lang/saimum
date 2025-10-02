@extends('layout')

@section('title', __('status.heading'))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold mb-4">{{ __('status.heading') }}</h1>
            <p class="text-gray-600">{{ __('Check your application status') }}</p>
        </div>

        <!-- Status Check Form -->
        <div class="bg-white rounded-xl shadow-card p-6 md:p-8 mb-8">
            <form action="{{ route('status.check') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="application_number">
                        {{ __('Application Number') }} <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="application_number" 
                        name="application_number" 
                        class="form-input w-full" 
                        placeholder="SRI-XXXX"
                        value="{{ old('application_number') }}"
                        required
                    >
                    @error('application_number')
                        <p class="text-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-center">
                    <button type="submit" class="btn btn-primary px-8 py-3">
                        <i class="fas fa-search mr-2"></i>
                        {{ __('Check Status') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Application Status Display -->
        @if(isset($application))
        <div class="bg-white rounded-xl shadow-card p-6 md:p-8">
            <h2 class="text-2xl font-bold mb-6 pb-2 border-b border-gray-200">
                {{ __('Application Status') }}
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-gray-600 text-sm">{{ __('Application Number') }}</p>
                    <p class="font-medium">{{ $application->application_number }}</p>
                </div>
                
                <div>
                    <p class="text-gray-600 text-sm">{{ __('Applicant Name') }}</p>
                    <p class="font-medium">{{ $application->name }}</p>
                </div>
                
                <div>
                    <p class="text-gray-600 text-sm">{{ __('Department') }}</p>
                    <p class="font-medium">{{ $application->department->getLocalizedName() }}</p>
                </div>
                
                <div>
                    <p class="text-gray-600 text-sm">{{ __('Status') }}</p>
                    <p class="font-medium">
                        <span class="px-3 py-1 rounded-full text-sm 
                            @if($application->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($application->status === 'under_review') bg-blue-100 text-blue-800
                            @elseif($application->status === 'interview_selected') bg-purple-100 text-purple-800
                            @elseif($application->status === 'interview_completed') bg-indigo-100 text-indigo-800
                            @elseif($application->status === 'selected') bg-green-100 text-green-800
                            @elseif($application->status === 'rejected') bg-red-100 text-red-800
                            @endif">
                            {{ \App\Models\Application::getStatuses()[$application->status] ?? ucfirst($application->status) }}
                        </span>
                    </p>
                </div>
            </div>
            
            @if($application->interview_date)
            <div class="mb-6">
                <p class="text-gray-600 text-sm">{{ __('Interview Date & Time') }}</p>
                <p class="font-medium">
                    {{ $application->interview_date->format('F j, Y') }} 
                    @if($application->interview_time)
                        at {{ $application->interview_time->format('g:i A') }}
                    @endif
                </p>
            </div>
            @endif
            
            @if($application->interview_venue)
            <div class="mb-6">
                <p class="text-gray-600 text-sm">{{ __('Interview Venue') }}</p>
                <p class="font-medium">{{ $application->interview_venue }}</p>
            </div>
            @endif
            
            @if($application->interview_score)
            <div class="mb-6">
                <p class="text-gray-600 text-sm">{{ __('Interview Score') }}</p>
                <p class="font-medium">{{ $application->interview_score }}</p>
            </div>
            @endif
            
            @if($application->rejection_reason)
            <div class="mb-6">
                <p class="text-gray-600 text-sm">{{ __('Rejection Reason') }}</p>
                <p class="font-medium text-red-600">{{ $application->rejection_reason }}</p>
            </div>
            @endif
            
            @if($application->enrolled)
            <div class="mb-6">
                <p class="text-gray-600 text-sm">{{ __('Enrollment Date') }}</p>
                <p class="font-medium">{{ $application->enrolled_at->format('F j, Y') }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection