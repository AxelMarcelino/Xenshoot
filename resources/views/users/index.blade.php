@extends('layouts.app')

@section('title', 'User')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>User</h1>
                <p>Tambah, edit, update, dan hapus akun.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('users.create') }}">+ Tambah User</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th style="width:72px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th style="width:220px">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $i => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $i }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                                <a class="btn" href="{{ route('users.edit', $user) }}">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Apakah anda yakin untuk menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="color:var(--muted);padding:18px 12px;">Belum ada data user.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:14px;flex-wrap:wrap;">
            <div class="help">
                Menampilkan {{ $users->count() }} dari {{ $users->total() }} user.
            </div>
            <div style="display:flex;gap:10px;">
                @if ($users->previousPageUrl())
                    <a class="btn" href="{{ $users->previousPageUrl() }}">Sebelumnya</a>
                @endif
                @if ($users->nextPageUrl())
                    <a class="btn" href="{{ $users->nextPageUrl() }}">Berikutnya</a>
                @endif
            </div>
        </div>

    </div>
@endsection

