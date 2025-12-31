<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KickZone - Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background-color: var(--light-gray);
        color: var(--text-dark);
        line-height: 1.6;
        font-weight: 400;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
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
        letter-spacing: -0.5px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .navbar-brand i {
        font-size: 1.8rem;
        color: var(--accent-color);
    }

    /* keep original nav-link base, but create .nav-btn for the pill look */
    .nav-link {
        font-weight: 500;
        color: var(--dark-gray) !important;
        padding: 0.5rem 1rem !important;
        margin: 0 0.25rem;
        border-radius: 8px;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }
    
    .nav-link:hover {
        color: var(--primary-color) !important;
        background-color: rgba(26, 115, 232, 0.05);
    }
    
    /* pill button style to match image-1 */
    .nav-btn {
        padding: 0.45rem 1rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: var(--dark-gray);
        background: transparent;
        transition: var(--transition);
        font-weight: 600;
    }

    .nav-btn i { font-size: 1rem; }

    .nav-btn:hover {
        color: var(--primary-color);
        background: rgba(26,115,232,0.06);
    }

    .nav-btn.active {
        background: rgba(13,98,217,0.08); /* light blue pill */
        color: var(--primary-dark);
        box-shadow: 0 4px 12px rgba(13,98,217,0.06);
    }

    /* small tweak so active pill has a subtle rounded rectangular look */
    .nav-btn.active { border-radius: 12px; padding-left: 0.9rem; padding-right: 0.9rem; }

    .navbar .btn-outline-primary {
        border-radius: 10px;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
        border-width: 2px;
    }
    
    /* ===== DROPDOWN STYLES ===== */
    .dropdown-menu {
        border-radius: 12px;
        border: 1px solid var(--medium-gray);
        box-shadow: var(--shadow-medium);
        padding: 0.5rem;
        min-width: 200px;
        margin-top: 0.5rem;
    }
    
    .dropdown-item {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin: 0.125rem 0;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    
    .dropdown-item:hover {
        background-color: rgba(26, 115, 232, 0.1);
        color: var(--primary-color);
    }
    
    .dropdown-item.text-danger:hover {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .dropdown-divider {
        border-color: var(--medium-gray);
        margin: 0.5rem 0;
    }
    
    /* Dropdown toggle button */
    .btn-outline-primary.dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.25rem;
    }
    
    .btn-outline-primary.dropdown-toggle:hover {
        background-color: rgba(26, 115, 232, 0.05);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border: none;
        border-radius: 10px;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
    }
    
    /* ===== GREETING SECTION ===== */
    .greeting-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 20px 20px;
        box-shadow: var(--shadow-medium);
    }
    
    .greeting-section h1 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .greeting-section p {
        opacity: 0.9;
        font-size: 1rem;
    }
    
    /* ===== SEARCH SECTION ===== */
    .search-section {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        box-shadow: var(--shadow-medium);
        border: 1px solid var(--medium-gray);
    }
    
    .search-section h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .search-section h2 i {
        color: var(--primary-color);
    }
    
    .search-input-group {
        border: 2px solid var(--medium-gray);
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
    }
    
    .search-input-group:focus-within {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.2);
    }
    
    .search-input-group .input-group-text {
        background: white;
        border: none;
        padding: 0.875rem 1.25rem;
        color: var(--primary-color);
        font-size: 1.1rem;
    }
    
    .search-input-group .form-control {
        border: none;
        padding: 0.875rem;
        font-size: 1rem;
        font-weight: 400;
    }
    
    .search-input-group .form-control:focus {
        box-shadow: none;
    }
    
    .search-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.875rem 1.75rem;
        font-weight: 600;
        font-size: 1rem;
        transition: var(--transition);
    }
    
    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 115, 232, 0.3);
    }
    
    .stats-card {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-medium);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    
    .stats-number {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.5rem;
    }
    
    .stats-label {
        font-size: 0.9rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* ===== FILTER SECTION ===== */
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-light);
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0;
    }
    
    .sort-dropdown .btn {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border: 2px solid var(--medium-gray);
        background: white;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: var(--transition);
    }
    
    .sort-dropdown .btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    
    .sort-dropdown .dropdown-menu {
        border-radius: 12px;
        border: 1px solid var(--medium-gray);
        box-shadow: var(--shadow-medium);
        padding: 0.5rem;
        min-width: 250px;
    }
    
    .sort-dropdown .dropdown-item {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin: 0.125rem 0;
        font-weight: 500;
        transition: var(--transition);
    }
    
    .sort-dropdown .dropdown-item:hover {
        background-color: rgba(26, 115, 232, 0.1);
        color: var(--primary-color);
    }
    
    /* ===== VENUE CARDS ===== */
    .venue-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: var(--shadow-light);
        height: 100%;
        background: white;
        margin-bottom: 1.5rem;
    }
    
    .venue-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-heavy);
    }
    
    .venue-img-container {
        position: relative;
        height: 200px;
        overflow: hidden;
    }
    
    .venue-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .venue-card:hover .venue-img {
        transform: scale(1.05);
    }
    
    .venue-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: var(--accent-color);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .venue-hot-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: #dc3545;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .venue-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    
    .venue-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }
    
    .venue-location {
        color: var(--dark-gray);
        font-size: 0.95rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        line-height: 1.5;
    }
    
    .venue-location i {
        color: var(--primary-color);
        margin-top: 0.2rem;
    }
    
    .venue-facilities {
        margin-bottom: 1.25rem;
    }
    
    .facility-badge {
        background-color: rgba(26, 115, 232, 0.1);
        color: var(--primary-color);
        font-size: 0.8rem;
        padding: 0.4rem 0.75rem;
        margin: 0 0.25rem 0.5rem 0;
        border-radius: 8px;
        display: inline-block;
        font-weight: 500;
        transition: var(--transition);
    }
    
    .facility-badge:hover {
        background-color: rgba(26, 115, 232, 0.2);
        transform: translateY(-2px);
    }
    
    .venue-price-section {
        margin-top: auto;
        padding-top: 1.25rem;
        border-top: 1px solid var(--medium-gray);
    }
    
    .venue-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--secondary-color);
        line-height: 1;
        margin-bottom: 0.25rem;
    }
    
    .venue-price-label {
        font-size: 0.85rem;
        color: var(--dark-gray);
    }
    
    .venue-footer {
        padding: 1rem 1.5rem;
        background-color: rgba(248, 249, 250, 0.8);
        border-top: 1px solid var(--medium-gray);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .venue-hours, .venue-popularity {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--dark-gray);
    }
    
    .venue-hours i, .venue-popularity i {
        color: var(--primary-color);
    }
    
    .btn-book {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: var(--transition);
        width: 100%;
    }
    
    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 115, 232, 0.3);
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
    
    .page-item.disabled .page-link {
        color: var(--medium-gray);
        background-color: var(--light-gray);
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
        position: relative;
        padding-bottom: 0.75rem;
    }
    
    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--accent-color);
        border-radius: 3px;
    }
    
    .footer-company {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--accent-color);
        margin-bottom: 0.5rem;
    }
    
    .footer-contact {
        margin-top: 1.5rem;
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
        margin-top: 0.2rem;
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
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }
    
    .footer-links a:hover {
        color: var(--accent-color);
        padding-left: 0.5rem;
    }
    
    .footer-links a i {
        font-size: 0.8rem;
        color: var(--accent-color);
    }
    
    .footer-divider {
        border-color: rgba(255, 255, 255, 0.1);
        margin: 2rem 0;
    }
    
    .footer-bottom {
        text-align: center;
        padding-top: 1.5rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }
    
    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .search-section {
            padding: 1.5rem;
        }
        
        .search-section h2 {
            font-size: 1.5rem;
        }
        
        .stats-card {
            margin-top: 1.5rem;
        }
        
        .venue-card {
            margin-bottom: 1.5rem;
        }
        
        .filter-section {
            flex-direction: column;
            gap: 1rem;
        }
        
        .section-title {
            margin-bottom: 1rem;
        }
        
        .dropdown-menu {
            position: absolute !important;
        }
        
        .btn-outline-primary.dropdown-toggle,
        .btn-outline-primary,
        .btn-primary {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .d-flex.align-items-center {
            flex-direction: column;
            gap: 0.5rem;
            align-items: flex-end !important;
        }
        
        .me-3.text-end.d-none.d-md-block {
            display: block !important;
            text-align: right;
            margin-bottom: 0.5rem;
        }

        /* make nav pills stack nicely on mobile */
        .navbar-nav { gap: .5rem; }
    }
    
    /* ===== UTILITIES ===== */
    .fw-500 { font-weight: 500; }
    .fw-600 { font-weight: 600; }
    .fw-700 { font-weight: 700; }
    .fw-800 { font-weight: 800; }
    
    .text-gradient {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .mb-1 { margin-bottom: 0.5rem; }
    .mb-2 { margin-bottom: 1rem; }
    .mb-3 { margin-bottom: 1.5rem; }
    .mb-4 { margin-bottom: 2rem; }
    .mb-5 { margin-bottom: 3rem; }
    
    .mt-1 { margin-top: 0.5rem; }
    .mt-2 { margin-top: 1rem; }
    .mt-3 { margin-top: 1.5rem; }
    .mt-4 { margin-top: 2rem; }
    .mt-5 { margin-top: 3rem; }
    
    .py-2 { padding-top: 1rem; padding-bottom: 1rem; }
    .py-3 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
    .py-4 { padding-top: 2rem; padding-bottom: 2rem; }
    .py-5 { padding-top: 3rem; padding-bottom: 3rem; }
    
    .rounded-xl { border-radius: 20px; }
    .rounded-lg { border-radius: 16px; }
    .rounded-md { border-radius: 12px; }
    .rounded-sm { border-radius: 8px; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-futbol"></i>
                <span>KickZone</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i> <span class="d-none d-md-inline">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-btn {{ request()->routeIs('events*') ? 'active' : '' }}" href="{{ route('events') }}">
                            <i class="fas fa-calendar-alt"></i> <span class="d-none d-md-inline">Events</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-btn {{ request()->routeIs('sparring-club*') ? 'active' : '' }}" href="{{ route('sparring-club') }}">
                            <i class="fas fa-users"></i> <span class="d-none d-md-inline">Sparring Club</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-btn {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> <span class="d-none d-md-inline">Contact Us</span>
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center ms-3">
                    @auth
                        <!-- Tampilkan jika user sudah login -->
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-600">Halo {{ Auth::user()->name }}!</div>
                            <small class="text-muted">Ayo Berkeringat Hari Ini!</small>
                        </div>
                        
                        <!-- Dropdown User Menu -->
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>Akun
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-user me-2"></i>Profil Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-calendar-alt me-2"></i>Booking Saya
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
                        <!-- Tampilkan jika user belum login -->
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-600">Halo User!</div>
                            <small class="text-muted">Ayo Berkeringat Hari Ini!</small>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i>Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Greeting Section -->
    <div class="greeting-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>🏆 Temukan Venue Futsal Terbaik</h1>
                    <p>Cari dan pesan lapangan futsal favoritmu dengan mudah dan cepat</p>
                </div>
                <div class="col-md-4 text-end d-none d-md-block">
                    <div class="d-inline-block bg-white text-primary rounded-pill px-3 py-1 fw-600">
                        <i class="fas fa-fire me-1"></i> Trending Now
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Search Section -->
            <div class="search-section">
                <div class="row align-items-end">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <h2>
                            <i class="fas fa-search-location"></i>
                            Cari Venue Futsal
                        </h2>
                        <!-- SEARCH -->
                        <form action="{{ route('dashboard') }}" method="GET" class="row g-3">
                            <div class="col-md-8">
                                <div class="search-input-group">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </span>
                                        <input type="text" 
                                            class="form-control" 
                                            name="location" 
                                            placeholder="Masukkan lokasi (contoh: Malang, Surabaya)" 
                                            value="{{ request('location') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="search-btn w-100">
                                    <i class="fas fa-search me-2"></i>Cari Venue
                                </button>
                            </div>
                        </form>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lightbulb me-1"></i>
                                Tips: Gunakan nama kota, daerah, atau alamat untuk hasil yang lebih akurat
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="stats-card">
                            <!-- FIXED LINE: Added null coalescing operator -->
                            <div class="stats-number">{{ $totalVenues ?? 0 }}</div>
                            <div class="stats-label">Venue Tersedia</div>
                            <div class="mt-2">
                                <small>
                                    <i class="fas fa-check-circle me-1"></i>
                                    Semua venue terverifikasi
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h3 class="section-title">🎯 Rekomendasi Untuk Anda</h3>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="sort-dropdown">
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-sort me-2"></i>
                                    Urutkan Berdasarkan: {{ ucfirst(request('sort', 'popularitas')) }}
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach ([
                                        'popularity' => ['fas fa-fire me-2', 'Popularitas'],
                                        'rating' => ['fas fa-star me-2', 'Rating Tertinggi'],
                                        'price_low' => ['fas fa-money-bill-wave me-2', 'Harga Terendah'],
                                        'price_high' => ['fas fa-money-bill me-2', 'Harga Tertinggi'],
                                    ] as $key => $meta)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('dashboard', array_merge(request()->query(), ['sort' => $key])) }}">
                                                <i class="{{ $meta[0] }}"></i>{{ $meta[1] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Venue Cards -->
            <div class="row">
                @foreach($venues as $venue)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="venue-card">
                        <div class="venue-img-container">
                            <img src="https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=250&fit=crop&crop=center" 
                                class="venue-img" 
                                alt="{{ $venue->name }}">
                            <div class="venue-badge">
                                <i class="fas fa-star me-1"></i>
                                {{ $venue->rating }} ({{ $venue->review_count }})
                            </div>
                            @if($venue->popularity > 90)
                            <div class="venue-hot-badge">Hot 🔥</div>
                            @endif
                        </div>
                        
                        <div class="venue-card-body">
                            <h5 class="venue-title">{{ $venue->name }}</h5>
                            
                            <div class="venue-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ Str::limit($venue->address, 60) }}</span>
                            </div>
                            
                            <!-- Facilities Section -->
                            <div class="venue-facilities">
                                @php
                                    // Cek tipe data facilities
                                    if (is_string($venue->facilities)) {
                                        $facilities = json_decode($venue->facilities, true);
                                    } else {
                                        $facilities = $venue->facilities;
                                    }
                                    
                                    // Pastikan $facilities adalah array
                                    $facilities = is_array($facilities) ? $facilities : [];
                                @endphp
                                
                                @if(count($facilities) > 0)
                                    @foreach(array_slice($facilities, 0, 3) as $facility)
                                        <span class="facility-badge">{{ $facility }}</span>
                                    @endforeach
                                    @if(count($facilities) > 3)
                                        <span class="facility-badge">+{{ count($facilities) - 3 }}</span>
                                    @endif
                                @else
                                    <span class="facility-badge">Fasilitas Lengkap</span>
                                @endif
                            </div>
                            
                            <div class="venue-price-section">
                                <div class="venue-price">
                                    Rp {{ number_format($venue->price_per_hour, 0, ',', '.') }}
                                </div>
                                <div class="venue-price-label">per jam</div>
                            </div>
                            
                            <button class="btn-book mt-3">
                                <i class="fas fa-calendar-check me-2"></i>
                                Pesan Sekarang
                            </button>
                        </div>
                        
                        <div class="venue-footer">
                            <div class="venue-hours">
                                <i class="fas fa-clock"></i>
                                <span>{{ date('H:i', strtotime($venue->open_time)) }} - {{ date('H:i', strtotime($venue->close_time)) }}</span>
                            </div>
                            <div class="venue-popularity">
                                <i class="fas fa-chart-line"></i>
                                <span>{{ $venue->popularity }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($venues->hasPages())
            <div class="pagination-container">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <!-- Previous Button -->
                        @if ($venues->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $venues->previousPageUrl() }}">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        <!-- Page Numbers -->
                        @php
                            $current = $venues->currentPage();
                            $last = $venues->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $current + 2);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $venues->url(1) }}">1</a>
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
                                    <a class="page-link" href="{{ $venues->url($i) }}">{{ $i }}</a>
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
                                <a class="page-link" href="{{ $venues->url($last) }}">{{ $last }}</a>
                            </li>
                        @endif

                        <!-- Next Button -->
                        @if ($venues->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $venues->nextPageUrl() }}">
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
                    <small>Menampilkan {{ $venues->firstItem() }} - {{ $venues->lastItem() }} dari {{ $venues->total() }} venue</small>
                </div>
            </div>
            @endif

            <!-- Event Promotion Section -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="bg-primary text-white rounded-3 p-5 text-center">
                        <h2 class="mb-3">🎉 Mau Ikut Event Seru?</h2>
                        <p class="mb-4">Temukan event futsal terdekat, turnamen seru, dan komunitas yang ramah!</p>
                        <a href="{{ route('events') }}" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-calendar-alt me-2"></i> Lihat Semua Events
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h4 class="footer-title">Tentang Kami</h4>
                    <div class="footer-company">KickZone</div>
                    <p>PT KickZone Maju</p>
                    
                    <div class="footer-contact">
                        <div class="footer-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Alamat:</strong><br>
                                Ruko WOW Sawojajar Kota Malang, Jawa Timur
                            </div>
                        </div>
                        
                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Telepon:</strong><br>
                                0831-9178-882
                            </div>
                        </div>
                        
                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email:</strong><br>
                                info@kickzone.id
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-5 mb-md-0">
                    <h4 class="footer-title">Menu Cepat</h4>
                    <ul class="footer-links">
                        <li>
                            <a href="{{ route('dashboard') }}">
                                <i class="fas fa-chevron-right"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('events') }}">
                                <i class="fas fa-chevron-right"></i>
                                Events
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sparring-club') }}">
                                <i class="fas fa-chevron-right"></i>
                                Sparring Club
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}">
                                <i class="fas fa-chevron-right"></i>
                                Contact Us
                            </a>
                        </li>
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
                    
                    <div class="bg-dark rounded-lg p-3">
                        <small class="d-block mb-2">📱 Download Aplikasi</small>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-sm btn-dark border">
                                <i class="fab fa-google-play me-1"></i> Play Store
                            </a>
                            <a href="#" class="btn btn-sm btn-dark border">
                                <i class="fab fa-apple me-1"></i> App Store
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="footer-divider">
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; 2024 <strong class="text-white">KICKZONE</strong> | All Rights Reserved
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="text-white-50 me-3">Kebijakan Privasi</a>
                        <a href="#" class="text-white-50">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Tambahkan Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol pesan
            const bookButtons = document.querySelectorAll('.btn-book');
            bookButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const venueCard = this.closest('.venue-card');
                    const venueName = venueCard.querySelector('.venue-title').textContent;
                    const venuePrice = venueCard.querySelector('.venue-price').textContent;
                    
                    // Animasi klik
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                    
                    // Simulasi booking
                    const modal = `
                        <div class="booking-modal" style="
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background: rgba(0,0,0,0.5);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            z-index: 9999;
                        ">
                            <div style="
                                background: white;
                                border-radius: 20px;
                                padding: 2rem;
                                max-width: 400px;
                                width: 90%;
                                animation: slideIn 0.3s ease;
                            ">
                                <h4 style="color: #1a73e8; margin-bottom: 1rem;">
                                    <i class="fas fa-calendar-check me-2"></i>
                                    Konfirmasi Booking
                                </h4>
                                <p style="margin-bottom: 1.5rem;">
                                    Anda akan memesan: <strong>${venueName}</strong><br>
                                    Harga: <strong>${venuePrice}</strong>
                                </p>
                                <div style="display: flex; gap: 1rem;">
                                    <button onclick="this.closest('.booking-modal').remove()" 
                                            style="flex: 1; padding: 0.75rem; border: 2px solid #ddd; border-radius: 10px; background: white;">
                                        Batal
                                    </button>
                                    <button onclick="alert('Booking berhasil! Kami akan menghubungi Anda.'); this.closest('.booking-modal').remove()" 
                                            style="flex: 1; padding: 0.75rem; border: none; border-radius: 10px; background: linear-gradient(135deg, #1a73e8, #0d62d9); color: white;">
                                        Konfirmasi
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    document.body.insertAdjacentHTML('beforeend', modal);
                });
            });
            
            // Search form validation
            const searchForm = document.querySelector('form[action="{{ route('dashboard') }}"]');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    const locationInput = this.querySelector('input[name="location"]');
                    if (locationInput && locationInput.value.trim() === '') {
                        e.preventDefault();
                        locationInput.focus();
                        
                        // Tambahkan efek shake
                        locationInput.style.animation = 'shake 0.5s';
                        setTimeout(() => {
                            locationInput.style.animation = '';
                        }, 500);
                    }
                });
            }
            
            // Animasi untuk dropdown sort
            const sortDropdown = document.querySelector('.sort-dropdown .dropdown');
            if (sortDropdown) {
                sortDropdown.addEventListener('show.bs.dropdown', function() {
                    const menu = this.querySelector('.dropdown-menu');
                    if (menu) menu.style.animation = 'slideDown 0.3s ease';
                });
            }
            
            // CTA Event button animation
            const eventCTA = document.querySelector('.bg-primary a.btn');
            if (eventCTA) {
                eventCTA.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = '0 10px 25px rgba(255,255,255,0.3)';
                });
                
                eventCTA.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                    this.style.boxShadow = '';
                });
            }
            
            // Add CSS animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from {
                        opacity: 0;
                        transform: translateY(-20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
                
                .dropdown-item-form {
                    margin: 0;
                }
                
                .dropdown-item-form button {
                    width: 100%;
                    text-align: left;
                    background: none;
                    border: none;
                }
                
                /* Animasi untuk venue cards */
                .venue-card {
                    animation: fadeInUp 0.6s ease-out;
                    animation-fill-mode: both;
                }
                
                .venue-card:nth-child(1) { animation-delay: 0.1s; }
                .venue-card:nth-child(2) { animation-delay: 0.2s; }
                .venue-card:nth-child(3) { animation-delay: 0.3s; }
                .venue-card:nth-child(4) { animation-delay: 0.4s; }
                .venue-card:nth-child(5) { animation-delay: 0.5s; }
                .venue-card:nth-child(6) { animation-delay: 0.6s; }
                .venue-card:nth-child(7) { animation-delay: 0.7s; }
                .venue-card:nth-child(8) { animation-delay: 0.8s; }
                
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>
