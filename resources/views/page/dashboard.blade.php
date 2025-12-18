<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Z-Mart')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">

    <style>
        :root {
            --primary-color: #0d9488;
            --sidebar-bg: #134e4a;
            --sidebar-hover: #115e59;
            --text-light: #f0fdfa;
            --accent-color: #f97316;
        }

        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: var(--sidebar-bg);
            color: var(--text-light);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .sidebar .navbar-brand {
            padding: 2rem 1rem;
            text-align: center;
        }

        .sidebar .navbar-brand img {
            height: 60px;
        }

        .sidebar .nav-link {
            color: var(--text-light);
            padding: 1rem;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--sidebar-hover);
            border-left-color: var(--accent-color);
            color: var(--accent-color);
        }

        .sidebar .nav-link i {
            margin-right: 0.75rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 2rem;
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
        }

        footer {
            background-color: #e9ecef;
            padding: 1rem;
            text-align: center;
            font-size: 0.9rem;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            margin-top: auto;
        }

        .alert {
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Overlay for mobile */
        #sidebarOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        #sidebarOverlay.show {
            display: block;
        }

        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column" id="sidebar">
    <div class="navbar-brand">
        <a href="{{ url('/dashboard') }}">
            <img src="{{ asset('images/z-mart-removebg-w.png') }}" alt="Logo">
        </a>
    </div>
    <nav class="nav flex-column">
        <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="{{ url('/kategori') }}" class="nav-link {{ request()->is('kategori') ? 'active' : '' }}">
            <i class="fas fa-list"></i> Kategori
        </a>
        <a href="{{ url('/produk') }}" class="nav-link {{ request()->is('produk') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i> Produk
        </a>
        <a href="{{ url('/pesanan') }}" class="nav-link {{ request()->is('pesanan') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart"></i> Pesanan
        </a>
        <a href="{{ url('/topup') }}" class="nav-link {{ request()->is('topup') ? 'active' : '' }}">
            <i class="fas fa-money-bill"></i> Topup
        </a>
        <a href="{{ url('/logout') }}" class="nav-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- Sidebar Overlay (Mobile Only) -->
<div id="sidebarOverlay" class="d-md-none"></div>

<!-- Main Content -->
<div class="main-content">

    <!-- Mobile Toggle Button -->
    <div class="d-md-none mb-3">
        <button id="toggleSidebar" class="btn btn-outline-dark">
            <i class="fas fa-bars"></i> Menu
        </button>
    </div>

    <!-- Page Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        &copy; 2025 Z-Mart. All rights reserved.
    </footer>
</div>

<!-- JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('toggleSidebar');

        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Auto-dismiss alert after 3 seconds
        const alertBox = document.querySelector(".alert");
        if (alertBox) {
            setTimeout(() => {
                alertBox.classList.add("fade");
                setTimeout(() => alertBox.remove(), 500);
            }, 3000);
        }
    });
</script>

</body>
</html>
