<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kartu Peserta - {{ $registration->registration_number }}</title>

<style>

@page {
    size: A4 portrait;
    margin: 40px;
}

* {
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    font-size: 12px;
}

/* WRAPPER UTAMA */
.card-wrapper {
    width: 1000px;   /* FIXED WIDTH - ANTI SHRINK */
    margin: 40px auto;
    border: 3px solid #000;
}

/* 2 KOLOM PALING STABIL DI DOMPDF */
.body-table {
    width: 100%;
    display: table;
}

.col-left,
.col-right {
    display: table-cell;
    vertical-align: top;
    padding: 15px;
}

.col-left {
    width: 50%;
    border-right: 3px solid #000;
}

.col-right {
    width: 50%;
}

/* HEADER */
.header {
    position: relative;
    margin-bottom: 15px;
    min-height: 70px;
}

.header img {
    width: 60px;
    position: absolute;
    left: 0;
    top: 0;
}

.header-text {
    margin-left: 75px;
}

.title-small {
    font-size: 14px;
    font-weight: bold;
}

.title-blue {
    font-size: 15px;
    font-weight: bold;
    color: #0070c0;
}

.title-green {
    font-size: 15px;
    font-weight: bold;
    color: #00a651;
}

/* FIELD DATA */
.field-row {
    display: table;
    width: 100%;
    margin-bottom: 8px;
}

.field-label {
    display: table-cell;
    width: 130px;
    font-weight: bold;
}

.field-colon {
    display: table-cell;
    width: 10px;
}

.field-value {
    display: table-cell;
    border-bottom: 1px dotted #000;
}

/* FOTO */
.photo-box {
    width: 120px;
    height: 150px;
    border: 2px solid #000;
    overflow: hidden;
}

.photo-box img {
    width: 100%;
    height: 100%;
}

/* BOX */
.inner-box {
    border: 2px solid #000;
    padding: 10px;
    margin-top: 12px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}

table, th, td {
    border: 1px solid #000;
}

th, td {
    padding: 6px;
    font-size: 11px;
}

.section-title {
    font-weight: bold;
    text-align: center;
    margin-bottom: 6px;
    font-size: 13px;
}

.warning-box {
    border: 2px solid #000;
    padding: 10px;
    font-size: 10px;
    margin-top: 12px;
}

ul {
    margin-left: 18px;
    margin-top: 6px;
    font-size: 11px;
}

</style>
</head>
<body>

<div class="card-wrapper">
<div class="body-table">

