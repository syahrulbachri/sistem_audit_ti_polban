<?php

   namespace App\Database\Migrations;

   use CodeIgniter\Database\Migration;

   class AddAuditeeRevisiSentAt extends Migration
   {
       public function up()
       {
           $this->forge->addColumn('audit_question_assignments', [
               'auditee_revisi_sent_at' => [
                   'type'       => 'DATETIME',
                   'null'       => true,
                   'after'      => 'revisi_rekomendasi' // Ditaruh setelah kolom revisi
               ],
           ]);
       }

       public function down()
       {
           $this->forge->dropColumn('audit_question_assignments', ['auditee_revisi_sent_at']);
       }
   }