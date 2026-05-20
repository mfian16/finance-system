<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $transactions = [

            [
                'user_id' => 1,
                'category_id' => 1,
                'type' => 'income',
                'amount' => 5000000,
                'description' => 'Penjualan Januari',
                'transaction_date' => '2026-01-10',
            ],

            [
                'user_id' => 1,
                'category_id' => 3,
                'type' => 'expense',
                'amount' => 2000000,
                'description' => 'Gaji Karyawan Januari',
                'transaction_date' => '2026-01-15',
            ],

            [
                'user_id' => 1,
                'category_id' => 2,
                'type' => 'income',
                'amount' => 6500000,
                'description' => 'Jasa Konsultasi Februari',
                'transaction_date' => '2026-02-12',
            ],

            [
                'user_id' => 1,
                'category_id' => 4,
                'type' => 'expense',
                'amount' => 800000,
                'description' => 'Pembayaran Listrik',
                'transaction_date' => '2026-02-18',
            ],

            [
                'user_id' => 1,
                'category_id' => 1,
                'type' => 'income',
                'amount' => 7000000,
                'description' => 'Penjualan Maret',
                'transaction_date' => '2026-03-09',
            ],

            [
                'user_id' => 1,
                'category_id' => 5,
                'type' => 'expense',
                'amount' => 600000,
                'description' => 'Pembayaran Internet',
                'transaction_date' => '2026-03-11',
            ],

            [
                'user_id' => 1,
                'category_id' => 2,
                'type' => 'income',
                'amount' => 8500000,
                'description' => 'Jasa Konsultasi April',
                'transaction_date' => '2026-04-05',
            ],

            [
                'user_id' => 1,
                'category_id' => 6,
                'type' => 'expense',
                'amount' => 2500000,
                'description' => 'Pembelian Alat Kantor',
                'transaction_date' => '2026-04-17',
            ],

            [
                'user_id' => 1,
                'category_id' => 1,
                'type' => 'income',
                'amount' => 9000000,
                'description' => 'Penjualan Mei',
                'transaction_date' => '2026-05-08',
            ],

            [
                'user_id' => 1,
                'category_id' => 3,
                'type' => 'expense',
                'amount' => 3000000,
                'description' => 'Gaji Karyawan Mei',
                'transaction_date' => '2026-05-19',
            ],
        ];

        $this->db->table('transactions')->insertBatch($transactions);
    }
}