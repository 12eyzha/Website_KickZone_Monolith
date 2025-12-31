<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KickZone - Contact Us</title>

    <!-- External -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg: #f8fafc;
            --card: #ffffff;
            --muted: #64748b;
            --text: #0f172a;
            --primary: #1a73e8;
            --primary-dark: #0d62d9;
            --accent: #fbbc05;
            --glass: rgba(255,255,255,0.6);
            --shadow-sm: 0 6px 18px rgba(13,46,86,0.06);
            --shadow-md: 0 12px 36px rgba(13,46,86,0.08);
            --radius-lg: 18px;
        }

        /* Reset & base */
        * { box-sizing: border-box; }
        html,body { height:100%; }
        body{
            margin:0;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            line-height:1.5;
            display:flex;
            flex-direction:column;
            min-height:100vh;
        }

        /* NAVBAR */
        .navbar {
            background: var(--card);
            box-shadow: var(--shadow-sm);
            padding: 0.9rem 0;
            position: sticky;
            top: 0;
            z-index: 1100;
        }
        .navbar .container{ max-width:1200px; }
        .navbar-brand { font-weight:800; color:var(--primary) !important; display:flex; align-items:center; gap:10px; }
        .navbar-brand i { color:var(--accent); font-size:1.5rem; }
        .nav-link { color: #374151 !important; font-weight:500; border-radius:10px; padding:0.5rem 0.85rem; }
        .nav-link:hover { color:var(--primary) !important; background: rgba(26,115,232,0.06); }
        .nav-link.active { color:var(--primary) !important; background: rgba(26,115,232,0.08); font-weight:600; }

        /* Header */
        .page-header {
            background: linear-gradient(135deg,var(--primary),var(--primary-dark));
            color: white;
            padding: 2.8rem 0;
            border-radius: 0 0 calc(var(--radius-lg) + 2px) calc(var(--radius-lg) + 2px);
            box-shadow: var(--shadow-md);
            margin-bottom: 2.25rem;
        }
        .page-header .inner {
            max-width:1200px;
            margin:0 auto;
            padding: 0 18px;
            text-align:center;
        }
        .page-header h1 { margin:0; font-size:2.25rem; font-weight:800; letter-spacing:0.6px; }
        .page-header p { margin-top:10px; opacity:0.95; color:rgba(255,255,255,0.92); max-width:760px; margin-left:auto; margin-right:auto; }

        /* Layout */
        main.contact-section { flex:1 0 auto; padding: 1.5rem 0 3.5rem; width:100%; }
        .container--lg{ max-width:1200px; margin:0 auto; padding:0 18px; }

        /* Card */
        .contact-card{
            background:var(--card);
            border-radius:16px;
            padding:2rem;
            box-shadow:var(--shadow-sm);
            border: 1px solid rgba(14,30,37,0.03);
        }
        .section-title { display:flex; align-items:center; gap:14px; font-size:1.5rem; font-weight:700; margin-bottom:1rem; }
        .section-title i { color:var(--primary); font-size:1.4rem; }

        /* Form elements */
        .form-label{ font-weight:600; color:var(--text); }
        .form-control, .form-select {
            border-radius:10px;
            border:1px solid rgba(14,30,37,0.08);
            padding:0.85rem 1rem;
            background: #fff;
            transition: box-shadow .18s ease, border-color .18s ease;
        }
        .form-control:focus, .form-select:focus{
            outline:none;
            border-color: var(--primary);
            box-shadow: 0 6px 20px rgba(26,115,232,0.09);
        }
        .form-control-lg { padding:1rem 1rem; font-size:1rem; }

        .textarea-group { position:relative; }
        .textarea-counter {
            position:absolute;
            right:12px;
            bottom:10px;
            background:white;
            padding:4px 8px;
            border-radius:999px;
            font-size:12px;
            color:var(--muted);
            box-shadow: 0 6px 18px rgba(13,46,86,0.03);
        }

        /* Buttons */
        .submit-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            width:100%;
            padding:12px 16px;
            border-radius:12px;
            border:none;
            color:white;
            font-weight:700;
            background: linear-gradient(135deg,var(--primary),var(--primary-dark));
            box-shadow: 0 8px 30px rgba(26,115,232,0.12);
            transition: transform .12s ease, box-shadow .12s ease;
        }
        .submit-btn:hover{ transform: translateY(-3px); box-shadow: 0 16px 40px rgba(26,115,232,0.14); }
        .submit-btn:disabled{ opacity:.7; transform:none; box-shadow:none; cursor:not-allowed; }

        /* Info cards */
        .info-card { background: linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; border-radius:12px; padding:18px; text-align:center; box-shadow:var(--shadow-sm); }
        .info-card .info-icon { width:64px; height:64px; border-radius:999px; display:inline-flex; align-items:center; justify-content:center; background: rgba(255,255,255,0.12); font-size:20px; margin-bottom:12px; }
        .info-title{ font-weight:700; margin-bottom:6px; }
        .info-content{ opacity:0.95; font-size:14px; line-height:1.5; }

        /* Map */
        .map-section { margin-top:28px; border-radius:14px; overflow:hidden; box-shadow:var(--shadow-sm); border:1px solid rgba(14,30,37,0.04); }
        .map-header{ display:flex; align-items:center; gap:12px; padding:14px 18px; background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:white; }
        .map-container{ height:360px; display:flex; align-items:center; justify-content:center; background:linear-gradient(180deg,#f3f6f9,#eef4fb); color:var(--muted); }

        /* Footer */
        .footer{ background: linear-gradient(135deg,#223047,#2c3e50); color:white; padding:3.5rem 0 2.5rem; margin-top:auto; }
        .footer a{ color: rgba(255,255,255,0.9); text-decoration:none; }
        .footer a:hover{ color: var(--accent); }

        /* Alerts */
        .alert { border-radius:12px; border:none; padding:12px 14px; box-shadow:var(--shadow-sm); }
        .alert-success{ background: rgba(16,185,129,0.06); color:#065f46; border-left:4px solid #10b981; }
        .alert-danger{ background: rgba(239,68,68,0.06); color:#9b1c1c; border-left:4px solid #ef4444; }

        /* Responsive */
        @media (max-width: 992px){
            .page-header h1{ font-size:1.9rem; }
            .container--lg{ padding:0 14px; }
        }
        @media (max-width: 768px){
            .map-container{ height:260px; }
            .section-title{ font-size:1.25rem; gap:10px; }
            .info-card .info-icon{ width:56px; height:56px; }
        }

        /* micro animations */
        @keyframes shake {
            0%,100%{ transform: translateX(0); }
            20%,60%{ transform: translateX(-6px); }
            40%,80%{ transform: translateX(6px); }
        }
        .is-invalid{ animation: shake .45s; border-color:#ef4444 !important; }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-futbol"></i>
                <span>KickZone</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-home me-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('events') }}"><i class="fas fa-calendar-alt me-1"></i> Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sparring-club') }}"><i class="fas fa-users me-1"></i> Sparring Club</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('contact') }}"><i class="fas fa-envelope me-1"></i> Contact Us</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    @auth
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-600">Halo {{ Auth::user()->name }}!</div>
                            <small class="text-muted">Ada yang bisa kami bantu?</small>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i> Akun
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('events') }}"><i class="fas fa-calendar-alt me-2"></i>Event Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="me-3 text-end d-none d-md-block">
                            <div class="fw-600">Halo User!</div>
                            <small class="text-muted">Ada yang bisa kami bantu?</small>
                        </div>

                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>

                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i> Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="page-header" role="banner">
        <div class="inner">
            <h1>Kontak Kami</h1>
            <p>Punya pertanyaan, saran, atau butuh bantuan? Isi formulir di bawah — tim KickZone akan merespons secepatnya.</p>
        </div>
    </header>

    <!-- MAIN -->
    <main class="contact-section">
        <div class="container--lg">

            {{-- server-side flash --}}
            @if(session('success'))
                <div class="alert alert-success mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="contact-card">
                        <div class="section-title">
                            <i class="fas fa-paper-plane"></i>
                            <span>Kirim Pesan</span>
                        </div>

                        {{-- keep form action simple (same as before) --}}
                        <form id="contactForm" method="POST" action="{{ url()->current() }}" novalidate>
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label required-field">Nama Depan</label>
                                    <input id="first_name" name="first_name" type="text" class="form-control form-control-lg" placeholder="Masukkan nama depan" value="{{ old('first_name') }}" required>
                                    <div class="invalid-feedback">Harap isi nama depan Anda.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Nama Belakang</label>
                                    <input id="last_name" name="last_name" type="text" class="form-control form-control-lg" placeholder="Masukkan nama belakang" value="{{ old('last_name') }}">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label required-field">Email</label>
                                    <input id="email" name="email" type="email" class="form-control form-control-lg" placeholder="nama@contoh.com" value="{{ old('email') }}" required>
                                    <div class="invalid-feedback">Harap isi email yang valid.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="telephone" class="form-label required-field">Telepon</label>
                                    <input id="telephone" name="telephone" type="tel" class="form-control form-control-lg" placeholder="08xx-xxxx-xxxx" value="{{ old('telephone') }}" required>
                                    <div class="invalid-feedback">Harap isi nomor telepon yang valid.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label required-field">Subjek</label>
                                <select id="subject" name="subject" class="form-select form-control-lg" required>
                                    <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Pilih subjek pesan</option>
                                    <option value="booking" {{ old('subject') == 'booking' ? 'selected' : '' }}>Pertanyaan tentang Booking</option>
                                    <option value="venue" {{ old('subject') == 'venue' ? 'selected' : '' }}>Informasi Venue</option>
                                    <option value="event" {{ old('subject') == 'event' ? 'selected' : '' }}>Pertanyaan tentang Event</option>
                                    <option value="sparring" {{ old('subject') == 'sparring' ? 'selected' : '' }}>Informasi Sparring Club</option>
                                    <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>Masalah Teknis</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                <div class="invalid-feedback">Harap pilih subjek pesan.</div>
                            </div>

                            <div class="mb-3 textarea-group">
                                <label for="comment" class="form-label required-field">Pesan</label>
                                <textarea id="comment" name="comment" class="form-control form-control-lg" rows="5" maxlength="500" placeholder="Tulis pesan Anda..." required>{{ old('comment') }}</textarea>
                                <div class="textarea-counter"><span id="charCount">{{ strlen(old('comment','')) }}</span>/500</div>
                                <div class="invalid-feedback">Harap isi pesan Anda.</div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input id="humanVerification" name="human_verification" class="form-check-input" type="checkbox" {{ old('human_verification') ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="humanVerification">Saya bukan robot</label>
                                    <div class="invalid-feedback">Harap centang kotak ini untuk melanjutkan.</div>
                                </div>
                            </div>

                            <button id="submitBtn" type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i> Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="info-title">Alamat Kantor</div>
                                <div class="info-content">Ruko WOW Sawojajar Kota Malang<br>Jawa Timur, Indonesia<br>65138</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                                <div class="info-title">Telepon</div>
                                <div class="info-content">0831-9178-882<br><small>(Senin - Jumat, 08:00 - 17:00)</small></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="info-card">
                                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                                <div class="info-title">Email</div>
                                <div class="info-content">info@kickzone.id<br>support@kickzone.id</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="map-section">
                <div class="map-header">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3 style="margin:0;">Lokasi Kami</h3>
                </div>
                <div class="map-container">
                    <div style="text-align:center;">
                        <i class="fas fa-map-marker-alt" style="font-size:48px;color:rgba(26,115,232,.15);"></i>
                        <h4 style="margin-top:8px;margin-bottom:6px;color:var(--text);">Peta Lokasi KickZone</h4>
                        <p style="margin:0;color:var(--muted);">Ruko WOW Sawojajar, Kota Malang — (Peta akan ditampilkan di sini)</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container--lg">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h4 class="footer-title">Tentang Kami</h4>
                    <div style="color:var(--accent);font-weight:700;margin-bottom:6px;">KickZone</div>
                    <p style="color:rgba(255,255,255,0.9);margin-bottom:12px;">PT KickZone Maju</p>

                    <div style="color:rgba(255,255,255,0.9);">
                        <div style="margin-bottom:10px;"><i class="fas fa-map-marker-alt me-2"></i>Ruko WOW Sawojajar Kota Malang, Jawa Timur</div>
                        <div style="margin-bottom:10px;"><i class="fas fa-phone me-2"></i>0831-9178-882</div>
                        <div><i class="fas fa-envelope me-2"></i>info@kickzone.id</div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <h4 class="footer-title">Menu Cepat</h4>
                    <ul style="list-style:none;padding:0;margin:0;color:rgba(255,255,255,0.9);">
                        <li style="margin-bottom:10px;"><a href="{{ route('dashboard') }}"><i class="fas fa-chevron-right me-2"></i>Dashboard</a></li>
                        <li style="margin-bottom:10px;"><a href="{{ route('events') }}"><i class="fas fa-chevron-right me-2"></i>Events</a></li>
                        <li style="margin-bottom:10px;"><a href="{{ route('sparring-club') }}"><i class="fas fa-chevron-right me-2"></i>Sparring Club</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-chevron-right me-2"></i>Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h4 class="footer-title">Ikuti Kami</h4>
                    <div style="display:flex;gap:10px;margin-bottom:14px;">
                        <a href="#" style="background:transparent;border:1px solid rgba(255,255,255,0.12);padding:8px;border-radius:999px;color:white;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="background:transparent;border:1px solid rgba(255,255,255,0.12);padding:8px;border-radius:999px;color:white;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="background:transparent;border:1px solid rgba(255,255,255,0.12);padding:8px;border-radius:999px;color:white;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="background:transparent;border:1px solid rgba(255,255,255,0.12);padding:8px;border-radius:999px;color:white;"><i class="fab fa-youtube"></i></a>
                    </div>

                    <div style="background:rgba(0,0,0,0.12);padding:12px;border-radius:10px;">
                        <small style="color:rgba(255,255,255,0.9);">📱 Download Aplikasi</small>
                        <div style="margin-top:8px;display:flex;gap:8px;">
                            <a href="#" style="background:#111;padding:8px;border-radius:8px;color:white;font-size:13px;text-decoration:none;"><i class="fab fa-google-play me-1"></i> Play Store</a>
                            <a href="#" style="background:#111;padding:8px;border-radius:8px;color:white;font-size:13px;text-decoration:none;"><i class="fab fa-apple me-1"></i> App Store</a>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.06);margin:28px 0;">

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div style="color:rgba(255,255,255,0.85)">&copy; 2024 <strong>KICKZONE</strong> | All Rights Reserved</div>
                <div>
                    <a href="#" style="margin-right:10px;color:rgba(255,255,255,0.7);">Kebijakan Privasi</a>
                    <a href="#" style="color:rgba(255,255,255,0.7);">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            const form = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const charCount = document.getElementById('charCount');
            const comment = document.getElementById('comment');
            const tel = document.getElementById('telephone');

            if(comment && charCount){
                comment.addEventListener('input', () => {
                    charCount.textContent = comment.value.length;
                });
            }

            if(tel){
                tel.addEventListener('input', function(){
                    let v = this.value.replace(/\D/g,'');
                    if(v.length > 4 && v.length <= 8) v = v.replace(/(\d{4})(\d+)/, '$1-$2');
                    else if(v.length > 8) v = v.replace(/(\d{4})(\d{4})(\d+)/, '$1-$2-$3');
                    this.value = v;
                });
            }

            if(form){
                form.addEventListener('submit', function(e){
                    e.preventDefault();

                    // basic client validation
                    let valid = true;
                    const required = form.querySelectorAll('[required]');
                    required.forEach(f => {
                        f.classList.remove('is-invalid');
                        if(!f.value || !f.value.toString().trim()){
                            f.classList.add('is-invalid');
                            valid = false;
                        } else if(f.type === 'email'){
                            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                            if(!re.test(f.value)){ f.classList.add('is-invalid'); valid=false; }
                        } else if(f.id === 'telephone'){
                            const digits = f.value.replace(/\D/g,'');
                            if(digits.length < 10){ f.classList.add('is-invalid'); valid=false; }
                        }
                    });

                    if(!valid){
                        const invalid = form.querySelectorAll('.is-invalid');
                        invalid.forEach(el => {
                            el.style.animation = 'shake .45s';
                            setTimeout(()=> el.style.animation = '', 500);
                        });
                        return;
                    }

                    // show loading
                    const originalHtml = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
                    submitBtn.disabled = true;

                    // simulate server call (backend integration optional)
                    setTimeout(() => {
                        // show a client-side alert (server flash will be used when available)
                        const alertBox = document.createElement('div');
                        alertBox.className = 'alert alert-success';
                        alertBox.innerHTML = '<i class="fas fa-check-circle me-2"></i>Pesan Anda telah berhasil dikirim!';
                        document.querySelector('.container--lg').insertBefore(alertBox, document.querySelector('.container--lg').firstChild);

                        form.reset();
                        if(charCount) charCount.textContent = '0';
                        submitBtn.innerHTML = originalHtml;
                        submitBtn.disabled = false;

                        // auto close alert
                        setTimeout(()=> {
                            try {
                                const bs = bootstrap.Alert;
                                // find first .alert and close via bootstrap if available
                                const a = document.querySelector('.alert');
                                if(a) new bs(a).close();
                            } catch(e){}
                        }, 4500);

                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }, 1100);
                });
            }
        })();
    </script>
</body>
</html>
