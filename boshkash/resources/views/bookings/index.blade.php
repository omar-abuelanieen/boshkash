@extends('layout.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">My Bookings</h1>

    @if($bookings->isEmpty())
        <p>You have no bookings yet.</p>
    @else
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="border px-4 py-2">Field</th>
                    <th class="border px-4 py-2">Date</th>
                    <th class="border px-4 py-2">Time</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td class="border px-4 py-2">{{ $booking->field->name }}</td>
                        <td class="border px-4 py-2">{{ $booking->date  }}</td>
                        <td class="border px-4 py-2">{{ $booking->time }}</td>
                        <td class="border px-4 py-2">{{ $booking->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
<style>
    .btn-create-booking {
        display: inline-block;
        background: #22c55e;
        color: black;
        font-weight: bold;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 0 10px rgba(34,197,94,0.4);
    }

    .btn-create-booking:hover {
        background: #16a34a; 
        color: black;
        transform: translateY(-3px);
        box-shadow: 0 0 20px rgba(34,197,94,0.6);
    }
</style>

<a href="{{ route('bookings.create') }}" class="btn-create-booking">
    ➕ Create Booking
</a>
@endsection
