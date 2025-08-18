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
        max-width: 700px;
        margin: auto;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
    }

    .form-control, .form-select {
        border-radius: 8px;
        font-size: 14px;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        border-color: #6366f1;
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #111827;
    }

    .btn-save {
        background-color: #10b981;
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
    }

    .btn-save:hover {
        background-color: #059669;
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
</style>

<div class="container mt-4">
    <div class="form-card">
        <h2 class="section-title mb-4">Edit Barang</h2>

        <form action="{{ route('items.update', $item) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $item->name }}" required>
            </div>

            <div class="mb-3">
                <label for="unit_id" class="form-label">Satuan</label>
                <select class="form-select" id="unit_id" name="unit_id" required>
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ $item->unit_id == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="stock_sistem" class="form-label">Stok Sistem</label>
                <input type="number" class="form-control" id="stock_sistem" name="stock_sistem" value="{{ $item->stock_sistem ?? 0 }}" required>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="location_id" class="form-label">Lokasi</label>
                <select class="form-select" id="location_id" name="location_id">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ $item->location_id == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-start gap-2">
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check-circle me-1"></i> Simpan
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
