<?php

namespace App\Controllers;

use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Matakuliah extends BaseController
{
    protected $mkModel;

    public function __construct()
    {
        $this->mkModel = new MatakuliahModel();
    }

    public function index()
    {
        return view('matakuliah/index', [
            'title'      => 'Data Mata Kuliah',
            'matakuliah' => $this->mkModel->findAll(),
        ]);
    }

    public function create()
    {
        helper('form');
        return view('matakuliah/create', ['title' => 'Tambah Mata Kuliah']);
    }

    public function store()
    {
        $data = $this->ambilInput();

        if ($data['kode'] === '' || $data['nama_mk'] === '' || $data['sks'] < 1) {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi dan SKS minimal 1.');
        }

        $this->mkModel->insert($data);
        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        helper('form');
        return view('matakuliah/edit', [
            'title' => 'Edit Mata Kuliah',
            'mk'    => $this->cariAtauGagal($id),
        ]);
    }

    public function update($id)
    {
        $this->cariAtauGagal($id);
        $data = $this->ambilInput();

        if ($data['kode'] === '' || $data['nama_mk'] === '' || $data['sks'] < 1) {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi dan SKS minimal 1.');
        }

        $this->mkModel->update($id, $data);
        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->cariAtauGagal($id);
        $this->mkModel->delete($id);
        return redirect()->to('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }

    private function ambilInput(): array
    {
        return [
            'kode'    => trim($this->request->getPost('kode') ?? ''),
            'nama_mk' => trim($this->request->getPost('nama_mk') ?? ''),
            'sks'     => (int) $this->request->getPost('sks'),
        ];
    }

    private function cariAtauGagal($id)
    {
        $mk = $this->mkModel->find($id);
        if (!$mk) {
            throw PageNotFoundException::forPageNotFound('Data mata kuliah tidak ditemukan.');
        }
        return $mk;
    }
}