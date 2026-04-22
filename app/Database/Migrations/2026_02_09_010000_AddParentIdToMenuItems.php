<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddParentIdToMenuItems extends Migration
{
    public function up()
    {
        $this->forge->addColumn('menu_items', [
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'after'      => 'id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('menu_items', 'parent_id');
    }
}
