
<?php

// ==========================================
// LOGO STBA JIA
// ==========================================

$logoFile = FCPATH . 'assets/img/logo-stba-jia.png';
$logoBase64 = '';

if (file_exists($logoFile)) {
    $logoBase64 = 'data:image/png;base64,' . base64_encode(
        file_get_contents($logoFile)
    );
}


// ==========================================
// MAPPING NAMA KOLOM DATABASE
// ==========================================

$labelKolom = [

    // UMUM
    'id'                => 'ID Data',
    'admin_id'          => 'ID Administrator',
    'user_id'           => 'ID Pengguna',
    'created_at'        => 'Tanggal Dibuat',
    'updated_at'        => 'Terakhir Diperbarui',

    // PROFIL LPM
    'nama_ketua'        => 'Nama Ketua LPM',
    'foto_ketua'        => 'Foto Ketua LPM',
    'judul_sambutan'    => 'Judul Sambutan',
    'isi_sambutan'      => 'Isi Sambutan Ketua',
    'profil_singkat'    => 'Profil Singkat LPM',
    'fungsi_utama'      => 'Fungsi Utama LPM',
    'tujuan_strategis'  => 'Tujuan Strategis LPM',

    // STAF LPM
    'nama_staf'         => 'Nama Staf',
    'jabatan'           => 'Jabatan',
    'urutan'            => 'Urutan Tampilan',

    // INFORMASI
    'judul'             => 'Judul Informasi',
    'jenis'             => 'Jenis Informasi',
    'isi'               => 'Isi Informasi',
    'gambar'            => 'Gambar',
    'tanggal_publikasi' => 'Tanggal Publikasi',

    // KATEGORI DOKUMEN
    'nama_kategori'     => 'Nama Kategori',
    'deskripsi'         => 'Deskripsi',

    // DOKUMEN
    'kategori_id'       => 'ID Kategori Dokumen',
    'nama_file'         => 'Nama File Sistem',
    'file_asli'         => 'Nama File Asli',
    'tanggal_dokumen'   => 'Tanggal Dokumen',
    'jumlah_unduhan'    => 'Jumlah Unduhan',
    'status'            => 'Status Data',

    // SARAN
    'nama_pengirim'     => 'Nama Pengirim',
    'email_pengirim'    => 'Email Pengirim',
    'subjek'            => 'Subjek Saran',
    'isi_saran'         => 'Isi Saran / Masukan',
    'tanggal_kirim'     => 'Tanggal Pengiriman Saran',

    // BALASAN SARAN
    'saran_id'          => 'ID Saran',
    'email_tujuan'      => 'Email Tujuan',
    'subjek_email'      => 'Subjek Balasan',
    'isi_balasan'       => 'Isi Balasan',
    'status_email'      => 'Status Pengiriman Email',
    'tanggal_balasan'   => 'Tanggal Balasan',

    // PENGGUNA
    'username'          => 'Nama Pengguna',
];


// ==========================================
// FORMAT NAMA KOLOM OTOMATIS
// ==========================================

