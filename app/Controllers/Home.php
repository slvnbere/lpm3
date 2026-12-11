<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected $db;
    protected $folderDokumen;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->folderDokumen = WRITEPATH . 'uploads/dokumen/';
    }


    // =========================================
    // BERANDA
    // =========================================

    public function index()
    {
        $data = [
            'pengumuman' => $this->db->table('informasi')
                ->where('jenis', 'pengumuman')
                ->where('status', 'terbit')
                ->orderBy('id', 'DESC')
                ->limit(3)
                ->get()
                ->getResultArray(),

            'berita' => $this->db->table('informasi')
                ->where('jenis', 'berita_informasi')
                ->where('status', 'terbit')
                ->orderBy('id', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray(),

            'profil' => $this->db->table('profil_lpm')
                ->where('id', 1)
                ->get()
                ->getRowArray()
        ];

        return view('beranda', $data);
    }


    // =========================================
    // PROFIL LPM
    // =========================================

    public function profil()
    {
        $data = [
            'profil' => $this->db->table('profil_lpm')
                ->where('id', 1)
                ->get()
                ->getRowArray()
        ];

        return view('profil', $data);
    }


    // =========================================
    // STRUKTUR ORGANISASI
    // =========================================

    public function struktur()
    {
        $data = [
            'staf' => $this->db->table('staf_lpm')
                ->orderBy('urutan', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray()
        ];

        return view('struktur', $data);
    }


    // =========================================
    // VISI MISI
    // =========================================

    public function visimisi()
    {
        return view('visi_misi');
    }


    // =========================================
    // FUNGSI MENAMPILKAN DOKUMEN BERDASARKAN KATEGORI
    // =========================================

    private function halamanDokumen(
        string $title,
        string $judulHalaman,
        string $deskripsi,
        array $kataKunciKategori = []
    ) {
        $builder = $this->db->table('dokumen')
            ->select('dokumen.*, kategori_dokumen.nama_kategori')
            ->join(
                'kategori_dokumen',
                'kategori_dokumen.id = dokumen.kategori_id',
                'left'
            )
            ->where('dokumen.status', 'tersedia');

        // Jika kata kunci tersedia, tampilkan dokumen
        // berdasarkan nama kategori.
        if (!empty($kataKunciKategori)) {
            $builder->groupStart();

            foreach ($kataKunciKategori as $index => $kataKunci) {
                if ($index === 0) {
                    $builder->like(
                        'kategori_dokumen.nama_kategori',
                        $kataKunci
                    );
                } else {
                    $builder->orLike(
                        'kategori_dokumen.nama_kategori',
                        $kataKunci
                    );
                }
            }

            $builder->groupEnd();
        }

        $data = [
            'title' => $title,
            'judulHalaman' => $judulHalaman,
            'deskripsiHalaman' => $deskripsi,
            'dokumen' => $builder
                ->orderBy('dokumen.id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('publik/dokumen_kategori', $data);
    }


    // =========================================
    // AKREDITASI PERGURUAN TINGGI (APT)
    // =========================================

    public function apt()
    {
        return $this->halamanDokumen(
            'Akreditasi Perguruan Tinggi',
            'Akreditasi Perguruan Tinggi (APT)',
            'Halaman ini memuat dokumen dan informasi terkait akreditasi perguruan tinggi.',
            ['APT', 'Perguruan Tinggi']
        );
    }


    // =========================================
    // AKREDITASI PROGRAM STUDI SASTRA INGGRIS
    // =========================================

    public function apsInggris()
    {
        return $this->halamanDokumen(
            'Akreditasi Sastra Inggris',
            'Akreditasi Program Studi Sastra Inggris',
            'Halaman ini memuat dokumen dan informasi terkait akreditasi Program Studi Sastra Inggris.',
            ['APS Sastra Inggris', 'Sastra Inggris']
        );
    }


    // =========================================
    // AKREDITASI PROGRAM STUDI SASTRA JEPANG
    // =========================================

    public function apsJepang()
    {
        return $this->halamanDokumen(
            'Akreditasi Sastra Jepang',
            'Akreditasi Program Studi Sastra Jepang',
            'Halaman ini memuat dokumen dan informasi terkait akreditasi Program Studi Sastra Jepang.',
            ['APS Sastra Jepang', 'Sastra Jepang']
        );
    }


    // =========================================
    // DOKUMEN MUTU / SPMI
    // =========================================

    public function penetapan()
    {
        return $this->halamanDokumen(
            'Dokumen Penetapan',
            'Dokumen Mutu - Penetapan',
            'Halaman ini memuat dokumen terkait tahap penetapan standar mutu.',
            ['Penetapan']
        );
    }


    public function evaluasi()
    {
        return $this->halamanDokumen(
            'Dokumen Evaluasi',
            'Dokumen Mutu - Evaluasi',
            'Halaman ini memuat dokumen terkait tahap evaluasi pelaksanaan standar mutu.',
            ['Evaluasi']
        );
    }


    public function pengendalian()
    {
        return $this->halamanDokumen(
            'Dokumen Pengendalian',
            'Dokumen Mutu - Pengendalian',
            'Halaman ini memuat dokumen terkait tahap pengendalian standar mutu.',
            ['Pengendalian']
        );
    }


    public function peningkatan()
    {
        return $this->halamanDokumen(
            'Dokumen Peningkatan',
            'Dokumen Mutu - Peningkatan',
            'Halaman ini memuat dokumen terkait tahap peningkatan standar mutu.',
            ['Peningkatan']
        );
    }


    // =========================================
    // DAMPAK TRIDHARMA
    // =========================================

    public function dampakPendidikan()
    {
        return $this->halamanDokumen(
            'Dampak Pendidikan',
            'Dampak Tridharma - Pendidikan',
            'Halaman ini memuat dokumen dan informasi mengenai dampak kegiatan tridharma pada bidang pendidikan.',
            ['Dampak Pendidikan']
        );
    }


    public function dampakPenelitian()
    {
        return $this->halamanDokumen(
            'Dampak Penelitian',
            'Dampak Tridharma - Penelitian',
            'Halaman ini memuat dokumen dan informasi mengenai dampak kegiatan tridharma pada bidang penelitian.',
            ['Dampak Penelitian']
        );
    }


    public function dampakPkm()
    {
        return $this->halamanDokumen(
            'Dampak Pengabdian kepada Masyarakat',
            'Dampak Tridharma - Pengabdian kepada Masyarakat',
            'Halaman ini memuat dokumen dan informasi mengenai dampak kegiatan pengabdian kepada masyarakat.',
            ['Dampak PkM', 'Pengabdian']
        );
    }


    // =========================================
    // PENGUMUMAN
    // =========================================

    public function pengumuman()
    {
        $data = [
            'pengumuman' => $this->db->table('informasi')
                ->where('jenis', 'pengumuman')
                ->where('status', 'terbit')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('pengumuman', $data);
    }


    // =========================================
    // BERITA
    // =========================================

    public function berita()
    {
        $data = [
            'berita' => $this->db->table('informasi')
                ->where('jenis', 'berita_informasi')
                ->where('status', 'terbit')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('berita', $data);
    }


    // =========================================
    // SEMUA DOKUMEN PUBLIK
    // =========================================

    public function dokumen()
    {
        $data = [
            'title' => 'Dokumen LPM',
            'judulHalaman' => 'Dokumen LPM',
            'deskripsiHalaman' => 'Halaman ini memuat kumpulan dokumen Lembaga Penjaminan Mutu yang dapat dilihat dan diunduh.',
            'dokumen' => $this->db->table('dokumen')
                ->select('dokumen.*, kategori_dokumen.nama_kategori')
                ->join(
                    'kategori_dokumen',
                    'kategori_dokumen.id = dokumen.kategori_id',
                    'left'
                )
                ->where('dokumen.status', 'tersedia')
                ->orderBy('dokumen.id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('publik/dokumen_kategori', $data);
    }


    // =========================================
    // MELIHAT PDF LANGSUNG DI BROWSER
    // =========================================

    public function lihatDokumenPublik($id)
    {
        $dokumen = $this->db->table('dokumen')
            ->where('id', $id)
            ->where('status', 'tersedia')
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan atau belum tersedia.'
            );
        }

        $pathFile = $this->folderDokumen . $dokumen['nama_file'];

        if (
            empty($dokumen['nama_file']) ||
            !is_file($pathFile)
        ) {
            throw PageNotFoundException::forPageNotFound(
                'File dokumen tidak ditemukan.'
            );
        }

        // Hanya PDF yang dapat ditampilkan langsung di browser.
        $ekstensi = strtolower(
            pathinfo($dokumen['nama_file'], PATHINFO_EXTENSION)
        );

        if ($ekstensi !== 'pdf') {
            throw PageNotFoundException::forPageNotFound(
                'File ini bukan dokumen PDF.'
            );
        }

        $namaFile = $dokumen['file_asli'] ?: $dokumen['nama_file'];

        $namaFile = str_replace(
            ['"', "\r", "\n"],
            '',
            basename($namaFile)
        );

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader(
                'Content-Disposition',
                'inline; filename="' . $namaFile . '"'
            )
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($pathFile));
    }


    // =========================================
    // MENGUNDUH DOKUMEN PUBLIK
    // =========================================

    public function unduhDokumenPublik($id)
    {
        $dokumen = $this->db->table('dokumen')
            ->where('id', $id)
            ->where('status', 'tersedia')
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan atau belum tersedia.'
            );
        }

        $pathFile = $this->folderDokumen . $dokumen['nama_file'];

        if (
            empty($dokumen['nama_file']) ||
            !is_file($pathFile)
        ) {
            throw PageNotFoundException::forPageNotFound(
                'File dokumen tidak ditemukan.'
            );
        }

        $namaFile = $dokumen['file_asli'] ?: $dokumen['nama_file'];

        return $this->response
            ->download($pathFile, null)
            ->setFileName(basename($namaFile));
    }


    // =========================================
    // KOMPATIBILITAS ROUTE UNDUH LAMA
    // =========================================

    public function unduhDokumen($id)
    {
        return $this->unduhDokumenPublik($id);
    }
}