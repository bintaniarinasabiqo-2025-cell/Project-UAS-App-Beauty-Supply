@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Login Sistem Beauty Supply</div>
            <div class="card-body">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="inputUsername" class="form-control" required autofocus placeholder="Masukkan username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="inputPassword" class="form-control" required placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
