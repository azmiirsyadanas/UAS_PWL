<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPpnAndTotalBayarToTransactions extends Migration
{
    public function up()
    {
        $fields = [
            'ppn' => [
                'type'    => 'DOUBLE',
                'null'    => false,
                'default' => 0.0,
                'after'   => 'biaya_jasa',
            ],
            'total_bayar' => [
                'type'    => 'DOUBLE',
                'null'    => false,
                'default' => 0.0,
                'after'   => 'subtotal',
            ],
        ];

        $this->forge->addColumn('transactions', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transactions', ['ppn', 'total_bayar']);
    }
}
