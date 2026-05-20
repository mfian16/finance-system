<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $search = trim($this->request->getGet('search'));

        $builder = $this->transactionModel
            ->select('transactions.*, categories.name as category_name, users.name as user_name')
            ->join('categories', 'categories.id = transactions.category_id')
            ->join('users', 'users.id = transactions.user_id');

        if (!empty($search)) {
            $builder->groupStart()
                ->where("categories.name ILIKE '%" . $search . "%'", null, false)
                ->orWhere("transactions.type ILIKE '%" . $search . "%'", null, false)
                ->orWhere("transactions.description ILIKE '%" . $search . "%'", null, false)
                ->orWhere("CAST(transactions.amount AS TEXT) ILIKE '%" . $search . "%'", null, false)
                ->orWhere("CAST(transactions.transaction_date AS TEXT) ILIKE '%" . $search . "%'", null, false)
                ->orWhere("CASE 
                    WHEN transactions.type = 'income' THEN 'pemasukan'
                    WHEN transactions.type = 'expense' THEN 'pengeluaran'
                END ILIKE '%" . $search . "%'", null, false)
                ->groupEnd();
        }

        return view('transactions/index', [
            'title' => 'Transaksi',
            'transactions' => $builder
                ->orderBy('transaction_date', 'DESC')
                ->paginate(10),
            'pager' => $this->transactionModel->pager,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('transactions/create', [
            'title' => 'Tambah Transaksi',
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kategori wajib dipilih.'
                ]
            ],
            'type' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis transaksi wajib dipilih.'
                ]
            ],
            'amount' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Nominal wajib diisi.',
                    'numeric' => 'Nominal harus berupa angka.'
                ]
            ],
            'transaction_date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal transaksi wajib diisi.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->transactionModel->save([
            'category_id' => $this->request->getPost('category_id'),
            'user_id' => session()->get('user_id'),
            'type' => $this->request->getPost('type'),
            'amount' => $this->request->getPost('amount'),
            'description' => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date'),
        ]);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (!$transaction) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('transactions/edit', [
            'title' => 'Edit Transaksi',
            'transaction' => $transaction,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'category_id' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kategori wajib dipilih.'
                ]
            ],
            'type' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis transaksi wajib dipilih.'
                ]
            ],
            'amount' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Nominal wajib diisi.',
                    'numeric' => 'Nominal harus berupa angka.'
                ]
            ],
            'transaction_date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal transaksi wajib diisi.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->transactionModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'type' => $this->request->getPost('type'),
            'amount' => $this->request->getPost('amount'),
            'description' => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date'),
        ]);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->transactionModel->delete($id);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil dihapus.');
    }
}