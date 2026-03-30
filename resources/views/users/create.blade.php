@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Tambah User</h1>
                <p>Masukkan data akun baru.</p>
            </div>
            <a class="btn" href="{{ route('users.index') }}">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="errors">
                <strong>Periksa kembali input kamu:</strong>
                <ul style="margin:10px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" style="margin-top:16px;">
            @csrf

            <div class="form-row">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            </div>

            <div class="form-row">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                <div class="help">Minimal 8 karakter.</div>
            </div>

            <div class="form-row">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn" href="{{ route('users.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection

