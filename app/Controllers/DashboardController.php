<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    protected $transactionModel;
    protected $db;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->db = db_connect();
    }

    public function index()
    {
        $totalIncome = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'income')
            ->get()
            ->getRowArray()['amount'] ?? 0;

        $totalExpense = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'expense')
            ->get()
            ->getRowArray()['amount'] ?? 0;

        $balance = $totalIncome - $totalExpense;

        $totalTransactions = $this->transactionModel->countAllResults();

        $latestTransactions = $this->transactionModel
            ->select('transactions.*, categories.name as category_name')
            ->join('categories', 'categories.id = transactions.category_id')
            ->orderBy('transactions.transaction_date', 'DESC')
            ->limit(5)
            ->findAll();

        $monthlyData = $this->db->table('transactions')
            ->select("TO_CHAR(transaction_date, 'Mon') as month")
            ->select("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income")
            ->select("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            ->groupBy("TO_CHAR(transaction_date, 'Mon')")
            ->groupBy("EXTRACT(MONTH FROM transaction_date)")
            ->orderBy("EXTRACT(MONTH FROM transaction_date)", 'ASC')
            ->get()
            ->getResultArray();

        $chartLabels = array_column($monthlyData, 'month');
        $chartIncome = array_column($monthlyData, 'income');
        $chartExpense = array_column($monthlyData, 'expense');
        
        return view('dashboard/index', [
            'title' => 'Dashboard',
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'totalTransactions' => $totalTransactions,
            'latestTransactions' => $latestTransactions,
            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
        ]);
    }
}