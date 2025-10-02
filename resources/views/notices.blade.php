@extends('layout')

@section('content')
    <section class="container mx-auto px-4 py-16">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-6 text-saimum-dark">{{ __('notices.heading') }}</h1>
            <p class="text-gray-600 mb-8">{{ __('notices.none') }}</p>
            <div class="bg-white border border-gray-200 rounded-lg p-6 text-center">
                <i class="fas fa-bullhorn text-saimum-orange text-4xl mb-4"></i>
                <h2 class="text-xl font-semibold mb-2">{{ __('notices.empty_title') }}</h2>
                <p class="text-gray-500">{{ __('notices.empty_text') }}</p>
            </div>
        </div>
    </section>
@endsection
