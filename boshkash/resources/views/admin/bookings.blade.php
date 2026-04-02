@extends('layout.app')

@section('content')
<style>
    body {
        background: #020617;
        color: white;
    }

    .dashboard-header {
        color: #22c55e;
        margin-bottom: 20px;
        text-align: center;
        font-size: 2rem;
        font-weight: bold;
    }

    .booking-card {
        background: #0f172a;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 0 20px rgba(34,197,94,0.3);
        transition: 0.3s;
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 30px rgba(34,197,94,0.6);
    }

    .booking-card h3 {
        color: #22c55e;
        margin-bottom: 10px;
    }

    .booking-info p {
        margin: 3px 0;
    }

    .status {
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    .status-pending { background: #facc15; color: black; }   /* أصفر */
    .status-approved { background: #22c55e; color: black; }  /* أخضر */
    .status-rejected { background: #ef4444; color: white; }  /* أحمر */
</style>

<div class="container mt-5">
    <div class="dashboard-header">📅 Booking Overview</div>

    @foreach($bookings as $booking)
        <div class="booking-card">
            <h3>{{ $booking->field->name }}</h3>
            <div class="booking-info">
                <p><strong>User:</strong> {{ $booking->user->name }}</p>
                <p><strong>Date:</strong> {{ $booking->date }}</p>
                <p><strong>Time:</strong> {{ $booking->time }}</p>
                <p><strong>Status:</strong>
                    <span class="status status-{{ $booking->status }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </p>
            </div>
        </div>
    @endforeach

</div>
@endsection
