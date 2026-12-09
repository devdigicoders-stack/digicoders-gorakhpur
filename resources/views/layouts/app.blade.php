<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-T2GYG3DLRH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-T2GYG3DLRH');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/favicon.png') }}">

    <!-- Gorakhpur Best SEO Optimized Meta Tags -->

    <title>
        {{ strip_tags(isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Best Summer Training in Gorakhpur | Industrial Training, Internship & Software Development Company | DigiCoders Technologies Pvt. Ltd.') }}
    </title>

    <meta name="title"
        content="{{ strip_tags(isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Best Summer Training in Gorakhpur | Industrial Training, Internship & Software Development Company | DigiCoders Technologies Pvt. Ltd.') }}">

    <meta name="description"
        content="{{ strip_tags(isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'DigiCoders Technologies Pvt. Ltd. is the No.1 IT Training Institute & Software Development Company in Gorakhpur offering Summer Training, Winter Training, Industrial Training, Internship, Apprenticeship, Live Projects and Professional Courses in Python, Java, PHP, Laravel, MERN Stack, React JS, Android, Data Science, AI, Machine Learning, Web Development, Digital Marketing and Full Stack Development with Certificate, Placement Assistance and Real-Time Projects.') }}">

    <meta name="keywords" content="{{ isset($seo) && !empty($seo->meta_keywords) ? $seo->meta_keywords : 'best summer training in gorakhpur, best industrial training in gorakhpur, best internship in gorakhpur, best software development company in gorakhpur, best IT company in gorakhpur, best computer institute in gorakhpur, best coding institute in gorakhpur, best programming institute in gorakhpur, python training in gorakhpur, python internship gorakhpur, java training in gorakhpur, java internship gorakhpur, php training in gorakhpur, php laravel training gorakhpur, laravel internship gorakhpur, mern stack training gorakhpur, full stack development course gorakhpur, react js training gorakhpur, node js training gorakhpur, android training gorakhpur, web development course gorakhpur, web designing course gorakhpur, digital marketing training gorakhpur, data science training gorakhpur, machine learning course gorakhpur, artificial intelligence training gorakhpur, software internship gorakhpur, industrial internship gorakhpur, apprenticeship training gorakhpur, summer internship for btech students, summer training for bca students, summer training for mca students, summer training for diploma cs students, industrial training for cs students, live project training gorakhpur, 6 weeks summer training, 6 months industrial training, best internship company near gida gorakhpur, best training institute near gida, internship with certificate gorakhpur, placement training gorakhpur, software company internship gorakhpur, best IT internship in UP, best coding classes in gorakhpur, DigiCoders Technologies, DigiCoders Technologies Pvt Ltd, DigiCoders Gorakhpur, IT Training Institute GIDA Gorakhpur, software company GIDA Gorakhpur' }}">

    <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">

    <meta name="author" content="DigiCoders Technologies Pvt. Ltd.">

    <meta name="geo.region" content="IN-UP">
    <meta name="geo.placename" content="Gorakhpur">
    <meta name="geo.position" content="26.708573;83.376822">
    <meta name="ICBM" content="26.708573,83.376822">

    @php
        $resolvedCanonical = !empty($canonicalUrl) ? $canonicalUrl : (!empty($seo->canonical_url) ? $seo->canonical_url : request()->url());
        if (str_starts_with($resolvedCanonical, 'http://')) {
            $resolvedCanonical = 'https://' . substr($resolvedCanonical, 7);
        }
    @endphp
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    <!-- Open Graph -->

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="DigiCoders Technologies">
    <meta property="og:title"
        content="{{ isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Best Summer Training & Internship Institute in Gorakhpur | DigiCoders Technologies' }}">

    <meta property="og:description"
        content="{{ isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Join No.1 IT Training Institute in Gorakhpur for Summer Training, Internship, Industrial Training and Live Projects in Python, Java, PHP, Laravel, MERN Stack, Android, AI and Data Science with Placement Assistance.' }}">

    <meta property="og:image" content="{{ isset($seo) && !empty($seo->og_image) ? (str_starts_with($seo->og_image, 'http') ? $seo->og_image : asset($seo->og_image)) : asset('assets/images/logo-square.png') }}">

    <meta property="og:url" content="{{ request()->url() }}">

    <meta property="og:locale" content="en_IN">

    <!-- Twitter -->

    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:title" content="{{ isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'Best Summer Training & Internship in Gorakhpur | DigiCoders Technologies' }}">

    <meta name="twitter:description"
        content="{{ isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'Professional Summer Training, Internship, Industrial Training, Apprenticeship and Software Development Services in Gorakhpur with Live Projects & Placement Support.' }}">

    <meta name="twitter:image" content="{{ isset($seo) && !empty($seo->og_image) ? (str_starts_with($seo->og_image, 'http') ? $seo->og_image : asset($seo->og_image)) : asset('assets/images/logo-square.png') }}">

    <!-- Extra SEO -->

    <meta name="theme-color" content="#0d6efd">

    <meta name="language" content="English">

    <meta name="distribution" content="global">

    <meta name="rating" content="general">

    <meta name="revisit-after" content="1 days">

    <meta name="coverage" content="Worldwide">

    <meta name="target" content="Students, B.Tech, BCA, MCA, Diploma, IT Professionals">

    <meta name="subject" content="Summer Training, Internship, Industrial Training, Software Development">

    <meta name="classification" content="Education, IT Training, Internship, Software Development">

    <meta name="copyright" content="DigiCoders Technologies Pvt. Ltd.">

    <meta name="reply-to" content="digicoderstech@gmail.com">

    <!-- Preconnect & DNS Prefetch for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Stylesheets (CDN for fast delivery & caching) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Avoid FOUC (Flash of Unthemed Content) by checking theme early -->
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Schema.org JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "{{ '@context' }}": "https://schema.org",
        "{{ '@type' }}": "Organization",
        "name": "DigiCoders Technologies Pvt. Ltd.",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/images/logo.png') }}",
        "contactPoint": {
            "{{ '@type' }}": "ContactPoint",
            "telephone": "9801017529",
            "contactType": "customer service",
            "areaServed": "IN",
            "availableLanguage": "English, Hindi"
        },
        "sameAs": [
            "https://www.facebook.com/DigiCodersTech/",
            "https://www.instagram.com/digicoderstech",
            "https://www.linkedin.com/company/digicoders/",
            "https://www.youtube.com/@digicoders",
            "https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l"
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "{{ '@context' }}": "https://schema.org",
        "{{ '@type' }}": "LocalBusiness",
        "name": "DigiCoders Technologies Pvt. Ltd.",
        "image": "{{ asset('assets/images/seo/home-og.webp') }}",
        "{{ '@id' }}": "{{ url('/') }}",
        "url": "{{ url('/') }}",
        "telephone": "9801017529",
        "address": {
            "{{ '@type' }}": "PostalAddress",
            "streetAddress": "INSIDE MAIN BUILDING, BUDDHA INSTITUTE OF TECHNOLOGY, CL-1, SECTOR-7, GIDA",
            "addressLocality": "Gorakhpur",
            "addressRegion": "UP",
            "postalCode": "273209",
            "addressCountry": "IN"
        },
        "geo": {
            "{{ '@type' }}": "GeoCoordinates",
            "latitude": 26.708573,
            "longitude": 83.376822
        },
        "openingHoursSpecification": {
            "{{ '@type' }}": "OpeningHoursSpecification",
            "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday"
            ],
            "opens": "08:00",
            "closes": "17:00"
        }
    }
    </script>
    @yield('additional_schema')
</head>

<body style="overflow: hidden;">

    <!-- Premium Page Preloader -->
    <div id="preloader">
        <div class="loader-content">
            <div class="loader-logo-wrap">
                <img src="{{ asset('assets/images/logo-square.png') }}" alt="DigiCoders Technologies Logo" title="DigiCoders Technologies Pvt. Ltd. Gorakhpur" class="loader-logo">
                <div class="loader-ring"></div>
                <div class="loader-ring-outer"></div>
            </div>
            <div class="loader-text">
                <span class="char" style="--i:1">D</span>
                <span class="char" style="--i:2">i</span>
                <span class="char" style="--i:3">g</span>
                <span class="char" style="--i:4">i</span>
                <span class="char" style="--i:5">{</span>
                <span class="char" style="--i:6; color: var(--secondary);">C</span>
                <span class="char" style="--i:7; color: var(--secondary);">o</span>
                <span class="char" style="--i:8; color: var(--secondary);">d</span>
                <span class="char" style="--i:9; color: var(--secondary);">e</span>
                <span class="char" style="--i:10; color: var(--secondary);">r</span>
                <span class="char" style="--i:11; color: var(--secondary);">s</span>
                <span class="char" style="--i:12">}</span>
            </div>
            <div class="loader-line-wrap">
                <div class="loader-line"></div>
            </div>
        </div>
    </div>

    <script>
        // Disable body scroll when preloader is active (safety layer)
        document.body.style.overflow = 'hidden';

        // Preloader fadeout logic
        window.addEventListener('load', function () {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('fade-out');
                setTimeout(() => {
                    preloader.style.display = 'none';
                    document.body.style.overflow = '';
                }, 600);
            }
        });

        // Safety fallback: auto-hide after 2.5 seconds
        setTimeout(function () {
            const preloader = document.getElementById('preloader');
            if (preloader && !preloader.classList.contains('fade-out')) {
                preloader.classList.add('fade-out');
                setTimeout(() => {
                    preloader.style.display = 'none';
                    document.body.style.overflow = '';
                }, 600);
            }
        }, 2500);
    </script>

    <!-- Animated background blobs -->
    <div class="bg-blob-container">
        <div class="bg-blob blob-1"></div>
        <div class="bg-blob blob-2"></div>
        <div class="bg-blob blob-3"></div>
    </div>

    <!-- Premium Topbar -->
    <div class="topbar-strip d-none d-lg-flex align-items-center">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <a href="tel:9801017529" class="topbar-link" title="Call DigiCoders Technologies">
                    <i class="bi bi-telephone-fill"></i>
                    +91-9801017529
                </a>
                <a href="tel:9198483820" class="topbar-link" title="Call DigiCoders Technologies">
                    <i class="bi bi-telephone-fill"></i>
                    +91-9198483820
                </a>
                <a href="mailto:digicoderstech@gmail.com" class="topbar-link" title="Email DigiCoders Technologies">
                    <i class="bi bi-envelope-fill"></i>
                    digicoderstech@gmail.com
                </a>
                <a href="https://maps.app.goo.gl/jbbN4Rq6fg9LEDBu8" target="_blank" rel="noopener noreferrer" class="topbar-link" title="Open DigiCoders Technologies Gorakhpur on Google Maps">
                    <i class="bi bi-geo-alt-fill text-primary"></i>
                    Gida, Gorakhpur, Uttar Pradesh
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="https://thedigicoders.com/registration" target="_blank" rel="noopener noreferrer" class="topbar-admission-badge text-decoration-none">
                    <span class="pulse-dot"></span>
                    Admissions Open for 2027
                </a>
                <div class="topbar-divider"></div>
                <div class="d-flex align-items-center gap-2">
                    <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" class="topbar-social-icon"
                        aria-label="Facebook" title="Follow DigiCoders Technologies on Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/digicoderstech" target="_blank" class="topbar-social-icon"
                        aria-label="Instagram" title="Follow DigiCoders Technologies on Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/digicoders/" target="_blank" class="topbar-social-icon"
                        aria-label="LinkedIn" title="Connect with DigiCoders Technologies on LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="https://www.youtube.com/@digicoders" target="_blank" class="topbar-social-icon"
                        aria-label="YouTube" title="Subscribe to DigiCoders Technologies YouTube Channel">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l" target="_blank"
                        class="topbar-social-icon topbar-social-whatsapp" aria-label="WhatsApp" title="Join DigiCoders Technologies WhatsApp Channel">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <!-- Theme Toggle in Topbar -->
                    <button type="button" class="theme-toggle-btn border-0 shadow-none bg-transparent ms-2 p-0"
                        id="theme-toggle" aria-label="Toggle dark/light mode" style="outline: none;">
                        <span id="theme-toggle-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Navigation Header -->
    <nav class="main-navbar sticky-top" id="mainNavbar">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- Logo -->
            <a class="navbar-brand-link d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="DigiCoders Technologies Logo" title="DigiCoders Technologies Pvt. Ltd. - Best Software & Training Institute Gorakhpur"
                    class="nav-logo logo-light">
                <img src="{{ asset('assets/images/logo-white.png') }}" alt="DigiCoders Technologies Logo" title="DigiCoders Technologies Pvt. Ltd. - Best Software & Training Institute Gorakhpur"
                    class="nav-logo logo-dark">
            </a>

            <!-- Desktop Nav Links -->
            <div class="d-none d-lg-flex align-items-center gap-1 main-nav-links">
                <a class="main-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                    href="{{ route('home') }}">Home</a>

                <!-- Courses Dropdown -->
                <div class="nav-dropdown-wrap">
                    <button class="main-nav-link dropdown-btn {{ request()->routeIs('courses.*') ? 'is-active' : '' }}">
                        Courses <i class="bi bi-chevron-down nav-chevron"></i>
                    </button>
                    <div class="nav-dropdown-panel">
                        <div class="nav-dropdown-header">Training Programs</div>
                        <!-- {{-- @forelse($globalCourses->take(5) as $c)
                            <a class="nav-dropdown-item" href="{{ route('courses.show', $c->slug) }}">
                                <span class="nav-dropdown-item-title">{{ $c->name }}</span>
                                <span class="nav-dropdown-item-sub">100% Practical Training</span>
                            </a>
                        @empty
                            <span class="nav-dropdown-item text-secondary">No courses listed</span>
                        @endforelse --}} -->
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/vocationaltraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Vocational Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/summertraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Summer Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/wintertraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Winter Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/industrialtraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Industrial Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/apprenticeshiptraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Apprenticeship Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/internshiptraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Internship Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/projecttraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Project Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/syllabustraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Syllabus Training</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/home/facultytraining"
                            target="_blank" rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Faculty Training</span>
                        </a>
                    </div>
                </div>

                <!-- Company Dropdown -->
                <div class="nav-dropdown-wrap">
                    <button class="main-nav-link dropdown-btn">
                        Company <i class="bi bi-chevron-down nav-chevron"></i>
                    </button>
                    <div class="nav-dropdown-panel">
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/about" target="_blank"
                            rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">About Us</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/our-expert" target="_blank"
                            rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Our Expert</span>
                        </a>
                        <a class="nav-dropdown-item" href="https://thedigicoders.com/gallery" target="_blank"
                            rel="noopener noreferrer">
                            <span class="nav-dropdown-item-title">Gallery</span>
                        </a>
                        <a class="nav-dropdown-item" href="{{ route('blogs.index') }}">
                            <span class="nav-dropdown-item-title">Blogs</span>
                        </a>
                    </div>
                </div>

                <a class="main-nav-link {{ request()->routeIs('team') ? 'is-active' : '' }}"
                    href="https://thedigicoders.com/registration" target="_blank"
                    rel="noopener noreferrer">Registration</a>
                <a class="main-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}"
                    href="https://thedigicoders.com/placement" target="_blank" rel="noopener noreferrer">Placements</a>
                <a class="main-nav-link {{ request()->routeIs('blogs.*') ? 'is-active' : '' }}"
                    href="{{ route('blogs.index') }}">Blogs</a>
                <a class="main-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}"
                    href="https://thedigicoders.com/contact" target="_blank" rel="noopener noreferrer">Contact</a>
            </div>

            <!-- Right Actions -->
            <div class="d-none d-lg-flex align-items-center gap-2">
                <a href="https://thedigicoders.com/verify-certificate" target="_blank" rel="noopener noreferrer"
                    class="nav-btn nav-btn-orange" style="text-decoration:none;">Verify Certificate</a>
                <a href="https://thedigicoders.com/public/assets/images/DigiCoders_2026_Training_Brochure.pdf"
                    target="_blank" rel="noopener noreferrer" class="nav-btn nav-btn-blue"
                    style="text-decoration:none;">Download
                    Syllabus</a>
            </div>

            <!-- Mobile Toggler -->
            <button class="mobile-toggler d-lg-none border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#mobileNav" aria-controls="mobileNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- Mobile Nav -->
        <div class="collapse" id="mobileNav">
            <div class="container mobile-nav-body">
                <a class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                    href="{{ route('home') }}">Home</a>

                <!-- Courses Dropdown for Mobile -->
                <div class="mobile-nav-dropdown">
                    <button class="mobile-nav-link mobile-nav-dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCoursesCollapse" aria-expanded="false" aria-controls="mobileCoursesCollapse">
                        Courses <i class="bi bi-chevron-down mobile-chevron"></i>
                    </button>
                    <div class="collapse mobile-nav-submenu" id="mobileCoursesCollapse">
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/vocationaltraining" target="_blank" rel="noopener noreferrer">Vocational Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/summertraining" target="_blank" rel="noopener noreferrer">Summer Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/wintertraining" target="_blank" rel="noopener noreferrer">Winter Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/industrialtraining" target="_blank" rel="noopener noreferrer">Industrial Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/apprenticeshiptraining" target="_blank" rel="noopener noreferrer">Apprenticeship Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/internshiptraining" target="_blank" rel="noopener noreferrer">Internship Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/projecttraining" target="_blank" rel="noopener noreferrer">Project Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/syllabustraining" target="_blank" rel="noopener noreferrer">Syllabus Training</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/home/facultytraining" target="_blank" rel="noopener noreferrer">Faculty Training</a>
                    </div>
                </div>

                <!-- Company Dropdown for Mobile -->
                <div class="mobile-nav-dropdown">
                    <button class="mobile-nav-link mobile-nav-dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileCompanyCollapse" aria-expanded="false" aria-controls="mobileCompanyCollapse">
                        Company <i class="bi bi-chevron-down mobile-chevron"></i>
                    </button>
                    <div class="collapse mobile-nav-submenu" id="mobileCompanyCollapse">
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/about" target="_blank" rel="noopener noreferrer">About Us</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/our-expert" target="_blank" rel="noopener noreferrer">Our Expert</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="https://thedigicoders.com/gallery" target="_blank" rel="noopener noreferrer">Gallery</a>
                        <a class="mobile-nav-link border-0 py-2 fs-6 fw-normal" href="{{ route('blogs.index') }}">Blogs & Articles</a>
                    </div>
                </div>

                <a class="mobile-nav-link {{ request()->routeIs('team') ? 'is-active' : '' }}" href="https://thedigicoders.com/registration" target="_blank" rel="noopener noreferrer">Registration</a>
                <a class="mobile-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}" href="https://thedigicoders.com/placement" target="_blank" rel="noopener noreferrer">Placements</a>
                <a class="mobile-nav-link {{ request()->routeIs('blogs.*') ? 'is-active' : '' }}" href="{{ route('blogs.index') }}">Blogs</a>
                <a class="mobile-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="https://thedigicoders.com/contact" target="_blank" rel="noopener noreferrer">Contact</a>
                <div class="d-flex gap-2 mt-3 pb-3">
                    <a href="https://thedigicoders.com/verify-certificate" target="_blank" rel="noopener noreferrer"
                        class="nav-btn nav-btn-orange flex-fill text-center" style="text-decoration:none;">Verify Certificate</a>
                    <a href="https://thedigicoders.com/public/assets/images/DigiCoders_2026_Training_Brochure.pdf"
                        target="_blank" rel="noopener noreferrer" class="nav-btn nav-btn-blue flex-fill text-center"
                        style="text-decoration:none;">Download Syllabus</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Dynamic Content -->
    <main>
        @yield('content')
    </main>

    <!-- Premium Global Footer -->
    <footer class="premium-footer" id="site-footer">

        <!-- Main Footer Body -->
        <div class="footer-main">
            <div class="container">
                <div class="row g-4 g-lg-5">
                    <!-- Brand Column -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-brand-col">
                            <img src="{{ asset('assets/images/logo-white.png') }}" alt="DigiCoders Technologies Logo" title="DigiCoders Technologies Pvt. Ltd."
                                class="footer-logo" loading="lazy">
                            <p class="footer-brand-desc">Join the best Summer Training in Gorakhpur and gain practical experience in coding, web development, systems architecture, and generative AI through live projects and industry-focused learning.</p>
                            
                            <!-- Location Information -->
                            <div class="d-flex align-items-start gap-2 mt-4 text-secondary" style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.7) !important; line-height: 1.5;">
                                <i class="bi bi-geo-alt-fill text-primary flex-shrink-0" style="margin-top: 3px; font-size: 1rem;"></i>
                                <a href="https://maps.app.goo.gl/jbbN4Rq6fg9LEDBu8" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-reset hover-primary d-inline-block" title="Find DigiCoders Technologies on Google Maps">
                                    Inside Main Building, Buddha Institute of Technology, CL-1, Sector-7, GIDA, Gorakhpur, UP - 273209
                                </a>
                            </div>

                            <!-- Phone Numbers under Address -->
                            <div class="d-flex align-items-center gap-2 mt-2 text-secondary" style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.7) !important;">
                                <i class="bi bi-telephone-fill text-primary flex-shrink-0" style="font-size: 0.9rem;"></i>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <a href="tel:9198484820" class="text-decoration-none text-reset hover-primary fw-medium" style="color: rgba(255, 255, 255, 0.85) !important;" title="Call +91-9198484820">+91-9198484820</a>
                                    <span class="opacity-50">•</span>
                                    <a href="tel:6394296293" class="text-decoration-none text-reset hover-primary fw-medium" style="color: rgba(255, 255, 255, 0.85) !important;" title="Call +91-6394296293">+91-6394296293</a>
                                </div>
                            </div>
                           
                        </div>
                    </div>

                    <!-- Popular Training -->
                    <div class="col-6 col-lg-2 col-md-3">
                        <h6 class="footer-heading">Popular Training</h6>
                        <ul class="footer-link-list">
                            <li><a href="https://thedigicoders.com/courses/best-summer-training-on-mern" target="_blank"
                                    rel="noopener noreferrer">MERN Stack</a></li>
                            <li><a href="https://thedigicoders.com/courses/best-summer-training-on-php-laravel"
                                    target="_blank" rel="noopener noreferrer">PHP Laravel</a></li>
                            <li><a href="https://thedigicoders.com/courses/best-summer-training-on-python"
                                    target="_blank" rel="noopener noreferrer">Python Dev</a></li>
                            <li><a href="https://thedigicoders.com/courses/best-summer-training-on-android"
                                    target="_blank" rel="noopener noreferrer">Android Dev</a></li>
                            <li><a href="https://thedigicoders.com/summer-training" target="_blank"
                                    rel="noopener noreferrer">Summer Training</a></li>
                            <li><a href="https://thedigicoders.com/apprenticeship-training" target="_blank"
                                    rel="noopener noreferrer">Apprenticeship Training</a></li>
                        </ul>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-6 col-lg-2 col-md-3">
                        <h6 class="footer-heading">Quick Links</h6>
                        <ul class="footer-link-list">
                            <li><a href="https://student.thedigicoders.com/" target="_blank"
                                    rel="noopener noreferrer">Student Portal</a></li>
                            <li><a href="{{ route('blogs.index') }}">Blogs & Articles</a></li>
                            <li><a href="https://thedigicoders.com/placement" target="_blank"
                                    rel="noopener noreferrer">Placements</a></li>
                            <li><a href="https://thedigicoders.com/verify-certificate" target="_blank"
                                    rel="noopener noreferrer">Verify Certificate</a></li>
                            <li><a href="https://thedigicoders.com/about" target="_blank"
                                    rel="noopener noreferrer">About Us</a></li>
                            <li><a href="https://thedigicoders.com/contact" target="_blank"
                                    rel="noopener noreferrer">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Get In Touch -->
                    <div class="col-lg-4 col-md-6">
                        <h6 class="footer-heading">Get In Touch</h6>
                        <div class="footer-contact-list mb-4">
                            <div class="footer-contact-item">
                                <div class="footer-contact-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div>
                                    <span class="footer-contact-label">Call Us</span>
                                    <a href="tel:9198484820" class="footer-contact-value d-block" title="Call DigiCoders">+91-9198484820</a>
                                    <a href="tel:6394296293" class="footer-contact-value d-block" title="Call DigiCoders">+91-6394296293</a>
                                </div>
                            </div>
                            <div class="footer-contact-item">
                                <div class="footer-contact-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div>
                                    <span class="footer-contact-label">Email</span>
                                    <a href="mailto:digicoderstech@gmail.com"
                                        class="footer-contact-value" title="Email DigiCoders Technologies">digicoderstech@gmail.com</a>
                                </div>
                            </div>
                            <div class="footer-contact-item">
                                <div class="footer-contact-icon">
                                    <i class="bi bi-clock-fill"></i>
                                </div>
                                <div>
                                    <span class="footer-contact-label">Working Hours</span>
                                    <span class="footer-contact-value">Mon – Sat: 8:00 AM – 5:00 PM</span>
                                </div>
                            </div>
                        </div>

                        <!-- Relocated Social Icons -->
                        <div class="footer-social-row">
                            <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" aria-label="Facebook"
                                class="footer-social-icon" title="Follow DigiCoders Technologies on Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://www.instagram.com/digicoderstech" target="_blank" aria-label="Instagram"
                                class="footer-social-icon" title="Follow DigiCoders Technologies on Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/digicoders/" target="_blank" aria-label="LinkedIn"
                                class="footer-social-icon" title="Connect with DigiCoders Technologies on LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://www.youtube.com/@digicoders" target="_blank" aria-label="YouTube"
                                class="footer-social-icon" title="Subscribe to DigiCoders Technologies YouTube Channel">
                                <i class="bi bi-youtube"></i>
                            </a>
                            <a href="https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l" target="_blank" aria-label="WhatsApp"
                                class="footer-social-icon" title="Join DigiCoders Technologies WhatsApp Channel">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Corporate Legal Details Section (Modern Glassmorphic Cards) -->
                <div class="mt-5 pt-4 border-top text-start" style="border-top-color: rgba(255, 255, 255, 0.08) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <span class="text-uppercase fw-bold text-xs" style="color: var(--primary); letter-spacing: 1px;">
                            <i class="bi bi-shield-lock-fill me-1"></i> Corporate & Legal Information
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2 py-1 rounded-pill text-xs fw-medium">
                            <i class="bi bi-patch-check-fill me-1"></i> Ministry of Corporate Affairs Verified
                        </span>
                    </div>

                    <div class="row g-3">
                        <!-- Card 1: Legal Entity -->
                        <div class="col-lg-3 col-md-6">
                            <div class="p-3 rounded-4 h-100 transition-all" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(0, 109, 171, 0.15); color: var(--primary); width: 42px; height: 42px;">
                                        <i class="bi bi-shield-check fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="d-block text-uppercase fw-semibold text-xs mb-1" style="color: rgba(255, 255, 255, 0.5); letter-spacing: 0.5px;">Legal Entity</span>
                                        <strong class="d-block text-white lh-sm mb-1" style="font-size: 0.85rem;">DigiCoders Technologies Pvt. Ltd.</strong>
                                        <span class="badge bg-white bg-opacity-10 text-white-50 font-normal text-xs" style="font-size: 0.72rem;">Type: Private Limited</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Registration Details -->
                        <div class="col-lg-3 col-md-6">
                            <div class="p-3 rounded-4 h-100 transition-all" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(0, 109, 171, 0.15); color: var(--primary); width: 42px; height: 42px;">
                                        <i class="bi bi-file-earmark-text fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="d-block text-uppercase fw-semibold text-xs mb-1" style="color: rgba(255, 255, 255, 0.5); letter-spacing: 0.5px;">Registration (CIN)</span>
                                        <code class="d-block text-info bg-dark bg-opacity-50 px-2 py-0.5 rounded text-xs fw-semibold mb-1" style="font-family: monospace; letter-spacing: 0.5px; width: fit-content;">U72900UP2019PTC113696</code>
                                        <span class="text-white-50 d-block text-xs" style="font-size: 0.75rem;">Inc: 14-Feb-2019</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: Tax Registration -->
                        <div class="col-lg-3 col-md-6">
                            <div class="p-3 rounded-4 h-100 transition-all" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(0, 109, 171, 0.15); color: var(--primary); width: 42px; height: 42px;">
                                        <i class="bi bi-receipt-cutoff fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="d-block text-uppercase fw-semibold text-xs mb-1" style="color: rgba(255, 255, 255, 0.5); letter-spacing: 0.5px;">Tax Registration</span>
                                        <code class="d-block text-success bg-dark bg-opacity-50 px-2 py-0.5 rounded text-xs fw-semibold mb-1" style="font-family: monospace; letter-spacing: 0.5px; width: fit-content;">09AAHCD1032D1Z6</code>
                                        <span class="text-white-50 d-block text-xs" style="font-size: 0.75rem;">Govt. Registered GSTIN</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4: Registered Office -->
                        <div class="col-lg-3 col-md-6">
                            <div class="p-3 rounded-4 h-100 transition-all" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(0, 109, 171, 0.15); color: var(--primary); width: 42px; height: 42px;">
                                        <i class="bi bi-geo-alt-fill fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="d-block text-uppercase fw-semibold text-xs mb-1" style="color: rgba(255, 255, 255, 0.5); letter-spacing: 0.5px;">Registered Office</span>
                                        <span class="d-block text-white lh-sm fw-medium mb-1" style="font-size: 0.82rem;">B-36, Sector-'O', Aliganj</span>
                                        <span class="text-white-50 d-block text-xs" style="font-size: 0.75rem;">Lucknow, UP - 226024</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
                    <p class="footer-copyright mb-0">&copy; {{ date('Y') }} DigiCoders Technologies Pvt. Ltd. All rights reserved.</p>
                    
                    <!-- Certification/Trust Badges -->
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/Digital-India-digicoders.jpeg') }}" alt="Digital India" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/digicoders-gem.jpeg') }}" alt="GeM Government e Marketplace" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/digicoders-iso.jpeg') }}" alt="ISO Certified" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/digicoders-MCA.jpeg') }}" alt="Ministry of Corporate Affairs" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/digicoders-msme.jpeg') }}" alt="MSME Ministry of India" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                        <div class="bg-white p-1 rounded border" style="height: 38px; display: inline-flex; align-items: center; justify-content: center; width: 75px;">
                            <img src="{{ asset('assets/images/startup-india-digicoders.jpeg') }}" alt="Startup India" style="height: 100%; object-fit: contain; width: 100%;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="floating-contact-widget">
        <!-- Call Button -->
        <a href="tel:9801017529" class="floating-btn float-call"
            aria-label="Call Us">
            <i class="bi bi-telephone-fill"></i>
            <span class="floating-tooltip">Call Us</span>
        </a>

        <!-- WhatsApp Button -->
        <a href="https://wa.me/919801017529" target="_blank" rel="noopener noreferrer"
            class="floating-btn float-whatsapp" aria-label="WhatsApp Chat">
            <i class="bi bi-whatsapp"></i>
            <span class="floating-tooltip">WhatsApp Chat</span>
        </a>
    </div>

    <!-- Premium Back to Top Button with Progress Ring -->
    <button id="backToTop" class="back-to-top-btn" aria-label="Back to Top">
        <svg class="progress-ring" width="50" height="50" viewBox="0 0 50 50">
            <circle class="progress-ring__circle-bg" stroke="rgba(255, 255, 255, 0.08)" stroke-width="3"
                fill="transparent" r="22" cx="25" cy="25" />
            <circle id="progressRingCircle" class="progress-ring__circle" stroke="var(--secondary, #e76028)"
                stroke-width="3" fill="transparent" r="22" cx="25" cy="25" />
        </svg>
        <div class="back-to-top-content">
            <i class="bi bi-chevron-up back-to-top-icon"></i>
            <span class="back-to-top-percent">0%</span>
        </div>
    </button>

    <script>
        // Back to top scroll progress logic
        document.addEventListener('DOMContentLoaded', function () {
            const backToTopBtn = document.getElementById('backToTop');
            const progressCircle = document.getElementById('progressRingCircle');
            const percentText = document.querySelector('.back-to-top-percent');

            if (backToTopBtn && progressCircle) {
                const radius = progressCircle.r.baseVal.value;
                const circumference = 2 * Math.PI * radius; // 138.23

                // Set initial dasharray
                progressCircle.style.strokeDasharray = circumference;
                progressCircle.style.strokeDashoffset = circumference;

                function updateProgress() {
                    const scrollTop = window.scrollY || document.documentElement.scrollTop;
                    const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

                    if (docHeight > 0) {
                        const scrollPercent = (scrollTop / docHeight) * 100;
                        const roundedPercent = Math.min(Math.round(scrollPercent), 100);

                        // Update percentage text
                        if (percentText) {
                            percentText.textContent = roundedPercent + '%';
                        }

                        // Update progress stroke offset
                        const offset = circumference - (scrollPercent / 100) * circumference;
                        progressCircle.style.strokeDashoffset = offset;

                        // Show/hide button
                        if (scrollTop > 150) {
                            backToTopBtn.classList.add('is-visible');
                        } else {
                            backToTopBtn.classList.remove('is-visible');
                        }
                    } else {
                        backToTopBtn.classList.remove('is-visible');
                    }
                }

                // Initial update and scroll listener
                updateProgress();
                window.addEventListener('scroll', updateProgress);
                window.addEventListener('resize', updateProgress);

                // Click to scroll up smoothly
                backToTopBtn.addEventListener('click', function () {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        });
    </script>
    <!-- Scripts (CDN base) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>


</html>