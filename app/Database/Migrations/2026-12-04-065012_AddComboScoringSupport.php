<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddComboScoringSupport extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();

        // ==========================================
        // 1. UPDATE TABEL frameworks
        // ==========================================
        
        $frameworkFields = $db->getFieldNames('frameworks');
        
        if (in_array('scoring_type', $frameworkFields)) {
            $forge->modifyColumn('frameworks', [
                'scoring_type' => [
                    'type' => 'ENUM',
                    'constraint' => ['biner', 'skala', 'gabungan'],
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }

        if (in_array('min_score', $frameworkFields)) {
            $forge->modifyColumn('frameworks', [
                'min_score' => [
                    'type' => 'INT',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }

        if (in_array('max_score', $frameworkFields)) {
            $forge->modifyColumn('frameworks', [
                'max_score' => [
                    'type' => 'INT',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }

        // ==========================================
        // 2. UPDATE TABEL audit_questions
        // ==========================================
        
        $questionFields = $db->getFieldNames('audit_questions');

        if (!in_array('scoring_type', $questionFields)) {
            $forge->addColumn('audit_questions', [
                'scoring_type' => [
                    'type' => 'ENUM',
                    'constraint' => ['biner', 'skala'],
                    'null' => true,
                    'default' => null,
                    'after' => 'framework',
                ],
            ]);
        }

        if (!in_array('score_min', $questionFields)) {
            $forge->addColumn('audit_questions', [
                'score_min' => [
                    'type' => 'INT',
                    'null' => true,
                    'default' => null,
                    'after' => 'scoring_type',
                ],
            ]);
        }

        if (!in_array('score_max', $questionFields)) {
            $forge->addColumn('audit_questions', [
                'score_max' => [
                    'type' => 'INT',
                    'null' => true,
                    'default' => null,
                    'after' => 'score_min',
                ],
            ]);
        }

        // ==========================================
        // 3. BUAT TABEL BARU question_scoring_options
        // ==========================================
        
        if (!$db->tableExists('question_scoring_options')) {
            // Deteksi tipe kolom id di audit_questions
            $idField = $db->getFieldData('audit_questions')['id'] ?? null;
            $questionIdType = 'INT';
            $questionIdConstraint = 11;
            $questionIdUnsigned = false;

            if ($idField) {
                $typeStr = strtoupper($idField->type);
                if (strpos($typeStr, 'BIGINT') !== false) {
                    $questionIdType = 'BIGINT';
                    $questionIdConstraint = 20;
                } elseif (strpos($typeStr, 'INT') !== false) {
                    $questionIdType = 'INT';
                    $questionIdConstraint = 11;
                }
                $questionIdUnsigned = !empty($idField->unsigned);
            }

            $forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'question_id' => [
                    'type' => $questionIdType,
                    'constraint' => $questionIdConstraint,
                    'unsigned' => $questionIdUnsigned,
                    'null' => false,
                ],
                'score_value' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => false,
                ],
                'label' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => false,
                ],
                'sort_order' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'default' => 0,
                ],
            ]);
            $forge->addKey('id', true);
            $forge->addKey('question_id');
            $forge->createTable('question_scoring_options');
        }

        // ==========================================
        // 4. UPDATE TABEL audits
        // ==========================================
        
        $auditFields = $db->getFieldNames('audits');

        if (!in_array('final_score_binary', $auditFields)) {
            $forge->addColumn('audits', [
                'final_score_binary' => [
                    'type' => 'DECIMAL',
                    'constraint' => '5,2',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }

        if (!in_array('final_score_maturity', $auditFields)) {
            $forge->addColumn('audits', [
                'final_score_maturity' => [
                    'type' => 'DECIMAL',
                    'constraint' => '5,2',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }
    }

    public function down()
    {
        $forge = \Config\Database::forge();

        $forge->dropColumn('audits', ['final_score_binary', 'final_score_maturity']);
        $forge->dropTable('question_scoring_options');
        $forge->dropColumn('audit_questions', ['scoring_type', 'score_min', 'score_max']);
    }
}