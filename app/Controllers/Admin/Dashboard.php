<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $berita     = $db->table('informasi')->where('jenis', 'berita')->countAllResults();
        $informasi  = $db->table('informasi')->where('jenis', 'informasi')->countAllResults();
        $pengumuman = $db->table('informasi')->where('jenis', 'pengumuman')->countAllResults();

        $totalDokumen = $db->table('dokumen')->countAllResults();
        $queryUnduhan = $db->table('dokumen')->selectSum('jumlah_unduhan')->get()->getRow();
        $totalUnduhan = $queryUnduhan->jumlah_unduhan ?? 0;

        $saranMenunggu = $db->table('saran')->where('status', 'menunggu')->countAllResults();
        $saranProses   = $db->table('saran')->where('status', 'sedang diproses')->countAllResults();
        $saranSelesai  = $db->table('saran')->where('status', 'selesai')->countAllResults();

        $data = [
            'title'          => 'Dashboard Admin - LPM STBA JIA',
            'total_info'     => $berita + $informasi + $pengumuman,
            'jenis'          => [
                'berita'     => $berita,
                'informasi'  => $informasi,
                'pengumuman' => $pengumuman,
            ],
            'total_dokumen'  => $totalDokumen,
            'total_unduhan'  => $totalUnduhan,
            'total_kategori' => $db->table('kategori_dokumen')->countAllResults(),
            'total_saran'    => $saranMenunggu + $saranProses + $saranSelesai,
            'status'         => [
                'menunggu'       => $saranMenunggu,
                'sedang diproses'=> $saranProses,
                'selesai'        => $saranSelesai,
            ],
            'saran_terbaru'  => $db->table('saran')->orderBy('tanggal_kirim', 'DESC')->limit(5)->get()->getResultArray(),
            'konten_terbaru' => $db->table('informasi')->orderBy('tanggal_publikasi', 'DESC')->limit(5)->get()->getResultArray(),
        ];

        return view('admin/dashboard', $data);
    }
}