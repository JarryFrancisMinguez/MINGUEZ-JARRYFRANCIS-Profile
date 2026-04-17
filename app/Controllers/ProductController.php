<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Controller;

class ProductController extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // 3.2 Read (Index)
    public function index()
    {
        $data['products'] = $this->productModel->findAll();
        return view('products/index', $data);
    }

    // 3.1 Create (Form)
    public function create()
    {
        return view('products/create');
    }

    // 3.1 Create (Store)
    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'description' => 'required',
            'price' => 'required|decimal',
            'stock' => 'required|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->productModel->save($this->request->getPost());
        return redirect()->to('/products')->with('success', 'Product added successfully.');
    }

    // 3.3 Update (Edit Form)
    public function edit($id)
    {
        $data['product'] = $this->productModel->find($id);
        return view('products/edit', $data);
    }

    // 3.3 Update (Update Action)
    public function update($id)
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'description' => 'required',
            'price' => 'required|decimal',
            'stock' => 'required|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->productModel->update($id, $this->request->getPost());
        return redirect()->to('/products')->with('success', 'Product updated successfully.');
    }

    // 3.4 Delete (Hard-Delete)
    public function delete($id)
    {
        // Hard-delete: Removing the record permanently from the database
        $this->productModel->delete($id);
        return redirect()->to('/products')->with('success', 'Product deleted.');
    }
}