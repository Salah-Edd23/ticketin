<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Dashboard')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    #page-loader {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(255,255,255,0.8);
      z-index: 9999;
      display: flex; justify-content: center; align-items: center;
      transition: opacity 0.4s ease;
    }
    #page-loader .spinner-border {
      width: 3rem; height: 3rem;
    }
    body.loading #page-loader { display: flex; }
    body.loaded #page-loader { display: none; }

    .flash-message {
      position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
      z-index: 9999; background-color: #198754; color: white;
      padding: 1rem 2rem; border-radius: 8px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      animation: fadeInOut 4s ease forwards;
      opacity: 0;
    }
    @keyframes fadeInOut {
      0% { opacity: 0; transform: translate(-50%, -20px); }
      10%, 90% { opacity: 1; transform: translate(-50%, 0); }
      100% { opacity: 0; transform: translate(-50%, -20px); }
    }

    body.dark-mode { background-color: #0f172a; color: #f8fafc; }
    body.dark-mode .sidebar { background: #1e293b; }
    body.dark-mode .main-content, body.dark-mode .topbar {
      background: #1e293b; color: #f8fafc;
    }
    body.dark-mode #datetime, body.dark-mode .topbar button, body.dark-mode .topbar .bi-person-circle {
      color: #f8fafc !important; border-color: #94a3b8 !important;
    }
    body.dark-mode .topbar button:hover {
      background-color: #334155 !important;
    }

    body {
      background-color: #f4f6fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .sidebar {
      height: 100vh;
      background: linear-gradient(to bottom right, #0d6efd, #007bff);
      color: white;
      padding: 1.5rem 1rem;
      position: fixed;
      top: 0; left: 0;
      width: 230px;
      transition: all 0.3s ease-in-out;
    }

    .sidebar a {
      color: #d1e9ff;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0.75rem 0.75rem;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff;
    }

    .sidebar a span {
      font-weight: 500;
    }

    .sidebar.collapsed { width: 60px; overflow: hidden; }
    .sidebar.collapsed h4,
    .sidebar.collapsed hr,
    .sidebar.collapsed form span { display: none; }
    .sidebar.collapsed a span { display: none; }

    .btn-logout {
      background: none;
      border: none;
      color: #d1e9ff;
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: 0.75rem 0.75rem;
      font-size: 1rem;
      text-align: left;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .btn-logout:hover {
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff;
    }

    .main-content {
      margin-left: 230px;
      padding: 2rem;
      min-height: 100vh;
      transition: margin-left 0.3s ease-in-out;
    }
    .main-content.collapsed { margin-left: 60px; }

    .topbar {
      background-color: #0d6efd;
      padding: 1rem;
      border-radius: 0.75rem;
      margin-bottom: 2rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #fff;
    }

    .topbar h2, .topbar span, .topbar i {
      color: #fff;
    }

    .topbar button.btn-outline-dark {
      border-color: #fff;
      color: #fff;
    }

    .topbar button.btn-outline-dark:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .toggle-sidebar {
      background: none;
      border: none;
      font-size: 1.5rem;
      margin-right: 15px;
      color: #fff;
    }
  </style>
</head>
<body>
@if(session('success'))
  <div class="flash-message">{{ session('success') }}</div>
@endif

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <h4 class="text-white">🎟️ Ticket In</h4>
  <hr style="border-color: #ffffff66;">
  <a href="{{ route('events.index') }}"><i class="bi bi-calendar-event"></i> <span>Événements</span></a>
  <a href="{{ route('events.create') }}"><i class="bi bi-plus-circle"></i> <span>Ajouter un événement</span></a>
  <a href="{{ route('reservations.index') }}"><i class="bi bi-card-checklist"></i> <span>Réservations</span></a>
 <br>
 <br>
 <br>
 <br>

  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">
      <i class="bi bi-box-arrow-right"></i> <span>Se déconnecter</span>
    </button>
  </form>
</div>

<!-- Contenu principal -->
<div class="main-content" id="main">
  <div class="topbar">
    <div class="d-flex align-items-center">
      <button class="toggle-sidebar" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <h2 class="mb-0">@yield('title')</h2>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span id="datetime" class="small me-3"></span>
      <button onclick="toggleDarkMode()" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-moon-fill"></i>
      </button>
      <i class="bi bi-person-circle fs-4"></i>
      <span class="ms-1">Admin</span>
    </div>
  </div>

  @yield('content')
</div>

<!-- Loader -->
<div id="page-loader">
  <div class="spinner-border text-primary" role="status">
    <span class="visually-hidden">Chargement...</span>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('a, form').forEach(el => {
    if (el.tagName === 'A') {
      el.addEventListener('click', e => {
        if (el.getAttribute('href') && el.getAttribute('target') !== '_blank') {
          document.body.classList.remove('loaded');
          document.body.classList.add('loading');
        }
      });
    }
    if (el.tagName === 'FORM') {
      el.addEventListener('submit', () => {
        document.body.classList.remove('loaded');
        document.body.classList.add('loading');
      });
    }
  });

  window.addEventListener('load', () => {
    document.body.classList.remove('loading');
    document.body.classList.add('loaded');
  });

  function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
  }

  function updateDateTime() {
    const now = new Date();
    document.getElementById('datetime').textContent = now.toLocaleString('fr-FR');
  }
  setInterval(updateDateTime, 1000);
  updateDateTime();

  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('main');
    sidebar.classList.toggle('collapsed');
    main.classList.toggle('collapsed');
  }
</script>
</body>
</html>
