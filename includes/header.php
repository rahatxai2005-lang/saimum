<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'সাইমুম শিল্পীগোষ্ঠী'; ?></title>
    <meta name="description" content="১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন সাইমুম শিল্পীগোষ্ঠী">
    <link rel="icon" type="image/svg+xml" href="images/logo.svg">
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
                    <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                        <img src="images/logo.png" alt="সাইমুম শিল্পীগোষ্ঠী লোগো" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-saimum-dark">সাইমুম শিল্পীগোষ্ঠী</h1>
                        <p class="text-sm text-gray-600 hidden sm:block">Saimum Shilpigosthi</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="home.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'home') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="home">হোম</a>
                    <a href="about.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'about') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="about">সম্পর্কে</a>
                    <a href="notices.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'notices') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="notice">নোটিস</a>
                    <a href="application.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'application') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="application">আবেদন</a>
                    <a href="status.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'status') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="status">স্ট্যাটাস চেক</a>
                    <a href="contact.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'contact') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="contact">যোগাযোগ</a>
                </div>

                <!-- Language Switch & Mobile Menu -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-gray-100 rounded-lg p-1">
                        <button id="lang-bn" class="px-3 py-1 text-sm bg-saimum-orange text-white rounded-md">বাংলা</button>
                        <button id="lang-en" class="px-3 py-1 text-sm text-gray-600 hover:text-saimum-orange">English</button>
                    </div>
                    <button class="lg:hidden p-2" id="mobile-menu-btn">
                        <i class="fas fa-bars text-saimum-dark"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="lg:hidden mt-4 pb-4 border-t hidden" id="mobile-menu">
                <div class="flex flex-col space-y-3 pt-4">
                    <a href="home.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'home') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="home">হোম</a>
                    <a href="about.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'about') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="about">সম্পর্কে</a>
                    <a href="notices.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'notices') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="notice">নোটিস</a>
                    <a href="application.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'application') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="application">আবেদন</a>
                    <a href="status.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'status') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="status">স্ট্যাটাস চেক</a>
                    <a href="contact.php" class="text-saimum-dark hover:text-saimum-orange transition-colors <?php echo (isset($current_page) && $current_page === 'contact') ? 'text-saimum-orange font-semibold' : ''; ?>" data-lang-key="contact">যোগাযোগ</a>
                </div>
            </div>
        </nav>
    </header>