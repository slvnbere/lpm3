<?php

namespace App\Controllers;

class InformasiAdmin extends BaseController
{
    protected $db;

    public function __construct()
    {
        helper(['form', 'url']);

        // Hanya admin yang boleh masuk
        if (!session()->get('logged_in') || !session()->get('is_admin')) {
            header('Location: ' . base_url('auth'));
            exit();
        }

        $this->db = \Config\Database::connect();
    }

    // DAFTAR BERITA & INFORMASI
    public function index()
    {
        $data = [
            'title' => 'Berita & Informasi',
            'konten' => $this->db->table('informasi')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray()
        ];

        return view('admin/informasi/index', $data);
    }

    // FORM TAMBAH
    public function tambah()
    {
        return view('admin/informasi/form', [
            'title' => 'Tambah Konten',
            'konten' => null,
            'aksi' => 'simpan'
        ]);
    }

    // SIMPAN
    public function simpan()
    {
        $aturan = [
            'judul' => 'required|max_length[200]',
            'jenis' => 'required|in_list[berita_informasi,pengumuman]',
            'isi' => 'required',
            'status' => 'required|in_list[draft,diterbitkan]'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $gambar = $this->uploadGambar();

        if ($gambar === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gambar gagal diunggah. Gunakan JPG, JPEG, PNG, atau WEBP maksimal 2 MB.');
        }

        $status = $this->request->getPost('status');
        $tanggal = $this->aturTanggal($status);

        $this->db->table('informasi')->insert([
            'admin_id' => session()->get('admin_id') ?? null,
            'judul' => $this->request->getPost('judul'),
            'jenis' => $this->request->getPost('jenis'),
            'isi' => $this->request->getPost('isi'),
            'gambar' => $gambar,
            'tanggal_publikasi' => $tanggal,
            'status' => $status
        ]);

        return redirect()->to(site_url('admin/informasi'))
            ->with('success', 'Konten berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $konten = $this->db->table('informasi')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$konten) {
            return redirect()->to(site_url('admin/informasi'))
                ->with('error', 'Konten tidak ditemukan.');
        }

        return view('admin/informasi/form', [
            'title' => 'Edit Konten',
            'konten' => $konten,
            'aksi' => 'update/' . (int) $id
        ]);
    }

    // UPDATE
    public function update($id)
    {
        $konten = $this->db->table('informasi')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$konten) {
            return redirect()->to(site_url('admin/informasi'))
                ->with('error', 'Konten tidak ditemukan.');
        }

        $aturan = [
            'judul' => 'required|max_length[200]',
            'jenis' => 'required|in_list[berita_informasi,pengumuman]',
            'isi' => 'required',
            'status' => 'required|in_list[draft,diterbitkan]'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $gambar = $konten['gambar'];

        $file = $this->request->getFile('gambar');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $gambarBaru = $this->uploadGambar();

            if ($gambarBaru === false) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gambar gagal diunggah. Gunakan JPG, JPEG, PNG, atau WEBP maksimal 2 MB.');
            }

            if ($gambarBaru !== null) {
                $this->hapusFileGambar($konten['gambar']);
                $gambar = $gambarBaru;
            }
        }

        $status = $this->request->getPost('status');
        $tanggal = $this->aturTanggal($status);

        $this->db->table('informasi')
            ->where('id', $id)
            ->update([
                'judul' => $this->request->getPost('judul'),
                'jenis' => $this->request->getPost('jenis'),
                'isi' => $this->request->getPost('isi'),
                'gambar' => $gambar,
                'tanggal_publikasi' => $tanggal,
                'status' => $status
            ]);

        return redirect()->to(site_url('admin/informasi'))
            ->with('success', 'Konten berhasil diperbarui.');
    }

    // HAPUS
    public function hapus($id)
    {
        $konten = $this->db->table('informasi')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$konten) {
            return redirect()->to(site_url('admin/informasi'))
                ->with('error', 'Konten tidak ditemukan.');
        }

        $this->hapusFileGambar($konten['gambar']);

        $this->db->table('informasi')
            ->where('id', $id)
            ->delete();

        return redirect()->to(site_url('admin/informasi'))
            ->with('success', 'Konten berhasil dihapus.');
    }

    // ATUR TANGGAL PUBLIKASI
    private function aturTanggal($status)
    {
        $tanggal = $this->request->getPost('tanggal_publikasi');

        if ($status === 'diterbitkan' && empty($tanggal)) {
            return date('Y-m-d H:i:s');
        }

        if (!empty($tanggal)) {
            $timestamp = strtotime($tanggal);

            return $timestamp !== false
                ? date('Y-m-d H:i:s', $timestamp)
                : null;
        }

        return null;
    }

    // UPLOAD GAMBAR
    private function uploadGambar()
    {
        $file = $this->request->getFile('gambar');

        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!$file->isValid() || $file->hasMoved()) {
            return false;
        }

        $mimeDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (
            !in_array($file->getMimeType(), $mimeDiizinkan, true) ||
            $file->getSizeByUnit('mb') > 2
        ) {
            return false;
        }

        $folder = FCPATH . 'uploads/informasi/';

        if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
            return false;
        }

        $namaFile = $file->getRandomName();

        try {
            $file->move($folder, $namaFile);
        } catch (\Throwable $e) {
            return false;
        }

        return 'uploads/informasi/' . $namaFile;
    }

    // HAPUS GAMBAR LAMA
    private function hapusFileGambar($path)
    {
        if (empty($path)) {
            return;
        }

        $awalan = 'uploads/informasi/';

        if (strpos($path, $awalan) !== 0) {
            return;
        }

        $file = FCPATH . $path;

        if (is_file($file)) {
            unlink($file);
        }
    }
}