<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Tambah Transaksi</h3>

<div class="card custom-card border-0">
    <div class="card-body">
        <form action="<?= base_url('/transactions/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select <?= session('errors.category_id') ? 'is-invalid' : '' ?>">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $category) : ?>
                        <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
                            <?= esc($category['name']) ?> - 
                            <?= $category['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">
                    <?= session('errors.category_id') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Transaksi</label>
                <select name="type" class="form-select <?= session('errors.type') ? 'is-invalid' : '' ?>">
                    <option value="">-- Pilih Jenis Transaksi --</option>
                    <option value="income" <?= old('type') === 'income' ? 'selected' : '' ?>>Pemasukan</option>
                    <option value="expense" <?= old('type') === 'expense' ? 'selected' : '' ?>>Pengeluaran</option>
                </select>
                <div class="invalid-feedback">
                    <?= session('errors.type') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal</label>
                <input type="number" name="amount" class="form-control <?= session('errors.amount') ? 'is-invalid' : '' ?>"
                    value="<?= old('amount') ?>" placeholder="Masukkan nominal">
                <div class="invalid-feedback">
                    <?= session('errors.amount') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Transaksi</label>
                <input type="date" name="transaction_date" class="form-control <?= session('errors.transaction_date') ? 'is-invalid' : '' ?>"
                    value="<?= old('transaction_date') ?>">
                <div class="invalid-feedback">
                    <?= session('errors.transaction_date') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi transaksi"><?= old('description') ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/transactions') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>