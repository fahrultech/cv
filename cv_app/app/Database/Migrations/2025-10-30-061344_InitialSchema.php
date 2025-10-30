<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialSchema extends Migration
{
    public function up()
    {
        // Personal Details
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'title' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'location' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'email' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'mobile' => ['type' => 'VARCHAR', 'constraint' => '20'],
            'summary' => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('personal_details');

        // Work Experience
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'job_title' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'company_name' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'start_date' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'end_date' => ['type' => 'VARCHAR', 'constraint' => '50'],
            'location' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'description' => ['type' => 'TEXT'],
            'tech_stack' => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('work_experience');

        // Key Skills
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'category' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'skills' => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('key_skills');

        // Education
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'institution' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'degree' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'date_range' => ['type' => 'VARCHAR', 'constraint' => '50'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('education');
    }

    public function down()
    {
        $this->forge->dropTable('personal_details');
        $this->forge->dropTable('work_experience');
        $this->forge->dropTable('key_skills');
        $this->forge->dropTable('education');
    }
}
