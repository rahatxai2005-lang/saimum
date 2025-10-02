@extends('layout')
@section('content')
<section class="container mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold mb-8">{{ __('nav.departments') }}</h1>
    <div class="grid md:grid-cols-3 gap-6">
        @forelse($departments as $dept)
            <div class="border rounded-lg p-6 shadow-sm hover:shadow transition">
                <h2 class="text-xl font-semibold mb-2">{{ $dept->name }}</h2>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $dept->description }}</p>
                <a href="{{ route('department.show', $dept->id) }}" class="text-saimum-orange font-medium">{{ __('dept.more') }}</a>
            </div>
        @empty
            <p class="text-gray-500">{{ __('dept.none') }}</p>
        @endforelse
    </div>
</section>
@endsection
