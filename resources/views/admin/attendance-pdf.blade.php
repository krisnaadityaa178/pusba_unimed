<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Hadir - {{ $schedule->service->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            padding: 15mm 15mm 10mm 15mm;
        }

        /* HEADER */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header-logo {
            display: table-cell;
            width: 70px;
            vertical-align: middle;
        }
        .header-logo img {
            width: 60px;
            height: 60px;
        }
        .header-logo-placeholder {
            width: 60px;
            height: 60px;
            background: #0891b2;
            border-radius: 50%;
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }
        .header-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }
        .header-text .title-main {
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-text .title-sub {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header-text .title-address {
            font-size: 9px;
            color: #444;
            margin-top: 2px;
        }

        /* DOCUMENT TITLE */
        .doc-title {
            text-align: center;
            margin: 12px 0 8px;
        }
        .doc-title p {
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title .subtitle {
            font-size: 11px;
            font-weight: bold;
        }

        /* INFO BOX */
        .info-box {
            margin: 8px 0 12px;
            font-size: 10.5px;
        }
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 2px;
        }
        .info-label {
            display: table-cell;
            width: 110px;
            font-weight: bold;
        }
        .info-colon {
            display: table-cell;
            width: 10px;
        }
        .info-value {
            display: table-cell;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        thead tr {
            background-color: #d1d5db;
        }
        th {
            border: 1.5px solid #000;
            padding: 5px 6px;
            text-align: center;
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
        }
        td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 10.5px;
            vertical-align: middle;
        }
        td.no { text-align: center; width: 30px; }
        td.id { text-align: center; font-family: monospace; font-size: 9.5px; }
        td.name { text-transform: uppercase; font-weight: 600; }
        td.phone { text-align: center; }
        td.sign {
            text-align: right;
            padding-right: 10px;
            color: #555;
            font-size: 9.5px;
            height: 28px;
        }

        /* Alternating rows */
        tbody tr:nth-child(even) { background-color: #f9fafb; }

        /* FOOTER */
        .footer {
            margin-top: 20px;
            display: table;
            width: 100%;
        }
        .footer-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
            font-size: 9px;
            color: #555;
        }
        .footer-right {
            display: table-cell;
            width: 40%;
            text-align: center;
            vertical-align: top;
        }
        .footer-right .sign-title {
            font-size: 10px;
            margin-bottom: 50px;
        }
        .footer-right .sign-name {
            font-size: 10px;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 3px;
            display: inline-block;
            min-width: 150px;
        }

        /* Summary box */
        .summary {
            margin-top: 8px;
            font-size: 10px;
            text-align: right;
            font-weight: bold;
        }

        @page { margin: 10mm; }
    </style>
</head>
<body>

    {{-- HEADER INSTITUSI --}}
    <div class="header">
        <div class="header-logo">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" alt="Logo">
            @else
                <table><tr><td class="header-logo-placeholder">PB</td></tr></table>
            @endif
        </div>
        <div class="header-text">
            <div class="title-main">Pusat Bahasa</div>
            <div class="title-sub">Universitas Negeri Medan</div>
            <div class="title-address">
                Jl. Willem Iskandar Pasar V, Medan Estate, Sumatera Utara 20221<br>
                Telp: (061) 6625a970 | Email: pusatbahasa@unimed.ac.id
            </div>
        </div>
        <div style="display:table-cell; width:70px;"></div>
    </div>

    {{-- JUDUL DOKUMEN --}}
    <div class="doc-title">
        <p>DAFTAR HADIR PESERTA {{ strtoupper($schedule->service->name) }}
            {{ \Carbon\Carbon::parse($schedule->test_date)->format('Y') }}</p>
        <p class="subtitle">PUSAT BAHASA UNIVERSITAS NEGERI MEDAN</p>
    </div>

    {{-- INFO UJIAN --}}
    <div class="info-box">
        <div class="info-row">
            <div class="info-label">LOKASI UJIAN</div>
            <div class="info-colon">:</div>
            <div class="info-value">
                {{ $schedule->location ?? 'GED. PERPUSTAKAAN LAMA RUANG UJIAN 1 DAN 2' }}
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">TANGGAL</div>
            <div class="info-colon">:</div>
            <div class="info-value">
                {{ \Carbon\Carbon::parse($schedule->test_date)->translatedFormat('l, d F Y') }}
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">WAKTU</div>
            <div class="info-colon">:</div>
            <div class="info-value">
                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H.i') }} -
                {{ \Carbon\Carbon::parse($schedule->end_time)->format('H.i') }} WIB
            </div>
        </div>
        <div class="info-row">
            <div class="info-label">JUMLAH PESERTA</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $participants->count() }} Orang</div>
        </div>
    </div>

    {{-- TABEL DAFTAR HADIR --}}
    <table>
        <thead>
            <tr>
                <th style="width:30px;">NO</th>
                <th style="width:110px;">NO. ID</th>
                <th>NAMA LENGKAP</th>
                <th style="width:110px;">NO. TELEPON</th>
                <th style="width:130px;">TANDA TANGAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($participants as $index => $reg)
                <tr>
                    <td class="no">{{ $index + 1 }}</td>
                    <td class="id">{{ $reg->id_number }}</td>
                    <td class="name">{{ $reg->full_name }}</td>
                    <td class="phone">{{ $reg->mobile_number }}</td>
                    <td class="sign">{{ $index + 1 }}. .............................</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding: 20px; color: #666;">
                        Tidak ada peserta terdaftar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Total Peserta: {{ $participants->count() }} Orang
    </div>

    {{-- FOOTER / TANDA TANGAN --}}
    <div class="footer">
        <div class="footer-left">
            <p>* Peserta yang tidak hadir harap melapor ke panitia</p>
            <p>* Bawa kartu peserta dan identitas asli</p>
            <p>* Hadir 30 menit sebelum ujian dimulai</p>
        </div>
        <div class="footer-right">
            <div class="sign-title">
                Medan, {{ \Carbon\Carbon::parse($schedule->test_date)->translatedFormat('d F Y') }}<br>
                Koordinator Pusat Bahasa UNIMED
            </div>
            <div class="sign-name">
                ( ________________________________ )
            </div>
        </div>
    </div>

</body>
</html>