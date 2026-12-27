<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan EURE</title>
    <link rel="stylesheet" href="{{ asset('css/eure-admin-owner-palette.css') }}">
    @vite(['resources/css/app.css'])
    <style>
        body { background: var(--eure-surface); color: var(--eure-ink); }
        table { border-color: rgba(30, 41, 59, 0.12); }
        table tr:first-child { background: var(--eure-brand-navy); color: var(--eure-surface); }
        table tr { border-color: rgba(30, 41, 59, 0.12); }
        .print-title { font-family: 'Montserrat', 'Plus Jakarta Sans', system-ui, sans-serif; font-size: clamp(20px, 2.2vw, 24px); font-weight: 700; letter-spacing: -0.02em; }
        .print-subtitle { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 13.5px; }
        table th { font-family: 'Montserrat', 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 11px; letter-spacing: 0.08em; }
    </style>
</head>
<body class="eure-owner-theme p-8">
    <h1 class="print-title">Laporan Bulanan EURE</h1>
    <p class="print-subtitle mt-2 text-gray-600">Periode: {{ $bulan }}/{{ $tahun }}</p>
    <table class="mt-8 w-full border border-gray-200 text-left">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3">Kode</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Total</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rows as $row)
            <tr class="border-t border-gray-200">
                <td class="p-3">{{ $row->kode_pesanan }}</td>
                <td class="p-3">{{ $row->tanggal }}</td>
                <td class="p-3">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
