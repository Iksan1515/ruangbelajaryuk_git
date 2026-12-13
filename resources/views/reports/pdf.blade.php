{{-- [FILE BARU] resources/views/reports/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Materi Pembelajaran</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 20px;
        }
        .kop {
            text-align: center;
            border-bottom: 3px solid #1e293b;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .kop p {
            margin: 2px 0;
            font-size: 11px;
            color: #475569;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #334155;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .footer-sign {
            margin-top: 28px;
            width: 100%;
        }
        .sign-box {
            float: right;
            width: 240px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h2>SISTEM INFORMASI PENGELOLAAN MATERI PEMBELAJARAN</h2>
        <p>Rekapitulasi Dokumen Bahan Ajar, Modul, dan Media Pembelajaran Digital</p>
    </div>

    <div class="meta">
        <strong>Filter Mapel:</strong> {{ $selectedSubject?->name ?? 'Semua Mata Pelajaran' }} |
        <strong>Filter Kategori:</strong> {{ $selectedCategory?->name ?? 'Semua Kategori' }} |
        <strong>Total Data:</strong> {{ $materials->count() }} materi
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Judul Materi</th>
                <th>Mata Pelajaran</th>
                <th>Kategori</th>
                <th style="width: 70px;">Kelas</th>
                <th>Pengunggah</th>
                <th style="width: 65px;">Status</th>
                <th style="width: 60px;">Unduh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->title }}<br><small>{{ $item->file_name }}</small></td>
                    <td>{{ $item->subject?->name }}</td>
                    <td>{{ $item->category?->name }}</td>
                    <td>{{ $item->class_level }}</td>
                    <td>{{ $item->user?->name }}</td>
                    <td>{{ strtoupper($item->status) }}</td>
                    <td>{{ $item->download_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data materi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-sign">
        <div class="sign-box">
            <div>Dicetak pada: {{ $printedAt }}</div>
            <div style="margin-top: 6px;">Dicetak oleh:</div>
            <div style="margin-top: 48px; font-weight: bold; text-decoration: underline;">{{ $printedBy }}</div>
        </div>
    </div>
</body>
</html>