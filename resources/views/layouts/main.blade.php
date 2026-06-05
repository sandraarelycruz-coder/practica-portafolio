<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}" />
    <title>Portafolio</title>

    <style>
        :root {
            --bg-primary: #080c14;
            --bg-card: #0d1220;
            --bg-card2: #111827;
            --accent: #38bdf8;
            --accent2: #818cf8;
            --accent-glow: rgba(56,189,248,0.18);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #475569;
            --border: rgba(148,163,184,0.10);
            --border-hover: rgba(56,189,248,0.35);
            --success: #34d399;
            --danger: #f87171;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            margin: 0;
        }

        /* Animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(56,189,248,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56,189,248,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        /* Glow orbs */
        .glow-orb-1 {
            position: fixed;
            top: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56,189,248,0.07) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .glow-orb-2 {
            position: fixed;
            bottom: -200px;
            right: -200px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(129,140,248,0.07) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1rem;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            position: sticky;
            top: 2rem;
        }

        .sidebar-banner {
            display: none;
        }

        .sidebar-avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 3px solid var(--accent);
            box-shadow: 0 0 20px var(--accent-glow);
            object-fit: cover;
            display: block;
            margin: 0 auto 14px;
            position: static;
            transform: none;
        }

        .sidebar-body {
            padding: 28px 24px 24px;
            text-align: center;
        }

        .sidebar-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 6px;
        }

        .sidebar-title {
            font-size: 0.78rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent);
            background: rgba(56,189,248,0.08);
            border: 1px solid rgba(56,189,248,0.2);
            border-radius: 999px;
            padding: 4px 14px;
            display: inline-block;
            margin-bottom: 18px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .social-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg-card2);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
            transition: all 0.2s;
            text-decoration: none;
        }

        .social-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .info-list {
            background: var(--bg-card2);
            border-radius: 12px;
            padding: 4px 0;
            margin-bottom: 18px;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        .info-row:last-child { border-bottom: none; }

        .info-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: rgba(56,189,248,0.08);
            border: 1px solid rgba(56,189,248,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: var(--accent);
            flex-shrink: 0;
        }

        .info-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .info-value {
            font-size: 0.85rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .download-btn {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border: none;
            border-radius: 10px;
            color: var(--bg-primary);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .download-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(56,189,248,0.3);
        }

        /* NAVBAR */
        .main-nav {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 8px;
            display: flex;
            gap: 4px;
            margin-bottom: 24px;
        }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 10px 8px;
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item i { font-size: 1.1rem; }

        .nav-item:hover {
            background: rgba(56,189,248,0.06);
            color: var(--accent);
        }

        .nav-item.active {
            background: rgba(56,189,248,0.1);
            color: var(--accent);
            border: 1px solid rgba(56,189,248,0.2);
        }

        /* CONTENT CARD */
        .content-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px;
            overflow: hidden;
            width: 100%;
        }

        /* SECTION HEADINGS */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0 0 8px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 2px;
        }

        /* SKILLS BOXES */
        .skill-box {
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all 0.2s;
        }

        .skill-box:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }

        .skill-box-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(56,189,248,0.08);
            border: 1px solid rgba(56,189,248,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .skill-box-icon img { width: 24px; height: 24px; object-fit: contain; }

        /* PROGRESS BAR */
        .progress-track {
            height: 6px;
            background: var(--bg-card2);
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 999px;
        }

        /* TIMELINE (experience) */
        .timeline-item {
            position: relative;
            padding-left: 24px;
            margin-bottom: 28px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 6px;
            bottom: -28px;
            width: 2px;
            background: linear-gradient(180deg, var(--accent), transparent);
        }

        .timeline-item:last-child::before { display: none; }

        .timeline-dot {
            position: absolute;
            left: -4px;
            top: 6px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 8px var(--accent-glow);
        }

        /* PROJECT CARD */
        .project-card {
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.25s;
        }

        .project-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.4);
        }

        .project-card-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .project-card-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #0f1924, #1a2744);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .project-card-body { padding: 20px; }

        .tech-badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--accent);
            background: rgba(56,189,248,0.08);
            border: 1px solid rgba(56,189,248,0.2);
            border-radius: 999px;
            padding: 2px 10px;
            margin-bottom: 10px;
        }

        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s;
        }

        .project-link:hover { color: var(--accent); }

        /* CONTACT FORM */
        .form-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 6px;
            display: block;
        }

        .form-input {
            width: 100%;
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 16px;
            color: var(--text-primary);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(56,189,248,0.08);
        }

        .form-input::placeholder { color: var(--text-muted); }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: var(--bg-primary);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 0.88rem;
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .submit-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(56,189,248,0.3);
        }

        /* MOBILE NAV */
        .mobile-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .mobile-nav-menu {
            display: none;
            position: fixed;
            top: 57px;
            left: 0;
            right: 0;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            z-index: 99;
        }

        .mobile-nav-menu.open { display: block; }

        .mobile-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid var(--border);
            transition: all 0.15s;
        }

        .mobile-nav-item:hover, .mobile-nav-item.active {
            color: var(--accent);
            background: rgba(56,189,248,0.05);
        }

        /* FOOTER */
        .page-footer {
            text-align: center;
            padding: 24px;
            font-size: 0.8rem;
            color: var(--text-muted);
            border-top: 1px solid var(--border);
            margin-top: 32px;
        }

        .page-footer a { color: var(--accent); text-decoration: none; }

        /* ALERTS */
        .alert-warning {
            background: rgba(251,191,36,0.08);
            border: 1px solid rgba(251,191,36,0.25);
            color: #fbbf24;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(52,211,153,0.08);
            border: 1px solid rgba(52,211,153,0.25);
            color: var(--success);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        .alert-error {
            background: rgba(248,113,113,0.08);
            border: 1px solid rgba(248,113,113,0.25);
            color: var(--danger);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        /* THEME TOGGLE */
        .theme-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-card2);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .theme-toggle-btn:hover { border-color: var(--accent); color: var(--accent); }

        .menu-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-card2);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* GRID LAYOUT */
        .layout-grid {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
            padding: 24px 0;
        }

        .content-column {
            min-width: 0;
            overflow: hidden;
        }

        @media (max-width: 1024px) {
            .layout-grid { grid-template-columns: 1fr; }
            .sidebar-wrapper { display: none; }
            .content-card { padding: 24px 20px; }
        }

        @media (max-width: 640px) {
            .content-card { padding: 20px 16px; }
        }

        /* ABOUT ME SECTION */
        .about-section { margin-bottom: 40px; }

        .about-text {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-top: 12px;
        }

        /* BRAND SLIDER */
        .clients-section {
            background: var(--bg-card2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px 24px;
            margin-top: 32px;
            text-align: center;
        }

        .clients-title {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .brand-img {
            opacity: 0.4;
            filter: grayscale(1);
            transition: all 0.2s;
            max-height: 36px;
            object-fit: contain;
        }

        .brand-img:hover { opacity: 0.8; filter: grayscale(0); }
    </style>

    <script>
        if (localStorage.getItem("color-theme") === "dark" || (!("color-theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
    </script>
</head>

<body>
    @yield('preloader')

    @php
        $profile = \App\Models\Profile::first();
    @endphp

    <div class="glow-orb-1"></div>
    <div class="glow-orb-2"></div>

    <!-- Mobile Topbar -->
    <div class="mobile-topbar lg:hidden">
        <span style="font-family:'Syne',sans-serif; font-weight:800; font-size:1rem; color:var(--accent)">
            {{ $profile->name ?? 'Portafolio' }}
        </span>
        <div style="display:flex;gap:8px;">
            <button id="theme-toggle" type="button" class="theme-toggle-btn">
                <i id="theme-toggle-dark-icon" class="fa-solid fa-moon hidden"></i>
                <i id="theme-toggle-light-icon" class="fa-solid fa-sun hidden"></i>
            </button>
            <button id="menu-toggle" type="button" class="menu-toggle-btn">
                <i id="menu-toggle-open-icon" class="fa-solid fa-bars"></i>
                <i id="menu-toggle-close-icon" class="fa-solid fa-xmark hidden"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Nav -->
    <nav id="navbar" class="mobile-nav-menu">
        <a class="{{ Route::is('home') ? 'mobile-nav-item active' : 'mobile-nav-item' }}" href="{{ route('home') }}">
            <i class="fa-regular fa-user"></i> Sobre mí
        </a>
        <a class="{{ Route::is('resume') ? 'mobile-nav-item active' : 'mobile-nav-item' }}" href="{{ route('resume') }}">
            <i class="fa-regular fa-file-lines"></i> Resumen
        </a>
        <a class="{{ Route::is('jobs') ? 'mobile-nav-item active' : 'mobile-nav-item' }}" href="{{ route('jobs') }}">
            <i class="fas fa-briefcase"></i> Trabajos
        </a>
        <a class="{{ Route::is('blog') ? 'mobile-nav-item active' : 'mobile-nav-item' }}" href="{{ route('blog') }}">
            <i class="fa-brands fa-blogger"></i> Blogs
        </a>
        <a class="{{ Route::is('contact') ? 'mobile-nav-item active' : 'mobile-nav-item' }}" href="{{ route('contact') }}">
            <i class="fa-solid fa-address-book"></i> Contacto
        </a>
    </nav>

    <div class="page-wrapper">
        <div class="layout-grid">

            <!-- SIDEBAR -->
            <div class="sidebar-wrapper hidden lg:block">
                <div class="sidebar-card">
                    <div class="sidebar-banner"></div>
                    @if($profile)
                    <img src="{{ $profile->photo ? asset('storage/' . $profile->photo) : asset('images/LOGO.png') }}"
                        class="sidebar-avatar" alt="profile" />
                    @endif
                    <div class="sidebar-body">
                        @if($profile)
                        <h2 class="sidebar-name">{{ $profile->name }}</h2>
                        <span class="sidebar-title">{{ $profile->title }}</span>

                        <div class="social-links">
                            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="social-btn">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/" target="_blank" rel="noopener noreferrer" class="social-btn">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="https://dribbble.com/" target="_blank" rel="noopener noreferrer" class="social-btn">
                                <i class="fa-brands fa-dribbble"></i>
                            </a>
                            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="social-btn">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </div>

                        <div class="info-list">
                            <div class="info-row">
                                <div class="info-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                                <div>
                                    <div class="info-label">Teléfono</div>
                                    <div class="info-value">{{ $profile->phone }}</div>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                                <div>
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ $profile->email }}</div>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                                <div>
                                    <div class="info-label">Dirección</div>
                                    <div class="info-value">{{ $profile->address }}</div>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-icon"><i class="fa-solid fa-calendar-days"></i></div>
                                <div>
                                    <div class="info-label">Año de nacimiento</div>
                                    <div class="info-value">
                                        {{ $profile->birth_date ? \Carbon\Carbon::parse($profile->birth_date)->format('d/m/Y') : '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button class="download-btn">
                            <i class="fa-solid fa-download"></i> Descargar CV
                        </button>
                        @else
                        <p style="color:var(--text-muted); margin-top:24px; font-size:0.88rem;">
                            Configura tu perfil en el <a href="{{ route('admin.profile.edit') }}" style="color:var(--accent)">panel admin</a>.
                        </p>
                        @endif
                    </div>
                </div>

                <!-- Theme toggle desktop -->
                <div style="display:flex; justify-content:center; margin-top:12px;">
                    <button id="theme-toggle-desktop" type="button" class="theme-toggle-btn">
                        <i id="theme-toggle-dark-icon-desktop" class="fa-solid fa-moon hidden"></i>
                        <i id="theme-toggle-light-icon-desktop" class="fa-solid fa-sun hidden"></i>
                    </button>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="content-column">
                <!-- Desktop Nav -->
                <nav class="main-nav hidden lg:flex">
                    <a href="{{ route('home') }}" class="nav-item {{ Route::is('home') ? 'active' : '' }}">
                        <i class="fa-regular fa-user"></i> Sobre mí
                    </a>
                    <a href="{{ route('resume') }}" class="nav-item {{ Route::is('resume') ? 'active' : '' }}">
                        <i class="fa-regular fa-file-lines"></i> Resumen
                    </a>
                    <a href="{{ route('jobs') }}" class="nav-item {{ Route::is('jobs') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i> Trabajos
                    </a>
                    <a href="{{ route('blog') }}" class="nav-item {{ Route::is('blog') ? 'active' : '' }}">
                        <i class="fa-brands fa-blogger"></i> Blogs
                    </a>
                    <a href="{{ route('contact') }}" class="nav-item {{ Route::is('contact') ? 'active' : '' }}">
                        <i class="fa-solid fa-address-book"></i> Contacto
                    </a>
                </nav>

                @yield('content')

                <footer class="page-footer">
                    © {{ date('Y') }} Todos los derechos reservados by
                    <a href="#">{{ $profile->name ?? 'Mi Portafolio' }}</a>
                </footer>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"
        integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="{{ asset('js/jquary.min.js') }}"></script>
    <script src="{{ asset('js/slick.js') }}"></script>
    <script src="{{ asset('js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/jquery.modal.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const navbar = document.getElementById('navbar');
        const openIcon = document.getElementById('menu-toggle-open-icon');
        const closeIcon = document.getElementById('menu-toggle-close-icon');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                navbar.classList.toggle('open');
                openIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        }

        // Theme toggle
        function setupThemeToggle(toggleId, darkIconId, lightIconId) {
            const btn = document.getElementById(toggleId);
            const darkIcon = document.getElementById(darkIconId);
            const lightIcon = document.getElementById(lightIconId);
            if (!btn) return;

            if (document.documentElement.classList.contains('dark')) {
                lightIcon.classList.remove('hidden');
            } else {
                darkIcon.classList.remove('hidden');
            }

            btn.addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
                darkIcon.classList.toggle('hidden');
                lightIcon.classList.toggle('hidden');
                localStorage.setItem('color-theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
            });
        }

        setupThemeToggle('theme-toggle', 'theme-toggle-dark-icon', 'theme-toggle-light-icon');
        setupThemeToggle('theme-toggle-desktop', 'theme-toggle-dark-icon-desktop', 'theme-toggle-light-icon-desktop');
    </script>
</body>

</html>
