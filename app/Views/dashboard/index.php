<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<h3 class="fw-bold mb-4">Dashboard</h3>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="dashboard-card bg-success text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Total Pemasukan</div>
            <h5 class="fw-bold mb-0">
                Rp <?= number_format($totalIncome, 0, ',', '.') ?>
            </h5>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-danger text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Total Pengeluaran</div>
            <h5 class="fw-bold mb-0">
                Rp <?= number_format($totalExpense, 0, ',', '.') ?>
            </h5>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-primary text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Saldo Akhir</div>
            <h5 class="fw-bold mb-0">
                Rp <?= number_format($balance, 0, ',', '.') ?>
            </h5>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card bg-dark text-white p-3 shadow-sm">
            <div class="fw-bold mb-2">Total Transaksi</div>
            <h5 class="fw-bold mb-0">
                <?= $totalTransactions ?>
            </h5>
        </div>
    </div>
</div>

<div class="card custom-card mb-4">
    <div class="card-header custom-card-header bg-dark text-white">
        Grafik Keuangan
    </div>
    
    <div class="card-body" style="height: 420px;">
        <canvas id="financeChart" height="100" 
                data-labels='<?= json_encode($chartLabels) ?>'
                data-income='<?= json_encode($chartIncome) ?>'
                data-expense='<?= json_encode($chartExpense) ?>'>
        </canvas>
    </div>
</div>

<div class="card custom-card">
    <div class="card-header custom-card-header bg-dark text-white">
        Transaksi Terbaru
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
                    <?php if (!empty($latestTransactions)) : ?>
                        <?php $no = 1; ?>

                        <?php foreach ($latestTransactions as $transaction) : ?>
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
                                Data transaksi belum tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>