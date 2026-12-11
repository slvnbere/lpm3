<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function __construct()
    {
        // Proteksi Controller Admin
        if (!session()->get('logged_in') || !session()->get('is_admin')) {
            header('Location: ' . base_url('auth'));
            exit();
        }
    }

    // ==========================================
    // 1. DASHBOARD ADMIN
    // ==========================================

    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title'          => 'Dashboard Administrator - LPM STBA JIA',
            'total_info'     => $db->table('informasi')->countAllResults(),
            'total_dokumen'  => $db->table('dokumen')->countAllResults(),
            'total_unduhan'  => (int) (
                $db->table('dokumen')
                    ->selectSum('jumlah_unduhan')
                    ->get()
                    ->getRow()
                    ->jumlah_unduhan ?? 0
            ),
            'total_kategori' => $db->table('kategori_dokumen')->countAllResults(),
            'total_saran'    => $db->table('saran')->countAllResults(),

            'jenis' => [
                'berita_informasi' => $db->table('informasi')
                    ->where('jenis', 'berita_informasi')
                    ->countAllResults(),

                'pengumuman' => $db->table('informasi')
                    ->where('jenis', 'pengumuman')
                    ->countAllResults(),
            ],

            'status' => [
                'menunggu' => $db->table('saran')
                    ->where('status', 'menunggu')
                    ->countAllResults(),

                'sedang diproses' => $db->table('saran')
                    ->where('status', 'sedang_diproses')
                    ->countAllResults(),

                'selesai' => $db->table('saran')
                    ->where('status', 'selesai')
                    ->countAllResults(),
            ],

            'saran_terbaru' => $db->table('saran')
                ->orderBy('tanggal_kirim', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),

            'konten_terbaru' => $db->table('informasi')
                ->orderBy('id', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray(),
        ];

        return view('admin/dashboard', $data);
    }


    // ==========================================
    // 2. PROFIL LPM
    // ==========================================

    public function profil()
    {
        $db = \Config\Database::connect();

        $profil = $db->table('profil_lpm')
            ->where('id', 1)
            ->get()
            ->getRowArray();

        $data = [
            'title'  => 'Kelola Profil & Sambutan - Admin',
            'profil' => $profil
        ];

        return view('admin/profil', $data);
    }


    // ==========================================
    // 3. UPDATE PROFIL & UPLOAD FOTO
    // ==========================================

    public function updateProfil()
    {
        $db = \Config\Database::connect();

        $foto = $this->request->getFile('foto_ketua');
        $namaFotoLama = $this->request->getPost('foto_lama');
        $namaFotoBaru = $namaFotoLama;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFotoBaru = $foto->getRandomName();
            $foto->move('assets/img/', $namaFotoBaru);

            if (
                $namaFotoLama &&
                $namaFotoLama !== 'ketua-lpm.jpg' &&
                file_exists('assets/img/' . $namaFotoLama)
            ) {
                unlink('assets/img/' . $namaFotoLama);
            }
        }

        $dataUpdate = [
            'nama_ketua'       => $this->request->getPost('nama_ketua'),
            'foto_ketua'       => $namaFotoBaru,
            'judul_sambutan'   => $this->request->getPost('judul_sambutan'),
            'isi_sambutan'     => $this->request->getPost('isi_sambutan'),
            'profil_singkat'   => $this->request->getPost('profil_singkat'),
            'fungsi_utama'     => $this->request->getPost('fungsi_utama'),
            'tujuan_strategis' => $this->request->getPost('tujuan_strategis'),
            'updated_at'       => date('Y-m-d H:i:s')
        ];

        $db->table('profil_lpm')
            ->where('id', 1)
            ->update($dataUpdate);

        return redirect()->to('admin/profil')
            ->with('success', 'Data Profil & Sambutan berhasil diperbarui!');
    }


    // ==========================================
    // 4. MANAJEMEN DATA STAF
    // ==========================================

    public function staf()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Manajemen Data Staf - Admin LPM',
            'staf'  => $db->table('staf_lpm')
                ->orderBy('urutan', 'ASC')
                ->get()
                ->getResultArray()
        ];

        return view('admin/staf/index', $data);
    }

    public function tambahStaf()
    {
        $data['title'] = 'Tambah Staf Baru - Admin LPM';

        return view('admin/staf/tambah', $data);
    }

    public function simpanStaf()
    {
        $db = \Config\Database::connect();

        $db->table('staf_lpm')->insert([
            'nama_staf' => $this->request->getPost('nama_staf'),
            'jabatan'   => $this->request->getPost('jabatan'),
            'urutan'    => $this->request->getPost('urutan') ?: 0
        ]);

        return redirect()->to('admin/staf')
            ->with('success', 'Data staf berhasil ditambahkan!');
    }

    public function editStaf($id)
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Edit Data Staf - Admin LPM',
            'staf'  => $db->table('staf_lpm')
                ->where('id', $id)
                ->get()
                ->getRowArray()
        ];

        if (!$data['staf']) {
            return redirect()->to('admin/staf')
                ->with('error', 'Data staf tidak ditemukan!');
        }

        return view('admin/staf/edit', $data);
    }

    public function updateStaf($id)
    {
        $db = \Config\Database::connect();

        $db->table('staf_lpm')
            ->where('id', $id)
            ->update([
                'nama_staf' => $this->request->getPost('nama_staf'),
                'jabatan'   => $this->request->getPost('jabatan'),
                'urutan'    => $this->request->getPost('urutan') ?: 0
            ]);

        return redirect()->to('admin/staf')
            ->with('success', 'Data staf berhasil diperbarui!');
    }

    public function deleteStaf($id)
    {
        $db = \Config\Database::connect();

        $db->table('staf_lpm')
            ->where('id', $id)
            ->delete();

        return redirect()->to('admin/staf')
            ->with('success', 'Data staf berhasil dihapus!');
    }


    // ==========================================
    // 5. BERITA & INFORMASI
    // Sudah dipindah ke InformasiAdmin.php
    // ==========================================


    // ==========================================
    // 6. KATEGORI DOKUMEN
    // ==========================================

    public function kategori()
    {
        $db = \Config\Database::connect();

        $data['kategori'] = $db->table('kategori_dokumen')
            ->get()
            ->getResultArray();

        $data['title'] = 'Kategori Dokumen - Admin';

        return view('admin/kategori', $data);
    }


    // ==========================================
    // 7. KELOLA DOKUMEN
    // ==========================================

    public function dokumen()
    {
        $db = \Config\Database::connect();

        $data['dokumen'] = $db->table('dokumen')
            ->get()
            ->getResultArray();

        $data['title'] = 'Kelola Dokumen - Admin';

        return view('admin/dokumen', $data);
    }


    // ==========================================
    // 8. SARAN MASUK DAN BALASAN EMAIL
    // ==========================================

    public function saran()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Saran Masuk - Admin',

            'saran' => $db->table('saran')
                ->orderBy('tanggal_kirim', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('admin/saran', $data);
    }

    public function balasSaran($id)
    {
        $db = \Config\Database::connect();

        $saran = $db->table('saran')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$saran) {
            return redirect()->to('admin/saran')
                ->with('error', 'Data saran tidak ditemukan.');
        }

        $balasan = $db->table('balasan_saran')
            ->where('saran_id', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $data = [
            'title'   => 'Balas Saran - Admin',
            'saran'   => $saran,
            'balasan' => $balasan
        ];

        return view('admin/saran/balas', $data);
    }

    public function kirimBalasanSaran($id)
    {
        $db = \Config\Database::connect();

        $saran = $db->table('saran')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$saran) {
            return redirect()->to('admin/saran')
                ->with('error', 'Data saran tidak ditemukan.');
        }

        if ($saran['status'] === 'selesai') {
            return redirect()->to('admin/saran')
                ->with('error', 'Saran ini sudah selesai dan telah dibalas.');
        }

        $isiBalasan = trim((string) $this->request->getPost('isi_balasan'));

        if ($isiBalasan === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isi balasan tidak boleh kosong.');
        }

        $emailTujuan = trim($saran['email_pengirim']);

        if (!filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Alamat email pengirim tidak valid.');
        }

        $emailPengirim = env('email.fromEmail');
        $namaPengirim  = env('email.fromName', 'LPM STBA JIA');
        $smtpHost      = env('email.SMTPHost');
        $smtpUser      = env('email.SMTPUser');
        $smtpPass      = env('email.SMTPPass');

        if (
            empty($emailPengirim) ||
            empty($smtpHost) ||
            empty($smtpUser) ||
            empty($smtpPass)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Konfigurasi SMTP belum lengkap. Periksa file .env.');
        }

        $email = \Config\Services::email();

        $email->initialize([
            'protocol'   => env('email.protocol', 'smtp'),
            'SMTPHost'   => $smtpHost,
            'SMTPUser'   => $smtpUser,
            'SMTPPass'   => $smtpPass,
            'SMTPPort'   => (int) env('email.SMTPPort', 587),
            'SMTPCrypto' => env('email.SMTPCrypto', 'tls'),
            'mailType'   => 'html',
            'charset'    => 'UTF-8',
            'wordWrap'   => true,
            'newline'    => "\r\n",
            'CRLF'       => "\r\n",
        ]);

        $subjekEmail = 'Balasan: ' . $saran['subjek'];

        $isiEmail = '
            <div style="font-family:Arial,sans-serif;line-height:1.7;color:#333;">
                <h2 style="color:#173b73;">Balasan Saran - LPM STBA JIA</h2>
                <p>Yth. ' . esc($saran['nama_pengirim']) . ',</p>
                <p>
                    Terima kasih telah menyampaikan saran atau laporan
                    kepada Lembaga Penjaminan Mutu STBA JIA.
                </p>
                <p>' . nl2br(esc($isiBalasan)) . '</p>
                <p>
                    Demikian tanggapan dari kami. Terima kasih atas
                    perhatian dan kontribusi Anda.
                </p>
                <br>
                <p>
                    Hormat kami,<br>
                    <strong>' . esc($namaPengirim) . '</strong>
                </p>
            </div>
        ';

        $email->setFrom($emailPengirim, $namaPengirim);
        $email->setTo($emailTujuan);
        $email->setSubject($subjekEmail);
        $email->setMessage($isiEmail);

        $emailBerhasil = $email->send();

        $db->table('balasan_saran')->insert([
            'saran_id'        => $id,
            'admin_id'        => null,
            'email_tujuan'    => $emailTujuan,
            'subjek_email'    => $subjekEmail,
            'isi_balasan'     => $isiBalasan,
            'status_email'    => $emailBerhasil ? 'terkirim' : 'gagal',
            'tanggal_balasan' => date('Y-m-d H:i:s')
        ]);

        $statusBaru = $emailBerhasil
            ? 'selesai'
            : 'sedang_diproses';

        $db->table('saran')
            ->where('id', $id)
            ->update([
                'status' => $statusBaru
            ]);

        if ($emailBerhasil) {
            return redirect()->to('admin/saran')
                ->with('success', 'Balasan berhasil dikirim ke email pengguna!');
        }

        return redirect()->to('admin/saran')
            ->with('error', 'Email gagal dikirim. Periksa konfigurasi SMTP dan koneksi internet.');
    }


    // ==========================================
    // 9. LAPORAN KESELURUHAN WEBSITE
    // ==========================================

    // 9.1 Mengambil seluruh data website
    private function ambilDataLaporan()
    {
        $db = \Config\Database::connect();

        $daftarTabel = [
            'profil_lpm'       => 'Profil LPM',
            'staf_lpm'         => 'Data Staf',
            'informasi'        => 'Berita, Informasi, dan Pengumuman',
            'kategori_dokumen' => 'Kategori Dokumen',
            'dokumen'          => 'Data Dokumen',
            'saran'            => 'Seluruh Saran dan Laporan',
            'balasan_saran'    => 'Riwayat Balasan Email',
            'users'            => 'Data Pengguna'
        ];

        $laporan = [];
        $totalData = 0;

        foreach ($daftarTabel as $namaTabel => $judul) {

            if (!$db->tableExists($namaTabel)) {
                $laporan[] = [
                    'judul'    => $judul,
                    'jumlah'   => 0,
                    'kolom'    => [],
                    'baris'    => [],
                    'tersedia' => false
                ];

                continue;
            }

            $kolom = $db->getFieldNames($namaTabel);

            // Saring kolom sensitif
            $kolomAman = [];

            foreach ($kolom as $namaKolom) {
                if (
                    stripos($namaKolom, 'password') !== false ||
                    stripos($namaKolom, 'token') !== false ||
                    stripos($namaKolom, 'secret') !== false
                ) {
                    continue;
                }

                $kolomAman[] = $namaKolom;
            }

            $baris = $db->table($namaTabel)
                ->get()
                ->getResultArray();

            // Saring isi baris agar data sensitif tidak ikut ke view
            $barisAman = [];

            foreach ($baris as $item) {
                $barisAman[] = array_intersect_key(
                    $item,
                    array_flip($kolomAman)
                );
            }

            $laporan[] = [
                'judul'    => $judul,
                'jumlah'   => count($barisAman),
                'kolom'    => $kolomAman,
                'baris'    => $barisAman,
                'tersedia' => true
            ];

            $totalData += count($barisAman);
        }

        return [
            'title'         => 'Laporan Keseluruhan Website LPM STBA JIA',
            'laporan'       => $laporan,
            'total_data'    => $totalData,
            'tanggal_cetak' => date('d-m-Y H:i:s')
        ];
    }


    // 9.2 Menampilkan halaman laporan
    public function laporan()
    {
        $data = $this->ambilDataLaporan();

        return view('admin/laporan', $data);
    }


    // 9.3 Mencetak laporan keseluruhan ke PDF
    public function cetakLaporan()
    {
        // Memastikan Dompdf tersedia
        if (!class_exists(\Dompdf\Dompdf::class)) {
            return redirect()->to('admin/laporan')
                ->with(
                    'error',
                    'Dompdf belum terpasang. Silakan periksa instalasi Composer.'
                );
        }

        $data = $this->ambilDataLaporan();

        // Memastikan view PDF tersedia
        if (!is_file(APPPATH . 'Views/admin/laporan_pdf.php')) {
            return redirect()->to('admin/laporan')
                ->with(
                    'error',
                    'File view admin/laporan_pdf.php belum tersedia.'
                );
        }

        $html = view('admin/laporan_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $namaFile = 'Laporan-Keseluruhan-LPM-STBA-JIA-' . date('Ymd-His') . '.pdf';

        $dompdf->stream($namaFile, [
            'Attachment' => true
        ]);

        exit();
    }
}