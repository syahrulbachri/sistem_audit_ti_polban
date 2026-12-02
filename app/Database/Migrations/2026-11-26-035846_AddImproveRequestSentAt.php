<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImproveRequestSentAt extends Migration
{
    public function up()
    {
        $this->forge->addColumn('audit_question_assignments', [
            'improve_request_sent_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'auditee_revisi_sent_at' // Taruh setelah kolom revisi biasa
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('audit_question_assignments', ['improve_request_sent_at']);
    }
}