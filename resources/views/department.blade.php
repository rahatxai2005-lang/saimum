@extends('layout')
@section('content')
<section class="container mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold mb-4">{{ $department->getLocalizedName() ?? $department->name }}</h1>
    <p class="text-gray-600 mb-6">{{ $department->description ?? __('dept.desc_placeholder') }}</p>
    <a href="{{ route('departments') }}" class="text-saimum-orange">{{ __('dept.back_all') }}</a>
</section>
@endsection
