
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar Keterangan</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 1.3cm 2cm 1.2cm 2cm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #000;
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.15;
        }

        p {
            margin: 0;
        }

        /* KOP SURAT */
        .letterhead {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            margin-bottom: 12px;
        }

        .letterhead td {
            vertical-align: middle;
            padding-bottom: 6px;
        }

        .logo-cell {
            width: 85px;
            text-align: left;
            padding-right: 8px;
        }

        .logo {
            width: 75px;
            height: auto;
        }

        .letterhead-content {
            text-align: center;
            padding-right: 75px;
        }

        .letterhead-content p {
            margin: 0;
            line-height: 1.1;
        }

        .government,
        .district {
            font-size: 12pt;
            font-weight: bold;
        }

        .village {
            font-size: 14pt;
            font-weight: bold;
        }

        .region-code {
            font-size: 9pt;
            margin-top: 2px !important;
        }

        /* JUDUL SURAT */
        .document-title {
            text-align: center;
            margin-bottom: 12px;
        }

        .document-title h1 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0 0 3px;
        }

        .document-number {
            font-size: 11pt;
        }

        /* ISI SURAT */
        .content {
            text-align: justify;
        }

        .opening {
            margin-bottom: 6px;
            text-indent: 30px;
        }

        .identity-table {
            width: 100%;
            border-collapse: collapse;
            margin-left: 8px;
            margin-bottom: 8px;
        }

        .identity-table td {
            padding: 3px 0;
            vertical-align: top;
            line-height: 1.15;
        }

        .identity-label {
            width: 175px;
        }

        .identity-colon {
            width: 12px;
            text-align: center;
        }

        .identity-value {
            overflow-wrap: break-word;
        }

        .closing {
            text-indent: 30px;
            margin-top: 6px;
        }

        /* TANDA TANGAN */
        .signature-area {
            width: 100%;
            margin-top: 16px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature-area td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-heading,
        .signature-role {
            min-height: 18px;
        }

        .signature-space {
            height: 55px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        /* PENGESAHAN CAMAT */
        .approval-section {
            margin-top: 8px;
            text-align: center;
            page-break-inside: avoid;
        }

        .approval-space {
            height: 48px;
        }

        .approval-line {
            width: 150px;
            height: 15px;
            margin: 0 auto;
            border-bottom: 1px dotted #000;
        }

        /* CETAK */
        @media print {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .letterhead,
            .identity-table,
            .signature-area,
            .approval-section {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
    <table class="letterhead">
        <tr>
            <td class="logo-cell">
                <img
                    class="logo"
                    src="{{ $base64Image }}"
                    alt="Logo Desa Manggungmangu"
                >
            </td>

            <td class="letterhead-content">
                <p class="government">
                    PEMERINTAH KABUPATEN KENDAL
                </p>
                <p class="district">
                    KECAMATAN PLANTUNGAN
                </p>
                <p class="village">
                    DESA MANGGUNGMANGU
                </p>
                <p class="region-code">
                    Kode Wilayah: 33.24.01.2005
                </p>
            </td>
        </tr>
    </table>

    {{-- JUDUL SURAT --}}
    <div class="document-title">
        <h1>SURAT PENGANTAR KETERANGAN</h1>
        <p class="document-number">
            Nomor: 472/44/MG/{{ $year }}
        </p>
    </div>

    {{-- ISI SURAT --}}
    <div class="content">

        <p class="opening">
            Yang bertanda tangan di bawah ini, Kepala Desa
            Manggungmangu, Kecamatan Plantungan, Kabupaten Kendal,
            menerangkan bahwa:
        </p>

        <table class="identity-table">
            <tr>
                <td class="identity-label">Nama</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $nama }}</td>
            </tr>

            <tr>
                <td class="identity-label">Tempat, tanggal lahir</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">
                    {{ $tempatLahir }}, {{ $tanggalLahir }}
                </td>
            </tr>

            <tr>
                <td class="identity-label">Kewarganegaraan</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $kewarganegaraan }}</td>
            </tr>

            <tr>
                <td class="identity-label">Agama</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $agama }}</td>
            </tr>

            <tr>
                <td class="identity-label">Pekerjaan</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $pekerjaan }}</td>
            </tr>

            <tr>
                <td class="identity-label">Alamat</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">
                    Dusun {{ $alamat }},
                    RT {{ $rt }},
                    RW {{ $rw }},
                    Kecamatan Plantungan,
                    Kabupaten Kendal
                </td>
            </tr>

            <tr>
                <td class="identity-label">NIK</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $nik }}</td>
            </tr>

            <tr>
                <td class="identity-label">Nomor KK</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $kkId }}</td>
            </tr>

            <tr>
                <td class="identity-label">Keperluan</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $keperluan }}</td>
            </tr>

            <tr>
                <td class="identity-label">Berlaku mulai</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">{{ $date }} s.d. selesai</td>
            </tr>

            <tr>
                <td class="identity-label">Keterangan</td>
                <td class="identity-colon">:</td>
                <td class="identity-value">
                    Yang bersangkutan benar-benar warga
                    Desa Manggungmangu.
                    @if(!empty($keterangan))
                        {{ $keterangan }}
                    @endif
                </td>
            </tr>
        </table>

        <p class="closing">
            Demikian surat pengantar keterangan ini dibuat
            untuk dipergunakan sebagaimana mestinya.
        </p>

    </div>

    {{-- TANDA TANGAN --}}
    <table class="signature-area">
        <tr>
            <td>
                <p class="signature-heading">Mengetahui,</p>
                <p class="signature-role">{{ $jabatanPerangkat }}</p>

                <div class="signature-space"></div>

                <p class="signature-name">{{ $namaPerangkat }}</p>
            </td>

            <td>
                <p class="signature-heading">
                    Manggungmangu, {{ $date }}
                </p>
                <p class="signature-role">Pemohon,</p>

                <div class="signature-space"></div>

                <p class="signature-name">{{ $nama }}</p>
            </td>
        </tr>
    </table>

    {{-- AREA PERSETUJUAN CAMAT --}}
    <div style="margin-top: 18px; text-align: center;
                page-break-inside: avoid;">
        <p class="approval-heading">
            Mengetahui,<br>
            Camat Plantungan
        </p>

        <div class="approval-space"></div>

        <div class="approval-line"></div>
    </div>

</body>
</html>
