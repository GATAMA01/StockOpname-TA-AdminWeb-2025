@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
    }

    .btn-add {
        background-color: #4f46e5;
        color: white;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        text-decoration: none;
    }

    .btn-add:hover {
        background-color: #4338ca;
    }

    .table-container {
        background-color: white;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .table th {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        background-color: #272424;
        color: white;
    }

    .table td {
        font-size: 14px;
        color: #374151;
    }

    .btn-sm {
        font-size: 13px;
        padding: 6px 10px;
        border-radius: 6px;
    }

    .alert-success {
        border-radius: 8px;
        font-size: 14px;
    }
</style>

<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Daftar Lokasi</h2>
        <a href="{{ route('locations.create') }}" class="btn btn-add shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Lokasi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Nama Lokasi</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $index => $location)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $location->name }}</td>
                        <td class="text-center">
                            <a href="{{ route('locations.edit', $location) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form id="delete-form-{{ $location->id }}" action="{{ route('locations.destroy', $location) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete({{ $location->id }})">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">Belum ada lokasi tersedia.</td>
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
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
