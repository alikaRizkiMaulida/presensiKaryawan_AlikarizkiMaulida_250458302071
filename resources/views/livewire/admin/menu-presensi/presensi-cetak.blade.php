<!DOCTYPE html>
<html>

<head>
    <title>{{ $judul }}</title>

    <style>
        @page {
            margin: 20mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
        }

        /* ===== HEADER ===== */
        .header {
            display: grid;
            grid-template-columns: 80px 1fr 80px;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .logo {
            text-align: left;
        }

        .logo img {
            width: 60px;
        }

        .title {
            text-align: center;
        }

        .title h2 {
            margin: 0;
            font-size: 18px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .meta {
            margin-top: 4px;
            font-size: 11px;
        }


        /* ===== SUMMARY ===== */
        .summary {
            margin: 12px 0;
            border: 1px solid #000;
            padding: 8px;
            display: flex;
            justify-content: space-between;
        }

        .summary div {
            width: 32%;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f0f0f0;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 10px;
            border-radius: 4px;
            border: 1px solid #000;
        }

        .badge-hadir {
            background: #d4edda;
        }

        .badge-absen {
            background: #f8d7da;
        }

        /* ===== SIGNATURE ===== */
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-box .name {
            margin-top: 60px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* ===== FOOTER ===== */
        .footer {
            position: fixed;
            bottom: 10mm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body onload="window.print()">

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <img src="{{ asset('assets/assets/images/logo-presensi.png') }}" alt="Logo">
        </div>

        <div class="title">
            <h2>{{ $judul }}</h2>
            <div class="meta">
                Periode:
                @if($start->equalTo($end))
                {{ $start->translatedFormat('d F Y') }}
                @else
                {{ $start->translatedFormat('d F Y') }} -
                {{ $end->translatedFormat('d F Y') }}
                @endif
                <br>
                Dicetak: {{ now()->translatedFormat('d F Y H:i') }}
            </div>
        </div>

        <div></div>
    </div>


    <!-- SUMMARY -->
    <div class="summary">
        <div>
            <strong>Total Data</strong><br>
            {{ $presensis->count() }} Presensi
        </div>
        <div>
            <strong>Hadir</strong><br>
            {{ $presensis->where('permission','hadir')->count() }}
        </div>
        <div>
            <strong>Tidak Hadir</strong><br>
            {{ $presensis->where('permission','!=','hadir')->count() }}
        </div>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Nama</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Status</th>
                <th width="10%">Masuk</th>
                <th width="10%">Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($presensis as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td class="text-center">
                    {{ $item->created_at->translatedFormat('d F Y') }}
                </td>
                <td class="text-center">
                    @if($item->permission === 'hadir')
                    <span class="badge badge-hadir">Hadir</span>
                    @else
                    <span class="badge badge-absen">Tidak Hadir</span>
                    @endif
                </td>

                <td class="text-center">{{ $item->jam_masuk
                    ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i')
                    : '-'
                    }}</td>
                <td class="text-center">{{ $item->jam_keluar
                    ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i')
                    : '-'
                    }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data presensi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- SIGNATURE -->
    <div class="signature">
        <div class="signature-box">
            Mengetahui,<br>
            Admin Presensi
            <div class="name">
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        {{ config('app.name') }} • Halaman <span class="page-number"></span>
    </div>

</body>

</html>