<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    public function index()
    {
        return view('products/index', [
            'title'    => 'Products',
            'products' => model(ProductModel::class)->orderBy('product_id', 'DESC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('products/form', ['title' => 'New Product', 'product' => null]);
    }

    public function create()
    {
        $products = model(ProductModel::class);
        $data     = $this->productInput();

        if (! $products->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $products->errors());
        }

        return redirect()->to('/products')->with('message', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = model(ProductModel::class)->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('products/form', ['title' => 'Edit Product', 'product' => $product]);
    }

    public function update($id)
    {
        $products = model(ProductModel::class);
        if (! $products->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $products->update($id, $this->productInput())) {
            return redirect()->back()->withInput()->with('errors', $products->errors());
        }

        return redirect()->to('/products')->with('message', 'Product updated successfully.');
    }

    public function delete($id)
    {
        model(ProductModel::class)->delete($id);

        return redirect()->to('/products')->with('message', 'Product deleted.');
    }

    private function productInput(): array
    {
        return [
            'product_name' => $this->request->getPost('product_name'),
            'qty_in_stock' => $this->request->getPost('qty_in_stock'),
            'price'        => $this->request->getPost('price'),
        ];
    }
}
