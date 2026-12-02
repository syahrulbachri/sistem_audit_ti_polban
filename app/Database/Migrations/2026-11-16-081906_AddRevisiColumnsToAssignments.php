<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRevisiColumnsToAssignments extends Migration
{
    public function up()
    {
        $this->forge->addColumn('audit_question_assignments', [
            'revisi_deskripsi'  => ['type' => 'TEXT', 'null' => true, 'after' => 'needs_revision'],
            'revisi_rekomendasi' => ['type' => 'TEXT', 'null' => true, 'after' => 'revisi_deskripsi'],
        ]);
    }
    public function down()
    {
        $this->forge->dropColumn('audit_question_assignments', ['revisi_deskripsi', 'revisi_rekomendasi']);
    }
}
