
@extends('layout.app')

@section('content')

<style>
    body {
        background: #020617;
        color: white;
    }

    .dashboard-header {
        color: #22c55e;
        margin-bottom: 30px;
        text-align: center;
        font-size: 2rem;
        font-weight: bold;
    }

    .stat-card {
        background: #0f172a;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 0 25px rgba(34,197,94,0.5);
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 35px rgba(34,197,94,0.7);
    }

    .stat-card h2 {
        font-size: 2rem;
        color: #22c55e;
    }

    .stat-card p {
        font-size: 1.1rem;
        margin-top: 5px;
        color: #fff;
    }

    .admin-links a {
        display: inline-block;
        margin: 10px;
        padding: 12px 25px;
        border-radius: 12px;
        text-decoration: none;
        color: white;
        background: #22c55e;
        font-weight: bold;
        transition: 0.3s;
    }

    .admin-links a:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(34,197,94,0.6);
    }
</style>

<div class="container mt-5">
    <div class="dashboard-header">
        {{ auth()->user()->name }} Welcome to your  Dashboard
    </div>

    <div class="row">
        <!-- Total Fields -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <h2>{{ $totalFields }}</h2>
                <p>Total Fields</p>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <h2>{{ $totalBookings }}</h2>
                <p>Total Bookings</p>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <h2>{{ $totalUsers }}</h2>
                <p>Total Users</p>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="admin-links mt-5 text-center">
        <a href="{{ route('admin.fields') }}">🏟️ Manage Fields</a>
        <a href="{{ route('admin.bookings') }}">📅 Manage Bookings</a>
        <a href="{{ route('admin.fields.create') }}">➕ Add Field</a>
    </div>
</div>

@endsection
