<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Data Kategori</h3>

    <a href="<?= base_url('/categories/create') ?>" class="btn btn-primary">
        Tambah Kategori
    </a>
</div>

<form action="<?= base_url('/categories') ?>" method="GET" class="mb-3">
    <div class="d-flex gap-2">
        <input 
            type="text" 
            name="search" 
            class="form-control search-input" 
            placeholder="Cari kategori..."
            value="<?= esc($search ?? '') ?>"
        >

        <button class="btn btn-primary" type="submit">Cari</button>

        <a href="<?= base_url('/categories') ?>" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<div class="card custom-card border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle custom-table">
                <thead>
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th class="text-center">Nama Kategori</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center" width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)) : ?>
                        <?php $no = 1 + (10 * (($pager->getCurrentPage() ?? 1) - 1)); ?>

                        <?php foreach ($categories as $category) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>

                                <td><?= esc($category['name']) ?></td>

                                <td class="text-center">
                                    <?php if ($category['type'] === 'income') : ?>
                                        <span class="badge bg-success">Pemasukan</span>
                                    <?php else : ?>
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <a 
                                        href="<?= base_url('/categories/edit/' . $category['id']) ?>" 
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <a 
                                        href="<?= base_url('/categories/delete/' . $category['id']) ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Data kategori belum tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_pagination') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>