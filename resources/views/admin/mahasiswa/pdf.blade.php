<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; font-size: 12px; }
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
        <h2>Laporan Data Mahasiswa</h2>
        <p>Dicetak pada: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswa as $index => $m)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @if($m->user->avatar && file_exists(storage_path('app/public/' . $m->user->avatar)))
                        <img class="avatar" src="{{ storage_path('app/public/' . $m->user->avatar) }}" alt="Avatar">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $m->nim }}</td>
                <td>{{ $m->user->name }}</td>
                <td>{{ $m->programStudi->nama ?? '-' }}</td>
                <td>{{ $m->fakultas->nama ?? '-' }}</td>
                <td>{{ $m->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Halaman <span class="page-number"></span>
    </div>
</body>
</html>
