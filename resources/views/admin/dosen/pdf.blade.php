<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 10px; text-align: right; }
        .page-number:before { content: counter(page); }
        img.avatar { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logo_untag.png') }}" alt="Logo Untag" style="width: 80px; height: auto;">
        <h2>Laporan Data Dosen</h2>
        <p>Dicetak pada: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIDN</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>Status</th>
                <th>Keahlian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dosen as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @if($d->user->avatar && file_exists(storage_path('app/public/' . $d->user->avatar)))
                        <img class="avatar" src="{{ storage_path('app/public/' . $d->user->avatar) }}" alt="Avatar">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $d->nidn }}</td>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->programStudi->nama ?? '-' }}</td>
                <td>{{ $d->fakultas->nama ?? '-' }}</td>
                <td>{{ $d->status_kepegawaian }}</td>
                <td>{{ $d->bidang_keahlian }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman <span class="page-number"></span>
    </div>
</body>
</html>
