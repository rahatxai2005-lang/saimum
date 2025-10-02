@extends('layout')

@section('title', 'Terms & Conditions')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold mb-4">Terms & Conditions</h1>
        <p class="text-gray-700 leading-relaxed">
            By submitting this application, you confirm that the information provided is accurate and complete to the best of your knowledge. Your data will be used for processing your application and related administrative purposes.
        </p>
        <p class="text-gray-700 leading-relaxed mt-4">
            If you have any questions, please contact us via the Contact page.
        </p>
    </div>
    <div class="text-center mt-6">
        <a href="{{ route('application') }}" class="text-blue-600 hover:underline">Back to Application</a>
    </div>
</div>
@endsection
