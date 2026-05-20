<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Data Transaksi</h3>

    <a href="<?= base_url('/transactions/create') ?>" class="btn btn-primary">
        Tambah Transaksi
    </a>
</div>

<form action="<?= base_url('/transactions') ?>" method="GET" class="mb-3">
    <div class="d-flex gap-2">
        <input 
            type="text" 
            name="search" 
            class="form-control search-input" 
            placeholder="Cari transaksi..."
            value="<?= esc($search ?? '') ?>"
        >

        <button class="btn btn-primary" type="submit">Cari</button>

        <a href="<?= base_url('/transactions') ?>" class="btn btn-secondary">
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
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Nominal</th>
                        <th class="text-center">Deskripsi</th>
                        <th class="text-center" width="170">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transactions)) : ?>
                        <?php $no = 1 + (10 * (($pager->getCurrentPage() ?? 1) - 1)); ?>

                        <?php foreach ($transactions as $transaction) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>

                                <td class="text-center">
                                    <?= date('d-m-Y', strtotime($transaction['transaction_date'])) ?>
                                </td>

                                <td><?= esc($transaction['category_name']) ?></td>

                                <td class="text-center">
                                    <?php if ($transaction['type'] === 'income') : ?>
                                        <span class="badge bg-success">Pemasukan</span>
                                    <?php else : ?>
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="currency-cell">
                                        <span class="currency-symbol">Rp</span>
                                        <span class="currency-value">
                                            <?= number_format($transaction['amount'], 0, ',', '.') ?>
                                        </span>
                                    </div>
                                </td>

                                <td><?= esc($transaction['description']) ?></td>

                                <td class="text-center">
                                    <a 
                                        href="<?= base_url('/transactions/edit/' . $transaction['id']) ?>" 
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <a 
                                        href="<?= base_url('/transactions/delete/' . $transaction['id']) ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                                    >
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Data transaksi belum tersedia.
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