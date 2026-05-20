<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $search = trim($this->request->getGet('search') ?? '');

        $builder = $this->categoryModel;

        if (!empty($search)) {
            $safeSearch = str_replace("'", "''", $search);

            $builder = $builder->groupStart()
                ->where("name ILIKE '%{$safeSearch}%'", null, false)
                ->orWhere("type ILIKE '%{$safeSearch}%'", null, false)
                ->orWhere("CASE 
                    WHEN type = 'income' THEN 'pemasukan'
                    WHEN type = 'expense' THEN 'pengeluaran'
                END ILIKE '%{$safeSearch}%'", null, false)
                ->groupEnd();
        }

        $data = [
            'title' => 'Kategori',
            'categories' => $builder->orderBy('id', 'DESC')->paginate(10),
            'pager' => $this->categoryModel->pager,
            'search' => $search,
        ];

        return view('categories/index', $data);
    }

    public function create()
    {
        return view('categories/create', [
            'title' => 'Tambah Kategori'
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.'
                ]
            ],
            'type' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis kategori wajib dipilih.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->save([
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->to('/categories')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('categories/edit', [
            'title' => 'Edit Kategori',
            'category' => $category,
        ]);
    }

    public function update($id)
    {
        $rules = [
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.'
                ]
            ],
            'type' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis kategori wajib dipilih.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->to('/categories')
            ->with('success', 'Kategori berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);

        return redirect()->to('/categories')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}