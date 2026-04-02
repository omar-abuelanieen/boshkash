@extends('layout.app')

@section('content')

<style>
    .booking-card {
        max-width: 500px;
        margin: auto;
        background: #020617;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(34,197,94,0.2);
        color: white;
    }

    .booking-card h1 {
        text-align: center;
        color: #22c55e;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #22c55e;
        font-weight: bold;
    }

    select, input {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: none;
        background: #0f172a;
        color: white;
    }

    select:focus, input:focus {
        outline: 2px solid #22c55e;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #22c55e;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #16a34a;
    }
</style>

<div class="booking-card">
    <h1>⚽ Create Booking</h1>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>🏟️ Field</label>
            <select name="field_id">
                <option value="">Select a field</option>
                @foreach($fields as $field)
                    <option value="{{ $field->id }}">{{ $field->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>📅 booking_date</label>
            <input type="booking_date" name="booking_date" required>
        </div>

        <div class="form-group">
    <label>⏰ Start Time</label>
    <input type="time" name="start_time">
</div>

<div class="form-group">
    <label>⏰ End Time</label>
    <input type="time" name="end_time">
</div>

        <button type="submit" class="btn-submit">
            🚀 Book Now
        </button>
    </form>
</div>

@endsection
