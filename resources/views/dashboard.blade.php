@extends('layouts.app')

@section('title', 'Data')

@section('content')
    <div class="card">
        <h1>Data</h1>
        <p>Halo, <strong>{{ auth()->user()->name }}</strong>. Berikut data yang tersedia:</p>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th style="width:72px">No</th>
                    <th>IP</th>
                    <th>URL</th>
                    <th>Tanggal</th>
                    <th>Gambar</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td><span style="display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(96,165,250,.12);color:#bfdbfe;font-family:Consolas,monospace;font-size:12px;border:1px solid rgba(96,165,250,.28);">192.168.1.10</span></td>
                    <td><a style="color:var(--link);text-decoration:none;display:inline-block;max-width:310px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" href="https://example.com/produk/a" target="_blank" rel="noopener noreferrer">https://example.com/produk/a</a></td>
                    <td><span style="color:#cbd5e1;font-weight:600;font-size:13px;white-space:nowrap;">2026-03-24</span></td>
                    <td><img style="width:74px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--border);box-shadow:0 10px 24px rgba(0,0,0,.25);" src="https://picsum.photos/120/80?random=1" alt="Gambar 1"></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><span style="display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(96,165,250,.12);color:#bfdbfe;font-family:Consolas,monospace;font-size:12px;border:1px solid rgba(96,165,250,.28);">172.16.10.5</span></td>
                    <td><a style="color:var(--link);text-decoration:none;display:inline-block;max-width:310px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" href="https://example.com/produk/b" target="_blank" rel="noopener noreferrer">https://example.com/produk/b</a></td>
                    <td><span style="color:#cbd5e1;font-weight:600;font-size:13px;white-space:nowrap;">2026-03-23</span></td>
                    <td><img style="width:74px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--border);box-shadow:0 10px 24px rgba(0,0,0,.25);" src="https://picsum.photos/120/80?random=2" alt="Gambar 2"></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td><span style="display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(96,165,250,.12);color:#bfdbfe;font-family:Consolas,monospace;font-size:12px;border:1px solid rgba(96,165,250,.28);">10.10.0.8</span></td>
                    <td><a style="color:var(--link);text-decoration:none;display:inline-block;max-width:310px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" href="https://example.com/produk/c" target="_blank" rel="noopener noreferrer">https://example.com/produk/c</a></td>
                    <td><span style="color:#cbd5e1;font-weight:600;font-size:13px;white-space:nowrap;">2026-03-22</span></td>
                    <td><img style="width:74px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--border);box-shadow:0 10px 24px rgba(0,0,0,.25);" src="https://picsum.photos/120/80?random=3" alt="Gambar 3"></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
