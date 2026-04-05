<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Hadir</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

@page {
    size: A4 portrait;
    margin: 0;
}

body {
    font-family: Arial, sans-serif;
    font-size: 10pt;
    color: #000;
}

.page {
    padding: 2cm;
}

/* HEADER */
.header {
    text-align: center;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #000;
}

.header h1 {
    font-size: 11pt;
    font-weight: bold;
}

.header h2 {
    font-size: 10pt;
    font-weight: bold;
    margin-top: 3px;
}

/* INFO */
.info-table {
    width: 100%;
    margin: 12px 0 15px 0;
    border-collapse: collapse;
}

.info-table td {
    padding: 2px 0;
    font-size: 9.5pt;
}

.info-table .label {
    width: 120px;
    font-weight: bold;
    white-space: nowrap; /* supaya tidak turun */
}

.info-table .colon {
    width: 10px;
}

/* TABLE */
.attendance-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 9.5pt;
}

.attendance-table th {
    border: 1.5px solid #000;
    padding: 6px 4px;
    text-align: center;
    font-weight: bold;
    background: #e5e7eb;
}

.attendance-table td {
    border: 1px solid #000;
    padding: 6px 4px;
    vertical-align: middle;
}

.col-no { width: 30px; text-align:center; }
.col-id { width: 110px; text-align:center; font-family: monospace; font-size: 8.5pt; }
.col-phone { width: 110px; text-align:center; }
.col-sign { width: 130px; }

/* SIGNATURE */
.signature-table {
    width: 100%;
    margin-top: 60px;
}

.signature-table td {
    width: 50%;
    text-align: center;
}

.signature-title {
    font-size: 9.5pt;
    font-weight: bold;
    margin-bottom: 50px;
}

.signature-line {
    border-top: 1.5px solid #000;
    width: 200px;
    margin: 2cm auto;
}
</style>
</head>

<body>
<div class="page">

<div class="header">
    <h1>
        DAFTAR HADIR PESERTA {{ strtoupper($schedule->service->name) }}
        {{ \Carbon\Carbon::parse($schedule->test_date)->format('Y') }}
    </h1>
    <h2>PUSAT BAHASA UNIVERSITAS NEGERI MEDAN</h2>
</div>

<table class="info-table">
<tr>
    <td class="label">LOKASI UJIAN</td>
    <td class="colon">:</td>
    <td>{{ strtoupper($schedule->location ?? 'GEDUNG PERPUSTAKAAN LAMA') }}</td>
</tr>
<tr>
    <td class="label">TANGGAL</td>
    <td class="colon">:</td>
    <td>{{ \Carbon\Carbon::parse($schedule->test_date)->format('Y-m-d') }}</td>
</tr>
<tr>
    <td class="label">WAKTU</td>
    <td class="colon">:</td>
    <td>
        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H.i') }} -
        {{ \Carbon\Carbon::parse($schedule->end_time)->format('H.i') }}
    </td>
</tr>
</table>

<table class="attendance-table">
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
    <td class="col-no">{{ $index + 1 }}</td>
    <td class="col-id">{{ $reg->id_number }}</td>
    <td style="padding-left:8px;">{{ strtoupper($reg->full_name) }}</td>
    <td class="col-phone">{{ $reg->mobile_number }}</td>
    <td></td>
</tr>
@empty
<tr>
    <td colspan="5" style="text-align:center; padding:25px;">
        Tidak ada peserta terdaftar 
    </td>
</tr>
@endforelse
</tbody>
</table>

<table class="signature-table">
<tr>
    <td>
        <div class="signature-title">Pengawas I</div>
        <div class="signature-line"></div>
    </td>
    <td>
        <div class="signature-title">Pengawas II</div>
        <div class="signature-line"></div>
    </td>
</tr>
</table>

</div>
</body>
</html>