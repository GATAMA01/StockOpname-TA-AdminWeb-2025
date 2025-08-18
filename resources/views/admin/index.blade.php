@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    .admin-wrapper {
        display: flex;
        min-height: 100vh;
    }

    .sidebar {
        width: 250px;
        background-color: #1f2937;
        padding: 2rem 1rem;
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 1000;
        color: #fff;
    }

    .sidebar h4 {
        font-weight: 700;
        margin-bottom: 2rem;
    }

    .sidebar .nav-link {
        color: #9ca3af;
        padding: 0.75rem 1rem;
        margin-bottom: 0.5rem;
        border-radius: 8px;
        transition: all 0.2s ease-in-out;
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .sidebar .nav-link i {
        margin-right: 10px;
        font-size: 1.1rem;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: #374151;
        color: #fff;
    }

    .main-content {
        margin-left: 240px;
        padding: 2.5rem;
        width: calc(100% - 240px);
        background-color: #f8fafc;
    }

    .main-content h2 {
        font-weight: 700;
        font-size: 24px;
        color: #111827;
        margin-bottom: 2rem;
    }

    .card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
    }

    .card .card-body {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
    }

    .card-text {
        font-size: 22px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .admin-wrapper {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            position: relative;
        }

        .main-content {
            margin-left: 0;
            width: 100%;
        }
    }
</style>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Admin Panel</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Kelola Pengguna
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Kelola Barang
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('stock-opname.index') }}" class="nav-link {{ request()->routeIs('stock-opname.index') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data me-2"></i> Hasil Stok Opname
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('stock-opname.export-page') }}" class="nav-link {{ request()->routeIs('stock-opname.export-page') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Export Data Stok
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('master-data.index') }}" class="nav-link {{ request()->routeIs('master-data.index') ? 'active' : '' }}">
                    <i class="bi bi-collection me-2"></i> Master Data
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Dashboard</h2>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Barang</h5>
                        <p class="card-text">{{ \App\Models\Item::count() }} barang</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Total Pengguna</h5>
                        <p class="card-text">{{ \App\Models\User::count() }} user</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
