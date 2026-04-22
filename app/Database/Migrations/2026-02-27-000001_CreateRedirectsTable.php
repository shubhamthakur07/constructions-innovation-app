<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRedirectsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'source_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'target_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => false,
            ],
            'redirect_type' => [
                'type'       => 'SMALLINT',
                'unsigned'   => true,
                'null'       => false,
                'default'    => 301,
            ],
            'is_active' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'null'    => false,
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('source_url');
        $this->forge->addKey('is_active');

        $this->forge->createTable('redirects');
    }

    public function down()
    {
        $this->forge->dropTable('redirects', true);
    }
}
