<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Daftar Pendaftar Online - UKM-IT Cyber Open Source</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 15mm 15mm 15mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.35;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        /* Header */
        .header-wrap {
            border-bottom: 2px solid #071A52;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .td-logo {
            width: 55px;
            text-align: center;
            padding-right: 10px;
        }

        .td-logo img {
            width: 48px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .org-name {
            font-size: 12pt;
            font-weight: bold;
            color: #071A52;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .org-university {
            font-size: 9pt;
            font-weight: bold;
            color: #1e293b;
            margin: 0 0 2px 0;
        }

        .org-contact {
            font-size: 7.5pt;
            color: #64748b;
            margin: 0;
        }

        .doc-title {
            font-size: 11pt;
            font-weight: bold;
            color: #071A52;
            text-align: center;
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }

        .filter-badge {
            text-align: center;
            font-size: 8pt;
            color: #475569;
            margin-bottom: 10px;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .data-table th {
            background-color: #071A52;
            color: #ffffff;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 6px 6px;
            border: 1px solid #071A52;
            text-align: left;
        }

        .data-table td {
            padding: 5px 6px;
            border: 1px solid #CBD5E1;
            font-size: 8pt;
            color: #0f172a;
            vertical-align: top;
        }

        .data-table tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 7.5pt;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    @php
        $logoSrc = null;
        $candidates = [
            public_path('images/logo_pdf.png'),
            public_path('images/logo-cos.png'),
            public_path('images/logo.png'),
        ];
        foreach ($candidates as $cand) {
            if (file_exists($cand)) {
                $ext = pathinfo($cand, PATHINFO_EXTENSION);
                $fileContent = @file_get_contents($cand);
                if ($fileContent !== false && strlen($fileContent) > 0) {
                    $logoSrc = 'data:image/' . $ext . ';base64,' . base64_encode($fileContent);
                    break;
                }
            }
        }
        if (!$logoSrc && view()->exists('pdf.logo-base64')) {
            $rawB64 = trim(view('pdf.logo-base64')->render());
            if ($rawB64) {
                $logoSrc = 'data:image/png;base64,' . $rawB64;
            }
        }
    @endphp

    <div class="header-wrap">
        <table class="header-table">
            <tr>
                <td class="td-logo">
                    @if($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo COS">
                    @endif
                </td>
                <td>
                    <p class="org-name">UKM-IT Cyber Open Source</p>
                    <p class="org-university">Universitas Teknologi AKBA Makassar</p>
                    <p class="org-contact">Jl. Perintis Kemerdekaan KM.9 No.75, Tamalanrea, Makassar &bull; Email: ukm.it.cos@gmail.com</p>
                </td>
                <td style="text-align: right; vertical-align: bottom;">
                    <span style="font-size: 7.5pt; color:#64748b;">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WITA</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="doc-title">Daftar Pendaftar Calon Anggota Baru</div>
    <div class="filter-badge">Filter: {{ $filterLabel ?? 'Semua Peserta' }} &bull; Total: {{ count($registrations) }} Pendaftar</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">No</th>
                <th style="width: 85px;">Waktu Daftar</th>
                <th style="width: 75px;">NIM</th>
                <th>Nama Lengkap</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Program Studi</th>
                <th style="width: 45px;" class="text-center">Angk.</th>
                <th>Divisi Pilihan</th>
                <th style="width: 85px;">No. WhatsApp</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $index => $reg)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $reg->created_at ? $reg->created_at->format('d/m/Y H:i') : '-' }}</td>
                    <td><strong>{{ $reg->nim }}</strong></td>
                    <td><strong>{{ $reg->name }}</strong></td>
                    <td>
                        {{ $reg->birth_place ?? '-' }},
                        {{ $reg->birth_date ? \Carbon\Carbon::parse($reg->birth_date)->locale('id')->isoFormat('D MMM Y') : '-' }}
                    </td>
                    <td>{{ $reg->study_program ?? '-' }}</td>
                    <td class="text-center">{{ $reg->batch_year ?? '-' }}</td>
                    <td>{{ $reg->division->name ?? '-' }}</td>
                    <td>{{ $reg->phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color:#64748b;">
                        Tidak ada data pendaftaran yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen Rekapitulasi Pendaftaran &bull; UKM-IT Cyber Open Source &bull; Universitas Teknologi AKBA Makassar
    </div>

</body>
</html>
