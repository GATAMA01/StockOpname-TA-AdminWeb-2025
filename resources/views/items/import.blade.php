@extends('layouts.app')

@section('title', 'Impor Data Barang')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold text-dark mb-4">
        <i class="fas fa-file-import me-2"></i> Impor Data Barang
    </h2>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm rounded">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- Validasi error --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm rounded">
            <div class="fw-semibold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi kesalahan:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>🚫 {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Upload --}}
    <div class="card border-0 shadow-lg mt-4">
        <div class="card-body">
            <form action="{{ route('items.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="file" class="form-label fw-semibold">Pilih File Excel (.xlsx / .xls)</label>
                    <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls" required>
                </div>

                <div class="d-flex justify-content-start mt-4">
                    <button type="submit" class="btn btn-success me-2 shadow-sm">
                        <i class="fas fa-cloud-upload-alt me-1"></i> Impor Sekarang
                    </button>
                    <a href="{{ route('items.index') }}" class="btn btn-secondary shadow-sm">
                        ← Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
