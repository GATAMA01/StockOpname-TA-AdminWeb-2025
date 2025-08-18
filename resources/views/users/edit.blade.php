@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f9fafb;
    }

    .card-clean {
        max-width: 600px;
        margin: 80px auto;
        background-color: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 32px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.03);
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
        background-color: #fefefe;
        transition: border 0.2s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        outline: none;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
    }

    .btn-primary-modern {
        background-color: #4f46e5;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 600;
        transition: background 0.2s;
    }

    .btn-primary-modern:hover {
        background-color: #4338ca;
    }

    .btn-secondary-modern {
        background-color: #f3f4f6;
        color: #111827;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 500;
    }

    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .section-title {
        font-size: 20px;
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
    <h3 class="section-title">Edit Pengguna</h3>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required placeholder="Masukkan nama lengkap">
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email Aktif</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required placeholder="contoh@email.com">
        </div>

        {{-- Role --}}
        <div class="mb-4">
            <label for="role" class="form-label">Peran</label>
            <select id="role" name="role" class="form-select" required>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
        </div>

        <hr class="mb-4">

        <h5 class="form-label">Ubah Password <span class="note">(opsional)</span></h5>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <div class="input-group">
                <input type="password" id="password" name="password" class="form-control" minlength="8" placeholder="Minimal 8 karakter">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                    <i class="bi bi-eye" id="icon-password"></i>
                </button>
            </div>
        </div>

        {{-- Konfirmasi --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                    <i class="bi bi-eye" id="icon-password_confirmation"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('users.index') }}" class="btn-secondary-modern">Batal</a>
            <button type="submit" class="btn-primary-modern">Simpan</button>
        </div>
    </form>
</div>

{{-- Toggle Password Script --}}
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
