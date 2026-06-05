@extends('layouts.main')
@section('content')
<div class="content-card">

    @if(!$profile)
        <div class="alert-warning">
            ⚠️ No hay perfil configurado aún.
            <a href="{{ route('admin.profile.edit') }}" style="color:inherit; font-weight:600; text-decoration:underline">Configura tu perfil en el panel admin</a>.
        </div>
    @else

    <!-- Mobile profile card -->
    <div class="lg:hidden" style="text-align:center; margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--border)">
        <img src="{{ $profile->photo ? asset('storage/' . $profile->photo) : asset('images/LOGO.jpg') }}"
            style="width:100px;height:100px;border-radius:50%;border:3px solid var(--accent);box-shadow:0 0 20px var(--accent-glow);object-fit:cover;margin:0 auto 12px;"
            alt="profile" />
        <h2 style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:var(--text-primary);margin:0 0 6px">{{ $profile->name }}</h2>
        <span class="sidebar-title">{{ $profile->title }}</span>

        <div class="social-links" style="margin-top:14px">
            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://twitter.com/" target="_blank" rel="noopener noreferrer" class="social-btn"><i class="fa-brands fa-twitter"></i></a>
            <a href="https://dribbble.com/" target="_blank" rel="noopener noreferrer" class="social-btn"><i class="fa-brands fa-dribbble"></i></a>
            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="social-btn"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>

        <div class="info-list" style="margin-top:16px;text-align:left">
            <div class="info-row">
                <div class="info-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                <div><div class="info-label">Teléfono</div><div class="info-value">{{ $profile->phone }}</div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                <div><div class="info-label">Email</div><div class="info-value">{{ $profile->email }}</div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div><div class="info-label">Dirección</div><div class="info-value">{{ $profile->address }}</div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <div>
                    <div class="info-label">Año de nacimiento</div>
                    <div class="info-value">{{ $profile->birth_date ? \Carbon\Carbon::parse($profile->birth_date)->format('d/m/Y') : '—' }}</div>
                </div>
            </div>
        </div>

        @if($profile->about)
        <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:16px;text-align:left;margin-top:16px">
            <p style="font-size:0.88rem;color:var(--text-secondary);line-height:1.75">{{ $profile->about }}</p>
        </div>
        @endif

        <button class="download-btn" style="margin-top:16px">
            <i class="fa-solid fa-download"></i> Descargar CV
        </button>
    </div>
    @endif

    <!-- About Section -->
    <div class="about-section">
        <h2 class="section-title">Sobre mí</h2>
        @if($profile && $profile->about)
        <p class="about-text">{{ $profile->about }}</p>
        @endif
    </div>

    <!-- What I Do -->
    <div style="margin-bottom:40px">
        <h3 style="font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:700;color:var(--text-primary);margin-bottom:20px">¿Qué hago?</h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px">

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Desarrollo Web</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Creo sitios web usando HTML, CSS, JavaScript y Laravel.</p>
                </div>
            </div>

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon1.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Desarrollo de Apps</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Desarrollo aplicaciones web funcionales con tecnologías modernas.</p>
                </div>
            </div>

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon2.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Bases de datos</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Manejo bases de datos MySQL para almacenar y gestionar información.</p>
                </div>
            </div>

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon3.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Control de versiones</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Uso Git y GitHub para gestionar el código de mis proyectos.</p>
                </div>
            </div>

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon4.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Diseño UI/UX</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Diseño interfaces limpias y funcionales para mis proyectos.</p>
                </div>
            </div>

            <div class="skill-box">
                <div class="skill-box-icon"><img src="{{ asset('images/icons/icon5.svg') }}" alt="icon" /></div>
                <div>
                    <h4 style="color:var(--text-primary);font-weight:600;margin:0 0 6px;font-size:0.95rem">Backend</h4>
                    <p style="color:var(--text-secondary);font-size:0.83rem;line-height:1.6;margin:0">Desarrollo la lógica del servidor usando PHP y Laravel.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Clients -->
    <div class="clients-section">
        <p class="clients-title">Clientes</p>
        <div class="slickOne" style="padding:0 8px">
            <div><img class="brand-img" src="{{ asset('images/slider/brand.png') }}" alt="brand icon" /></div>
            <div><img class="brand-img" src="{{ asset('images/slider/brand1.png') }}" alt="brand icon" /></div>
            <div><img class="brand-img" src="{{ asset('images/slider/brand2.png') }}" alt="brand icon" /></div>
            <div><img class="brand-img" src="{{ asset('images/slider/brand3.png') }}" alt="brand icon" /></div>
            <div><img class="brand-img" src="{{ asset('images/slider/brand4.png') }}" alt="brand icon" /></div>
        </div>
    </div>

</div>
@endsection
