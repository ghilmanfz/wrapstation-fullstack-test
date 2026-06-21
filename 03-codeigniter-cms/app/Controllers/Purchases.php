<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionItemModel;
use App\Models\TransactionModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Purchases extends BaseController
{
    public function index()
    {
        return view('purchases/index', [
            'title'     => 'Purchases',
            'purchases' => model(TransactionModel::class)->listWithSummary(),
        ]);
    }

    public function new()
    {
        return view('purchases/form', $this->formData(null, []));
    }

    public function create()
    {
        $userId  = $this->request->getPost('user_id');
        $payment = $this->request->getPost('payment_method');
        $items   = $this->collectItems();

        $errors = $this->validateHeaderAndStock($userId, $payment, $items);
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db           = Database::connect();
        $transactions = model(TransactionModel::class);
        $itemModel    = model(TransactionItemModel::class);
        $products     = model(ProductModel::class);

        $db->transStart();
        $txnId = $transactions->insert(['user_id' => $userId, 'payment_method' => $payment]);
        if ($txnId) {
            foreach ($items as $pid => $qty) {
                $itemModel->insert(['transaction_id' => $txnId, 'product_id' => $pid, 'qty' => $qty]);
                $this->addStock($products, $pid, -$qty);
            }
        }
        $db->transComplete();

        if (! $txnId || $db->transStatus() === false) {
            return redirect()->back()->withInput()->with('errors', ['Failed to save the purchase.']);
        }
        return redirect()->to('/purchases')->with('message', 'Purchase ' . $this->code($txnId) . ' recorded.');
    }

    public function edit($id)
    {
        $transaction = model(TransactionModel::class)->find($id);
        if (! $transaction) {
            throw PageNotFoundException::forPageNotFound();
        }
        $items = model(TransactionItemModel::class)->forTransaction($id);

        return view('purchases/form', $this->formData($transaction, $items));
    }

    public function update($id)
    {
        $transactions = model(TransactionModel::class);
        if (! $transactions->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $userId  = $this->request->getPost('user_id');
        $payment = $this->request->getPost('payment_method');
        $items   = $this->collectItems();

        $db        = Database::connect();
        $itemModel = model(TransactionItemModel::class);
        $products  = model(ProductModel::class);

        $db->transBegin();

        foreach ($itemModel->where('transaction_id', $id)->findAll() as $old) {
            $this->addStock($products, (int) $old['product_id'], (int) $old['qty']);
        }

        $errors = $this->validateHeaderAndStock($userId, $payment, $items);
        if ($errors) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $itemModel->where('transaction_id', $id)->delete();
        $transactions->update($id, ['user_id' => $userId, 'payment_method' => $payment]);
        foreach ($items as $pid => $qty) {
            $itemModel->insert(['transaction_id' => $id, 'product_id' => $pid, 'qty' => $qty]);
            $this->addStock($products, $pid, -$qty);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['Failed to update the purchase.']);
        }
        $db->transCommit();
        return redirect()->to('/purchases')->with('message', 'Purchase ' . $this->code($id) . ' updated.');
    }

    public function show($id)
    {
        $transaction = model(TransactionModel::class)
            ->select('transactions.*, users.name AS user_name')
            ->join('users', 'users.user_id = transactions.user_id')
            ->find($id);
        if (! $transaction) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('purchases/show', [
            'title'       => 'Purchase ' . $this->code($id),
            'code'        => $this->code($id),
            'transaction' => $transaction,
            'items'       => model(TransactionItemModel::class)->forTransaction($id),
        ]);
    }

    public function delete($id)
    {
        $db        = Database::connect();
        $itemModel = model(TransactionItemModel::class);
        $products  = model(ProductModel::class);

        $db->transStart();
        foreach ($itemModel->where('transaction_id', $id)->findAll() as $item) {
            $this->addStock($products, (int) $item['product_id'], (int) $item['qty']);
        }
        model(TransactionModel::class)->delete($id);
        $db->transComplete();

        return redirect()->to('/purchases')->with('message', 'Purchase ' . $this->code($id) . ' cancelled, stock restored.');
    }

    private function formData(?array $transaction, array $items): array
    {
        return [
            'title'       => $transaction ? 'Edit Purchase' : 'New Purchase',
            'transaction' => $transaction,
            'items'       => $items,
            'users'       => model(UserModel::class)->orderBy('name', 'ASC')->findAll(),
            'products'    => model(ProductModel::class)->orderBy('product_name', 'ASC')->findAll(),
        ];
    }

    private function collectItems(): array
    {
        $productIds = (array) $this->request->getPost('product_id');
        $qtys       = (array) $this->request->getPost('qty');
        $items      = [];
        foreach ($productIds as $i => $pid) {
            $pid = (int) $pid;
            $qty = (int) ($qtys[$i] ?? 0);
            if ($pid > 0 && $qty > 0) {
                $items[$pid] = ($items[$pid] ?? 0) + $qty;
            }
        }
        return $items;
    }

    private function validateHeaderAndStock($userId, $payment, array $items): array
    {
        $errors   = [];
        $products = model(ProductModel::class);

        if (! model(UserModel::class)->find($userId)) {
            $errors[] = 'Please select a valid customer.';
        }
        if (! in_array($payment, ['Cash', 'Transfer', 'QRIS', 'Debit', 'Credit Card'], true)) {
            $errors[] = 'Please select a payment method.';
        }
        if (empty($items)) {
            $errors[] = 'Add at least one product with a quantity.';
        }
        foreach ($items as $pid => $qty) {
            $product = $products->find($pid);
            if (! $product) {
                $errors[] = 'One of the selected products no longer exists.';
            } elseif ($qty > (int) $product['qty_in_stock']) {
                $errors[] = "Not enough stock for {$product['product_name']} (available {$product['qty_in_stock']}).";
            }
        }
        return $errors;
    }

    private function addStock(ProductModel $products, int $pid, int $delta): void
    {
        $product = $products->find($pid);
        if ($product) {
            $products->update($pid, ['qty_in_stock' => (int) $product['qty_in_stock'] + $delta]);
        }
    }

    private function code($id): string
    {
        return 'TRX-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }
}
