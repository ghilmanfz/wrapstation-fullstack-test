<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'transaction_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'payment_method'];
    protected $useTimestamps = true;

    public function listWithSummary(?int $limit = null): array
    {
        $this->select('transactions.*, users.name AS user_name,
                COUNT(transaction_items.item_id) AS item_count,
                COALESCE(SUM(transaction_items.qty * products.price), 0) AS total')
            ->join('users', 'users.user_id = transactions.user_id')
            ->join('transaction_items', 'transaction_items.transaction_id = transactions.transaction_id', 'left')
            ->join('products', 'products.product_id = transaction_items.product_id', 'left')
            ->groupBy('transactions.transaction_id')
            ->orderBy('transactions.transaction_id', 'DESC');

        return $limit ? $this->findAll($limit) : $this->findAll();
    }
}
