<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeautySupply DB - Sistem Pengadaan, Penerimaan & Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@php
    $role    = strtolower(session('nama_role') ?? '');
    $isKasir = str_contains($role, 'kasir');
@endphp

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ $isKasir ? route('penjualan.index') : route('master.index') }}">BeautySupply DB</a>
        @if(session()->has('id_user'))
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                {{-- Menu khusus Admin --}}
                @if(!$isKasir)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('master.index') ? 'active' : '' }}" href="{{ route('master.index') }}">Master Data (7 View)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pengadaan.*') ? 'active' : '' }}" href="{{ route('pengadaan.index') }}">Pengadaan (PO)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}" href="{{ route('penerimaan.index') }}">Penerimaan</a>
                </li>
                @endif

                {{-- Menu Penjualan & Kartu Stok --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('penjualan.*') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">Penjualan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kartustok.*') ? 'active' : '' }}" href="{{ route('kartustok.index') }}">Kartu Stok</a>
                </li>
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <span class="small">Login: <strong>{{ session('nama_username') }}</strong> ({{ session('nama_role') }})</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
