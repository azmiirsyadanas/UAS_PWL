<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\TransactionItemModel;

class Home extends BaseController
{
    protected $transactionModel;
    protected $transactionItemModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->transactionItemModel = new TransactionItemModel();
    }

    public function index(): string
    {
        // Ambil semua transaksi diurutkan dari yang terbaru
        $transactions = $this->transactionModel->orderBy('id', 'DESC')->findAll();

        // Ambil item untuk setiap transaksi
        foreach ($transactions as &$tx) {
            $tx['items'] = $this->transactionItemModel->where('transaction_id', $tx['id'])->findAll();
        }

        $data = [
            'transactions' => $transactions
        ];

        return view('v_home', $data);
    }
}
