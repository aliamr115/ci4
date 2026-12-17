<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Tambah Mata Kuliah</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= site_url('matakuliah/update/' . $mk['id']) ?>" method="post">
    <?= csrf_field() ?>
    <p>
        <label>Kode</label><br>
        <input type="text" name="kode" value="<?= esc(old('kode', $mk['kode'])) ?>" required>
    </p>
    <p>
        <label>Nama Mata Kuliah</label><br>
        <input type="text" name="nama_mk" value="<?= esc(old('nama_mk', $mk['nama_mk'])) ?>" required>
    </p>
    <p>
        <label>SKS</label><br>
        <input type="number" name="sks" min="1" max="6" value="<?= esc(old('sks', $mk['sks'])) ?>" required>
    </p>
    <button type="submit">Simpan Perubahan</button>
    <a href="<?= site_url('matakuliah') ?>">Batal</a>
</form>

<?= $this->endSection() ?>