<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLogoToWorkExperience extends Migration
{
    public function up()
    {
        $this->forge->addColumn('work_experience', [
            'logo' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('work_experience', 'logo');
    }
}
