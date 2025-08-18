@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-5 fw-bold text-center text-black">Master Data</h2>

    <div class="row g-4">
        <!-- Kategori -->
        <div class="col-md-4">
            <div class="card h-100 border-0 bg-white text-black rounded-4 shadow-lg">
                <div class="card-body text-center py-5">
                    <i class="bi bi-tag fs-1 text-primary mb-4"></i>
                    <h5 class="card-title mb-2 fw-semibold">Kategori</h5>
                    <p class="card-text mb-4">Kelola kategori barang.</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-primary rounded-pill px-4">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Unit -->
        <div class="col-md-4">
            <div class="card h-100 border-0 bg-white text-black rounded-4 shadow-lg">
                <div class="card-body text-center py-5">
                    <i class="bi bi-rulers fs-1 text-success mb-4"></i>
                    <h5 class="card-title mb-2 fw-semibold">Unit</h5>
                    <p class="card-text mb-4">Kelola satuan/unit barang.</p>
                    <a href="{{ route('units.index') }}" class="btn btn-outline-success rounded-pill px-4">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Lokasi -->
        <div class="col-md-4">
            <div class="card h-100 border-0 bg-white text-black rounded-4 shadow-lg">
                <div class="card-body text-center py-5">
                    <i class="bi bi-geo-alt fs-1 text-danger mb-4"></i>
                    <h5 class="card-title mb-2 fw-semibold">Lokasi</h5>
                    <p class="card-text mb-4">Kelola lokasi penyimpanan barang.</p>
                    <a href="{{ route('locations.index') }}" class="btn btn-outline-danger rounded-pill px-4">Kelola</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