$formatNamaKolom = static function ($namaKolom) use ($labelKolom) {

    if (isset($labelKolom[$namaKolom])) {
        return $labelKolom[$namaKolom];
    }

    $nama = str_replace('_', ' ', $namaKolom);
    $nama = preg_replace('/\s+/', ' ', $nama);

    return ucwords($nama);
};

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Rekapitulasi Data Administrator LPM STBA JIA</title>

    <style>

        @page {
            margin: 30px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222222;
        }

        /* ==================================
           KOP SURAT
        ================================== */

        .kop {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .kop td {
            border: none;
            padding: 2px;
            vertical-align: middle;
        }

        .logo {
            width: 85px;
            text-align: center;
        }

        .logo img {
            width: 75px;
            height: 75px;
        }

        .identitas {
            text-align: center;
            padding-right: 65px !important;
        }

        .identitas h2 {
            font-size: 17px;
            margin: 0 0 5px;
            color: #123B68;
            font-weight: bold;
        }

        .identitas h3 {
            font-size: 12px;
            margin: 0 0 5px;
            color: #0D2D50;
            font-weight: bold;
        }

        .identitas p {
            font-size: 9px;
            margin: 2px 0;
            color: #333333;
        }

        .garis-kop {
            height: 4px;
            background-color: #123B68;
            border-bottom: 1px solid #1D5D96;
            margin-top: 8px;
            margin-bottom: 20px;
        }


        /* ==================================
           JUDUL LAPORAN
        ================================== */

        .judul-laporan {
            text-align: center;
            margin-bottom: 18px;
        }

        .judul-laporan h2 {
            font-size: 15px;
            color: #123B68;
            margin: 0 0 5px;
            font-weight: bold;
        }

        .judul-laporan p {
            font-size: 9px;
            color: #1D5D96;
            font-weight: bold;
            margin: 0;
        }


        /* ==================================
           RINGKASAN DATA
        ================================== */

        .summary {
            margin: 15px 0;
            padding: 10px;
            background-color: #DCE9F5;
            border: 1px solid #1D5D96;
            border-left: 5px solid #123B68;
            line-height: 1.7;
            color: #172D45;
        }

        .summary strong {
            color: #123B68;
        }


        /* ==================================
           JUDUL BAGIAN LAPORAN
        ================================== */

        h4 {
            color: #123B68;
            margin: 20px 0 8px;
            font-size: 11px;
            font-weight: bold;
            border-left: 4px solid #1D5D96;
            padding-left: 7px;
        }


        /* ==================================
           TABEL LAPORAN
        ================================== */

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table.data thead {
            display: table-header-group;
        }

        table.data th {
            background-color: #123B68 !important;
            color: #FFFFFF !important;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            padding: 8px 5px;
            border: 1px solid #7892AD;
        }

        table.data td {
            background-color: #FFFFFF;
            color: #222222;
            border: 1px solid #7892AD;
            padding: 5px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data th,
        table.data td {
            font-size: 8px;
        }

        .empty {
            text-align: center !important;
            color: #555555;
            padding: 10px;
        }

        .small {
            font-size: 8px;
            color: #444444;
        }

        tr {
            page-break-inside: avoid;
        }


        /* ==================================
           TANDA TANGAN
        ================================== */

        .footer {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .ttd {
            width: 250px;
            margin-left: auto;
            text-align: center;
            line-height: 1.7;
            font-size: 9px;
            color: #222222;
        }

        .tanggal {
            text-align: center;
            margin-bottom: 5px;
            color: #222222;
        }

        .ruang-ttd {
            height: 70px;
        }

        .garis-ttd {
            font-weight: bold;
            color: #123B68;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

    </style>

</head>

<body>

    <!-- ==================================
         KOP SURAT STBA JIA
    ================================== -->

    <table class="kop">

        <tr>

            <td class="logo">

                <?php if ($logoBase64 !== '') : ?>

                    <img
                        src="<?= $logoBase64; ?>"
                        alt="Logo STBA JIA"
                    >

                <?php endif; ?>

            </td>

            <td class="identitas">

                <h2>
                    SEKOLAH TINGGI BAHASA ASING - JIA
                </h2>

                <h3>
                    LEMBAGA PENJAMINAN MUTU
                </h3>

                <p>
                    Jalan Cut Mutia No. 16A Telp./Fax. (021) 882 2727
                </p>

                <p>
                    KOTAMADYA BEKASI
                </p>

            </td>

        </tr>

    </table>


    <div class="garis-kop"></div>


    <!-- ==================================
         JUDUL LAPORAN
    ================================== -->

    <div class="judul-laporan">

        <h2>
            LAPORAN REKAPITULASI DATA ADMINISTRATOR
        </h2>

        <p>
            LEMBAGA PENJAMINAN MUTU STBA JIA
        </p>

    </div>


    <!-- ==================================
         RINGKASAN DATA
    ================================== -->

    <div class="summary">

        <strong>Tanggal Cetak:</strong>

        <?= esc($tanggal_cetak ?? date('d-m-Y H:i:s')); ?>

        <br>

        <strong>Total Seluruh Data:</strong>

        <?= number_format($total_data ?? 0, 0, ',', '.'); ?>

        <br>

        <strong>Jumlah Bagian Laporan:</strong>

        <?= count($laporan ?? []); ?>

    </div>


    <!-- ==================================
         SELURUH BAGIAN LAPORAN
    ================================== -->

    <?php foreach (($laporan ?? []) as $index => $bagian) : ?>

        <?php

            $judul = $bagian['judul'] ?? 'Data';

            $kolom = $bagian['kolom'] ?? [];

            $baris = $bagian['baris'] ?? [];

            $jumlah = $bagian['jumlah'] ?? count($baris);

            $tersedia = $bagian['tersedia'] ?? false;

        ?>


        <h4>
            <?= ($index + 1) . '. ' . esc($judul); ?>
        </h4>


        <?php if (!$tersedia) : ?>

            <p class="empty">
                Tabel tidak ditemukan di database.
            </p>


        <?php elseif (empty($kolom)) : ?>

            <p class="empty">
                Tidak ada kolom data yang dapat ditampilkan.
            </p>


        <?php else : ?>


            <table class="data">

                <thead>

                    <tr>

                        <th width="35">
                            No.
                        </th>

                        <?php foreach ($kolom as $namaKolom) : ?>

                            <th>
                                <?= esc($formatNamaKolom($namaKolom)); ?>
                            </th>

                        <?php endforeach; ?>

                    </tr>

                </thead>


                <tbody>

                    <?php if (!empty($baris)) : ?>

                        <?php foreach ($baris as $nomor => $item) : ?>

                            <tr>

                                <td>
                                    <?= $nomor + 1; ?>
                                </td>


                                <?php foreach ($kolom as $namaKolom) : ?>

                                    <?php

                                        $nilai = $item[$namaKolom] ?? '-';

                                        if ($nilai === null || $nilai === '') {

                                            $nilai = '-';

                                        } elseif (
                                            is_array($nilai) ||
                                            is_object($nilai)
                                        ) {

                                            $nilai = json_encode(
                                                $nilai,
                                                JSON_UNESCAPED_UNICODE
                                            );

                                        }

                                    ?>

                                    <td>
                                        <?= nl2br(esc((string) $nilai)); ?>
                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>


                    <?php else : ?>

                        <tr>

                            <td
                                colspan="<?= count($kolom) + 1; ?>"
                                class="empty"
                            >
                                Belum ada data.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>


        <?php endif; ?>


        <p class="small">

            Jumlah data <?= esc($judul); ?>:

            <?= number_format($jumlah, 0, ',', '.'); ?>

        </p>


    <?php endforeach; ?>


    <!-- ==================================
         TANDA TANGAN
    ================================== -->

    <div class="footer">

        <div class="ttd">

            <div class="tanggal">
                Bekasi, <?= date('d F Y'); ?>
            </div>

            <div>
                Lembaga Penjaminan Mutu STBA JIA
            </div>

            <div>
                Administrator
            </div>

            <div class="ruang-ttd"></div>

            <div class="garis-ttd">
                Selviana Bere
            </div>

        </div>

    </div>

</body>

</html>