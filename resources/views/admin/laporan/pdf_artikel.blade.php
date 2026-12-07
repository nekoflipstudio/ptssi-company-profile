<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel</title>
    <style>
        @page { margin: 28px 34px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #1e293b; }
        .kop { width: 100%; border-bottom: 3px solid #650000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop td { border: 0; padding: 0; vertical-align: middle; }
        .kop img { height: 46px; }
        .kop .nama { font-size: 15px; font-weight: bold; color: #650000; }
        .kop .alamat { font-size: 8.5px; color: #64748b; }
        h2 { text-align: center; font-size: 14px; margin: 6px 0 2px; color: #650000; }
        .meta { text-align: center; font-size: 9px; color: #64748b; margin-bottom: 12px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #650000; color: #fff; padding: 6px; border: 1px solid #650000; text-align: left; }
        table.data td { padding: 5px 6px; border: 1px solid #cbd5e1; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fef2f2; }
        .center { text-align: center; }
        .total { margin-top: 10px; font-size: 10px; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { border: 0; text-align: right; padding: 0; }
</style>
</head>
<body>
    <table class="kop">
        <tr>
            <td style="width:60px">@if ($logo)<img src="{{ $logo }}" alt="Logo">@endif</td>
            <td>
                <div class="nama">PT Swadharma Sarana Informatika</div>
                <div class="alamat">Bellagio Office Park, Unit OUG 31-32, Jl. Mega Kuningan Barat Kav. E4.3, Jakarta Selatan 12950</div>
            </td>
        </tr>
    </table>

    <h2>LAPORAN DATA ARTIKEL / BERITA</h2>
    <div class="meta">
        Dicetak: {{ $tanggal }}
        @if ($status) | Status: {{ $status }} @endif
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:6%">No</th>
                <th style="width:30%">Judul</th>
                <th style="width:36%">Ringkasan</th>
                <th style="width:10%">Status</th>
                <th style="width:18%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($artikels as $artikel)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->ringkasan }}</td>
                    <td>{{ $artikel->status }}</td>
                    <td>{{ $artikel->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total data: <strong>{{ $artikels->count() }}</strong> artikel</div>

    <table class="ttd">
        <tr><td>Jakarta, {{ now()->format('d-m-Y') }}<br><br><br><br>( Administrator )</td></tr>
    </table>
</body>
</html>
