<?php

namespace App\Controllers;

use App\Models\DosenModel;

class Dosen extends BaseController
{
    protected $DosenModel;

    public function __construct()
    {
        $this->DosenModel = new DosenModel();
    }

    // READ: Menampilkan seluruh data
    public function index()
    {
        $data = [
            'title' => 'Data Dosen',
            'dosen' => $this->DosenModel->findAll()
        ];

        return view('dosen/index', $data);
    }

    // Menampilkan formulir tambah
    public function create()
    {
        helper('form');

        return view('dosen/create', [
            'title' => 'Tambah Dosen'
        ]);
    }
    // CREATE: Menyimpan data baru
    public function store()
    {
        $data = [
            'nidn' => trim($this->request->getPost('nidn') ?? ''),
            'nama' => trim($this->request->getPost('nama') ?? ''),
            'prodi' => trim($this->request->getPost('prodi') ?? '')
        ];

        if (
            $data['nidn'] === '' ||
            $data['nama'] === '' ||
            $data['prodi'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->DosenModel->insert($data);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        helper('form');

        $dsn = $this->DosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data dosen tidak ditemukan.'
            );
        }

        return view('dosen/edit', [
            'title' => 'Edit Dosen',
            'dsn' => $dsn
        ]);
    }

    // UPDATE: Memperbarui data
    public function update($id)
    {
        $dsn = $this->DosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data dosen tidak ditemukan.'
            );
        }

        $data = [
            'nidn' => trim($this->request->getPost('nidn') ?? ''),
            'nama' => trim($this->request->getPost('nama') ?? ''),
            'prodi' => trim($this->request->getPost('prodi') ?? '')
        ];

        if (
            $data['nidn'] === '' ||
            $data['nama'] === '' ||
            $data['prodi'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->DosenModel->update($id, $data);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $dsn = $this->DosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data mahasiswa tidak ditemukan.'
            );
        }

        $this->DosenModel->delete($id);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
