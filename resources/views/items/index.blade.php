@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
    }

    .table-container {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .table th {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: #fff;
        background-color: #272424;
        border-bottom: 1px solid #e5e7eb;
    }

    .table td {
        font-size: 14px;
        color: #374151;
    }

    .btn-add {
        background-color: #4f46e5;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
    }

    .btn-add:hover {
        background-color: #4338ca;
    }

    .btn-sm {
        border-radius: 6px;
        font-size: 13px;
        padding: 6px 10px;
    }

    .table-empty {
        color: #9ca3af;
        font-style: italic;
        padding: 24px 0;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9fafb;
    }
</style>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h2 class="section-title">Kelola Barang</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('items.create') }}" class="btn btn-add shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Barang
            </a>
            <a href="{{ route('items.import.form') }}" class="btn btn-success btn-sm shadow-sm">
                <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Excel
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-striped">
                <thead>
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok Sistem</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->unit->name ?? '-' }}</td>
                            <td>{{ $item->stock_sistem }}</td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td>{{ $item->location->name ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form id="delete-item-{{ $item->id }}" action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="confirmDeleteItem({{ $item->id }})">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center table-empty">Belum ada barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDeleteItem(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus barang ini?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-item-' + id).submit();
            }
        });
    }
</script>
@endpush
