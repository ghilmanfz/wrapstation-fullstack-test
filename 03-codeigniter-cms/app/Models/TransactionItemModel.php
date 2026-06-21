<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table         = 'transaction_items';
    protected $primaryKey    = 'item_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['transaction_id', 'product_id', 'qty'];
    protected $useTimestamps = true;

    public function forTransaction($transactionId): array
    {
        return $this->select('transaction_items.*, products.product_name, products.price')
            ->join('products', 'products.product_id = transaction_items.product_id')
            ->where('transaction_id', $transactionId)
            ->findAll();
    }
}
