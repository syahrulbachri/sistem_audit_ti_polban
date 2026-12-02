<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterEvidenceFilenameToText extends Migration
{
    public function up()
    {
        $fields = [
            'evidence_filename' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ];

        $this->forge->modifyColumn('audit_question_assignments', $fields);
    }

    public function down()
    {
        $fields = [
            'evidence_filename' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ];

        $this->forge->modifyColumn('audit_question_assignments', $fields);
    }
}