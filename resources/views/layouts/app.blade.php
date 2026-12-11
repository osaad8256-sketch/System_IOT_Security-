<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberTrace | SOC Dashboard</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #08090D;
            --bg-panel: #0D0F14;
            --bg-card: #161921;
            --accent-red: #E11D48;
            --accent-neon: #FF334F;
            --text-main: #F8FAFC;
            --text-muted: #9CA3AF;
            --border-red: rgba(225, 29, 72, 0.15);
            --sidebar-width: 260px;
        }

        /* خلفية متدرجة مع توهج أحمر خفيف */
        body {
            background: radial-gradient(circle at top right, rgba(225, 29, 72, 0.08) 0%, transparent 40%),
                        radial-gradient(circle at bottom left, rgba(225, 29, 72, 0.05) 0%, transparent 40%),
                        linear-gradient(135deg, #08090D 0%, #0D0F14 100%);
            background-attachment: fixed;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(13, 15, 20, 0.85);
            backdrop-filter: blur(12px);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            border-right: 1px solid var(--border-red);
            padding: 20px 0;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 0 24px;
            margin-bottom: 30px;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent-red);
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: 1px;
            text-shadow: 0 0 15px rgba(225, 29, 72, 0.4);
        }
        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            padding: 0 24px;
            margin-bottom: 8px;
            margin-top: 20px;
            font-weight: 600;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }
        .nav-link:hover, .nav-link.active {
            background: linear-gradient(90deg, rgba(225, 29, 72, 0.15) 0%, transparent 100%);
            color: var(--accent-red);
            border-left-color: var(--accent-red);
            text-shadow: 0 0 8px rgba(225, 29, 72, 0.4);
        }
        .nav-link i { width: 20px; text-align: center; }

        /* Main Wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: rgba(13, 15, 20, 0.85);
            backdrop-filter: blur(12px);
            padding: 12px 30px;
            border-bottom: 1px solid var(--border-red);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .search-bar {
            background: var(--bg-main);
            border: 1px solid var(--border-red);
            border-radius: 6px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 300px;
        }
        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            color: var(--text-main);
            width: 100%;
        }
        .topbar-actions { display: flex; align-items: center; gap: 20px; }
        .action-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
        }
        .action-btn:hover { color: var(--accent-red); text-shadow: 0 0 10px rgba(225, 29, 72, 0.5); }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-red);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(225, 29, 72, 0.12);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            background: rgba(225, 29, 72, 0.1);
            color: var(--accent-red);
        }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--text-main); margin: 0; }
        .stat-label { font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="brand"><i class="fas fa-shield-halved"></i> CYBERTRACE</div>

    <div class="nav-section-title">Main</div>
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i> Overview
    </a>
    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <i class="fas fa-file-alt"></i> Reports
    </a>

    <div class="nav-section-title">Management</div>
    <a href="{{ route('devices.index') }}" class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}">
        <i class="fas fa-microchip"></i> Devices
    </a>
    <a href="{{ route('readings.index') }}" class="nav-link {{ request()->routeIs('readings.*') ? 'active' : '' }}">
        <i class="fas fa-database"></i> Readings
    </a>
    <a href="{{ route('incidents.index') }}" class="nav-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}">
        <i class="fas fa-exclamation-triangle"></i> Incidents
    </a>

    <div class="nav-section-title">System</div>
    <a href="{{ route('forensic.timeline') }}" class="nav-link {{ request()->routeIs('forensic.*') ? 'active' : '' }}">
        <i class="fas fa-user-secret"></i> Security & Forensics
    </a>
</aside>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Topbar -->
    <header class="topbar">
        <div class="search-bar">
            <i class="fas fa-search text-muted"></i>
            <input type="text" placeholder="Search threats, devices...">
        </div>
        <div class="topbar-actions">
            <div class="text-muted" style="font-size: 0.85rem;">
                <i class="fas fa-clock me-1"></i> <span id="clock"></span>
            </div>
            <button class="action-btn" id="themeToggle"><i class="fas fa-sun"></i></button>
            <div class="dropdown">
                <button class="action-btn" data-bs-toggle="dropdown">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">3</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="background: var(--bg-card); border-color: var(--border-red);">
                    <li><h6 class="dropdown-header">Notifications</h6></li>
                    <li><a class="dropdown-item" href="#">New Anomaly Detected</a></li>
                    <li><a class="dropdown-item" href="#">Device ESP-001 Offline</a></li>
                </ul>
            </div>
            <div class="dropdown">
                <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <div class="stat-icon" style="width: 36px; height: 36px; font-size: 1rem;">AD</div>
                    <div class="d-none d-md-block" style="font-size: 0.85rem; font-weight: 600;">Admin</div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="background: var(--bg-card); border-color: var(--border-red);">
                    <li><a class="dropdown-item" href="#">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="p-4">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    function updateClock() {
        document.getElementById('clock').innerText = new Date().toLocaleTimeString();
    }
    setInterval(updateClock, 1000);
    updateClock();

    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    const icon = themeToggle.querySelector('i');
    themeToggle.addEventListener('click', () => {
        if (htmlElement.getAttribute('data-bs-theme') === 'dark') {
            htmlElement.setAttribute('data-bs-theme', 'light');
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        } else {
            htmlElement.setAttribute('data-bs-theme', 'dark');
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }
    });
</script>
@stack('scripts')
</body>
</html>
