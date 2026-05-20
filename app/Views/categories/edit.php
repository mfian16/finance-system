<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Edit Kategori</h3>

<div class="card custom-card border-0">
    <div class="card-body">
        <form action="<?= base_url('/categories/update/' . $category['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                    value="<?= old('name', $category['name']) ?>"
                    placeholder="Masukkan nama kategori"
                >

                <div class="invalid-feedback">
                    <?= session('errors.name') ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kategori</label>
                <select 
                    name="type" 
                    class="form-control <?= session('errors.type') ? 'is-invalid' : '' ?>"
                >
                    <option value="">-- Pilih Jenis Kategori --</option>

                    <option value="income" <?= old('type', $category['type']) === 'income' ? 'selected' : '' ?>>
                        Pemasukan
                    </option>

                    <option value="expense" <?= old('type', $category['type']) === 'expense' ? 'selected' : '' ?>>
                        Pengeluaran
                    </option>
                </select>

                <div class="invalid-feedback">
                    <?= session('errors.type') ?>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= base_url('/categories') ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>