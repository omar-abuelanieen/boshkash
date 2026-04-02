@extends('layout.app')

@section('content')

<style>
    /* Container */
    .fields-container {
        max-width: 900px;
        margin: 40px auto;
        color: white;
        font-family: Arial, sans-serif;
    }

    /* Header */
    .fields-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .fields-header h1 {
        color: #22c55e;
        font-size: 2rem;
        font-weight: bold;
    }

    /* Add Field Button */
    .add-field-btn {
        background: #22c55e; /* أخضر رياضي */
        color: black;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 12px;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 0 10px rgba(34,197,94,0.4);
    }

    .add-field-btn:hover {
        background: #16a34a; /* أخضر أغمق عند hover */
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(34,197,94,0.6);
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #0f172a;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(34,197,94,0.3);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #334155;
    }

    th {
        background: #1e293b;
        color: #22c55e;
        font-weight: bold;
    }

    tr:hover {
        background: #1f2937;
    }

    /* Image */
    .field-img {
        width: 80px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }
</style>

<div class="fields-container">

    <div class="fields-header">
        <h1>🏆 Fields</h1>
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin.fields.create') }}" class="add-field-btn">
                ➕ Add Field
            </a>
        @endif
    </div>

    @if ($fields->isEmpty())
        <p>No fields available.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Price / Hour</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fields as $field)
                    <tr>
                        <td>{{ $field->name }}</td>
                        <td>{{ $field->location }}</td>
                        <td>${{ $field->price_per_hour ?? $field->price }}</td>
                        <td>
                            @if($field->image_url)
    <img src="{{ asset('storage/'.$field->image_url) }}" alt="{{ $field->name }}" class="field-img">
@else
    No Image
@endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

@endsection
