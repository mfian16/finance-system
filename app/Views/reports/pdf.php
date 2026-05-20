<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        h2, h4 {
            text-align: center;
            margin: 0;
        }

        .summary {
            margin: 20px 0;
        }

        .summary p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background-color: #334155;
            color: #ffffff;
            padding: 8px;
            border: 1px solid #111827;
        }

        table td {
            padding: 7px;
            border: 1px solid #111827;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            color: #ffffff;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-income {
            background-color: #198754;
        }

        .badge-expense {
            background-color: #dc3545;
        }

        .currency-table {
            width: 100%;
            border-collapse: collapse;
        }

        .currency-table td {
            border: none;
            padding: 0;
        }

        .currency-symbol {
            width: 25px;
            text-align: left;
            color: #334155;
        }

        .currency-value {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Sistem Manajemen Keuangan Perusahaan</h2>
    <h4>Laporan Keuangan</h4>

    <div class="summary">
        <p><strong>Total Pemasukan:</strong> Rp <?= number_format($totalIncome, 0, ',', '.') ?></p>
        <p><strong>Total Pengeluaran:</strong> Rp <?= number_format($totalExpense, 0, ',', '.') ?></p>
        <p><strong>Saldo Akhir:</strong> Rp <?= number_format($balance, 0, ',', '.') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Nominal</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($transactions)) : ?>
                <?php $no = 1; ?>
                <?php foreach ($transactions as $transaction) : ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <?= date('d-m-Y', strtotime($transaction['transaction_date'])) ?>
                        </td>
                        <td><?= esc($transaction['category_name'] ?? '-') ?></td>
                        <td class="text-center">
                            <?php if ($transaction['type'] === 'income') : ?>
                                <span class="badge badge-income">Pemasukan</span>
                            <?php else : ?>
                                <span class="badge badge-expense">Pengeluaran</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <table class="currency-table">
                                <tr>
                                    <td class="currency-symbol">Rp</td>
                                    <td class="currency-value">
                                        <?= number_format($transaction['amount'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td><?= esc($transaction['description'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" class="text-center">
                        Data laporan tidak tersedia.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>