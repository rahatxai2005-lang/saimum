    <!-- Footer -->
    <footer class="bg-saimum-dark text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-12">
                <!-- Organization Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center p-2">
                            <img src="images/logo.png" alt="সাইমুম শিল্পীগোষ্ঠী লোগো" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold" data-lang-key="org-name">সাইমুম শিল্পীগোষ্ঠী</h3>
                            <p class="text-sm text-gray-300">Saimum Shilpigosthi</p>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6 leading-relaxed" data-lang-key="footer-desc">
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
                    <h3 class="text-xl font-bold mb-6" data-lang-key="quick-links">কুইক লিংক</h3>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="home">হোম</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="footer-about">আমাদের সম্পর্কে</a></li>
                        <li><a href="#admission" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="footer-admission">ভর্তির আবেদন</a></li>
                        <li><a href="#notice" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="footer-notice">নোটিস বোর্ড</a></li>
                        <li><a href="#contact" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="contact">যোগাযোগ</a></li>
                        <li><a href="#login" class="text-gray-300 hover:text-saimum-orange transition-colors" data-lang-key="footer-login">লগইন</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-xl font-bold mb-6" data-lang-key="contact">যোগাযোগ</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-saimum-orange mt-1"></i>
                            <p class="text-gray-300" data-lang-key="contact-address">ঢাকা, বাংলাদেশ</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-saimum-orange"></i>
                            <p class="text-gray-300">+880-XXXX-XXXXXX</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-saimum-orange"></i>
                            <p class="text-gray-300">info@saimumshilpigosthi.org</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center">
                <p class="text-gray-400" data-lang-key="copyright">
                    © ২০২৫ সাইমুম শিল্পীগোষ্ঠী। সকল অধিকার সংরক্ষিত।
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Language switching functionality
        let currentLang = localStorage.getItem('language') || 'bn';
        
        const translations = {
            bn: {
                'home': 'হোম',
                'about': 'সম্পর্কে',
                'notice': 'নোটিস',
                'application': 'আবেদন',
                'status': 'স্ট্যাটাস চেক',
                'contact': 'যোগাযোগ',
                'welcome': 'সাইমুম শিল্পীগোষ্ঠীতে আপনাকে স্বাগতম',
                'motto1': 'শিল্পী গায়ক নয় তোমাদের আসল পরিচয়',
                'motto2': 'আল কুরআনের কর্মী মোরা বিপ্লবী নির্ভয়',
                'description': '১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন',
                'about-title': 'সাইমুম শিল্পীগোষ্ঠী সম্পর্কে',
                'about-desc1': 'সাইমুম শিল্পীগোষ্ঠী ১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের একটি অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন। আমরা ইসলামি মূল্যবোধের ভিত্তিতে সাংস্কৃতিক কর্মকাণ্ড পরিচালনা করে থাকি এবং সমাজে ইতিবাচক পরিবর্তন আনতে কাজ করছি।',
                'about-desc2': 'আমাদের লক্ষ্য হলো ইসলামি সংস্কৃতির বিকাশ ও প্রসার ঘটানো এবং নতুন প্রজন্মকে সুস্থ সাংস্কৃতিক চর্চায় উদ্বুদ্ধ করা।',
                'learn-more': 'আরও জানুন',
                'tradition-years': '৪৭+ বছরের ঐতিহ্য',
                'tradition-desc': 'বাংলাদেশের ইসলামি সাংস্কৃতিক আন্দোলনের পথপ্রদর্শক',
                'departments-title': 'আমাদের বিভাগসমূহ',
                'departments-subtitle': 'বিভিন্ন সাংস্কৃতিক শাখায় আমাদের কার্যক্রম',
                'dept-qirat': 'কিরাত বিভাগ',
                'dept-qirat-desc': 'পবিত্র কুরআন তিলাওয়াতের সুমধুর শিল্পকলা চর্চা ও শিক্ষা প্রদান।',
                'dept-child': 'শিশু বিভাগ',
                'dept-child-desc': 'শিশুদের সাংস্কৃতিক প্রতিভা বিকাশ ও ইসলামি মূল্যবোধ শিক্ষা।',
                'dept-youth': 'কিশোর বিভাগ',
                'dept-youth-desc': 'কিশোর-তরুণদের সুস্থ সাংস্কৃতিক চর্চা ও নেতৃত্ব বিকাশ।',
                'dept-music': 'সংগীত বিভাগ',
                'dept-music-desc': 'ইসলামি গান ও সুরের মাধ্যমে মানুষের হৃদয়ে পৌঁছানো।',
                'dept-theatre': 'থিয়েটার বিভাগ',
                'dept-theatre-desc': 'নাটক ও অভিনয়ের মাধ্যমে সামাজিক সচেতনতা বৃদ্ধি।',
                'dept-recitation': 'আবৃত্তি ও উপস্থাপনা বিভাগ',
                'dept-recitation-desc': 'কবিতা আবৃত্তি ও মঞ্চ উপস্থাপনার শিল্পকলা চর্চা।',
                'stats-title': 'আমাদের গর্বের পরিসংখ্যান',
                'stats-subtitle': '৪৭ বছরের সফল যাত্রায় আমাদের অর্জনসমূহ',
                'stat-established': 'প্রতিষ্ঠিত',
                'stat-albums': 'অ্যালবাম',
                'stat-directors': 'পরিচালক',
                'stat-years': 'বছর',
                'cta-title': 'সাইমুম শিল্পীগোষ্ঠীর সাথে যুক্ত হন',
                'cta-subtitle': 'ইসলামি সংস্কৃতির পথে এগিয়ে চলুন। আমাদের সাথে যুক্ত হয়ে আপনার প্রতিভার বিকাশ ঘটান।',
                'btn-apply': 'এখনই আবেদন করুন',
                'btn-contact': 'যোগাযোগ করুন',
                'btn-about': 'আমাদের সম্পর্কে জানুন',
                'org-name': 'সাইমুম শিল্পীগোষ্ঠী',
                'footer-desc': '১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন। ইসলামি মূল্যবোধের ভিত্তিতে সাংস্কৃতিক কর্মকাণ্ড পরিচালনা করি।',
                'quick-links': 'কুইক লিংক',
                'footer-about': 'আমাদের সম্পর্কে',
                'footer-admission': 'ভর্তির আবেদন',
                'footer-notice': 'নোটিস বোর্ড',
                'footer-login': 'লগইন',
                'contact-address': 'ঢাকা, বাংলাদেশ',
                'copyright': '© ২০২৫ সাইমুম শিল্পীগোষ্ঠী। সকল অধিকার সংরক্ষিত।'
            },
            en: {
                'home': 'Home',
                'about': 'About',
                'notice': 'Notice',
                'application': 'Application',
                'status': 'Status Check',
                'contact': 'Contact',
                'welcome': 'Welcome to Saimum Shilpigosthi',
                'motto1': 'Artists and singers are not your real identity',
                'motto2': 'We are workers of the Quran, revolutionaries fearless',
                'description': 'Bangladesh\'s pioneer Islamic cultural organization established in 1978',
                'about-title': 'About Saimum Shilpigosthi',
                'about-desc1': 'Saimum Shilpigosthi is a pioneering Islamic cultural organization of Bangladesh established in 1978. We conduct cultural activities based on Islamic values and work to bring positive changes in society.',
                'about-desc2': 'Our goal is to develop and spread Islamic culture and inspire the new generation to engage in healthy cultural practices.',
                'learn-more': 'Learn More',
                'tradition-years': '47+ Years of Tradition',
                'tradition-desc': 'Pioneer of Islamic cultural movement in Bangladesh',
                'departments-title': 'Our Departments',
                'departments-subtitle': 'Our programs in various cultural branches',
                'dept-qirat': 'Qirat Department',
                'dept-qirat-desc': 'Practice and teaching of the melodious art of Holy Quran recitation.',
                'dept-child': 'Child Department',
                'dept-child-desc': 'Developing children\'s cultural talents and teaching Islamic values.',
                'dept-youth': 'Youth Department',
                'dept-youth-desc': 'Healthy cultural practice and leadership development for teenagers.',
                'dept-music': 'Music Department',
                'dept-music-desc': 'Reaching people\'s hearts through Islamic songs and melodies.',
                'dept-theatre': 'Theatre Department',
                'dept-theatre-desc': 'Increasing social awareness through drama and acting.',
                'dept-recitation': 'Recitation & Presentation Department',
                'dept-recitation-desc': 'Practice of poetry recitation and stage presentation arts.',
                'stats-title': 'Our Proud Statistics',
                'stats-subtitle': 'Our achievements in 47 years of successful journey',
                'stat-established': 'Established',
                'stat-albums': 'Albums',
                'stat-directors': 'Directors',
                'stat-years': 'Years',
                'cta-title': 'Join Saimum Shilpigosthi',
                'cta-subtitle': 'Move forward on the path of Islamic culture. Join us and develop your talents.',
                'btn-apply': 'Apply Now',
                'btn-contact': 'Contact Us',
                'btn-about': 'Learn About Us',
                'org-name': 'Saimum Shilpigosthi',
                'footer-desc': 'Bangladesh\'s premier Islamic cultural organization established in 1978. We conduct cultural activities based on Islamic values.',
                'quick-links': 'Quick Links',
                'footer-about': 'About Us',
                'footer-admission': 'Admission Application',
                'footer-notice': 'Notice Board',
                'footer-login': 'Login',
                'contact-address': 'Dhaka, Bangladesh',
                'copyright': '© 2025 Saimum Shilpigosthi. All rights reserved.'
            }
        };
        
        function updateLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('language', lang);
            
            // Update language buttons
            document.getElementById('lang-bn').className = lang === 'bn' ? 
                'px-3 py-1 text-sm bg-saimum-orange text-white rounded-md' : 
                'px-3 py-1 text-sm text-gray-600 hover:text-saimum-orange';
            document.getElementById('lang-en').className = lang === 'en' ? 
                'px-3 py-1 text-sm bg-saimum-orange text-white rounded-md' : 
                'px-3 py-1 text-sm text-gray-600 hover:text-saimum-orange';
            
            // Update text content
            document.querySelectorAll('[data-lang-key]').forEach(element => {
                const key = element.getAttribute('data-lang-key');
                if (translations[lang] && translations[lang][key]) {
                    element.textContent = translations[lang][key];
                }
            });
            
            // Update HTML lang attribute
            document.documentElement.lang = lang;
        }
        
        // Initialize language on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateLanguage(currentLang);
            
            // Language switch event listeners
            document.getElementById('lang-bn').addEventListener('click', () => updateLanguage('bn'));
            document.getElementById('lang-en').addEventListener('click', () => updateLanguage('en'));
        });

        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Hero slideshow
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        
        function nextSlide() {
            slides[currentSlide].style.opacity = '0';
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].style.opacity = '0.9';
        }

        setInterval(nextSlide, 4000);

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