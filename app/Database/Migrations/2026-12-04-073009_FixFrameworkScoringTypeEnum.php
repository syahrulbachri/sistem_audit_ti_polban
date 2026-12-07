<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixFrameworkScoringTypeEnum extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        // 1. Standarkan ENUM ke Bahasa Inggris (konsisten dengan kode)
        //    Efek: 'biner'/'skala'/''' → '' ; 'gabungan' → 'gabungan' (aman)
        $forge->modifyColumn('frameworks', [
            'scoring_type' => [
                'type' => 'ENUM',
                'constraint' => ['binary', 'scale', 'gabungan'],
                'null' => true,
                'default' => null,
            ],
        ]);

        // 2. Pulihkan data lama yang jadi '' berdasarkan max_score
        //    max_score = 1  → binary (ISO, contoh biner)
        //    max_score > 1  → scale  (COBIT, contoh skala)
        //    max_score NULL → gabungan (cadangan, PIPK BLU sudah aman)
        $db->query("UPDATE frameworks SET scoring_type='binary' WHERE scoring_type='' AND max_score = 1");
        $db->query("UPDATE frameworks SET scoring_type='scale'  WHERE scoring_type='' AND max_score > 1");
        $db->query("UPDATE frameworks SET scoring_type='gabungan' WHERE scoring_type='' AND max_score IS NULL");
    }

    public function down()
    {
        // No-op. Ini migration perbaikan data; rollback ke kondisi korup tidak bermakna.
    }
}