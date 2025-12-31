<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KickZone - Events</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="Temukan event futsal terbaru di KickZone. Bergabunglah dengan turnamen, sesi latihan, dan kompetisi seru untuk semua level pemain.">
    <meta name="keywords" content="futsal, event, turnamen, kompetisi, olahraga, kickzone, sepakbola indoor">
    <meta property="og:title" content="KickZone - Events Futsal">
    <meta property="og:description" content="Temukan event futsal terbaru di KickZone">
    <meta property="og:image" content="https://images.unsplash.com/photo-1577223625819-68c8d8a0d5b3">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* ===== VARIABLES ===== */
        :root {
            --primary-color: #1a73e8;
            --primary-dark: #0d62d9;
            --secondary-color: #34a853;
            --secondary-dark: #2e8b47;
            --accent-color: #fbbc05;
            --accent-dark: #e6a800;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --dark-gray: #6c757d;
            --text-dark: #212529;
            --shadow-light: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-medium: 0 4px 16px rgba(0,0,0,0.12);
            --shadow-heavy: 0 8px 30px rgba(0,0,0,0.15);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        /* ===== BASE STYLES ===== */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--light-gray);
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        /* ===== NAVBAR ===== */
        .navbar {
            background: white;
            box-shadow: var(--shadow-light);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            font-size: 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .navbar-brand i {
            font-size: 1.8rem;
            color: var(--accent-color);
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark-gray) !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: rgba(26, 115, 232, 0.05);
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
            background-color: rgba(26, 115, 232, 0.1);
            font-weight: 600;
        }
        
        /* ===== BREADCRUMB ===== */
        .breadcrumb {
            background-color: transparent;
            padding: 0.75rem 0;
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .breadcrumb-item.active {
            color: var(--dark-gray);
            font-weight: 500;
        }
        
        /* ===== HERO SECTION ===== */
        .events-hero {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .events-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1577223625819-68c8d8a0d5b3?w=1200&h=400&fit=crop') center/cover;
            opacity: 0.1;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* ===== FILTER SECTION ===== */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-light);
        }
        
        .filter-section .form-control,
        .filter-section .form-select {
            border: 1px solid var(--medium-gray);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }
        
        .filter-section .form-control:focus,
        .filter-section .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(26, 115, 232, 0.15);
        }
        
        /* ===== EVENT CARDS ===== */
        .event-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: var(--shadow-light);
            background: white;
            margin-bottom: 2rem;
            height: 100%;
        }
        
        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
        }
        
        .event-img-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }
        
        .event-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .event-card:hover .event-img {
            transform: scale(1.05);
        }
        
        .event-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--accent-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            z-index: 2;
        }
        
        .event-featured {
            background: var(--primary-color);
        }
        
        .event-content {
            padding: 2rem;
            height: calc(100% - 250px);
            display: flex;
            flex-direction: column;
        }
        
        .event-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }
        
        .event-subtitle {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        
        .event-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--dark-gray);
        }
        
        .meta-item i {
            color: var(--primary-color);
        }
        
        .event-description {
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
            flex-grow: 1;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .event-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1.5rem;
            border-top: 1px solid var(--medium-gray);
        }
        
        .participants {
            font-size: 0.9rem;
            color: var(--dark-gray);
        }
        
        .participants i {
            color: var(--secondary-color);
            margin-right: 0.5rem;
        }
        
        .event-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .btn-event {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-event:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 115, 232, 0.3);
        }
        
        .btn-event-full {
            background: var(--dark-gray);
            cursor: not-allowed;
        }
        
        /* ===== FEATURED EVENTS ===== */
        .featured-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 3rem;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }
        
        /* ===== NO EVENTS MESSAGE ===== */
        .no-events {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
        }
        
        .no-events i {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }
        
        /* ===== PAGINATION ===== */
        .pagination-container {
            margin-top: 3rem;
            margin-bottom: 2rem;
        }
        
        .pagination {
            justify-content: center;
            gap: 0.5rem;
        }
        
        .page-item .page-link {
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            color: var(--dark-gray);
            transition: var(--transition);
            background: white;
            box-shadow: var(--shadow-light);
        }
        
        .page-item .page-link:hover {
            color: var(--primary-color);
            background-color: rgba(26, 115, 232, 0.05);
            transform: translateY(-2px);
        }
        
        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
        }
        
        /* ===== CALL TO ACTION ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 20px;
            padding: 3rem;
            margin-top: 3rem;
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .cta-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* ===== FOOTER ===== */
        .footer {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }
        
        .footer-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            opacity: 0.9;
        }
        
        .footer-contact-item i {
            color: var(--accent-color);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--accent-color);
            padding-left: 0.5rem;
        }
        
        /* ===== SCROLL TO TOP BUTTON ===== */
        .scroll-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            box-shadow: var(--shadow-heavy);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
        }
        
        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(26, 115, 232, 0.4);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .navbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1030;
            }
            
            main {
                margin-top: 70px;
            }
            
            .event-card {
                margin-bottom: 1.5rem;
            }
            
            .featured-section {
                padding: 2rem 1rem;
            }
            
            .filter-section .row > div {
                margin-bottom: 1rem;
            }
            
            .scroll-to-top {
                bottom: 1rem;
                right: 1rem;
                width: 45px;
                height: 45px;
            }
        }
        
        @media (max-width: 576px) {
            .event-meta {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .event-stats {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
        
        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .event-card {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }
        
        .event-card:nth-child(1) { animation-delay: 0.1s; }
        .event-card:nth-child(2) { animation-delay: 0.2s; }
        .event-card:nth-child(3) { animation-delay: 0.3s; }
        .event-card:nth-child(4) { animation-delay: 0.4s; }
        .event-card:nth-child(5) { animation-delay: 0.5s; }
        .event-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-futbol"></i>
                <span>KickZone</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('events') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sparring-club') }}">
                            <i class="fas fa-users me-1"></i>Sparring Club
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">
                            <i class="fas fa-envelope me-1"></i>Contact Us
                        </a>
                    </li>
                </ul>
                
      <div class="d-flex align-items-center">

    @auth
        {{-- USER LOGIN --}}
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i>
                {{ Auth::user()->name }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="{{ route('events') }}">
                        <i class="fas fa-calendar-alt me-2"></i>Event Saya
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    @else
        {{-- GUEST --}}
        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
            <i class="fas fa-sign-in-alt me-1"></i>Login
        </a>

        <a href="{{ route('register') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i>Register
        </a>
    @endauth

</div>

    </nav>

    <!-- Breadcrumb -->
    <div class="container mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Events</li>
            </ol>
        </nav>
    </div>

    <!-- Hero Section -->
    <div class="events-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="hero-title">EVENT MAIN BARENG</h1>
                    <p class="hero-subtitle">
                        Bergabunglah dengan komunitas futsal terbesar! Temukan event seru, ajang kompetisi, 
                        dan sesi latihan untuk semua level pemain.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Filter Section -->
            <div class="filter-section">
                <form action="{{ route('events') }}" method="GET" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" 
                                       placeholder="Cari event..." 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       id="searchEvent">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="category" id="filterCategory">
                                <option value="">Semua Kategori</option>
                                <option value="turnamen" {{ request('category') == 'turnamen' ? 'selected' : '' }}>Turnamen</option>
                                <option value="latihan" {{ request('category') == 'latihan' ? 'selected' : '' }}>Latihan</option>
                                <option value="friendly" {{ request('category') == 'friendly' ? 'selected' : '' }}>Friendly Match</option>
                                <option value="kompetisi" {{ request('category') == 'kompetisi' ? 'selected' : '' }}>Kompetisi</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="date_filter" id="filterDate">
                                <option value="">Semua Tanggal</option>
                                <option value="upcoming" {{ request('date_filter') == 'upcoming' ? 'selected' : '' }}>Mendatang</option>
                                <option value="past" {{ request('date_filter') == 'past' ? 'selected' : '' }}>Selesai</option>
                                <option value="this_week" {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Ensure $featuredEvents is defined to avoid blade error -->
            @php
                $featuredEvents = $featuredEvents ?? collect();
            @endphp

            <!-- Featured Events -->
            @if($featuredEvents->count() > 0)
            <div class="featured-section">
                <h2 class="section-title">🔥 Event Unggulan</h2>
                <div class="row">
                    @foreach($featuredEvents as $event)
                    <div class="col-lg-4 col-md-6">
                        <div class="event-card">
                            <div class="event-img-container">
                                <img src="{{ $event->image_url ?? 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=250&fit=crop&crop=center' }}" 
                                     class="event-img" 
                                     alt="{{ $event->title }}"
                                     loading="lazy"
                                     onerror="this.src='https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=250&fit=crop'">
                                <span class="event-badge event-featured">Featured</span>
                            </div>
                            <div class="event-content">
                                <h3 class="event-title">{{ $event->title }}</h3>
                                <div class="event-subtitle">{{ $event->subtitle }}</div>
                                
                                <div class="event-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        {{ date('d F Y', strtotime($event->event_date)) }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        {{ $event->event_time }}
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        {{ Str::limit($event->location, 25) }}
                                    </span>
                                </div>
                                
                                <p class="event-description">
                                    {{ Str::limit($event->description, 120) }}
                                </p>
                                
                                <div class="event-stats">
                                    <div class="participants">
                                        <i class="fas fa-users"></i>
                                        {{ $event->participant_count }}/{{ $event->max_participants }} peserta
                                    </div>
                                    <div class="event-price">
                                        Rp {{ number_format($event->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <a href="{{ route('event.show', $event->id) }}" class="btn btn-event mt-3">
                                    <i class="fas fa-info-circle me-1"></i> Detail Event
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- All Events -->
            <h2 class="section-title mb-4">📅 Semua Event</h2>
            
            @if($events->count() > 0)
            <div class="row" id="eventsContainer">
                @forelse($events as $event)
                <div class="col-lg-4 col-md-6">
                    <div class="event-card">
                        <div class="event-img-container">
                            <img src="{{ $event->image_url ?? 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=250&fit=crop&crop=center' }}" 
                                 class="event-img" 
                                 alt="{{ $event->title }}"
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=250&fit=crop'">
                            <span class="event-badge">{{ $event->category }}</span>
                        </div>
                        <div class="event-content">
                            <h3 class="event-title">{{ $event->title }}</h3>
                            <div class="event-subtitle">{{ $event->subtitle }}</div>
                            
                            <div class="event-meta">
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    {{ date('d M Y', strtotime($event->event_date)) }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    {{ $event->event_time }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ Str::limit($event->location, 20) }}
                                </span>
                            </div>
                            
                            <p class="event-description">
                                {{ Str::limit($event->description, 100) }}
                            </p>
                            
                            <div class="event-stats">
                                <div class="participants">
                                    <i class="fas fa-users"></i>
                                    {{ $event->participant_count }}/{{ $event->max_participants }}
                                </div>
                                <div>
                                    @if($event->price > 0)
                                    <div class="event-price">
                                        Rp {{ number_format($event->price, 0, ',', '.') }}
                                    </div>
                                    @else
                                    <span class="badge bg-success">Gratis</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($event->participant_count >= $event->max_participants)
                            <button class="btn btn-event btn-event-full mt-3 w-100" disabled>
                                <i class="fas fa-times-circle me-1"></i> Sudah Penuh
                            </button>
                            @else
                            {{-- Changed: link to detail page instead of direct POST register (single source of truth) --}}
                            <a href="{{ route('event.show', $event->id) }}" class="btn btn-event mt-3 w-100">
                                <i class="fas fa-calendar-check me-1"></i> Daftar Sekarang
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="no-events">
                        <i class="fas fa-calendar-times"></i>
                        <h3>Tidak Ada Event</h3>
                        <p>Belum ada event yang tersedia untuk saat ini.</p>
                        <a href="{{ route('sparring-club') }}" class="btn btn-primary mt-3">
                            <i class="fas fa-users me-2"></i>Cari Sparring Partner
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($events->hasPages())
            <div class="pagination-container">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <!-- Previous Button -->
                        @if ($events->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->previousPageUrl() }}">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        <!-- Page Numbers -->
                        @php
                            $current = $events->currentPage();
                            $last = $events->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $current + 2);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <li class="page-item active">
                                    <span class="page-link">{{ $i }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $events->url($i) }}">{{ $i }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $last)
                            @if($end < $last - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->url($last) }}">{{ $last }}</a>
                            </li>
                        @endif

                        <!-- Next Button -->
                        @if ($events->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $events->nextPageUrl() }}">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
                
                <div class="text-center mt-3 text-muted">
                    <small>Menampilkan {{ $events->firstItem() }} - {{ $events->lastItem() }} dari {{ $events->total() }} event</small>
                </div>
            </div>
            @endif
            @else
            <div class="no-events">
                <i class="fas fa-calendar-times"></i>
                <h3>Tidak Ada Event yang Sesuai</h3>
                <p>Tidak ada event yang sesuai dengan filter yang Anda pilih.</p>
                <button class="btn btn-primary mt-3" onclick="resetFilters()">
                    <i class="fas fa-redo me-2"></i>Reset Filter
                </button>
            </div>
            @endif

            <!-- Call to Action -->
            <div class="cta-section">
                <h2>Main Bareng Jadi Lebih Mudah Dan Aman</h2>
                <p>Bergabung dengan komunitas futsal terbesar di Indonesia. Temukan lawan main, ikuti turnamen, dan tingkatkan kemampuanmu!</p>
                <a href="{{ route('sparring-club') }}" class="btn btn-light btn-lg px-4">
                    <i class="fas fa-users me-2"></i> Cari Sparring Partner
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h4 class="footer-title">Tentang Kami</h4>
                    <div class="fw-600 mb-2">KickZone</div>
                    <p class="mb-3">PT KickZone Maju</p>
                    
                    <div class="footer-contact">
                        <div class="footer-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                Ruko WOW Sawojajar Kota Malang, Jawa Timur
                            </div>
                        </div>
                        
                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                0831-9178-882
                            </div>
                        </div>
                        
                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                info@kickzone.id
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-5 mb-md-0">
                    <h4 class="footer-title">Menu Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="/">Dashboard</a></li>
                        <li><a href="{{ route('events') }}">Events</a></li>
                        <li><a href="{{ route('sparring-club') }}">Sparring Club</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-title">Ikuti Kami</h4>
                    <div class="d-flex gap-3 mb-4">
                        <a href="#" class="btn btn-outline-light rounded-circle p-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="bg-light opacity-25 my-4">
            
            <div class="text-center pt-3">
                <p class="mb-0">&copy; 2024 KICKZONE | All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Tambahkan Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========== Animasi untuk event cards ==========
            const eventCards = document.querySelectorAll('.event-card');
            eventCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // ========== Filter Events ==========
            const filterForm = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchEvent');
            const categoryFilter = document.getElementById('filterCategory');
            const dateFilter = document.getElementById('filterDate');
            
            // Real-time filter saat perubahan (opsional, bisa dihapus jika ingin menggunakan submit manual)
            let filterTimeout;
            [searchInput, categoryFilter, dateFilter].forEach(element => {
                if (!element) return;
                element.addEventListener('change', function() {
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(() => {
                        filterForm.submit();
                    }, 500);
                });
                
                if (element === searchInput) {
                    element.addEventListener('input', function() {
                        clearTimeout(filterTimeout);
                        filterTimeout = setTimeout(() => {
                            filterForm.submit();
                        }, 500);
                    });
                }
            });

            // ========== Pendaftaran Event dengan SweetAlert ==========
            // Note: on list page we now link to detail page for registration (single source of truth).
            // Keep safety: only attach to register forms if exist (backwards compatible).
            const registerForms = document.querySelectorAll('.register-form');
            if (registerForms && registerForms.length > 0) {
                registerForms.forEach(form => {
                    form.addEventListener('submit', async function(e) {
                        e.preventDefault();
                        
                        const eventTitle = this.closest('.event-card').querySelector('.event-title').textContent;
                        const submitBtn = this.querySelector('.register-btn');
                        const originalText = submitBtn.innerHTML;
                        
                        // Tampilkan loading state
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
                        submitBtn.disabled = true;
                        
                        // Simulasi API call (ganti dengan fetch/axios asli di production)
                        try {
                            // Simulasi delay
                            await new Promise(resolve => setTimeout(resolve, 1500));
                            
                            // Simulasi response sukses
                            const mockSuccess = true; // Ganti dengan kondisi dari backend
                            
                            if (mockSuccess) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pendaftaran Berhasil!',
                                    html: `🎉 <strong>${eventTitle}</strong><br><br>
                                          Pendaftaran Anda berhasil!<br>
                                          Kami akan menghubungi Anda via WhatsApp untuk konfirmasi lebih lanjut.`,
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#1a73e8',
                                    customClass: {
                                        popup: 'rounded-3',
                                        confirmButton: 'btn btn-primary'
                                    }
                                }).then(() => {
                                    // Submit form asli setelah alert ditutup
                                    this.submit();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Mendaftar',
                                    text: 'Terjadi kesalahan saat memproses pendaftaran. Silakan coba lagi.',
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#dc3545'
                                });
                            }
                        } catch (error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Silakan coba lagi nanti.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });
                        } finally {
                            // Reset button state
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    });
                });
            }

            // ========== Scroll to Top ==========
            const scrollToTopBtn = document.getElementById('scrollToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            });

            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // ========== Reset Filters ==========
            window.resetFilters = function() {
                if (searchInput) searchInput.value = '';
                if (categoryFilter) categoryFilter.value = '';
                if (dateFilter) dateFilter.value = '';
                if (filterForm) filterForm.submit();
            };

            // ========== Live Search (opsional, tanpa reload) ==========
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const eventCards = document.querySelectorAll('.event-card');
                    let visibleCount = 0;
                    
                    eventCards.forEach(card => {
                        const title = card.querySelector('.event-title').textContent.toLowerCase();
                        const description = card.querySelector('.event-description').textContent.toLowerCase();
                        
                        if (title.includes(searchTerm) || description.includes(searchTerm)) {
                            card.style.display = 'block';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Tampilkan pesan jika tidak ada hasil
                    const eventsContainer = document.getElementById('eventsContainer');
                    let noResultsMessage = document.getElementById('noResultsMessage');
                    
                    if (visibleCount === 0 && searchTerm !== '') {
                        if (!noResultsMessage) {
                            noResultsMessage = document.createElement('div');
                            noResultsMessage.id = 'noResultsMessage';
                            noResultsMessage.className = 'col-12';
                            noResultsMessage.innerHTML = `
                                <div class="no-events">
                                    <i class="fas fa-search"></i>
                                    <h3>Tidak Ditemukan</h3>
                                    <p>Tidak ada event yang sesuai dengan pencarian "${searchTerm}"</p>
                                </div>
                            `;
                            eventsContainer.appendChild(noResultsMessage);
                        }
                    } else if (noResultsMessage) {
                        noResultsMessage.remove();
                    }
                });
            }

            // ========== Animation on scroll ==========
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observ semua event card
            document.querySelectorAll('.event-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>
