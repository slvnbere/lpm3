<?php

namespace App\Controllers;

class KategoriAdmin extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function guard()
    {
        if (
            !session()->get('logged_in') ||
            !session()->get('is_admin')
        ) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $daftarKategori = $this->db
            ->table('kategori_dokumen')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kategori/index', [
            'daftarKategori' => $daftarKategori,
            'kategoriEdit' => null,
        ]);
    }

    public function simpan()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $namaKategori = trim((string) $this->request->getPost('nama_kategori'));

        if ($namaKategori === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kategori wajib diisi.');
        }

        $duplikat = $this->db
            ->table('kategori_dokumen')
            ->where('nama_kategori', $namaKategori)
            ->countAllResults();

        if ($duplikat > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kategori tersebut sudah tersedia.');
        }

        $this->db->table('kategori_dokumen')->insert([
            'nama_kategori' => $namaKategori,
        ]);

        return redirect()->to(base_url('admin/kategori'))
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $kategoriEdit = $this->db
            ->table('kategori_dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$kategoriEdit) {
            return redirect()->to(base_url('admin/kategori'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $daftarKategori = $this->db
            ->table('kategori_dokumen')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kategori/index', [
            'daftarKategori' => $daftarKategori,
            'kategoriEdit' => $kategoriEdit,
        ]);
    }

    public function update($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $kategori = $this->db
            ->table('kategori_dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$kategori) {
            return redirect()->to(base_url('admin/kategori'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $namaKategori = trim((string) $this->request->getPost('nama_kategori'));

        if ($namaKategori === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kategori wajib diisi.');
        }

        $duplikat = $this->db
            ->table('kategori_dokumen')
            ->where('nama_kategori', $namaKategori)
            ->where('id !=', $id)
            ->countAllResults();

        if ($duplikat > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama kategori tersebut sudah digunakan.');
        }

        $this->db->table('kategori_dokumen')
            ->where('id', $id)
            ->update([
                'nama_kategori' => $namaKategori,
            ]);

        return redirect()->to(base_url('admin/kategori'))
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function hapus($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $kategori = $this->db
            ->table('kategori_dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$kategori) {
            return redirect()->to(base_url('admin/kategori'))
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $jumlahDokumen = $this->db
            ->table('dokumen')
            ->where('kategori_id', $id)
            ->countAllResults();

        if ($jumlahDokumen > 0) {
            return redirect()->to(base_url('admin/kategori'))
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh dokumen.');
        }

        $this->db->table('kategori_dokumen')
            ->where('id', $id)
            ->delete();

        return redirect()->to(base_url('admin/kategori'))
            ->with('success', 'Kategori berhasil dihapus.');
    }
}