@extends('layout.app')

@section('content')

<style>
    .fields-container {
        max-width: 900px;
        margin: 40px auto;
        color: white;
    }

    .fields-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .fields-header h1 {
        color: #22c55e;
        font-size: 2rem;
    }

    .fields-header a {
        background: #22c55e;
        color: black;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 0 10px rgba(34,197,94,0.4);
    }

    .fields-header a:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 0 15px rgba(34,197,94,0.6);
    }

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

    .field-img {
        width: 80px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    .action-btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-edit {
        background: #3b82f6;
        color: white;
    }

    .btn-edit:hover {
        background: #2563eb;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-delete:hover {
        background: #b91c1c;
    }
</style>

<div class="fields-container">

    <div class="fields-header">
        <h1>🏆 Manage Fields</h1>
        <a href="{{ route('admin.fields.create') }}">➕ Add Field</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Field Name</th>
                <th>Location</th>
                <th>Price / Hour</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fields as $field)
                <tr>
                    <td>{{ $field->id }}</td>
                    <td>{{ $field->name }}</td>
                    <td>{{ $field->location }}</td>
                    <td>${{ $field->price_per_hour }}</td>

                    <td>
                        @if($field->image_url)
                            <img src="{{ asset('storage/'.$field->image_url) }}" alt="{{ $field->name }}" class="field-img">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.fields.edit', $field->id) }}" class="action-btn btn-edit">Edit</a>
                        <form action="{{ route('admin.fields.destroy', $field->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
