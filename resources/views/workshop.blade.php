@extends('layout')
@section('content')
<section class="container mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold mb-4">{{ $workshop->title }}</h1>
    <p class="text-gray-600 mb-6">{{ $workshop->description }}</p>
    <a href="{{ route('workshops') }}" class="text-saimum-orange">{{ __('workshops.back_all') }}</a>
</section>
@endsection
