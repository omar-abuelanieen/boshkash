<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Sport Sidebar</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            background: #020617;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a, #020617);
            color: white;
            padding: 20px;
            transition: 0.3s;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #22c55e;
        }

        .menu {
            list-style: none;
            padding: 0;
        }

        .menu li {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .menu li:hover {
            background: #22c55e;
            color: black;
        }

        .menu .active {
            background: #22c55e;
            color: black;
        }

        .content {
            flex: 1;
            padding: 30px;
            color: white;
        }

        .toggle-btn {
            position: absolute;
            top: 20px;
            left: 260px;
            background: #22c55e;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 8px;
        }

        .collapsed {
            width: 70px;
        }

        .collapsed .logo {
            font-size: 16px;
        }

        .collapsed .menu li {
            text-align: center;
            padding: 10px;
        }
    </style>
</head>

<body>

<div class="sidebar" id="sidebar">
    <div class="logo">⚽ boshkash</div>

 <style>
    .menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu li {
        margin-bottom: 10px;
        border-radius: 10px;
        transition: 0.3s;
    }

    .menu li a {
        display: block;
        padding: 12px 20px;
        color: #cbd5e1;
        text-decoration: none;
        font-weight: bold;
        border-radius: 10px;
        transition: 0.3s;
    }

    .menu li.active a {
        background: #22c55e;
        color: black;
    }

    .menu li a:hover {
        background: #22c55e;
        color: black;
        transform: translateX(3px);
        box-shadow: 0 0 10px rgba(34,197,94,0.5);
    }

    /* For admin extra link styling */
    .menu li.admin-link a {
        background: #1e293b;
        color: #22c55e;
    }

    .menu li.admin-link a:hover {
        background: #22c55e;
        color: black;
    }
</style>

<ul class="menu">
    <li class="active"><a href="{{ route('bookings.index') }}">🏟️ Booking</a></li>
    <li><a href="{{ route('fields.index') }}">🏆 Fields</a></li>

    @auth
        @if(auth()->user()->is_admin)
            <li><a href="{{ route('admin.dashboard') }}">📊 Dashboard</a></li>
            <li><a href="{{ route('admin.fields.create') }}">➕ Add Field</a></li>
            <li><a href="{{ route('admin.bookings') }}">📅 Manage Bookings</a></li>
        @endif

        <li><a href="{{ route('logout') }}">🚪 Logout</a></li>
    @endauth

    @guest
        <li><a href="{{ route('login') }}">🔐 Login</a></li>
        <li><a href="{{ route('register') }}">⭐ Register</a></li>
    @endguest
</ul>
</div>


<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<div class="content">
    @auth
        <h1>Welcome {{ auth()->user()->name }} 👋</h1>
    @else
        <h1>Welcome Guest 👋</h1>
    @endauth


    @yield('content')
</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("collapsed");
    }
</script>

</body>
</html>
