<!DOCTYPE html>
<html>

<head>
    <title>{{ $judul }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body onload="window.print()">

    <h3 class="text-center">{{ $judul }}</h3>
    <p class="text-center">
        Periode:
        {{ $start->translatedFormat('d F Y') }}
        -
        {{ $end->translatedFormat('d F Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Masuk</th>
                <th>Pulang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($presensis as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->created_at->translatedFormat('d F Y') }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$item->permission)) }}</td>
                <td>{{ $item->jam_masuk ?? '-' }}</td>
                <td>{{ $item->jam_keluar ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>