<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Laporan Keuangan</h3>

<div class="card custom-card mb-4">
    <div class="card-header custom-card-header bg-dark text-white">
        Filter Laporan
    </div>

    <div class="card-body">
        <form action="<?= base_url('/reports') ?>" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input 
                        type="date" 
                        name="start_date" 
                        class="form-control"
                        value="<?= esc($startDate ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input 
                        type="date" 
                        name="end_date" 
                        class="form-control"
                        value="<?= esc($endDate ?? '') ?>"
                    >
                </div>

                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="<?= base_url('/reports') ?>" class="btn btn-secondary">
                        Reset
                    </a>

                    <a href="<?= base_url('/reports/export-pdf?start_date=' . ($startDate ?? '') . '&end_date=' . ($endDate ?? '')) ?>" 
                       class="btn btn-danger">
                        Export PDF
                    </a>

                    <a href="<?= base_url('/reports/export-excel?start_date=' . ($startDate ?? '') . '&end_date=' . ($endDate ?? '')) ?>" 
                       class="btn btn-success">
                        Export Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="dashboard-card bg-success text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Total Pemasukan</div>
            <h4 class="fw-bold mb-0">
                Rp <?= number_format($totalIncome, 0, ',', '.') ?>
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card bg-danger text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Total Pengeluaran</div>
            <h4 class="fw-bold mb-0">
                Rp <?= number_format($totalExpense, 0, ',', '.') ?>
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card bg-primary text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Saldo Akhir</div>
            <h4 class="fw-bold mb-0">
                Rp <?= number_format($balance, 0, ',', '.') ?>
            </h4>
        </div>
    </div>
</div>

<div class="card custom-card">
    <div class="card-header custom-card-header bg-dark text-white">
        Data Laporan Transaksi
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle custom-table mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Nominal</th>
                        <th class="text-center">Deskripsi</th>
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
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Data laporan belum tersedia.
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