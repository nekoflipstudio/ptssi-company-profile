@extends('layouts.admin')

@section('title', 'Report Layanan')
@section('heading', 'Report Layanan')

@section('content')
<div class="panel">
    <div class="toolbar">
        <form action="{{ route('admin.laporan.layanan') }}" method="GET">
            <select name="kategori" style="width:170px">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
                @endforeach
            </select>
            <select name="status" style="width:150px">
                <option value="">Semua status</option>
                @foreach (['Aktif', 'Nonaktif'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light">Tampilkan</button>
        </form>

        <a href="{{ route('admin.laporan.layanan.pdf', request()->query()) }}" class="btn btn-green">Cetak / Export PDF</a>
    </div>

    <p style="margin-bottom:12px;color:#64748b">Jumlah data: <strong>{{ $layanans->count() }}</strong></p>

    <table>
        <thead>
            <tr><th>No</th><th>Nama Layanan</th><th>Kategori</th><th>Cakupan</th><th>Target Pengguna</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($layanans as $layanan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $layanan->nama_layanan }}</td>
                    <td>{{ $layanan->kategori }}</td>
                    <td>{{ $layanan->cakupan }}</td>
                    <td>{{ $layanan->target_pengguna }}</td>
                    <td><span class="badge {{ $layanan->status_layanan === 'Aktif' ? 'badge-green' : 'badge-gray' }}">{{ $layanan->status_layanan }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
