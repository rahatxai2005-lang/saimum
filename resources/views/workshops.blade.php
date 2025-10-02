@extends('layout')
@section('content')
<section class="container mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold mb-8">{{ __('workshops.heading') }}</h1>
    <div class="grid md:grid-cols-3 gap-6">
        @forelse($workshops as $ws)
            <div class="border rounded-lg p-6 shadow-sm hover:shadow transition">
                <h2 class="text-xl font-semibold mb-2">{{ $ws->title }}</h2>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $ws->description }}</p>
                <a href="{{ route('workshop.show', $ws->id) }}" class="text-saimum-orange font-medium">{{ __('generic.details') }}</a>
            </div>
        @empty
            <p class="text-gray-500">{{ __('workshops.none') }}</p>
        @endforelse
    </div>
</section>
@endsection
