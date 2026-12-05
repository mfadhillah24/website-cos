<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bukti Pendaftaran - {{ $registration->nim }}</title>
    <style>
        /* ============================================================
           PAGE SETUP — A4 Portrait, margin rapi dan tidak terlalu rapat
        ============================================================ */
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 15mm 20mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, Baskerville, Georgia, serif;
            font-size: 9.5pt;
            color: #1e293b;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        /* ============================================================
           HEADER (KOP SURAT) — Rata tengah, logo di kiri
        ============================================================ */
        .header-wrap {
            width: 100%;
            margin-bottom: 0;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .header-logo-col {
            width: 75px;
            text-align: left;
            vertical-align: middle;
        }

        .header-logo-col img {
            width: 62px;
            height: auto;
            display: block;
        }

        .td-logo-fallback {
            width: 60px;
            height: 60px;
            background-color: #071A52;
            border-radius: 8px;
            text-align: center;
            line-height: 60px;
            color: #ffffff;
            font-weight: bold;
            font-size: 16pt;
            display: block;
        }

        .header-text-col {
            text-align: center;
            vertical-align: middle;
            padding: 0 5px;
        }

        .header-spacer-col {
            width: 75px;
        }

        .org-name {
            font-size: 13.5pt;
            font-weight: bold;
            color: #071A52;
            margin: 0 0 2px 0;
            line-height: 1.15;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: center;
        }

        .org-university {
            font-size: 10pt;
            font-weight: bold;
            color: #1e293b;
            margin: 0 0 2px 0;
            text-align: center;
        }

        .org-tagline {
            font-size: 8.5pt;
            color: #071A52;
            font-style: italic;
            margin: 0 0 2px 0;
            text-align: center;
        }

        .org-contact {
            font-size: 7.5pt;
            color: #64748b;
            margin: 0;
            text-align: center;
        }

        .header-divider-thick {
            width: 100%;
            border: none;
            border-top: 2.5px solid #071A52;
            margin: 8px 0 0 0;
        }

        .header-divider-thin {
            width: 100%;
            border: none;
            border-top: 1px solid #cbd5e1;
            margin: 2px 0 12px 0;
        }

        /* ============================================================
           DOCUMENT TITLE
        ============================================================ */
        .doc-title-wrap {
            text-align: center;
            margin-bottom: 12px;
        }

        .doc-title {
            font-size: 12pt;
            font-weight: bold;
            color: #071A52;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-subtitle {
            font-size: 8.5pt;
            color: #475569;
            margin: 0 0 6px 0;
        }

        .title-rule {
            width: 200px;
            height: 2px;
            background-color: #071A52;
            margin: 0 auto;
            border-radius: 2px;
        }

        /* ============================================================
           INFORMATION TABLE
        ============================================================ */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .info-table td {
            padding: 5.5px 8px;
            border-bottom: 1px solid #E2E8F0;
            vertical-align: top;
            font-size: 9pt;
            color: #1e293b;
        }

        .info-table tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .td-label {
            width: 27%;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }

        .td-sep {
            width: 10px;
            text-align: center;
            color: #64748B;
            padding: 5.5px 2px;
        }

        .td-value {
            color: #0f172a;
            line-height: 1.4;
        }

        .td-value.v-bold {
            font-weight: bold;
            color: #071A52;
        }

        /* ============================================================
           BOTTOM SECTION — page-break-inside: avoid
        ============================================================ */
        .bottom-section {
            page-break-inside: avoid;
            margin-top: 6px;
        }

        .pernyataan-box {
            padding: 7px 10px;
            border-left: 3px solid #071A52;
            background-color: #F8FAFC;
            border-radius: 0 4px 4px 0;
            margin-bottom: 12px;
        }

        .pernyataan-text {
            font-size: 8.5pt;
            color: #334155;
            text-align: justify;
            line-height: 1.45;
            margin: 0;
        }

        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .sig-table td {
            vertical-align: top;
            padding: 0;
        }

        .signature-area {
            text-align: center;
            font-size: 9pt;
            color: #0f172a;
        }

        .signature-area p {
            margin: 0 0 3px 0;
            color: #0f172a;
        }

        .sig-space {
            height: 48px;
        }

        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #071A52;
            font-size: 9pt;
            margin: 0 0 2px 0;
        }

        .sig-nim {
            font-size: 8.5pt;
            color: #475569;
            margin: 0;
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 7.5pt;
            color: #64748B;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
            line-height: 1.4;
        }
    </style>
