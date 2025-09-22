<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Ticket In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- ✅ Dark Mode Auto Init --}}
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    </script>

    {{-- ✅ Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- ✅ Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    {{-- ✅ Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <style>
    /*==================================================================
      1. VARIABLES & RESET
    ==================================================================*/
    :root {
      --brand-gradient-start: #2196f3;
      --brand-gradient-end: #21d4fd;
      --btn-radius: 50px;
      --nav-height: 70px;
      --footer-color: #0b1f4a;
      --footer-wave-color: #0b1f4a;
      --footer-bottom-bg: #080f2b;
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background: #ffffff;
      color: #212529;
      overflow-x: hidden !important;
      min-height: 100vh;
      line-height: 1.6;
    }
    [data-bs-theme="dark"] body {
      background: #121826;
      color: #e0e0e0;
    }
    a {
      text-decoration: none;
      color: inherit;
    }
    ul {
      list-style: none;
    }
    img {
      max-width: 100%;
      height: auto;
    }

    /*==================================================================
      2. NAVBAR
    ==================================================================*/
    .navbar-custom {
      position: sticky;
      top: 0;
      z-index: 1000;
      height: var(--nav-height);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(12px);
      box-shadow: 0 2px 20px rgba(0,0,0,0.05);
      transition: background 0.3s ease, padding 0.3s ease;
    }
    [data-bs-theme="dark"] .navbar-custom {
      background: rgba(18, 24, 38, 0.85);
    }
    .navbar-custom .navbar-brand {
      font-weight: 700;
      font-size: 1.75rem;
      background: linear-gradient(90deg, var(--brand-gradient-start), var(--brand-gradient-end));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      transition: transform 0.3s ease;
    }
    .navbar-custom .navbar-brand:hover {
      transform: scale(1.05);
    }
    .navbar-custom .nav-menu {
      display: flex;
      gap: 1.5rem;
    }
    .navbar-custom .nav-menu .nav-link {
      position: relative;
      font-weight: 500;
      font-size: 1rem;
      color: #444;
      transition: color 0.2s ease;
    }
    [data-bs-theme="dark"] .navbar-custom .nav-menu .nav-link {
      color: #bbb;
    }
    .navbar-custom .nav-menu .nav-link::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--brand-gradient-start);
      border-radius: 2px;
      transition: width 0.3s ease, left 0.3s ease;
    }
    .navbar-custom .nav-menu .nav-link:hover,
    .navbar-custom .nav-menu .nav-link.active {
      color: var(--brand-gradient-start);
    }
    .navbar-custom .nav-menu .nav-link:hover::after,
    .navbar-custom .nav-menu .nav-link.active::after {
      width: 100%;
      left: 0;
    }
    .navbar-custom .btns-group {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .navbar-custom .btn {
      border-radius: var(--btn-radius);
      font-weight: 600;
      padding: 0.5rem 1.5rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .navbar-custom .btn-primary {
      background: linear-gradient(90deg, var(--brand-gradient-start), var(--brand-gradient-end) 120%);
      border: none;
      color: #ffffff;
      box-shadow: 0 4px 15px rgba(33,212,253,0.2);
    }
    .navbar-custom .btn-primary:hover {
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 6px 25px rgba(33,212,253,0.3);
    }
    .navbar-custom .btn-warning {
      background: linear-gradient(90deg, #ffb74d, #ff8a65 120%);
      border: none;
      color: #ffffff;
      box-shadow: 0 4px 15px rgba(255,135,70,0.2);
    }
    .navbar-custom .btn-warning:hover {
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 6px 25px rgba(255,135,70,0.3);
    }
    .navbar-custom .btn-outline-secondary {
      border: 1px solid #ccc;
      color: #555;
      width: 2.8rem;
      height: 2.8rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s ease, color 0.2s ease;
    }
    [data-bs-theme="dark"] .navbar-custom .btn-outline-secondary {
      border-color: #666;
      color: #ddd;
    }
    .navbar-custom .btn-outline-secondary:hover {
      background: rgba(33, 150, 243, 0.1);
      color: var(--brand-gradient-start);
      border-color: var(--brand-gradient-start);
    }
    .navbar-custom .dark-toggle {
      font-size: 1.3rem;
    }
    .navbar-custom .navbar-toggler {
      border: none;
      background: none;
      font-size: 1.5rem;
      color: #555;
      transition: color 0.2s ease;
    }
    [data-bs-theme="dark"] .navbar-custom .navbar-toggler {
      color: #ccc;
    }
    .navbar-custom .navbar-toggler:hover {
      color: var(--brand-gradient-start);
    }

    /*==================================================================
      3. MAIN CONTENT WRAPPER
    ==================================================================*/
    main.content {
      max-width: 1140px;
      margin: 0 auto;
      padding: 2rem 1rem;
    }
    @media (max-width: 991px) {
      main.content {
        padding: 1rem 0.5rem;
      }
    }

    /*==================================================================
      4. FOOTER AMÉLIORÉ
    ==================================================================*/
    .footer-custom {
      position: relative;
      background-color: var(--footer-color);
      color: #f1f5f9;
      padding-top: 120px; /* espace pour la vague SVG */
      padding-bottom: 2rem;
      overflow: hidden;
    }
    /* Vague SVG en haut du footer */
    .footer-custom svg.wave {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 120px;
      fill: var(--footer-wave-color);
    }
    [data-bs-theme="dark"] .footer-custom svg.wave {
      fill: var(--footer-wave-color);
    }

    .footer-custom .container {
      position: relative;
      z-index: 2;
    }
    .footer-custom h4 {
      font-weight: 700;
      font-size: 1.6rem;
      margin-bottom: 1rem;
      color: #ffffff;
    }
    .footer-custom h6 {
      font-weight: 600;
      margin-bottom: 1rem;
      color: #ffffff;
    }
    .footer-custom p,
    .footer-custom ul li {
      font-size: 0.95rem;
      margin-bottom: 0.5rem;
      color: rgba(241, 245, 249, 0.9);
    }
    .footer-custom ul li a {
      color: rgba(241, 245, 249, 0.9);
      transition: color 0.2s ease;
    }
    .footer-custom ul li a:hover {
      color: #ffffff;
      text-decoration: underline;
    }
    .footer-custom .social-icons .bi {
      font-size: 1.8rem;
      margin-right: 1rem;
      transition: transform 0.2s ease, color 0.2s ease;
    }
    .footer-custom .social-icons .bi:hover {
      color: #ffffff;
      transform: translateY(-3px);
    }
    .footer-custom .footer-columns {
      margin-bottom: 2rem;
    }

    /* Section inférieure du footer (barre foncée uniforme) */
    .footer-custom .footer-bottom {
      background: var(--footer-bottom-bg);
      padding: 1rem 0;
      text-align: center;
    }
    .footer-custom .footer-bottom .small {
      color: rgba(241, 245, 249, 0.6);
      font-size: 0.85rem;
    }

    @media (max-width: 991px) {
      .footer-custom {
        padding-top: 100px;
      }
      .footer-custom svg.wave {
        height: 80px;
      }
    }
    </style>
</head>
<body>

    {{-- =========================
       NAVBAR
       ========================= --}}
    @php $client = Auth::guard('client')->user(); @endphp
    <nav class="navbar-custom d-flex align-items-center justify-content-between">
        {{-- Logo et toggler mobile --}}
        <div class="d-flex align-items-center">
            <a class="navbar-brand me-4" href="{{ route('clients.accueil') }}">Ticket In</a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse"
                    aria-controls="navCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
        </div>

        {{-- Liens desktop --}}
        <div class="nav-menu d-none d-lg-flex">
            <a href="{{ route('clients.accueil') }}" class="nav-link {{ request()->routeIs('clients.accueil') ? 'active' : '' }}">Accueil</a>
            <a href="{{ route('clients.evenements') }}" class="nav-link {{ request()->routeIs('clients.evenements') ? 'active' : '' }}">Événements</a>
            {{-- <a href="#" class="nav-link">Services</a>
            <a href="#" class="nav-link">Produits</a> --}}
<a href="{{ route('clients.contact') }}" class="nav-link {{ request()->routeIs('clients.contact') ? 'active' : '' }}">Contact</a>
        </div>

        {{-- Boutons + Dark Mode --}}
        <div class="btns-group">
            <button onclick="toggleDarkMode()" class="btn btn-outline-secondary">
                <i id="darkModeIcon" class="bi dark-toggle"></i>
            </button>
            @if($client)
                <a href="{{ route('client.dashboard') }}" class="btn btn-primary">Mon profil</a>
                <form method="POST" action="{{ route('client.logout') }}" class="m-0 d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('client.register') }}" class="btn btn-warning">S’inscrire</a>
                <a href="{{ route('client.login') }}" class="btn btn-primary">Se connecter</a>
            @endif
        </div>

        {{-- Collapse mobile --}}
        <div class="collapse" id="navCollapse">
            <ul class="nav flex-column bg-white mt-2 p-3 rounded shadow-sm">
                <li class="nav-item mb-2">
                  <a href="{{ route('clients.accueil') }}" class="nav-link {{ request()->routeIs('clients.accueil') ? 'active' : '' }}">Accueil</a>
                </li>
                <li class="nav-item mb-2">
                  <a href="{{ route('clients.evenements') }}" class="nav-link {{ request()->routeIs('clients.evenements') ? 'active' : '' }}">Événements</a>
                </li>
                <li class="nav-item mb-2"><a href="#" class="nav-link">Services</a></li>
                <li class="nav-item mb-2"><a href="#" class="nav-link">Produits</a></li>
<li><a href="{{ route('clients.contact') }}">Contact</a></li>
            </ul>
        </div>
    </nav>

    {{-- =========================
       CONTENU PRINCIPAL
       ========================= --}}
    <main class="content">
        @yield('content')
    </main>

    {{-- =========================
       FOOTER
       ========================= --}}
    <footer class="footer-custom">
        {{-- Vague SVG --}}
        <svg class="wave" viewBox="0 0 1440 100" preserveAspectRatio="none">
          <path d="M0,0 C480,100 960,-100 1440,0 L1440,100 L0,100 Z"></path>
        </svg>

        <div class="container footer-columns">
            <div class="row gy-4">
                {{-- Colonne 1 : Logo & description --}}
                <div class="col-lg-4 text-center text-lg-start">
                    <h4>🎟️ Ticket In</h4>
                    <p>Réservez vos événements en toute simplicité sur notre plateforme sécurisée.</p>
                </div>

                {{-- Colonne 2 : Liens rapides --}}
                <div class="col-lg-4 text-center text-lg-start">
                    <h6>Liens rapides</h6>
                    <ul class="p-0">
                        <li><a href="{{ route('clients.accueil') }}">Accueil</a></li>
                        <li><a href="{{ route('clients.evenements') }}">Événements</a></li>
<li><a href="{{ route('clients.contact') }}">Contact</a></li>
                    </ul>
                </div>

                {{-- Colonne 3 : Newsletter + réseaux sociaux --}}
                <div class="col-lg-4 text-center text-lg-start">
                    <h6>Newsletter</h6>
                    <p>Recevez nos offres exclusives directement dans votre boîte mail.</p>
                    <form class="d-flex justify-content-center justify-content-lg-start mb-3">
                        <input type="email" class="form-control form-control-sm rounded-pill me-2" placeholder="Votre e-mail">
                        <button class="btn btn-primary btn-sm rounded-pill">S’abonner</button>
                    </form>
                    <div class="social-icons mt-3">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="text-center small">
                    &copy; {{ now()->year }} Ticket In — Tous droits réservés.
                </div>
            </div>
        </div>
    </footer>

    {{-- =========================
       SCRIPTS
       ========================= --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    {{-- SwiperJS Init --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (document.querySelector('.mySwiper')) {
                new Swiper(".mySwiper", {
                    loop: true,
                    pagination: { el: ".swiper-pagination", clickable: true },
                    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
                    autoplay: { delay: 4000, disableOnInteraction: false },
                    speed: 700,
                    effect: "slide"
                });
            }
        });
    </script>

    {{-- Dark Mode Toggle --}}
    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.getAttribute('data-bs-theme') === 'dark';
            const newTheme = isDark ? 'light' : 'dark';
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon();
        }
        function updateIcon() {
            const icon = document.getElementById('darkModeIcon');
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            icon.className = currentTheme === 'dark'
                ? 'bi bi-brightness-high-fill dark-toggle'
                : 'bi bi-moon-fill dark-toggle';
        }
        document.addEventListener('DOMContentLoaded', updateIcon);
    </script>

</body>
</html>
