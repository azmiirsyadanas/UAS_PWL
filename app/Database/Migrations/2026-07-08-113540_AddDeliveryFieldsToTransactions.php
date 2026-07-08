<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeliveryFieldsToTransactions extends Migration
{
    public function up()
    {
        // Tambah kolom data pengiriman yang belum ada di tabel.
        // Kolom ppn & total_bayar sudah ada dari migrasi pertama — tidak perlu ditambah lagi.
        $fields = [
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'id',
            ],
            'alamat' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'nama',
            ],
            'kelurahan' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'alamat',
            ],
            'layanan_pengiriman' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kelurahan',
            ],
            'ongkir' => [
                'type'    => 'DOUBLE',
                'null'    => false,
                'default' => 0.0,
                'after'   => 'layanan_pengiriman',
            ],
        ];

        $this->forge->addColumn('transactions', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transactions', ['nama', 'alamat', 'kelurahan', 'layanan_pengiriman', 'ongkir']);
    }
}
