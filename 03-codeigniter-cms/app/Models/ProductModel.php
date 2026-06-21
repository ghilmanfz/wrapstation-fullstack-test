<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'product_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_name', 'qty_in_stock', 'price'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'product_name' => 'required|min_length[2]|max_length[150]',
        'qty_in_stock' => 'required|is_natural',
        'price'        => 'required|numeric|greater_than_equal_to[0]',
    ];
}
