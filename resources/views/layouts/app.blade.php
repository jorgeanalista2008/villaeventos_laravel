<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VillaEvento') - Sistema Gastronómico</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-primary: #121214;
            --bg-secondary: #1a1a1e;
            --bg-card: #222228;
            --accent-gold: #d4af37;
            --accent-gold-hover: #f3e5ab;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: #2e2e38;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        aside {
            width: var(--sidebar-width);
            background-color: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand h1 {
            font-family: 'Cinzel', serif;
            color: var(--accent-gold);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .sidebar-brand p {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 4px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-item {
            margin-bottom: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-link i {
            margin-right: 12px;
            font-size: 16px;
            color: var(--accent-gold);
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background-color: var(--bg-card);
            color: var(--accent-gold);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transform: translateX(4px);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }

        .user-badge {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--bg-card);
            border: 1px solid var(--accent-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-gold);
            font-weight: bold;
            margin-right: 10px;
        }

        .user-info h4 {
            font-size: 13px;
            font-weight: 600;
        }

        .user-info p {
            font-size: 11px;
            color: var(--text-muted);
        }

        .btn-logout {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 1px solid var(--danger);
            color: var(--danger);
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background-color: var(--danger);
            color: white;
        }

        /* Main Content Layout */
        main {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header / Navbar */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .content-header h2 {
            font-family: 'Cinzel', serif;
            color: var(--text-main);
            font-size: 24px;
        }

        .content-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* General UI Elements */
        .glass-card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            margin-bottom: 24px;
        }

        .card-title {
            font-family: 'Cinzel', serif;
            font-size: 18px;
            color: var(--accent-gold);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Forms inputs styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            background-color: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 12px 16px;
            color: var(--text-main);
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
        }

        .btn-gold {
            background-color: var(--accent-gold);
            color: #000;
            font-weight: 600;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-gold:hover {
            background-color: var(--accent-gold-hover);
            transform: translateY(-1px);
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--success);
            color: var(--success);
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: var(--danger);
        }

        /* Responsive */
        @media (max-width: 992px) {
            aside {
                transform: translateX(-100%);
            }
            aside.open {
                transform: translateX(0);
            }
            main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside>
        <div class="sidebar-brand">
            <h1>VILLA EVENTO</h1>
            <p>Gastronomía Premium</p>
        </div>

        <ul class="sidebar-menu">
            @if(Auth::user()->isAdmin() || Auth::user()->isCajero())
            <li class="sidebar-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ Route::is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
            </li>
            @endif

            <li class="sidebar-item">
                <a href="{{ route('pos.index') }}" class="sidebar-link {{ Route::is('pos.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cash-register"></i> POS (Toma Pedidos)
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('kds.index') }}" class="sidebar-link {{ Route::is('kds.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-kitchen-set"></i> Cocina (KDS)
                </a>
            </li>

            @if(Auth::user()->isAdmin() || Auth::user()->isCajero())
            <li class="sidebar-item">
                <a href="{{ route('caja.index') }}" class="sidebar-link {{ Route::is('caja.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-vault"></i> Caja (Facturación)
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('credito.index') }}" class="sidebar-link {{ Route::is('credito.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Cuentas por Cobrar
                </a>
            </li>
            @endif

            @if(Auth::user()->isAdmin())
            <li class="sidebar-item">
                <a href="{{ route('inventario.index') }}" class="sidebar-link {{ Route::is('inventario.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-boxes-stacked"></i> Inventario
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('reportes.index') }}" class="sidebar-link {{ Route::is('reportes.*') || Route::is('reportes.mermas') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> Reportes
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('reportes.bitacora') }}" class="sidebar-link {{ Route::is('reportes.bitacora') ? 'active' : '' }}">
                    <i class="fa-solid fa-history"></i> Bitácora
                </a>
            </li>
            @endif

            <li class="sidebar-item">
                <a href="{{ route('manuales.index') }}" class="sidebar-link {{ Route::is('manuales.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-book-open"></i> Manuales
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="user-badge">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->nombre, 0, 2)) }}
                </div>
                <div class="user-info">
                    <h4>{{ Auth::user()->nombre }}</h4>
                    <p>{{ Auth::user()->role->nombreLevel ?? 'Usuario' }}</p>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main>
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Header -->
        <div class="content-header">
            <div>
                <h2>@yield('header_title')</h2>
                <p>@yield('header_subtitle')</p>
            </div>
            <div>
                @yield('header_actions')
            </div>
        </div>

        <!-- View Content -->
        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>