<!-- ================= LEFT ================= -->
<div class="col-left">

    <div class="header">
        @php
            $logoUnimedPath = public_path('images/logo-unimed.png');
            $logoUnimed = file_exists($logoUnimedPath)
                ? base64_encode(file_get_contents($logoUnimedPath))
                : null;
        @endphp

        @if($logoUnimed)
            <img src="data:image/png;base64,{{ $logoUnimed }}">
        @endif

        <div class="header-text">
            <div class="title-small">
                TANDA BUKTI PENDAFTARAN {{ strtoupper($registration->service->name) }}
            </div>
            <div class="title-blue">PUSAT BAHASA</div>
            <div class="title-green">UNIVERSITAS NEGERI MEDAN</div>
        </div>
    </div>

    <!-- DATA -->
    <div class="field-row">
        <div class="field-label">Nama Peserta</div>
        <div class="field-colon">:</div>
        <div class="field-value">{{ strtoupper($registration->full_name) }}</div>
    </div>

    <div class="field-row">
        <div class="field-label">Nomor ID</div>
        <div class="field-colon">:</div>
        <div class="field-value">{{ $registration->id_number }}</div>
    </div>

    <div class="field-row">
        <div class="field-label">Nomor Telepon</div>
        <div class="field-colon">:</div>
        <div class="field-value">{{ $registration->mobile_number }}</div>
    </div>

    <!-- FOTO + JADWAL -->
    <div style="display:table; width:100%; margin-top:10px;">
        <div style="display:table-cell; width:30%; vertical-align:top;">
            @php
                $photoBase64 = null;
                if ($registration->documents && $registration->documents->photo) {
                    $photoPath = public_path('storage/' . $registration->documents->photo);
                    if (file_exists($photoPath)) {
                        $photoBase64 = base64_encode(file_get_contents($photoPath));
                    }
                }
            @endphp

            <div class="photo-box">
                @if($photoBase64)
                    <img src="data:image/jpeg;base64,{{ $photoBase64 }}">
                @else
                    <div style="text-align:center; margin-top:60px;">PAS FOTO 3x4</div>
                @endif
            </div>
        </div>

        <div style="display:table-cell; width:70%; padding-left:6px; vertical-align:top;">
            <div class="inner-box" style="margin-top: 0;">
                <strong>Hari / Tanggal Tes :</strong>
                <div style="text-align:center; font-weight:bold; margin:6px 0;">
                    {{ $registration->testSchedule
                        ? \Carbon\Carbon::parse($registration->testSchedule->test_date)->translatedFormat('l, d F Y')
                        : '-' }}
                </div>

                <table>
                    <tr>
                        <th>Waktu</th>
                        <th>Kegiatan</th>
                        <th>Ruang</th>
                    </tr>
                    <tr>
                        <td>08.00 - 09.00</td>
                        <td>Registrasi Ulang</td>
                        <td>RU LT.1</td>
                    </tr>
                    <tr>
                        <td>09.00 - 09.15</td>
                        <td>Instruksi Ujian Oleh Pengawas</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>
                            {{ $registration->testSchedule
                                ? \Carbon\Carbon::parse($registration->testSchedule->start_time)->format('H.i') . ' - ' .
                                    \Carbon\Carbon::parse($registration->testSchedule->end_time)->format('H.i')
                                : '09.15 - 11.10' }}
                        </td>
                        <td>Ujian {{ strtoupper($registration->service->name) }}</td>
                        <td>RU LT.2</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="inner-box">
        <strong>PERLENGKAPAN YANG WAJIB DIBAWA PADA SAAT UJIAN :</strong>
        <ul>
            <li>KARTU BUKTI PENDAFTARAN</li>
            <li>KARTU IDENTITAS ASLI (KTP, SIM, PASPOR)</li>
            <li>PENSIL 2B, KARET PENGHAPUS DAN RAUTAN (JIKA DIPERLUKAN)</li>
        </ul>
    </div>

</div>

<!-- ================= RIGHT ================= -->
<div class="col-right">

    <div class="inner-box">
        <strong>PILIHAN UJIAN :</strong><br>
        <div style="font-weight:bold; margin-top:5px;">
            {{ strtoupper($registration->service->name) }}
        </div>
    </div>

    <div class="inner-box">
        <div class="section-title">LOKASI UJIAN</div>
        <div><strong>RUANG :</strong> {{ $registration->testSchedule->room ?? 'RUANG UJIAN 1 DAN 2' }}</div>
        <div><strong>GEDUNG :</strong> GEDUNG PERPUSTAKAAN LAMA UNIMED</div>
        <div>JL. WILLEM ISKANDAR PSR V MEDAN ESTATE</div>
    </div>

    <div class="inner-box">
        <div class="section-title">WAKTU UJIAN</div>
        <table>
            <tr>
                <th>UJIAN {{ strtoupper($registration->service->name) }}</th>
                <th>WAKTU</th>
            </tr>
            <tr>
                <td>LISTENING COMPREHENSION</td>
                <td>35 MENIT</td>
            </tr>
            <tr>
                <td>STRUCTURE & WRITTEN EXPRESSION</td>
                <td>25 MENIT</td>
            </tr>
            <tr>
                <td>READING COMPREHENSION</td>
                <td>55 MENIT</td>
            </tr>
        </table>
    </div>

    <div class="warning-box">
        • Waspada terhadap penipuan yang Mengatasnamakan Universitas Negeri Medan.<br><br>
        • Informasi lebih lanjut hubungi :<br>
        HP/WA : +62 813 6263 6057<br>
        Instagram : official.pusbaunimed<br>
        Email : pusatbahasa@unimed.ac.id

        @php
                $logoToeflPath = public_path('images/logo-toefl.png');
                $logoToefl = file_exists($logoToeflPath)
                    ? base64_encode(file_get_contents($logoToeflPath))
                    : null;
            @endphp

            @if($logoToefl)
                <div style="text-align:center; margin-top:8px;">
                    <img src="data:image/png;base64,{{ $logoToefl }}" style="width:60px;">
                </div>
            @endif
    </div>

</div>

</div>
</div>

</body>
</html>
