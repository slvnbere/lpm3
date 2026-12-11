<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class DokumenAdmin extends BaseController
{
    protected $db;
    protected $folderDokumen;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->folderDokumen = WRITEPATH . 'uploads/dokumen/';
    }

    // =========================================
    // CEK LOGIN ADMIN
    // =========================================

    private function guard()
    {
        $session = session();

        if (
            !$session->get('logged_in') ||
            !$session->get('is_admin')
        ) {
            return redirect()->to('/login');
        }

        return null;
    }

    // =========================================
    // DAFTAR DOKUMEN
    // =========================================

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

        $filterKategori = $this->request->getGet('kategori');
        $keyword = $this->request->getGet('keyword');

        $builder = $this->db
            ->table('dokumen')
            ->select('dokumen.*, kategori_dokumen.nama_kategori')
            ->join(
                'kategori_dokumen',
                'kategori_dokumen.id = dokumen.kategori_id',
                'left'
            );

        if (!empty($filterKategori)) {
            $builder->where(
                'dokumen.kategori_id',
                $filterKategori
            );
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('dokumen.judul', $keyword)
                ->orLike('dokumen.deskripsi', $keyword)
                ->groupEnd();
        }

        $daftarDokumen = $builder
            ->orderBy('dokumen.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/dokumen/index', [
            'daftarKategori' => $daftarKategori,
            'filterKategori' => $filterKategori,
            'daftarDokumen' => $daftarDokumen,
            'keyword' => $keyword
        ]);
    }

    // =========================================
    // FORM TAMBAH DOKUMEN
    // =========================================

    public function tambah()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $daftarKategori = $this->db
            ->table('kategori_dokumen')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/dokumen/form', [
            'daftarKategori' => $daftarKategori,
            'kategori' => $daftarKategori,
            'dokumen' => null,
            'aksi' => 'tambah'
        ]);
    }

    // =========================================
    // SIMPAN DOKUMEN BARU
    // =========================================

    public function simpan()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $rules = [
            'judul' => [
                'rules' => 'required|max_length[200]',
                'errors' => [
                    'required' => 'Judul dokumen wajib diisi.',
                    'max_length' => 'Judul maksimal 200 karakter.'
                ]
            ],
            'kategori_id' => [
                'rules' => 'required|integer|is_not_unique[kategori_dokumen.id]',
                'errors' => [
                    'required' => 'Kategori dokumen wajib dipilih.',
                    'is_not_unique' => 'Kategori tidak ditemukan.'
                ]
            ],
            'tanggal_dokumen' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[tersedia,arsip]',
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,ppt,pptx,zip]',
                'errors' => [
                    'uploaded' => 'File dokumen wajib diunggah.',
                    'max_size' => 'Ukuran file maksimal 10 MB.',
                    'ext_in' => 'Format file tidak diperbolehkan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file');

        if (!$file || !$file->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'File dokumen tidak valid.');
        }

        if (!is_dir($this->folderDokumen)) {
            mkdir($this->folderDokumen, 0775, true);
        }

        $namaFile = $file->getRandomName();
        $namaAsli = $file->getClientName();

        $file->move($this->folderDokumen, $namaFile);

        $this->db->table('dokumen')->insert([
            'admin_id' => null,
            'kategori_id' => $this->request->getPost('kategori_id'),
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'nama_file' => $namaFile,
            'file_asli' => $namaAsli,
            'tanggal_dokumen' => $this->request->getPost('tanggal_dokumen'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/dokumen')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    // =========================================
    // FORM EDIT DOKUMEN
    // =========================================

    public function edit($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $dokumen = $this->db
            ->table('dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan.'
            );
        }

        $daftarKategori = $this->db
            ->table('kategori_dokumen')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/dokumen/form', [
            'daftarKategori' => $daftarKategori,
            'kategori' => $daftarKategori,
            'dokumen' => $dokumen,
            'aksi' => 'edit'
        ]);
    }

    // =========================================
    // UPDATE DOKUMEN
    // =========================================

    public function update($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $dokumen = $this->db
            ->table('dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan.'
            );
        }

        $rules = [
            'judul' => 'required|max_length[200]',
            'kategori_id' => 'required|integer|is_not_unique[kategori_dokumen.id]',
            'tanggal_dokumen' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[tersedia,arsip]'
        ];

        $file = $this->request->getFile('file');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['file'] = [
                'rules' => 'max_size[file,10240]|ext_in[file,pdf,doc,docx,xls,xlsx,ppt,pptx,zip]',
                'errors' => [
                    'max_size' => 'Ukuran file maksimal 10 MB.',
                    'ext_in' => 'Format file tidak diperbolehkan.'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggal_dokumen' => $this->request->getPost('tanggal_dokumen'),
            'status' => $this->request->getPost('status')
        ];

        if ($file && $file->isValid()) {
            if (!is_dir($this->folderDokumen)) {
                mkdir($this->folderDokumen, 0775, true);
            }

            $namaFileBaru = $file->getRandomName();
            $namaAsliBaru = $file->getClientName();

            $file->move($this->folderDokumen, $namaFileBaru);

            $fileLama = $this->folderDokumen . $dokumen['nama_file'];

            if (is_file($fileLama)) {
                unlink($fileLama);
            }

            $data['nama_file'] = $namaFileBaru;
            $data['file_asli'] = $namaAsliBaru;
        }

        $this->db->table('dokumen')
            ->where('id', $id)
            ->update($data);

        return redirect()->to('/admin/dokumen')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    // =========================================
    // HAPUS DOKUMEN
    // =========================================

    public function hapus($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $dokumen = $this->db
            ->table('dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            return redirect()->to('/admin/dokumen')
                ->with('error', 'Dokumen tidak ditemukan.');
        }

        $pathFile = $this->folderDokumen . $dokumen['nama_file'];

        if (is_file($pathFile)) {
            unlink($pathFile);
        }

        $this->db->table('dokumen')
            ->where('id', $id)
            ->delete();

        return redirect()->to('/admin/dokumen')
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    // =========================================
    // UNDUH DOKUMEN
    // =========================================

    public function unduh($id)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $dokumen = $this->db
            ->table('dokumen')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan.'
            );
        }

        $pathFile = $this->folderDokumen . $dokumen['nama_file'];

        if (!is_file($pathFile)) {
            return redirect()->to('/admin/dokumen')
                ->with('error', 'File dokumen tidak ditemukan.');
        }

        return $this->response
            ->download($pathFile, null)
            ->setFileName($dokumen['file_asli']);
    }
}