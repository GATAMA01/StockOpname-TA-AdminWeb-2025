@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
    }

    .form-card {
        background-color: #ffffff;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        max-width: 600px;
        margin: auto;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
    }

    .form-control {
        border-radius: 8px;
        font-size: 14px;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        border-color: #6366f1;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
    }

    .btn-update {
        background-color: #3b82f6;
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
    }

    .btn-update:hover {
        background-color: #2563eb;
    }

    .btn-cancel {
        background-color: #e5e7eb;
        color: #374151;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 14px;
    }

    .btn-cancel:hover {
        background-color: #d1d5db;
    }

    .alert-danger {
        border-radius: 8px;
        font-size: 14px;
    }
</style>

<div class="container mt-4">
    <div class="form-card">
        <h2 class="section-title mb-4">Edit Lokasi</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('locations.update', $location) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lokasi</label>
                <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $location->name) }}" required>
            </div>

            <div class="d-flex justify-content-start gap-2">
                <button type="submit" class="btn btn-update">
                    <i class="bi bi-check-circle me-1"></i> Update
                </button>
                <a href="{{ route('locations.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
