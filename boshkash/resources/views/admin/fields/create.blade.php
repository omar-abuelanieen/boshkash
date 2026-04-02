@extends('layout.app')

@section('content')

<style>
    .admin-field-card {
        max-width: 600px;
        margin: 50px auto;
        background: #020617; /* خلفية داكنة */
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 0 30px rgba(34,197,94,0.4);
        color: white;
        transition: 0.3s;
    }

    .admin-field-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 40px rgba(34,197,94,0.6);
    }

    .admin-field-card h1 {
        color: #22c55e; /* أخضر رياضي */
        text-align: center;
        margin-bottom: 30px;
        font-size: 2rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        color: #22c55e;
        font-weight: bold;
    }

    input[type="text"], input[type="number"], input[type="file"] {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        background: #0f172a;
        color: white;
        transition: 0.3s;
    }

    input:focus {
        outline: 2px solid #22c55e;
        box-shadow: 0 0 10px rgba(34,197,94,0.5);
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: #22c55e;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(34,197,94,0.6);
    }

    .success-message {
        background: #22c55e;
        color: black;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="admin-field-card">
    <h1>➕ Add New Field</h1>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.fields.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Field Name</label>
            <input type="text" name="name" id="name" placeholder="Enter field name" required>
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" placeholder="Enter field location" required>
        </div>
<div class="form-group">
    <label for="price_per_hour">Price per Hour</label>
    <input type="number" name="price_per_hour" id="price_per_hour" placeholder="Enter price per hour" required>
</div>
        <div class="form-group">
    <label for="image">Field Image</label>
    <input type="file" name="image" id="image" accept="image/*">
</div>

        <button type="submit" class="btn-submit">Add Field</button>
    </form>
</div>

@endsection
