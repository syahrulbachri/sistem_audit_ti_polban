<?php

namespace App\Controllers\Auditee;

use App\Controllers\BaseController;

class DashboardAuditeeController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditee') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('id');

        // 1. Tugas aktif
        $audits = $db->table('audits')
            ->select('audits.*, users.fullname as auditor_name, COUNT(aqa.id) as total_questions,
              SUM(CASE WHEN aqa.answer IS NOT NULL AND aqa.answer != "" THEN 1 ELSE 0 END) as answered_count')
            ->join('users', 'users.id = audits.created_by_auditor', 'left')
            ->join('audit_question_assignments as aqa', 'aqa.audit_id = audits.id', 'left')
            ->where('audits.auditee_id', $userId)
            ->where('audits.status !=', 'selesai')
            ->groupBy('audits.id')
            ->orderBy('audits.deadline', 'ASC')
            ->get()->getResult();

        // 2. Cari semua temuan/revisi aktif milik auditee (✅ MENGGUNAKAN LOGIKA BARU)
        $temuanRows = $db->table('temuans')
            ->select('temuans.audit_id, temuans.status as t_status, aqa.auditee_revisi_sent_at, audits.title')
            ->join('audits', 'audits.id = temuans.audit_id')
            ->join('audit_question_assignments as aqa', 'aqa.question_id = temuans.question_id AND aqa.audit_id = temuans.audit_id', 'left')
            ->where('audits.auditee_id', $userId)
            ->get()->getResult();

        $rtlMap = [];
        $revisiMap = [];
        $waitingMap = [];

        foreach ($temuanRows as $t) {
            // ✅ LOGIKA BARU: Cek apakah auditee sudah mengirim revisi atau belum
            $sudahRevisi = !empty($t->auditee_revisi_sent_at);

            if (!$sudahRevisi) {
                // Belum revisi: Perlu tindakan dari auditee (Revisi Mandiri)
                if (!isset($revisiMap[$t->audit_id])) {
                    $revisiMap[$t->audit_id] = (object) ['id' => $t->audit_id, 'title' => $t->title, 'jumlah_revisi' => 0];
                }
                $revisiMap[$t->audit_id]->jumlah_revisi++;
            } else {
                // Sudah revisi: Menunggu penilaian ulang auditor
                if (!isset($waitingMap[$t->audit_id])) {
                    $waitingMap[$t->audit_id] = (object) ['id' => $t->audit_id, 'title' => $t->title, 'jumlah_menunggu' => 0];
                }
                $waitingMap[$t->audit_id]->jumlah_menunggu++;
            }
        }

        return view('auditee/dashboard', [
            'title' => 'Dashboard Auditee - Sistem Audit IT POLBAN',
            'page_title' => 'Tugas Audit Saya',
            'audits' => $audits,
            'rtlAudits' => array_values($rtlMap),
            'revisiAudits' => array_values($revisiMap),
            'waitingAudits' => array_values($waitingMap)
        ]);
    }

    // ==========================================
    // HALAMAN DETAIL AUDIT (VERSIAUDITEE)
    // Meniru tampilan detail auditor + warna kuning untuk revisi
    // ==========================================
    public function detail(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditee') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('id');

        // 1. Ambil data audit (milik auditee ini saja)
        $audit = $db->table('audits')
            ->select('audits.*, 
                     periodes.nama_periode, 
                     auditor.fullname as auditor_name, 
                     auditee.fullname as auditee_name')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditor', 'auditor.id = audits.created_by_auditor', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->where('audits.id', $id)
            ->where('audits.auditee_id', $userId)   // ✅ Jaminan kepemilikan
            ->get()->getRow();

        if (!$audit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // 2. Ambil daftar pertanyaan + jawaban + nilai + status revisi/improve
        $questions = $db->table('audit_question_assignments as aqa')
            ->select('aqa.id as assignment_id,
                     aqa.answer,
                     aqa.score,
                     aqa.note,
                     aqa.evidence_filename,
                     aqa.evidence_uploaded_at,
                     aqa.needs_revision,
                     aqa.is_improve_request,
                     aqa.auditee_revisi_sent_at,
                     aqa.improve_request_sent_at,
                     aqa.revisi_deskripsi,
                     aqa.revisi_rekomendasi,
                     aq.id as question_id,
                     aq.question_text,
                     aq.clause_code,
                     aq.framework')
            ->join('audit_questions as aq', 'aq.id = aqa.question_id')
            ->where('aqa.audit_id', $id)
            ->orderBy('aq.clause_code', 'ASC')
            ->get()->getResult();

        // 3. Info framework (untuk deteksi nilai sempurna & format skor)
        $fw = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
        $maxScore = $fw ? (int) $fw->max_score : 1;
        $isBinary = $fw && $fw->scoring_type === 'binary';
        $fwIsCombo = ($fw && $fw->scoring_type === 'gabungan'); // ✅ BARU

        // ✅ BARU: Load framework options (fallback) + scoring per soal
        $frameworkOptions = $db->table('framework_options')
            ->select('score_value, label, description')
            ->where('framework_id', function ($subQuery) use ($db, $audit) {
                $subQuery->select('id')->from('frameworks')->where('nama', $audit->framework);
            })
            ->orderBy('sort_order', 'ASC')->get()->getResult();

        $optionsArray = [];
        foreach ($frameworkOptions as $opt) {
            $optionsArray[$opt->score_value] = $opt;
        }

        foreach ($questions as $q) {
            $qInfo = $db->table('audit_questions')
                ->select('scoring_type, score_min, score_max')
                ->where('id', $q->question_id)
                ->get()->getRow();

            $q->q_scoring_type = $qInfo->scoring_type ?? null;
            $q->q_score_min = $qInfo->score_min ?? null;
            $q->q_score_max = $qInfo->score_max ?? null;

            // ✅ Guard: kalau gabungan tapi score_max NULL, set default aman
            if ($fwIsCombo && $q->q_score_max === null) {
                $q->q_score_max = ($q->q_scoring_type === 'biner') ? 1 : 5;
            }

            // Load custom labels
            $customOptions = $db->table('question_scoring_options')
                ->where('question_id', $q->question_id)
                ->orderBy('sort_order', 'ASC')->get()->getResult();

            if (!empty($customOptions)) {
                $q->scoring_options = [];
                foreach ($customOptions as $opt) {
                    $q->scoring_options[$opt->score_value] = (object)[
                        'score_value' => $opt->score_value,
                        'label'       => $opt->label,
                        'description' => null,
                    ];
                }
            } else {
                $q->scoring_options = $optionsArray;
                if (
                    empty($q->scoring_options) && $fwIsCombo
                    && $q->q_score_min !== null && $q->q_score_max !== null
                ) {
                    $q->scoring_options = [];
                    for ($v = (int) $q->q_score_min; $v <= (int) $q->q_score_max; $v++) {
                        $q->scoring_options[$v] = (object)[
                            'score_value' => $v,
                            'label'       => "Level $v",
                            'description' => null,
                        ];
                    }
                }
            }
        }

        // 4. Hitung progres jawaban
        $totalQuestions = count($questions);
        $answeredCount = 0;
        foreach ($questions as $q) {
            if (!empty($q->answer)) $answeredCount++;
        }

        // 5. Cek deadline (berlaku sampai akhir hari)
        $deadline = strtotime($audit->deadline . ' 23:59:59');
        $isPastDeadline = (time() > $deadline);

        return view('auditee/detail', [
            'title'          => 'Detail Audit - Sistem Audit IT POLBAN',
            'page_title'     => 'Detail Audit',
            'audit'          => $audit,
            'questions'      => $questions,
            'maxScore'       => $maxScore,
            'isBinary'       => $isBinary,
            'totalQuestions' => $totalQuestions,
            'answeredCount'  => $answeredCount,
            'isPastDeadline' => $isPastDeadline,
            'fwIsCombo'          => $fwIsCombo,           
            'finalScoreBinary'   => $audit->final_score_binary ?? null, 
            'finalScoreMaturity' => $audit->final_score_maturity ?? null,
        ]);
    }

    // ===== HALAMAN DAFTAR AUDIT =====
    public function daftarAudit()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditee') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $search = trim((string) $this->request->getGet('q'));
        $fStatus = $this->request->getGet('status') ?? 'semua';

        $query = $db->table('audits')
            ->select('audits.*, users.fullname as auditor_name,
                COUNT(aqa.id) as total_questions,
                SUM(CASE WHEN aqa.answer IS NOT NULL AND aqa.answer != "" THEN 1 ELSE 0 END) as answered_count')
            ->join('users', 'users.id = audits.created_by_auditor', 'left')
            ->join('audit_question_assignments as aqa', 'aqa.audit_id = audits.id', 'left')
            ->where('audits.auditee_id', $userId)
            ->groupBy('audits.id')
            ->orderBy('audits.deadline', 'ASC');

        if ($search !== '') $query->like('audits.title', $search);
        if ($fStatus !== 'semua') $query->where('audits.status', $fStatus);

        $audits = $query->get()->getResult();

        foreach ($audits as $a) {
            // ✅ LOGIKA BARU: Hitung berdasarkan auditee_revisi_sent_at
            $temuans = $db->table('temuans')
                ->select('temuans.id, aqa.auditee_revisi_sent_at')
                ->join('audit_question_assignments as aqa', 'aqa.question_id = temuans.question_id AND aqa.audit_id = temuans.audit_id', 'left')
                ->where('temuans.audit_id', $a->id)
                ->get()->getResult();

            $revisi = 0;
            $menunggu = 0;

            foreach ($temuans as $x) {
                if (empty($x->auditee_revisi_sent_at)) {
                    $revisi++; // Belum direvisi
                } else {
                    $menunggu++; // Sudah direvisi, menunggu auditor
                }
            }

            $a->need_revisi = $revisi;
            $a->waiting = $menunggu;
            $a->progress = ((int) $a->total_questions > 0)
                ? (int) round(((int) $a->answered_count / (int) $a->total_questions) * 100)
                : 0;
        }

        return view('auditee/daftar_audit', [
            'title' => 'Daftar Audit Saya - Sistem Audit IT POLBAN',
            'page_title' => 'Daftar Audit Saya',
            'audits' => $audits,
            'search' => $search,
            'fStatus' => $fStatus,
        ]);
    }

    public function riwayat()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditee') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        $riwayat = $db->table('audits')
            ->select('audits.*, users.fullname as auditor_name')
            ->join('users', 'users.id = audits.created_by_auditor', 'left')
            ->where('audits.auditee_id', $userId)
            ->where('audits.status', 'selesai')
            ->orderBy('audits.updated_at', 'DESC')
            ->get()->getResult();

        return view('auditee/riwayat', [
            'title' => 'Riwayat Audit - Sistem Audit IT POLBAN',
            'page_title' => 'Riwayat Audit',
            'audits' => $riwayat
        ]);
    }

    public function logAktivitas()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditee') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        $dari = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');
        $jenis = $this->request->getGet('jenis');

        $total_aktivitas = $db->table('activity_logs')
            ->where('user_id', $userId)
            ->where('role', 'auditee')
            ->countAllResults();

        $query = $db->table('activity_logs')
            ->where('user_id', $userId)
            ->where('role', 'auditee');

        if (!empty($dari)) $query = $query->where('DATE(created_at) >=', $dari);
        if (!empty($sampai)) $query = $query->where('DATE(created_at) <=', $sampai);
        if (!empty($jenis) && $jenis !== 'semua') $query = $query->where('action', $jenis);

        $logs = $query->orderBy('created_at', 'DESC')->limit(100)->get()->getResult();

        // Fallback jika fungsi parse_user_agent tidak ada
        foreach ($logs as $log) {
            $log->browser = function_exists('parse_user_agent') ? parse_user_agent($log->user_agent ?? '') : 'Unknown';
        }

        return view('auditee/log_aktivitas', [
            'title' => 'Riwayat Aktivitas Saya - Sistem Audit IT POLBAN',
            'page_title' => 'Riwayat Aktivitas Saya',
            'logs' => $logs,
            'totalAktivitas' => $total_aktivitas,
            'filterDari' => $dari,
            'filterSampai' => $sampai,
            'filterJenis' => $jenis,
        ]);
    }
}
