@extends('layouts.admin')

@section('title', 'Report Artikel')
@section('heading', 'Report Artikel')

@section('content')
<div class="panel">
    <div class="toolbar">
        <form action="{{ route('admin.laporan.artikel') }}" method="GET">
            <select name="status" style="width:170px">
                <option value="">Semua status</option>
                @foreach (['Publish', 'Draft'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-light">Tampilkan</button>
        </form>

        <a href="{{ route('admin.laporan.artikel.pdf', request()->query()) }}" class="btn btn-green">Cetak / Export PDF</a>
    </div>

    <p style="margin-bottom:12px;color:#64748b">Jumlah data: <strong>{{ $artikels->count() }}</strong></p>

    <table>
        <thead>
            <tr><th>No</th><th>Judul</th><th>Ringkasan</th><th>Status</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @forelse ($artikels as $artikel)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($artikel->ringkasan, 90) }}</td>
                    <td><span class="badge {{ $artikel->status === 'Publish' ? 'badge-green' : 'badge-gray' }}">{{ $artikel->status }}</span></td>
                    <td>{{ $artikel->created_at?->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
