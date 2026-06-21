<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/index', [
            'title'         => 'Dashboard',
            'totalUsers'    => model(UserModel::class)->countAllResults(),
            'totalProducts' => model(ProductModel::class)->countAllResults(),
            'totalSales'    => model(TransactionModel::class)->countAllResults(),
            'lowStock'      => model(ProductModel::class)->where('qty_in_stock <=', 5)->orderBy('qty_in_stock', 'ASC')->findAll(),
            'recent'        => model(TransactionModel::class)->listWithSummary(5),
        ]);
    }
}
