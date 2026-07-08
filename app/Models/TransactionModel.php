<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table      = 'transactions';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'nama',
        'alamat',
        'kelurahan',
        'layanan_pengiriman',
        'ongkir',
        'total_harga',
        'biaya_jasa',
        'ppn',
        'voucher_code',
        'diskon_voucher',
        'free_mouse',
        'subtotal',
        'total_bayar',
        'created_at',
    ];

    protected $useTimestamps = false; // We will set created_at manually during checkout
}
