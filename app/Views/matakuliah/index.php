<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Data Mata Kuliah</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<p><a href="<?= site_url('matakuliah/create') ?>">+ Tambah Mata Kuliah</a></p>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($matakuliah)): ?>
            <tr><td colspan="4">Data mata kuliah belum tersedia.</td></tr>
        <?php else: ?>
            <?php foreach ($matakuliah as $m): ?>
                <tr>
                    <td><?= esc($m['kode']) ?></td>
                    <td><?= esc($m['nama_mk']) ?></td>
                    <td><?= esc($m['sks']) ?></td>
                    <td>
                        <a href="<?= site_url('matakuliah/edit/' . $m['id']) ?>">Edit</a>
                        <form action="<?= site_url('matakuliah/delete/' . $m['id']) ?>"
                              method="post" style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            <?= csrf_field() ?>
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->endSection() ?>