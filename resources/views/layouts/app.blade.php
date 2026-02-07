<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HSCS Sales & Inventory System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            width: 260px; /* 👈 widened sidebar */
            position: fixed;
            top: 0;
            left: 0;
            background-color: #0d6efd;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-y: auto;   /* scrollable if content exceeds */
            scrollbar-width: thin;
        }
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255,255,255,0.4);
            border-radius: 3px;
        }
        .profile {
            text-align: center;
            margin-bottom: 20px;
            padding-top: 15px;
            border-top: 2px solid #fff; /* 👈 top border */
            border-bottom: 2px solid #fff; /* 👈 bottom border for framed look */
            width: 100%;
            padding-bottom: 15px;
        }
        .profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 2px solid #fff;
            object-fit: cover;
        }
        .profile h5, .profile p {
            color: #fff;
            margin: 5px 0;
        }
        .sidebar a, .sidebar form button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            color: #fff;
            padding: 12px 15px;
            margin: 5px auto;
            width: 85%;
            border-radius: 6px;
            text-decoration: none;
            background-color: transparent;
            border: none;
            transition: background-color 0.3s ease;
            font-weight: 500;
        }
        .sidebar a i, .sidebar form button i {
            margin-right: 20px;
            font-size: 1.2rem;
        }
        .sidebar a:hover, .sidebar form button:hover {
            background-color: #0b5ed7;
            color: #fff;
        }
        .collapse-menu a {
            background-color: #0b5ed7;
            margin: 2px auto;
            width: 80%;
            font-size: 14px;
        }
        .content {
            margin-left: 260px;
            padding: 40px 20px 20px;
        }
        .navbar {
            position: fixed;
            top: 1.5px;
            left: 260px;
            right: 0;
            z-index: 1000;
        }
        .time-display {
            color: #fff;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Profile Section -->
        <div class="profile">
            <img src="{{ asset('images/lebron.jpg') }}" alt="LeBron James">
            <h5>{{ Auth::user()->firstname ?? 'User' }}</h5>
            <p>{{ Auth::user()->role ?? 'Role' }}</p>
        </div>

        <!-- Navigation Links -->
        <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('inventory.index') }}"><i class="bi bi-box-seam"></i> Inventory</a>
        <a href="{{ route('pos.index') }}"><i class="bi bi-cart-check"></i> POS</a>

        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('sales.report') }}"><i class="bi bi-bar-chart-line"></i> Sales Report</a>
            <a href="{{ route('activity.log') }}"><i class="bi bi-clock-history"></i> Activity Log</a>

            <!-- Docked Collapsible Menu -->
            <a data-bs-toggle="collapse" href="#maintenanceMenu" role="button" aria-expanded="false">
                <i class="bi bi-gear"></i> Maintenance ▼
            </a>
            <div class="collapse collapse-menu" id="maintenanceMenu">
                <a href="{{ route('maintenance.users.index') }}"><i class="bi bi-people"></i> Users</a>
                <a href="{{ route('maintenance.categories.index') }}"><i class="bi bi-tags"></i> Categories</a>
                <a href="{{ route('maintenance.products.index') }}"><i class="bi bi-boxes"></i> Products</a>
                <a href="{{ route('maintenance.suppliers.index') }}"><i class="bi bi-truck"></i> Suppliers</a>
                <a href="{{ route('maintenance.discount.vat.index') }}"><i class="bi bi-percent"></i> Discount & VAT</a>
            </div>
        @endif

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
        </form>
    </div>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <span class="navbar-brand">HSCS System</span>
            <div class="ms-auto time-display" id="time-date"></div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Live Time & Date Script -->
    <script>
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateStr = now.toLocaleDateString('en-US', options);
            const timeStr = now.toLocaleTimeString('en-US');
            document.getElementById('time-date').textContent = dateStr + ' ' + timeStr;
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>