</head>
<body>

    {{-- ===================== RESOLVE LOGO ===================== --}}
    @php
        $logoSrc = $logoBase64 ?? null;
        if (!$logoSrc) {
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
        }
        if (!$logoSrc && view()->exists('pdf.logo-base64')) {
            $rawB64 = trim(view('pdf.logo-base64')->render());
            if ($rawB64) {
                $logoSrc = 'data:image/png;base64,' . $rawB64;
            }
        }
    @endphp

    {{-- ===================== HEADER (KOP SURAT) ===================== --}}
    <div class="header-wrap">
        <table class="header-table">
            <tr>
                <td class="header-logo-col">
                    @if($logoSrc)
                        <img src="{{ $logoSrc }}" alt="Logo COS">
                    @else
                        <div class="td-logo-fallback">COS</div>
                    @endif
                </td>
                <td class="header-text-col">
                    <p class="org-name">UKM-IT Cyber Open Source</p>
                    <p class="org-university">Universitas Teknologi AKBA Makassar</p>
                    <p class="org-tagline">"Open Your Mind for The Future With Open Source"</p>
                    <p class="org-contact">Jl. Perintis Kemerdekaan KM.9 No.75, Tamalanrea, Makassar &bull; Email: ukmitcos@gmail.com</p>
                </td>
                <td class="header-spacer-col"></td>
            </tr>
        </table>
        <div class="header-divider-thick"></div>
        <div class="header-divider-thin"></div>
    </div>

    {{-- ===================== JUDUL DOKUMEN ===================== --}}
    <div class="doc-title-wrap">
        <div class="doc-title">Formulir Bukti Pendaftaran</div>
        <div class="doc-subtitle">Calon Anggota Baru &bull; UKM-IT Cyber Open Source</div>
        <div class="title-rule"></div>
    </div>

    {{-- ===================== TABEL INFORMASI ===================== --}}
    <table class="info-table">
        <tr>
            <td class="td-label">Nomor Registrasi</td>
            <td class="td-sep">:</td>
            <td class="td-value v-bold">
                REG-{{ str_pad($registration->id, 4, '0', STR_PAD_LEFT) }}-{{ date('Y') }}
            </td>
        </tr>
        <tr>
            <td class="td-label">Tanggal Daftar</td>
            <td class="td-sep">:</td>
            <td class="td-value">
                {{ $registration->created_at ? $registration->created_at->format('d/m/Y, H:i') : '-' }} WITA
            </td>
        </tr>
        <tr>
            <td class="td-label">Nama Lengkap</td>
            <td class="td-sep">:</td>
            <td class="td-value v-bold">{{ $registration->name }}</td>
        </tr>
        <tr>
            <td class="td-label">NIM</td>
            <td class="td-sep">:</td>
            <td class="td-value v-bold">{{ $registration->nim }}</td>
        </tr>
        <tr>
            <td class="td-label">Tempat Lahir</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->birth_place ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Tanggal Lahir</td>
            <td class="td-sep">:</td>
            <td class="td-value">
                {{ $registration->birth_date ? \Carbon\Carbon::parse($registration->birth_date)->locale('id')->isoFormat('D MMMM Y') : '-' }}
            </td>
        </tr>
        <tr>
            <td class="td-label">Program Studi</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->study_program ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Tahun Angkatan</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->batch_year ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Divisi Pilihan</td>
            <td class="td-sep">:</td>
            <td class="td-value v-bold">
                {{ $registration->division->name ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="td-label">Nomor WhatsApp</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Alamat Email</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->email ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Alamat Lengkap</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->address ?? '-' }}</td>
        </tr>
        <tr>
            <td class="td-label">Alasan Bergabung</td>
            <td class="td-sep">:</td>
            <td class="td-value">{{ $registration->reason ?? '-' }}</td>
        </tr>
    </table>

    {{-- ===================== PERNYATAAN + TANDA TANGAN ===================== --}}
    <div class="bottom-section">

        <div class="pernyataan-box">
            <p class="pernyataan-text">
                <strong>Pernyataan:</strong> Dengan ini saya menyatakan bahwa seluruh data yang diisikan adalah benar dan dapat dipertanggungjawabkan. Saya bersedia mematuhi seluruh peraturan organisasi serta mengikuti setiap tahapan seleksi calon anggota baru UKM-IT Cyber Open Source Universitas Teknologi AKBA Makassar.
            </p>
        </div>

        <table class="sig-table">
            <tr>
                <td style="width: 58%;"></td>
                <td style="width: 42%; vertical-align: top;">
                    <div class="signature-area">
                        <p>Makassar, {{ \Carbon\Carbon::parse($registration->created_at)->locale('id')->isoFormat('D MMMM Y') }}</p>
                        <p>Calon Anggota,</p>
                        <div class="sig-space"></div>
                        <p class="sig-name">{{ \Illuminate\Support\Str::title($registration->name) }}</p>
                        <p class="sig-nim">NIM. {{ $registration->nim }}</p>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    {{-- ===================== FOOTER ===================== --}}
    <div class="footer">
        Dokumen Resmi Pendaftaran &bull; UKM-IT Cyber Open Source &bull; Universitas Teknologi AKBA Makassar &bull; #BRAVOCOS
    </div>

</body>
</html>