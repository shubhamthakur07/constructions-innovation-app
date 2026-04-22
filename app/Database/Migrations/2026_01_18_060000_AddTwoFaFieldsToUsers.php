<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTwoFaFieldsToUsers extends Migration
{
    public function up()
    {
        $fields = [
            'two_fa_code' => [
                'type' => 'VARCHAR',
                'constraint' => 6,
                'null' => true,
                'after' => 'two_fa_type',
            ],
            'two_fa_expiry' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'two_fa_code',
            ],
        ];
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'two_fa_code');
        $this->forge->dropColumn('users', 'two_fa_expiry');
    }
}
