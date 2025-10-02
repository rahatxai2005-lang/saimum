# সাইমুম শিল্পীগোষ্ঠী ওয়েবসাইট

[![Laravel](https://img.shields.io/badge/Laravel-9.x-red.svg)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.x-blue.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

একটি আধুনিক, রেসপনসিভ ওয়েবসাইট সাইমুম শিল্পীগোষ্ঠীর জন্য - বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন।

## বৈশিষ্ট্যসমূহ

- ✅ **Laravel Framework** - শক্তিশালী PHP ফ্রেমওয়ার্ক
- ✅ **Responsive Design** - সকল ডিভাইসে সুন্দর প্রদর্শন
- ✅ **Bilingual Support** - বাংলা ও ইংরেজি ভাষা সাপোর্ট
- ✅ **Modern UI** - Tailwind CSS দিয়ে আধুনিক ইন্টারফেস
- ✅ **SVG Icons** - দ্রুত লোডিং এবং স্কেলেবল আইকন
- ✅ **Hero Section** - আকর্ষণীয় স্লাইডশো
- ✅ **Department Cards** - বিভিন্ন বিভাগের তথ্য
- ✅ **Mobile-First** - মোবাইল-বান্ধব ডিজাইন

## প্রকল্প সম্পর্কে

**সাইমুম শিল্পীগোষ্ঠী** ১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের একটি অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন। এই ওয়েবসাইটটি সংগঠনের:
# সাইমুম শিল্পীগোষ্ঠী ওয়েবসাইট

[![Laravel](https://img.shields.io/badge/Laravel-9.x-red.svg)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.x-blue.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

একটি আধুনিক, রেসপনসিভ ওয়েবসাইট সাইমুম শিল্পীগোষ্ঠীর জন্য - বাংলাদেশের অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন।

## বৈশিষ্ট্যসমূহ

- ✅ **Laravel Framework** - শক্তিশালী PHP ফ্রেমওয়ার্ক
- ✅ **Responsive Design** - সকল ডিভাইসে সুন্দর প্রদর্শন
- ✅ **Bilingual Support** - বাংলা ও ইংরেজি ভাষা সাপোর্ট
- ✅ **Modern UI** - Tailwind CSS দিয়ে আধুনিক ইন্টারফেস
- ✅ **SVG Icons** - দ্রুত লোডিং এবং স্কেলেবল আইকন
- ✅ **Hero Section** - আকর্ষণীয় স্লাইডশো
- ✅ **Department Cards** - বিভিন্ন বিভাগের তথ্য
- ✅ **Mobile-First** - মোবাইল-বান্ধব ডিজাইন

## প্রকল্প সম্পর্কে

**সাইমুম শিল্পীগোষ্ঠী** ১৯৭৮ সালে প্রতিষ্ঠিত বাংলাদেশের একটি অগ্রণী ইসলামি সাংস্কৃতিক সংগঠন। এই ওয়েবসাইটটি সংগঠনের:

- ইতিহাস ও ঐতিহ্য
- বিভিন্ন বিভাগের কার্যক্রম
- আবেদন ও যোগাযোগের মাধ্যম
- নোটিস ও ঘোষণা

প্রদর্শনের জন্য তৈরি করা হয়েছে।

## ইনস্টলেশন

### প্রয়োজনীয় সফটওয়্যার

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Web Server (Apache/Nginx)

### ধাপসমূহ

1. **প্রকল্প ক্লোন করুন**
   ```bash
   git clone https://github.com/yourusername/saimum-website.git
   cd saimum-website
   ```

2. **Dependencies ইনস্টল করুন**
   ```bash
   composer install
   npm install
   ```

3. **Environment সেটআপ**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **ডেটাবেস কনফিগারেশন**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=saimum_website
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **ডেটাবেস মাইগ্রেশন**
   ```bash
   php artisan migrate
   ```

6. **সার্ভার চালু করুন**
   ```bash
   php artisan serve
   ```

## XAMPP এ চালানো

XAMPP ব্যবহারকারীরা নিম্নলিখিত ধাপগুলি অনুসরণ করুন:

1. প্রকল্পটি `C:\xampp\htdocs\` ফোল্ডারে রাখুন
2. XAMPP Control Panel থেকে Apache এবং MySQL চালু করুন
3. `http://localhost/Saimum-V1/index.html` এ যান

### Laravel সার্ভার চালানোর জন্য:
```bash
cd C:\xampp\htdocs\Saimum-V1
php -S localhost:8000 -t .
```

## ফাইল কাঠামো

```
Saimum-V1/
├── app/                    # Laravel Application
│   └── Http/
│       └── Controllers/    # Controllers
├── config/                 # Configuration files
├── resources/             
│   └── views/             # Blade templates
├── routes/                # Route definitions
├── images/                # Images & SVG files
├── index.html            # Static homepage
├── composer.json         # PHP dependencies
└── README.md            # This file
```

## উপাদানসমূহ

### হোম পেজ
- **Hero Section**: স্লাইডশো সহ স্বাগত বার্তা
- **About Section**: সংগঠন পরিচিতি
- **Departments**: বিভিন্ন বিভাগের কার্ড
- **Statistics**: পরিসংখ্যান প্রদর্শন

### বিভাগসমূহ
- কিরাত বিভাগ
- শিশু বিভাগ
- কিশোর বিভাগ
- সংগীত বিভাগ
- থিয়েটার বিভাগ
- আবৃত্তি ও উপস্থাপনা বিভাগ

### ভাষা সাপোর্ট
- বাংলা (প্রাথমিক)
- English (সেকেন্ডারি)

## অতিরিক্ত কনফিগারেশন (নতুন যোগ)

নিম্নোক্ত স্ট্যান্ডার্ড Laravel কনফিগ ফাইলগুলো এই রিপোজিটরিতে যোগ করা হয়েছে (মূল ইনিশিয়াল সেটআপে অনুপস্থিত ছিল):

- `config/session.php` – সেশন কনফিগ (CookieServiceProvider এর null সমস্যা সমাধান)
- `config/cache.php` – বিভিন্ন cache driver (file ডিফল্ট)
- `config/filesystems.php` – local & public ডিস্ক, ভবিষ্যৎ S3 ইন্টিগ্রেশনের scaffold
- `config/queue.php` – sync, database, redis queue সেটআপ
- `config/mail.php` – SMTP / log mailer সেটআপ
- `config/broadcasting.php` – pusher / redis / log ড্রাইভার
- `config/services.php` – mailgun / postmark / ses credentials placeholder

### সেশন টেবিল সক্ষম করা

ফাইল: `database/migrations/007_create_sessions_table.php`

`.env` এ:
```
SESSION_DRIVER=file   # database করতে চাইলে database মাইগ্রেশন চালিয়ে পরিবর্তন করুন
```

যদি database driver ব্যবহার করতে চান:
```
SESSION_DRIVER=database
php artisan migrate
```

## ব্যবহৃত প্রযুক্তি

- **Backend**: Laravel 9.x (PHP 8.0 compatible)
- **Frontend**: Tailwind CSS
- **Icons**: Font Awesome
- **Fonts**: Google Fonts (Noto Sans Bengali, Inter)
- **Database**: MySQL
- **Version Control**: Git

## অবদান

এই প্রকল্পে অবদান রাখতে চাইলে:

1. প্রকল্পটি Fork করুন
2. একটি নতুন branch তৈরি করুন (`git checkout -b feature/AmazingFeature`)
3. আপনার পরিবর্তনগুলি commit করুন (`git commit -m 'Add some AmazingFeature'`)
4. Branch এ push করুন (`git push origin feature/AmazingFeature`)
5. একটি Pull Request তৈরি করুন

## লাইসেন্স

এই প্রকল্পটি MIT License এর অধীনে লাইসেন্সকৃত। বিস্তারিত জানতে [LICENSE](LICENSE) ফাইলটি দেখুন।

## যোগাযোগ

- **ওয়েবসাইট**: [https://saimum.org](https://saimum.org)
- **ইমেইল**: info@saimum.org
- **ঠিকানা**: মিজান টাওয়ার, মগবাজার, ঢাকা, বাংলাদেশ

---

**সাইমুম শিল্পীগোষ্ঠী** - "শিল্পী গায়ক নয় তোমাদের আসল পরিচয়, আল কুরআনের কর্মী মোরা বিপ্লবী নির্ভয়"