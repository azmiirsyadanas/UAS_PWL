<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        // 1. Create transactions table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'total_harga' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'biaya_jasa' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'voucher_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'diskon_voucher' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'free_mouse' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'subtotal' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'created_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transactions', true);

        // 2. Create transaction_items table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transaction_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'nama_barang' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            'jumlah' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
            ],
            'harga' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
            'total' => [
                'type'       => 'DOUBLE',
                'null'       => false,
                'default'    => 0.0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('transaction_id', 'transactions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transaction_items', true);
    }

    public function down()
    {
        $this->forge->dropTable('transaction_items', true);
        $this->forge->dropTable('transactions', true);
    }
}
