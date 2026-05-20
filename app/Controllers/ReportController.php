<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReportController extends BaseController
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
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $builder = $this->transactionModel
            ->select('transactions.*, categories.name as category_name')
            ->join('categories', 'categories.id = transactions.category_id');

        if ($startDate && $endDate) {
            $builder->where('transactions.transaction_date >=', $startDate)
                    ->where('transactions.transaction_date <=', $endDate);
        }

        $totalIncomeBuilder = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'income');

        $totalExpenseBuilder = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'expense');

        if ($startDate && $endDate) {
            $totalIncomeBuilder->where('transaction_date >=', $startDate)
                               ->where('transaction_date <=', $endDate);

            $totalExpenseBuilder->where('transaction_date >=', $startDate)
                                ->where('transaction_date <=', $endDate);
        }

        $totalIncome = $totalIncomeBuilder->get()->getRowArray()['amount'] ?? 0;
        $totalExpense = $totalExpenseBuilder->get()->getRowArray()['amount'] ?? 0;
        $balance = $totalIncome - $totalExpense;

        return view('reports/index', [
            'title' => 'Laporan Keuangan',
            'transactions' => $builder
                ->orderBy('transactions.transaction_date', 'ASC')
                ->paginate(10),
            'pager' => $this->transactionModel->pager,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
        ]);
    }

    public function exportPdf()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $builder = $this->transactionModel
            ->select('transactions.*, categories.name as category_name')
            ->join('categories', 'categories.id = transactions.category_id');

        if ($startDate && $endDate) {
            $builder->where('transactions.transaction_date >=', $startDate)
                    ->where('transactions.transaction_date <=', $endDate);
        }

        $transactions = $builder
            ->orderBy('transactions.transaction_date', 'ASC')
            ->findAll();

        $totalIncomeBuilder = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'income');

        $totalExpenseBuilder = $this->db->table('transactions')
            ->selectSum('amount')
            ->where('type', 'expense');

        if ($startDate && $endDate) {
            $totalIncomeBuilder->where('transaction_date >=', $startDate)
                               ->where('transaction_date <=', $endDate);

            $totalExpenseBuilder->where('transaction_date >=', $startDate)
                                ->where('transaction_date <=', $endDate);
        }

        $totalIncome = $totalIncomeBuilder->get()->getRowArray()['amount'] ?? 0;
        $totalExpense = $totalExpenseBuilder->get()->getRowArray()['amount'] ?? 0;
        $balance = $totalIncome - $totalExpense;

        $html = view('reports/pdf', [
            'transactions' => $transactions,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
        ]);

        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream('laporan-keuangan.pdf', [
            'Attachment' => false
        ]);
    }

    public function exportExcel()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $builder = $this->transactionModel
            ->select('transactions.*, categories.name as category_name')
            ->join('categories', 'categories.id = transactions.category_id');

        if ($startDate && $endDate) {
            $builder->where('transactions.transaction_date >=', $startDate)
                    ->where('transactions.transaction_date <=', $endDate);
        }

        $transactions = $builder
            ->orderBy('transactions.transaction_date', 'ASC')
            ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Keuangan');

        // Judul
        $sheet->setCellValue('A1', 'Sistem Manajemen Keuangan Perusahaan');
        $sheet->mergeCells('A1:F1');

        $sheet->setCellValue('A2', 'Laporan Keuangan');
        $sheet->mergeCells('A2:F2');

        // Header tabel
        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Tanggal');
        $sheet->setCellValue('C4', 'Kategori');
        $sheet->setCellValue('D4', 'Jenis');
        $sheet->setCellValue('E4', 'Nominal');
        $sheet->setCellValue('F4', 'Deskripsi');

        $row = 5;
        $no = 1;

        foreach ($transactions as $transaction) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d-m-Y', strtotime($transaction['transaction_date'])));
            $sheet->setCellValue('C' . $row, $transaction['category_name']);
            $sheet->setCellValue('D' . $row, $transaction['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran');
                if ($transaction['type'] === 'income') {
                    $sheet->getStyle('D' . $row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('198754');
                } else {
                    $sheet->getStyle('D' . $row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('DC3545');
                }
            $sheet->getStyle('D' . $row)->getFont()->getColor()->setARGB('FFFFFF');
            $sheet->getStyle('D' . $row)->getFont()->setBold(true);

            $sheet->getStyle('D' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('E' . $row, (float) $transaction['amount']);
            $sheet->setCellValue('F' . $row, $transaction['description']);
            $row++;
        }

        $lastRow = $row - 1;

        // Judul
        $sheet->getStyle('A1:F2')->getFont()->setBold(true);
        $sheet->getStyle('A1:F2')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Header
        $sheet->getStyle('A4:F4')->getFont()->setBold(true);
        $sheet->getStyle('A4:F4')->getFont()->getColor()->setARGB('FFFFFF');
        $sheet->getStyle('A4:F4')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('475569');

        $sheet->getStyle('A4:F4')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Border
        $sheet->getStyle('A4:F' . $lastRow)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Alignment isi
        $sheet->getStyle('A5:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B5:B' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D5:D' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Format nominal seperti: Rp        5,000,000
        $sheet->getStyle('E5:E' . $lastRow)
            ->getNumberFormat()
            ->setFormatCode('_-"Rp"* #,##0_-');

        // Lebar kolom
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(14);
        $sheet->getColumnDimension('C')->setWidth(24);
        $sheet->getColumnDimension('D')->setWidth(16);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(30);

        $filename = 'laporan-keuangan.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}