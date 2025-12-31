<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KickZone - Sparring Club</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Inter font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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

        .nav-link { font-weight: 500; color: var(--dark-gray) !important; padding: 0.5rem 1rem !important; margin: 0 0.25rem; border-radius: 8px; transition: var(--transition); }
        .nav-link:hover { color: var(--primary-color) !important; background-color: rgba(26, 115, 232, 0.05); }
        .nav-link.active { color: var(--primary-color) !important; background-color: rgba(26, 115, 232, 0.1); font-weight: 600; }

        /* ===== HERO SECTION ===== */
        .sparring-hero { background: linear-gradient(135deg, #FF416C, #FF4B2B); color: white; padding: 4rem 0; margin-bottom: 3rem; position: relative; overflow: hidden; }
        .sparring-hero::before { content: ''; position: absolute; inset: 0; background: url('https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=1200&h=400&fit=crop') center/cover; opacity: 0.12; }
        .sparring-title { font-size: 3rem; font-weight: 900; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px; }
        .sparring-subtitle { font-size: 1.25rem; opacity: 0.9; max-width: 600px; }

        /* ===== SEARCH SECTION ===== */
        .search-section { background: white; border-radius: 20px; padding: 2.5rem; margin-bottom: 2.5rem; box-shadow: var(--shadow-medium); border: 1px solid var(--medium-gray); }
        .search-section h2 { font-size: 1.75rem; font-weight: 700; color: var(--text-dark); margin-bottom: 1.5rem; display:flex; align-items:center; gap: .75rem; }
        .search-input-group { border: 2px solid var(--medium-gray); border-radius: 12px; overflow: hidden; transition: var(--transition); }
        .search-input-group:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.2); }
        .search-input-group .input-group-text { background: white; border: none; padding: 0.875rem 1.25rem; color: var(--primary-color); font-size: 1.1rem; }
        .search-input-group .form-control { border: none; padding: 0.875rem; font-size: 1rem; font-weight: 400; }
        .search-btn { background: linear-gradient(135deg, #FF416C, #FF4B2B); color: white; border: none; border-radius: 12px; padding: 0.875rem 1.75rem; font-weight: 600; font-size: 1rem; transition: var(--transition); }
        .search-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 65, 108, 0.3); }

        /* ===== SPARRING CARDS ===== */
        .sparring-card { border: none; border-radius: 20px; overflow: hidden; transition: var(--transition); box-shadow: var(--shadow-light); background: white; margin-bottom: 1.5rem; height: 100%; }
        .sparring-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-heavy); }
        .sparring-header { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; padding: 1.5rem; position: relative; }
        .sparring-team-name { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .sparring-level { display:flex; align-items:center; gap:.5rem; font-size:1rem; }
        .level-stars { color: var(--accent-color); font-size: 1.2rem; letter-spacing: 2px; }
        .sparring-content { padding: 1.5rem; display:flex; flex-direction:column; flex-grow:1; }
        .sparring-info { margin-bottom: 1.5rem; }
        .info-item { display:flex; align-items:flex-start; gap:.75rem; margin-bottom:1rem; font-size:.95rem; }
        .info-item i { color: var(--primary-color); margin-top: .2rem; min-width:20px; }
        .sparring-description { color: var(--dark-gray); font-size:.95rem; line-height:1.6; margin-bottom:1.5rem; flex-grow:1; }
        .sparring-footer { display:flex; justify-content:space-between; align-items:center; padding-top:1.5rem; border-top:1px solid var(--medium-gray); }
        .sparring-members { display:flex; align-items:center; gap:.5rem; font-size:.9rem; color:var(--dark-gray); }
        .sparring-members i { color: var(--secondary-color); }
        .btn-join { background: linear-gradient(135deg, #FF416C, #FF4B2B); color: white; border: none; border-radius:12px; padding:.75rem 1.5rem; font-weight:600; font-size:.95rem; transition: var(--transition); display:flex; align-items:center; gap:.5rem; }
        .btn-join:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,65,108,0.3); }
        .btn-join-full { background: var(--dark-gray); cursor: not-allowed; color: white; }

        /* ===== PAGINATION ===== */
        .pagination-container { margin-top:3rem; margin-bottom:2rem; }
        .page-item .page-link { border: none; border-radius:10px; padding: .75rem 1.25rem; font-weight:600; color:var(--dark-gray); transition: var(--transition); background:white; box-shadow:var(--shadow-light); }
        .page-item .page-link:hover { color:var(--primary-color); background-color: rgba(26,115,232,0.05); transform: translateY(-2px); }
        .page-item.active .page-link { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color:white; box-shadow: 0 4px 12px rgba(26,115,232,0.3); }
        .page-item.disabled .page-link { color: var(--medium-gray); background-color: var(--light-gray); }

        /* ===== FOOTER ===== */
        .footer { background: linear-gradient(135deg, #2c3e50, #34495e); color:white; padding:4rem 0 2rem; margin-top:4rem; }
        .footer-title { font-size:1.25rem; font-weight:700; color:white; margin-bottom:1.5rem; }
        .footer-contact-item { display:flex; align-items:flex-start; gap:.75rem; margin-bottom:.75rem; font-size:.95rem; opacity:.9; }
        .footer-contact-item i { color:var(--accent-color); }
        .footer-links { list-style:none; padding:0; }
        .footer-links li { margin-bottom:.75rem; }
        .footer-links a { color: rgba(255,255,255,0.85); text-decoration:none; transition:var(--transition); }
        .footer-links a:hover { color:var(--accent-color); padding-left:.5rem; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sparring-title { font-size: 2.5rem; }
            .search-section { padding: 1.5rem; }
            .sparring-card { margin-bottom: 1.5rem; }
        }

        /* ANIMATIONS */
        @keyframes fadeInUp { from { opacity:0; transform: translateY(30px); } to { opacity:1; transform:translateY(0); } }
        .sparring-card { animation: fadeInUp 0.6s ease-out; animation-fill-mode: both; }
        .sparring-card:nth-child(1) { animation-delay: 0.1s; }
        .sparring-card:nth-child(2) { animation-delay: 0.2s; }
        .sparring-card:nth-child(3) { animation-delay: 0.3s; }
        .sparring-card:nth-child(4) { animation-delay: 0.4s; }
        .sparring-card:nth-child(5) { animation-delay: 0.5s; }
        .sparring-card:nth-child(6) { animation-delay: 0.6s; }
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
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('events') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('sparring-club') }}">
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

    <!-- Hero Section -->
    <div class="sparring-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h1 class="sparring-title">CARI LAWAN SPARING</h1>
                    <p class="sparring-subtitle">Temukan tim sparring yang sesuai dengan levelmu. Tingkatkan kemampuan bermain futsal dengan bertanding melawan berbagai tim.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Search Section -->
            <div class="search-section mb-5">
                <h2><i class="fas fa-search"></i> Cari Tim Sparring</h2>

                {{-- Alerts (message / success / error) --}}
                @if(session('message'))
                    <div class="alert alert-info">{{ session('message') }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('sparring.search') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-md-4">
                        <div class="search-input-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="location"
                                       placeholder="Cari Lokasi"
                                       value="{{ old('location', request('location')) }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="search-input-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-signal"></i></span>
                                <select class="form-control" name="level">
                                    <option value="">Semua Level</option>
                                    @for($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ (string)request('level') === (string)$i ? 'selected' : '' }}>
                                            {!! str_repeat('★', $i) !!}{{ str_repeat('☆', 5 - $i) }}
                                            @if($i == 1) (Beginner) @elseif($i == 3) (Intermediate) @elseif($i == 5) (Advanced) @endif
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="search-input-group">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                <input type="date"
                                       class="form-control"
                                       name="date"
                                       value="{{ old('date', request('date')) }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="search-btn w-100"><i class="fas fa-search me-2"></i>Cari</button>
                    </div>
                </form>

                <div class="mt-3">
                    <small class="text-muted"><i class="fas fa-lightbulb me-1"></i> Tips: Pilih level yang sesuai dengan kemampuan timmu untuk pengalaman sparring yang optimal</small>
                </div>
            </div>

            {{-- Sparring Teams --}}
            <h2 class="mb-4" style="font-size: 1.75rem; font-weight: 700;"><i class="fas fa-users me-2"></i>Tim Tersedia</h2>

            <div class="row">
                @forelse($teams as $team)
                    <div class="col-lg-6 col-md-6 mb-4">
                        <div class="sparring-card">
                            <div class="sparring-header">
                                <div class="sparring-team-name">{{ $team->team_name ?? 'Tim' }}</div>
                                <div class="sparring-level">
                                    <span class="level-stars">{!! $team->level_stars ?? str_repeat('★', (int)($team->level ?? 1)) !!}</span>
                                    <span>{{ $team->skill_level ?? ('Level ' . ($team->level ?? '-')) }}</span>
                                </div>
                            </div>

                            <div class="sparring-content">
                                <div class="sparring-info">
                                    <div class="info-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <div>
                                            <strong>
                                                {{ $team->formatted_date ?? (isset($team->match_date) ? \Carbon\Carbon::parse($team->match_date)->format('d F Y') : '-') }}
                                            </strong><br>
                                            <span class="text-muted">{{ $team->match_time ?? ($team->event_time ?? '-') }}</span>
                                        </div>
                                    </div>

                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <div>
                                            <strong>Lokasi:</strong><br>
                                            <span class="text-muted">{{ $team->location ?? '-' }}</span>
                                        </div>
                                    </div>

                                    <div class="info-item">
                                        <i class="fas fa-comments"></i>
                                        <div>
                                            <strong>Kontak:</strong><br>
                                            <span class="text-muted">Via {{ ucfirst($team->contact_method ?? 'whatsapp') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <p class="sparring-description">{{ $team->description ?? '-' }}</p>

                                <div class="sparring-footer">
                                    <div class="sparring-members">
                                        <i class="fas fa-user-friends"></i>
                                        <span>{{ $team->member_count ?? 0 }}/{{ $team->max_members ?? 0 }} Anggota</span>

                                        @php
                                            $available = $team->available_slots ?? (($team->max_members ?? 0) - ($team->member_count ?? 0));
                                        @endphp

                                        @if($available > 0)
                                            <span class="badge bg-success ms-2">{{ $available }} slot tersedia</span>
                                        @else
                                            <span class="badge bg-danger ms-2">Penuh</span>
                                        @endif
                                    </div>

                                    @if(($team->member_count ?? 0) >= ($team->max_members ?? 0))
                                        <button class="btn-join btn-join-full" disabled><i class="fas fa-times-circle me-1"></i> Tim Penuh</button>
                                    @else
                                        @auth
                                            <form action="{{ route('sparring.join', $team->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn-join"><i class="fas fa-user-plus me-1"></i> Gabung Tim</button>
                                            </form>
                                        @else
                                            <a href="{{ route('login', ['redirect' => url()->full()]) }}" class="btn-join" style="background: #f59e0b;">
                                                <i class="fas fa-sign-in-alt me-1"></i> Login untuk Gabung
                                            </a>
                                        @endauth
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Tidak ditemukan tim sparring sesuai filter.</div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination: preserve query params --}}
            @php $teamsPaginator = $teams->appends(request()->except('page')); @endphp

            @if($teams->hasPages())
                <div class="pagination-container">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            {{-- Previous --}}
                            @if ($teamsPaginator->onFirstPage())
                                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $teamsPaginator->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a></li>
                            @endif

                            {{-- Page numbers (smart window) --}}
                            @php
                                $current = $teamsPaginator->currentPage();
                                $last = $teamsPaginator->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if($start > 1)
                                <li class="page-item"><a class="page-link" href="{{ $teamsPaginator->url(1) }}">1</a></li>
                                @if($start > 2)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $current)
                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $teamsPaginator->url($i) }}">{{ $i }}</a></li>
                                @endif
                            @endfor

                            @if($end < $last)
                                @if($end < $last - 1)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item"><a class="page-link" href="{{ $teamsPaginator->url($last) }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            @if ($teamsPaginator->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $teamsPaginator->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a></li>
                            @else
                                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span></li>
                            @endif
                        </ul>
                    </nav>

                    <div class="text-center mt-3 text-muted">
                        <small>Menampilkan {{ $teams->firstItem() ?? 0 }} - {{ $teams->lastItem() ?? 0 }} dari {{ $teams->total() ?? 0 }} tim sparring</small>
                    </div>
                </div>
            @endif

            <!-- Call to Action -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="bg-primary text-white rounded-3 p-5 text-center">
                        <h2 class="mb-3">Cari Lawan, Sparring Jadi Lebih Mudah</h2>
                        <p class="mb-4">Bergabung dengan komunitas sparring terbesar di Indonesia. Tingkatkan skill, perluas jaringan, dan rasakan pengalaman bertanding yang seru!</p>
                        <a href="{{ route('events') }}" class="btn btn-light btn-lg px-4"><i class="fas fa-calendar-alt me-2"></i> Lihat Event Terdekat</a>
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
                    <div class="fw-600 mb-2">KickZone</div>
                    <p class="mb-3">PT KickZone Maju</p>

                    <div class="footer-contact">
                        <div class="footer-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>Ruko WOW Sawojajar Kota Malang, Jawa Timur</div>
                        </div>

                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <div>0831-9178-882</div>
                        </div>

                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>info@kickzone.id</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-5 mb-md-0">
                    <h4 class="footer-title">Menu Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('events') }}">Events</a></li>
                        <li><a href="{{ route('sparring-club') }}">Sparring Club</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="footer-title">Ikuti Kami</h4>
                    <div class="d-flex gap-3 mb-4">
                        <a href="#" class="btn btn-outline-light rounded-circle p-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <hr class="bg-light opacity-25 my-4">

            <div class="text-center pt-3">
                <p class="mb-0">&copy; 2024 KICKZONE | All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Join team button animation: intercept form submit to show small animation,
            // then submit (works only for auth forms where actual POST will be processed)
            const joinButtons = document.querySelectorAll('.btn-join:not(.btn-join-full)');
            joinButtons.forEach(button => {
                // If the button is inside a form (auth), we intercept to show feedback
                button.addEventListener('click', function(e) {
                    const form = this.closest('form');
                    if (!form) return; // guest login links won't submit

                    e.preventDefault();

                    const teamNameEl = this.closest('.sparring-card')?.querySelector('.sparring-team-name');
                    const teamName = teamNameEl ? teamNameEl.textContent.trim() : '';

                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
                    this.disabled = true;

                    setTimeout(() => {
                        // Submit actual form (this will run backend logic)
                        form.submit();
                    }, 900);
                });
            });

            // Search form subtle validation (visual only)
            const searchForm = document.querySelector('form[action="{{ route('sparring.search') }}"]');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    const locationInput = this.querySelector('input[name="location"]');
                    if (locationInput && locationInput.value.trim() === '') {
                        locationInput.style.animation = 'shake 0.5s';
                        setTimeout(() => locationInput.style.animation = '', 500);
                    }
                });
            }

            // Date input: min value = today
            const dateInput = document.querySelector('input[name="date"]');
            if (dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.min = today;
            }

            // Small css for shake animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>
