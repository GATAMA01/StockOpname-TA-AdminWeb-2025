@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f9fafb;
    }

    .card-clean {
        max-width: 620px;
        margin: 60px auto;
        background-color: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 36px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        background-color: #fff;
        transition: border 0.2s ease-in-out, box-shadow 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        outline: none;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .btn-primary-modern {
        background-color: #4f46e5;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .btn-primary-modern:hover {
        background-color: #4338ca;
    }

    .btn-secondary-modern {
        background-color: #f3f4f6;
        color: #111827;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 500;
        transition: background 0.3s ease;
        text-decoration: none;
    }

    .btn-secondary-modern:hover {
        background-color: #e5e7eb;
    }

    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 24px;
    }

    .note {
        font-size: 13px;
        color: #6b7280;
    }
</style>

<div class="card-clean">
    <h3 class="section-title">Tambah Pengguna</h3>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required placeholder="Masukkan nama lengkap">
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email Aktif</label>
            <input type="email" name="email" class="form-control" required placeholder="contoh@email.com">
        </div>

        {{-- Role --}}
        <div class="mb-4">
            <label for="role" class="form-label">Peran</label>
            <select name="role" class="form-select" required>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru <span class="note">(Minimal 8 karakter)</span></label>
            <div class="input-group d-flex">
                <input type="password" id="password" name="password" class="form-control" minlength="8" required placeholder="Minimal 8 karakter">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                    <i class="bi bi-eye" id="icon-password"></i>
                </button>
            </div>
        </div>

        {{-- Konfirmasi --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group d-flex">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                    <i class="bi bi-eye" id="icon-password_confirmation"></i>
                </button>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('users.index') }}" class="btn-secondary-modern">Kembali</a>
            <button type="submit" class="btn-primary-modern">Simpan</button>
        </div>
    </form>
</div>

{{-- JS Toggle Password --}}
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        const isPassword = input.type === "password";

        input.type = isPassword ? "text" : "password";
        icon.classList.toggle("bi-eye", !isPassword);
        icon.classList.toggle("bi-eye-slash", isPassword);
    }
</script>
@endsection
