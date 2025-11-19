<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan </title>
    <style>
        @page {
            margin: 40px;
            size: A4 landscape;
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            position: relative;
        }

        .logo-left {
            position: absolute;
            left: 0;
            top: 0;
            width: 80px;
            height: 120px;
        }

        .logo-right {
            position: absolute;
            right: 0;
            top: 0;
            width: 80px;
            height: 120px;
        }

        .logo-left img,
        .logo-right img {
            width: 100%;
            height: auto;
            max-height: 120px;
        }

        .header-content {
            margin: 0 100px;
            text-align: center;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header p {
            font-size: 12px;
            margin: 3px 0;
        }

        .divider {
            border-top: 2px solid #000;
            padding: 0px 0;
            margin: 0px 0;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .table-container {
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .no-column {
            width: 5%;
            text-align: center;
        }

        .id-jadwal-column {
            width: 10%;
            text-align: center;
        }

        .nama-instansi-column {
            width: 25%;
        }

        .alamat-column {
            width: 20%;
        }

        .id-tim-column {
            width: 10%;
            text-align: center;
        }

        .tanggal-column {
            width: 12%;
            text-align: center;
        }

        .status-column {
            width: 10%;
            text-align: center;
        }

        .tanggal-column {
            width: 15%;
            text-align: center;
        }

        .jumlah-kk-column {
            width: 15%;
            text-align: center;
        }

        .jumlah-jiwa-column {
            width: 15%;
            text-align: center;
        }

        .prioritas-column {
            width: 15%;
            text-align: center;
        }

        .nama-desa-column {
            width: 25%;
        }

        .keterangan-column {
            width: 15%;
        }

        .nomor-penyaluran-column {
            width: 15%;
            text-align: center;
        }

        .nama-penerima-column {
            width: 20%;
        }

        .no-kk-column {
            width: 12%;
            text-align: center;
        }

        .nik-column {
            width: 12%;
            text-align: center;
        }

        .anggota-list {
            margin: 0;
            padding-left: 15px;
        }

        .anggota-list li {
            margin: 2px 0;
        }

        .footer {
            margin-top: 10px;
            text-align: right;
        }

        .signature {
            margin-top: 0px;
            text-align: left;
            width: 200px;
            float: right;
        }

        .signature p {
            margin: 0px 0;
            font-size: 14px;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            height: 30px;
            margin: 10px 0;
        }

        .clear {
            clear: both;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>

<body>
    <!-- Header Institution Information -->
    <div class="header">
        <div class="logo-left">
            <img src="{{ public_path('logo/logo.png') }}" alt="Logo">
        </div>
        <div class="header-content">
            <h1>PEMERINTAH KABUPATEN HULU SUNGAI UTARA</h1>
            <h2>BADAN PENANGGULANGA BENCANA DAERAH</h2>
            <p style="font-size: 16px">Jalan Abd. Hamidhan, No 125 Antasari Amuntai</p>
        </div>
        <div class="logo-right">
            <img src="{{ public_path('logo/hsu.jpg') }}" alt="Logo">
        </div>
    </div>
    <br />
    <div class="divider"></div>

    <!-- Report Title -->
    <div class="title">
        {{ $title ?? 'LAPORAN REKAP PENERIMA BANTUAN' }}
    </div>

    <!-- Period Information -->
    <div style="text-align: center; margin-bottom: 0px; font-size:16px">
        @php
        $namaBulan = 'Bulan';
        if(isset($bulan)) {
        $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $namaBulan = $months[$bulan] ?? 'Bulan';
        }
        @endphp
        Bulan : {{ $namaBulan }}, &emsp;&emsp;Tahun : {{ isset($tahun) ?
        $tahun : 'yyyy' }}
    </div>
    <!-- Data Table -->
    <div class="table-container">
        @if(isset($data) && $data->count() > 0)
        <table>
            <thead>
                <tr>
                    <th class="no-column">No</th>
                    <th class="nomor-penyaluran-column">Nomor Penyaluran</th>
                    <th class="nama-penerima-column">Nama Penerima</th>
                    <th class="no-kk-column">No. KK</th>
                    <th class="nik-column">NIK</th>
                    <th class="tanggal-column">Tanggal</th>
                    <th class="alamat-column">Alamat</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($data as $item)
                <tr>
                    <td class="no-column">{{ $no++ }}</td>
                    <td class="nomor-penyaluran-column">{{ $item->penyaluran->nomor ?? '-' }}</td>
                    <td class="nama-penerima-column">{{ $item->penerimaBantuan->nama ?? '-' }}</td>
                    <td class="no-kk-column">{{ $item->penerimaBantuan->no_kk ?? '-' }}</td>
                    <td class="nik-column">{{ $item->penerimaBantuan->nik ?? '-' }}</td>
                    <td class="tanggal-column">{{ date('d-m-Y', strtotime($item->penyaluran->tanggal)) }}</td>
                    <td class="alamat-column">{{ $item->penerimaBantuan->alamat ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">
            Tidak ada data permohonan untuk periode yang dipilih.
        </div>
        @endif
    </div>

    <!-- Footer with Date and Signature -->
    <div class="footer">
        <div class="signature">
            <p>Amuntai, {{ isset($tanggal) ? $tanggal : date('d-m-Y') }}</p>
            <p>Kepala Pelaksana BPBD Kab HSU</p>

            <br /><br /><br />
            <p><strong>Syamrani, S.Sos M.AP</strong></p>
            <hr>
            <p>NIP. 19680602 199002 1 002</p>
        </div>
        <div class="clear"></div>
    </div>
</body>

</html>
