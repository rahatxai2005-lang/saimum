@extends('layout')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Slideshow -->
        <div class="absolute inset-0 z-0">
            <div class="hero-slide absolute inset-0 bg-gradient-to-br from-saimum-orange to-orange-600 opacity-90"></div>
            <div class="hero-slide absolute inset-0 bg-gradient-to-br from-blue-600 to-purple-700 opacity-0"></div>
            <div class="hero-slide absolute inset-0 bg-gradient-to-br from-green-600 to-teal-600 opacity-0"></div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fadeIn">{{ __('hero.welcome') }}</h1>
            
            <div class="text-lg md:text-2xl mb-8 leading-relaxed animate-fadeIn">
                <p class="mb-4">{{ __('hero.line1') }}</p>
                <p class="mb-6">{{ __('hero.line2') }}</p>
                <p class="text-base md:text-lg opacity-90">{{ __('hero.line3') }}</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeIn">
                <a href="{{ route('about') }}" class="bg-white text-saimum-orange px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">{{ __('hero.about_btn') }}</a>
                <a href="{{ route('application') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-saimum-orange transition-colors">{{ __('hero.apply_btn') }}</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-saimum-light">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="order-2 md:order-1">
                    <h2 class="text-3xl md:text-4xl font-bold text-saimum-dark mb-6">{{ __('about.heading') }}</h2>
                    <p class="text-gray-700 text-lg leading-relaxed mb-6">{{ __('about.text1') }}</p>
                    <p class="text-gray-600 mb-8">{{ __('about.text2') }}</p>
                    <a href="{{ route('about') }}" class="bg-saimum-orange text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition-colors">{{ __('about.more_btn') }}</a>
                </div>
                <div class="order-1 md:order-2">
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                        <div class="w-24 h-24 bg-saimum-orange rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-mosque text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-saimum-dark mb-4">{{ __('card.legacy_years') }}</h3>
                        <p class="text-gray-600">{{ __('card.legacy_caption') }}</p>
                        
                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-saimum-orange">১০০+</div>
                                <div class="text-sm text-gray-600">{{ __('stats.albums') }}</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-saimum-orange">২৯</div>
                                <div class="text-sm text-gray-600">{{ __('stats.directors') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    <section id="departments" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-saimum-dark mb-4">{{ __('departments.heading') }}</h2>
                <p class="text-gray-600 text-lg">{{ __('departments.subheading') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @if(isset($departments))
                    @foreach($departments as $department)
                        <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                            <div class="w-16 h-16 bg-{{ $department['color'] }}-100 rounded-lg flex items-center justify-center mb-4">
                                <i class="{{ $department['icon'] }} text-2xl text-{{ $department['color'] }}-600"></i>
                            </div>
                            <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ $department['name'] }}</h3>
                            <p class="text-gray-600">{{ $department['description'] }}</p>
                        </div>
                    @endforeach
                @else
                    <!-- Default departments if not passed from controller -->
                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-quran text-2xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.qirat') }}</h3>
                        <p class="text-gray-600">{{ __('dept.qirat.desc') }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-pink-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-child text-2xl text-pink-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.child') }}</h3>
                        <p class="text-gray-600">{{ __('dept.child.desc') }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-users text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.youth') }}</h3>
                        <p class="text-gray-600">{{ __('dept.youth.desc') }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-music text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.music') }}</h3>
                        <p class="text-gray-600">{{ __('dept.music.desc') }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-theater-masks text-2xl text-red-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.theatre') }}</h3>
                        <p class="text-gray-600">{{ __('dept.theatre.desc') }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card-hover border border-gray-100">
                        <div class="w-16 h-16 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="fas fa-microphone text-2xl text-yellow-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-saimum-dark mb-3">{{ __('dept.recitation') }}</h3>
                        <p class="text-gray-600">{{ __('dept.recitation.desc') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-saimum-dark text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">{{ __('stats.heading') }}</h2>
                <p class="text-gray-300 text-lg">{{ __('stats.subheading') }}</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl md:text-6xl font-bold text-saimum-orange mb-2">১৯৭৮</div>
                    <div class="text-lg text-gray-300">{{ __('stats.established') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-6xl font-bold text-saimum-orange mb-2">১০০+</div>
                    <div class="text-lg text-gray-300">{{ __('stats.albums') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-6xl font-bold text-saimum-orange mb-2">২৯</div>
                    <div class="text-lg text-gray-300">{{ __('stats.directors') }}</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-6xl font-bold text-saimum-orange mb-2">৪৭+</div>
                    <div class="text-lg text-gray-300">{{ __('stats.years') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-20 bg-saimum-orange">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">{{ __('cta.join_heading') }}</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">{{ __('cta.join_text') }}</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('application') }}" class="bg-white text-saimum-orange px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">{{ __('cta.apply_now') }}</a>
                <a href="{{ route('contact') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-saimum-orange transition-colors">{{ __('cta.contact_us') }}</a>
            </div>
        </div>
    </section>
@endsection