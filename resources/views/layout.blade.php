<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'সাইমুম শিল্পীগোষ্ঠী' }}</title>
    <meta name="description" content="১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন সাইমুম শিল্পীগোষ্ঠী">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'bengali': ['Noto Sans Bengali', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif']
                    },
                    colors: {
                        'saimum-orange': '#FF6B35',
                        'saimum-dark': '#1F2937',
                        'saimum-light': '#F9FAFB'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Noto Sans Bengali', 'Inter', sans-serif;
        }
        
        .hero-slide {
            transition: opacity 0.5s ease-in-out;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.6s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.2);
        }
    </style>
</head>
<body class="bg-white">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 bg-white/95 backdrop-blur-sm shadow-sm z-50">
        <nav class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo and Title -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-saimum-orange rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" viewBox="0 0 100 100" fill="currentColor">
                            <path d="M50 10 L80 30 L80 70 L50 90 L20 70 L20 30 Z M40 30 L40 70 L60 70 L60 50 L50 50 L50 40 L70 40"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-saimum-dark">সাইমুম শিল্পীগোষ্ঠী</h1>
                        <p class="text-sm text-gray-600 hidden sm:block">Saimum Shilpigosthi</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('home') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.home') }}</a>
                    <a href="{{ route('about') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('about') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.about') }}</a>
                    <a href="{{ route('notices') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('notices') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.notices') }}</a>
                    <a href="{{ route('application') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('application') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.application') }}</a>
                    <a href="{{ route('status') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('status') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('status.title') }}</a>
                    <a href="{{ route('contact') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('contact') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.contact') }}</a>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">@csrf
                            <button type="submit" class="text-saimum-dark hover:text-red-600 transition-colors">{{ __('auth.logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('login') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('auth.login.button') }}</a>
                    @endauth
                </div>

                <!-- Language Switch & Mobile Menu -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-gray-100 rounded-lg p-1">
                            <a href="{{ route('lang.switch','bn') }}" class="px-3 py-1 text-sm rounded-md {{ app()->getLocale() === 'bn' ? 'bg-saimum-orange text-white' : 'text-gray-600 hover:text-saimum-orange' }}">{{ __('lang.bn') }}</a>
                            <a href="{{ route('lang.switch','en') }}" class="px-3 py-1 text-sm rounded-md {{ app()->getLocale() === 'en' ? 'bg-saimum-orange text-white' : 'text-gray-600 hover:text-saimum-orange' }}">{{ __('lang.en') }}</a>
                        </div>
                    <button class="lg:hidden p-2" id="mobile-menu-btn">
                        <i class="fas fa-bars text-saimum-dark"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="lg:hidden mt-4 pb-4 border-t hidden" id="mobile-menu">
                <div class="flex flex-col space-y-3 pt-4">
                    <a href="{{ route('home') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('home') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.home') }}</a>
                    <a href="{{ route('about') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('about') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.about') }}</a>
                    <a href="{{ route('notices') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('notices') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.notices') }}</a>
                    <a href="{{ route('application') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('application') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.application') }}</a>
                    <a href="{{ route('status') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('status') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('status.title') }}</a>
                    <a href="{{ route('contact') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('contact') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('nav.contact') }}</a>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">@csrf
                            <button type="submit" class="text-saimum-dark hover:text-red-600 transition-colors text-left">{{ __('auth.logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-saimum-dark hover:text-saimum-orange transition-colors {{ request()->routeIs('login') ? 'text-saimum-orange font-semibold' : '' }}">{{ __('auth.login.button') }}</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-saimum-dark text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-12">
                <!-- Organization Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-saimum-orange rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" viewBox="0 0 100 100" fill="currentColor">
                                <path d="M50 10 L80 30 L80 70 L50 90 L20 70 L20 30 Z M40 30 L40 70 L60 70 L60 50 L50 50 L50 40 L70 40"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">সাইমুম শিল্পীগোষ্ঠী</h3>
                            <p class="text-sm text-gray-300">Saimum Shilpigosthi</p>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        ১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন। 
                        ইসলামি মূল্যবোধের ভিত্তিতে সাংস্কৃতিক কর্মকাণ্ড পরিচালনা করি।
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-saimum-orange rounded-full flex items-center justify-center hover:bg-orange-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-saimum-orange rounded-full flex items-center justify-center hover:bg-orange-600 transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-saimum-orange rounded-full flex items-center justify-center hover:bg-orange-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-xl font-bold mb-6">{{ __('footer.quick_links') }}</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('nav.home') }}</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('nav.about') }}</a></li>
                        <li><a href="{{ route('application') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('nav.application') }}</a></li>
                        <li><a href="{{ route('notices') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('nav.notices') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('nav.contact') }}</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-300 hover:text-saimum-orange transition-colors">{{ __('auth.login.button') }}</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-xl font-bold mb-6">যোগাযোগ</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-saimum-orange mt-1"></i>
                            <p class="text-gray-300">মিজান টাওয়ার, মগবাজার, ঢাকা, বাংলাদেশ</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-saimum-orange"></i>
                            <p class="text-gray-300">+880-XXXX-XXXXXX</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-saimum-orange"></i>
                            <p class="text-gray-300">info@saimum.org</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center">
                <p class="text-gray-400">© 2025 {{ __('nav.home') }} | {{ __('footer.rights') }}</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Hero slideshow
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        
        function nextSlide() {
            if (slides.length > 0) {
                slides[currentSlide].style.opacity = '0';
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].style.opacity = '0.9';
            }
        }

        if (slides.length > 0) {
            setInterval(nextSlide, 4000);
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>