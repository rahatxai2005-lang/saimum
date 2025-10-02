@extends('layout')
@section('content')
<section class="container mx-auto px-4 py-24 text-center">
    <h1 class="text-4xl font-bold mb-4 text-green-600">{{ __('application.success') }}</h1>
    <p class="text-gray-600 mb-6">{{ __('application.success_msg') }}</p>
    <a href="{{ route('home') }}" class="text-saimum-orange font-medium">{{ __('application.back_home') }}</a>
</section>
@endsection
