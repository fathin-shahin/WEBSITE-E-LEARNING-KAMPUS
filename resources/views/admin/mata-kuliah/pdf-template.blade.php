<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Mata Kuliah</title>
    <style>
        @page {
            margin: 100px 50px 80px 50px;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        
        header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 80px;
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .header-title {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .print-date {
            font-size: 10px;
            color: #666;
        }
        
        footer {
            position: fixed;
            bottom: -60px;
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-size: 10px;
            color: #666;
        }
        
        .page-number:before {
            content: "Halaman " counter(page);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background-color: #667eea;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #555;
        }
        
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-wajib {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-pilihan {
            background-color: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">SIA</div>
        <div class="header-title">SISTEM INFORMASI AKADEMIK</div>
        <div class="header-title">DATA MATA KULIAH</div>
        <div class="print-date">Dicetak pada: {{ date('d F Y, H:i') }} WIB</div>
    </header>

    <footer>
        <div class="page-number"></div>
        <div>Sistem Informasi Akademik - {{ date('Y') }}</div>
    </footer>

    <main>
        <table>
            <thead>
                <tr>
                    <th width="10%">Kode MK</th>
                    <th width="25%">Nama Mata Kuliah</th>
                    <th width="5%">SKS</th>
                    <th width="5%">Sem</th>
                    <th width="20%">Program Studi</th>
                    <th width="15%">Fakultas</th>
                    <th width="10%">Jenis</th>
                    <th width="10%">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mataKuliah as $mk)
                    <tr>
                        <td>{{ $mk->kode_mk }}</td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td style="text-align: center;">{{ $mk->sks }}</td>
                        <td style="text-align: center;">{{ $mk->semester }}</td>
                        <td>{{ $mk->program_studi }}</td>
                        <td>{{ $mk->fakultas }}</td>
                        <td>
                            <span class="badge badge-{{ $mk->jenis }}">
                                {{ ucfirst($mk->jenis) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($mk->deskripsi, 50) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>
