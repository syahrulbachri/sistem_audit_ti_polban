<?php

namespace App\Controllers\Auditor;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DashboardAuditorController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $auditorId = session()->get('id');

        $stats = [];
        $stats['total_audit']          = $db->table('audits')->where('created_by_auditor', $auditorId)->countAllResults();
        $stats['audit_aktif']          = $db->table('audits')->where('created_by_auditor', $auditorId)->where('status', 'aktif')->countAllResults();
        $stats['menunggu_penilaian']   = $db->table('audits')->where('created_by_auditor', $auditorId)->where('status', 'menunggu_penilaian')->countAllResults();
        $stats['menunggu_revisi']      = $db->table('audits')->where('created_by_auditor', $auditorId)->where('status', 'menunggu_revisi')->countAllResults();      // ✅ BARU
        $stats['menunggu_finalisasi']  = $db->table('audits')->where('created_by_auditor', $auditorId)->where('status', 'menunggu_finalisasi')->countAllResults();   // ✅ BARU
        $stats['audit_selesai']        = $db->table('audits')->where('created_by_auditor', $auditorId)->where('status', 'selesai')->countAllResults();

        $audits = $db->table('audits')
            ->select('audits.*, 
             auditee.fullname as auditee_name, 
             auditor.fullname as auditor_name,
             (SELECT COUNT(*) FROM audit_question_assignments WHERE audit_id = audits.id AND is_improve_request = 1) as improve_count')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->join('users as auditor', 'auditor.id = audits.created_by_auditor', 'left')
            ->where('audits.created_by_auditor', $auditorId)
            ->orderBy('audits.created_at', 'DESC')
            ->limit(6)
            ->get()
            ->getResult();

        return view('auditor/dashboard', [
            'title' => 'Dashboard Auditor - Sistem Audit IT POLBAN',
            'page_title' => 'Dashboard Auditor',
            'stats' => $stats,
            'audits' => $audits
        ]);
    }

    public function detail(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $auditorId = session()->get('id');

        $audit = $db->table('audits')
            ->select('audits.*, 
                     periodes.nama_periode, 
                     auditee.fullname as auditee_name, 
                     auditor.fullname as auditor_name')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->join('users as auditor', 'auditor.id = audits.created_by_auditor', 'left')
            ->where('audits.id', $id)
            ->where('audits.created_by_auditor', $auditorId)
            ->get()
            ->getRow();

        if (!$audit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $customQuestions = [];
        $standardQuestions = [];
        $assignedQuestions = [];
        $assignedIds = [];
        $selectedCount = 0;
        $findings = [];
        $lockedQuestions = [];
        $isLocked = false;

        if ($audit->status === 'aktif') {
            $hasAssignments = $db->table('audit_question_assignments as aqa')
                ->join('audit_questions as aq', 'aq.id = aqa.question_id')
                ->where('aqa.audit_id', $id)
                ->where('aq.is_standard', 1)
                ->countAllResults() > 0;

            if ($hasAssignments) {
                $lockedQuestions = $db->table('audit_questions as aq')
                    ->select('aq.id, aq.clause_code, aq.question_text, aq.is_standard')
                    ->join('audit_question_assignments as aqa', 'aqa.question_id = aq.id')
                    ->where('aqa.audit_id', $id)
                    ->orderBy('aq.clause_code', 'ASC')
                    ->get()
                    ->getResult();

                $selectedCount = count($lockedQuestions);
                $isLocked = true;
            } else {
                $customQuestions = $db->table('audit_questions as aq')
                    ->select('aq.id, aq.clause_code, aq.question_text, aq.is_standard')
                    ->join('audit_question_assignments as aqa', 'aqa.question_id = aq.id')
                    ->where('aqa.audit_id', $id)
                    ->where('aq.is_standard', 0)
                    ->orderBy('aq.clause_code', 'ASC')
                    ->get()
                    ->getResult();

                $standardQuestions = $db->table('audit_questions')
                    ->select('id, framework, clause_code, question_text, is_standard')
                    ->where('framework', $audit->framework)
                    ->where('is_standard', 1)
                    ->whereNotIn('id', function ($subQuery) use ($db, $id) {
                        $subQuery->select('question_id')
                            ->from('audit_question_assignments')
                            ->where('audit_id', $id);
                    })
                    ->orderBy('clause_code', 'ASC')
                    ->get()
                    ->getResult();

                $selectedCount = count($customQuestions);
                $isLocked = false;
            }
        } else {
            $assignedQuestions = $db->table('audit_question_assignments as aqa')
                ->select('aq.id, aq.clause_code, aq.question_text, aq.is_standard, 
                         aqa.score, aqa.note, aqa.answer, aqa.needs_revision, 
                         aqa.is_improve_request, aqa.auditee_revisi_sent_at,
                         aqa.improve_request_sent_at,
                         aqa.evidence_filename, aqa.evidence_uploaded_at')
                ->join('audit_questions as aq', 'aq.id = aqa.question_id')
                ->where('aqa.audit_id', $id)
                ->orderBy('aq.clause_code', 'ASC')
                ->get()
                ->getResult();

            // ✅ BARU: Parse evidence_filename jadi array untuk setiap soal
            foreach ($assignedQuestions as $q) {
                $q->evidence_files = !empty($q->evidence_filename)
                    ? parse_evidence($q->evidence_filename)
                    : [];
            }

            //  Saat deadline lewat + menunggu_revisi, hapus badge revisi untuk soal yang SUDAH acted
            if ($audit->status === 'menunggu_revisi' && time() > strtotime($audit->deadline . ' 23:59:59')) {
                foreach ($assignedQuestions as $q) {
                    // Cek apakah auditee PERNAH bertindak (via revisi ATAU improve)
                    $auditeeHasActed = !empty($q->auditee_revisi_sent_at)
                        || !empty($q->improve_request_sent_at)
                        || !empty($q->is_improve_request);

                    if ($q->needs_revision == 1 && $auditeeHasActed) {
                        $q->needs_revision = 0; // Badge revisi hilang
                    }
                }
            }

            $findings = $db->table('temuans')
                ->select('temuans.*, aq.clause_code')
                ->join('audit_questions as aq', 'aq.id = temuans.question_id', 'left')
                ->join('audit_question_assignments as aqa', 'aqa.question_id = temuans.question_id AND aqa.audit_id = temuans.audit_id', 'inner')
                ->where('temuans.audit_id', $id)
                ->orderBy('temuans.tingkat_risiko', 'DESC')
                ->get()
                ->getResult();

            // ✅ BARU: Load scoring info per question
            $fw = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
            $fwIsCombo = ($fw && $fw->scoring_type === 'gabungan');

            // Load framework options (fallback)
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

            foreach ($assignedQuestions as $q) {
                // Load q_scoring_type, q_score_min, q_score_max
                $qInfo = $db->table('audit_questions')
                    ->select('scoring_type, score_min, score_max')
                    ->where('id', $q->id)
                    ->get()->getRow();

                $q->q_scoring_type = $qInfo->scoring_type ?? null;
                $q->q_score_min = $qInfo->score_min ?? null;
                $q->q_score_max = $qInfo->score_max ?? null;

                // Load custom labels dari question_scoring_options
                $customOptions = $db->table('question_scoring_options')
                    ->where('question_id', $q->id)
                    ->orderBy('sort_order', 'ASC')
                    ->get()->getResult();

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
                    // Fallback ke framework options
                    $q->scoring_options = $optionsArray;

                    // Generate default "Level X" untuk gabungan tanpa label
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
        }

        $nomorSoalMap = [];
        foreach ($assignedQuestions as $idx => $aq) {
            $nomorSoalMap[$aq->id] = $idx + 1;
        }

        $fw = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
        $isBinary = $fw && $fw->scoring_type === 'binary';
        $maxScore = $fw ? (int) $fw->max_score : 1;
        $fwIsCombo = ($fw && $fw->scoring_type === 'gabungan');

        // Ambil skor terpisah untuk gabungan
        $finalScoreBinary = $audit->final_score_binary ?? null;
        $finalScoreMaturity = $audit->final_score_maturity ?? null;

        return view('auditor/detail_audit', [
            'title' => 'Detail Audit - Sistem Audit IT POLBAN',
            'page_title' => 'Detail Audit',
            'audit' => $audit,
            'customQuestions' => $customQuestions,
            'standardQuestions' => $standardQuestions,
            'lockedQuestions' => $lockedQuestions,
            'isLocked' => $isLocked,
            'assignedQuestions' => $assignedQuestions,
            'nomorSoalMap' => $nomorSoalMap,
            'assignedIds' => $assignedIds,
            'selectedCount' => $selectedCount,
            'findings' => $findings,
            'isBinary' => $isBinary,
            'maxScore' => $maxScore,
            'fwIsCombo' => $fwIsCombo,              // ✅ BARU
            'finalScoreBinary' => $finalScoreBinary,  // ✅ BARU
            'finalScoreMaturity' => $finalScoreMaturity, // ✅ BARU
        ]);
    }

    public function edit(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        $audit = $db->table('audits')->where('id', $id)->get()->getRow();
        if (!$audit)
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $auditees = $db->table('users')->where('role', 'auditee')->orderBy('fullname', 'ASC')->get()->getResult();

        $allQuestions = $db->table('audit_questions')
            ->orderBy('framework', 'ASC')
            ->orderBy('clause_code', 'ASC')
            ->get()->getResult();

        $assignedIds = $db->table('audit_question_assignments')
            ->where('audit_id', $id)
            ->select('question_id')
            ->get()->getResultArray();
        $assignedIds = array_column($assignedIds, 'question_id');

        return view('auditor/edit_audit', [
            'title' => 'Edit Audit - Sistem Audit IT POLBAN',
            'page_title' => 'Edit Audit',
            'audit' => $audit,
            'auditees' => $auditees,
            'allQuestions' => $allQuestions,
            'assignedIds' => $assignedIds
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'title' => 'required|min_length[5]|max_length[150]',
            'auditee_id' => 'required|is_natural_no_zero',
            'framework' => 'required|in_list[ISO 27001,COBIT 2019]',
            'deadline' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        $db->table('audits')->where('id', $id)->update([
            'title' => $this->request->getPost('title'),
            'auditee_id' => $this->request->getPost('auditee_id'),
            'framework' => $this->request->getPost('framework'),
            'deadline' => $this->request->getPost('deadline'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $selectedQuestions = $this->request->getPost('question_ids') ?? [];

        $db->table('audit_question_assignments')->where('audit_id', $id)->delete();

        foreach ($selectedQuestions as $qId) {
            $db->table('audit_question_assignments')->insert([
                'audit_id' => $id,
                'question_id' => $qId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to('/audit/detail/' . $id)
            ->with('success', 'Audit berhasil diperbarui dengan ' . count($selectedQuestions) . ' pertanyaan!');
    }

    public function assignQuestions(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        $audit = $db->table('audits')->where('id', $id)->get()->getRow();
        if (!$audit)
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $allQuestions = $db->table('audit_questions')
            ->where('framework', $audit->framework)
            ->orderBy('clause_code', 'ASC')
            ->get()->getResult();

        $assignedIds = $db->table('audit_question_assignments')
            ->where('audit_id', $id)
            ->select('question_id')
            ->get()->getResultArray();
        $assignedIds = array_column($assignedIds, 'question_id');

        return view('auditor/assign_questions', [
            'title' => 'Assign Pertanyaan - Sistem Audit IT POLBAN',
            'page_title' => 'Pilih Pertanyaan',
            'audit' => $audit,
            'allQuestions' => $allQuestions,
            'assignedIds' => $assignedIds
        ]);
    }

    public function saveAssignments(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $selectedQuestions = $this->request->getPost('question_ids') ?? [];

        if (empty($selectedQuestions)) {
            return redirect()->back()->with('error', 'Anda harus memilih minimal 1 pertanyaan untuk audit ini!');
        }

        $db = \Config\Database::connect();

        $db->table('audit_question_assignments')->where('audit_id', $id)->delete();

        foreach ($selectedQuestions as $qId) {
            $db->table('audit_question_assignments')->insert([
                'audit_id' => $id,
                'question_id' => $qId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        $db->table('audits')->where('id', $id)->update([
            'status' => 'menunggu_jawaban',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $audit = $db->table('audits')->where('id', $id)->get()->getRow();
        log_activity('UPDATE', 'audits', 'Mengonfigurasi dan mengirimkan ' . count($selectedQuestions) . ' pertanyaan untuk audit "' . $audit->title . '" ke Auditee.');

        return redirect()->to('/audit/detail/' . $id)
            ->with('success', count($selectedQuestions) . ' pertanyaan berhasil di-assign! Audit kini menunggu jawaban Auditee.');
    }

    public function nilai(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $auditorId = session()->get('id');

        $audit = $db->table('audits')
            ->select('audits.*, users.fullname as auditee_name')
            ->join('users', 'users.id = audits.auditee_id', 'left')
            ->where('audits.id', $id)
            ->where('audits.created_by_auditor', $auditorId)
            ->get()->getRow();

        //Izinkan akses untuk menunggu_penilaian, menunggu_revisi, DAN menunggu_finalisasi
        $allowedStatuses = ['menunggu_penilaian', 'menunggu_revisi', 'menunggu_finalisasi'];
        if (!$audit || !in_array($audit->status, $allowedStatuses)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Status audit tidak memungkinkan untuk dinilai.');
        }

        $items = $db->table('audit_question_assignments as aqa')
            ->select('aqa.id as assignment_id, 
              aqa.answer, 
              aqa.score, 
              aqa.note, 
              aqa.evidence_file, 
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

        // ==========================================
        // DETEKSI MODE
        // ==========================================
        $isRevisionMode = ($audit->status === 'menunggu_revisi');
        $isFinalizationMode = ($audit->status === 'menunggu_finalisasi');
        $isDeadlineRevisionMode = false;

        // Cek deadline
        $auditDeadline = strtotime($audit->deadline . ' 23:59:59'); // Deadline sampai akhir hari
        $isPastDeadline = (time() > $auditDeadline);

        // SIMPAN NOMOR ASLI SEBELUM DIFILTER
        $nomorGlobal = [];
        foreach ($items as $idx => $item) {
            $nomorGlobal[$item->assignment_id] = $idx + 1;
        }

        if ($isRevisionMode) {
            if ($isPastDeadline) {
                // ✅ MODE DEADLINE REVISI: HANYA soal yang BELUM direvisi auditee
                $isDeadlineRevisionMode = true;
                $items = array_values(array_filter($items, function ($item) {
                    // Cek apakah auditee PERNAH bertindak (via revisi ATAU improve)
                    $auditeeHasActed = !empty($item->auditee_revisi_sent_at)
                        || !empty($item->improve_request_sent_at)
                        || !empty($item->is_improve_request);

                    // Tampilkan HANYA jika: perlu revisi DAN auditee belum bertindak
                    return ($item->needs_revision == 1) && !$auditeeHasActed;
                }));
            } else {
                // Mode revisi normal: perlu direvisi ATAU ada improve request
                $items = array_values(array_filter($items, function ($item) {
                    return ($item->needs_revision == 1) || !empty($item->is_improve_request);
                }));
            }
        }

        // TEMPELKAN NOMOR ASLI
        foreach ($items as $item) {
            $item->nomor_asli = $nomorGlobal[$item->assignment_id] ?? 0;
        }

        // Ambil framework info
        $fwInfo = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
        $fwIsCombo = ($fwInfo && $fwInfo->scoring_type === 'gabungan');

        // Ambil framework options (fallback untuk non-combo)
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

        // ✅ BARU: Load scoring_type + scoring_options PER QUESTION
        foreach ($items as $item) {
            // Ambil info scoring dari audit_questions
            $qInfo = $db->table('audit_questions')
                ->select('scoring_type, score_min, score_max')
                ->where('id', $item->question_id)
                ->get()->getRow();

            $item->q_scoring_type = $qInfo->scoring_type ?? null;
            $item->q_score_min = $qInfo->score_min ?? null;
            $item->q_score_max = $qInfo->score_max ?? null;

            // Load custom labels dari question_scoring_options
            $customOptions = $db->table('question_scoring_options')
                ->where('question_id', $item->question_id)
                ->orderBy('sort_order', 'ASC')
                ->get()->getResult();

            if (!empty($customOptions)) {
                // Pakai label custom
                $item->scoring_options = [];
                foreach ($customOptions as $opt) {
                    $item->scoring_options[$opt->score_value] = (object)[
                        'score_value' => $opt->score_value,
                        'label'       => $opt->label,
                        'description' => null,
                    ];
                }
            } else {
                // Fallback ke framework options (untuk ISO/COBIT)
                $item->scoring_options = $optionsArray;

                // ✅ BARU: Framework gabungan TIDAK punya framework_options,
                //    jadi generate default "Level X" dari range soal (score_min/score_max)
                if (
                    empty($item->scoring_options) && $fwIsCombo
                    && $item->q_score_min !== null && $item->q_score_max !== null
                ) {
                    $item->scoring_options = [];
                    for ($v = (int) $item->q_score_min; $v <= (int) $item->q_score_max; $v++) {
                        $item->scoring_options[$v] = (object)[
                            'score_value' => $v,
                            'label'       => "Level $v",
                            'description' => null,
                        ];
                    }
                }
            }
        }

        // Ambil existing findings
        $existingFindings = $db->table('temuans')->where('audit_id', $id)->get()->getResult();
        $findingQuestionIds = [];
        foreach ($existingFindings as $f) {
            if ($f->question_id) $findingQuestionIds[$f->question_id] = $f;
        }

        // Cek ada improve request?
        $hasImproveRequest = false;
        foreach ($items as $it) {
            if (!empty($it->is_improve_request)) {
                $hasImproveRequest = true;
                break;
            }
        }

        return view('auditor/penilaian', [
            'title'                  => $isDeadlineRevisionMode ? 'Finalisasi Audit & Buat Temuan' : ($isRevisionMode ? 'Penilaian Perbaikan - Sistem Audit IT POLBAN' : 'Penilaian Audit - Sistem Audit IT POLBAN'),
            'page_title'             => $isDeadlineRevisionMode ? 'Finalisasi Audit & Buat Temuan' : ($isRevisionMode ? 'Input Nilai Perbaikan / Revisi' : 'Input Nilai'),
            'audit'                  => $audit,
            'items'                  => $items,
            'findingQuestionIds'     => $findingQuestionIds,
            'frameworkOptions'       => $optionsArray,
            'isRevisionMode'         => $isRevisionMode,
            'isDeadlineRevisionMode' => $isDeadlineRevisionMode,
            'isFinalizationMode'     => $isFinalizationMode,
            'hasImproveRequest'      => $hasImproveRequest,
            'isPastDeadline'         => $isPastDeadline,
            'fwInfo'      => $fwInfo,
            'fwIsCombo'   => $fwIsCombo,
        ]);
    }

    // Method menyimpan nilai (Draft atau Final)
    public function simpanNilai(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $audit = $db->table('audits')->where('id', $id)->get()->getRow();

        if (!$audit) {
            return redirect()->back()->with('error', 'Data audit tidak ditemukan.');
        }

        $auditTitle = $audit->title;
        $submitAction = $this->request->getPost('submit_action'); // 'draft' atau 'final'
        $isPastDeadline = (date('Y-m-d') > $audit->deadline);

        $scores   = $this->request->getPost('scores') ?? [];
        $notes    = $this->request->getPost('notes') ?? [];
        $findings = $this->request->getPost('findings') ?? [];

        // ==========================================
        // 1. VALIDASI: Cek jawaban auditee + semua soal dinilai (jika Final)
        // ==========================================
        if ($submitAction === 'final') {
            // 1a. Cek jawaban auditee (WAJIB cek DB, karena ini diisi auditee)
            $unansweredQuestions = $db->table('audit_question_assignments')
                ->where('audit_id', $id)
                ->groupStart()
                ->where('answer IS NULL')
                ->orWhere('answer', '')
                ->groupEnd()
                ->countAllResults();

            if ($unansweredQuestions > 0) {
                return redirect()->back()->with('error', "⚠️ Tidak dapat finalisasi! Masih ada <strong>{$unansweredQuestions}</strong> pertanyaan yang belum dijawab oleh auditee.");
            }

            // 1b. Cek semua soal dinilai → GABUNGAN form + DB (FIX BUG PENILAIAN AWAL)
            $allAssignments = $db->table('audit_question_assignments')
                ->select('id, score')
                ->where('audit_id', $id)
                ->get()->getResult();

            $unscored = 0;
            foreach ($allAssignments as $asgn) {
                // Apakah soal ini dinilai lewat form SEKARANG?
                $inForm = isset($scores[$asgn->id])
                    && $scores[$asgn->id] !== ''
                    && is_numeric($scores[$asgn->id]);
                // Apakah soal ini sudah punya score dari penilaian sebelumnya?
                $hasScoreInDb = ($asgn->score !== null);

                if (!$inForm && !$hasScoreInDb) {
                    $unscored++;
                }
            }

            if ($unscored > 0) {
                return redirect()->back()->with('error', "Masih ada <strong>{$unscored}</strong> soal yang belum dinilai.");
            }
        }

        // ==========================================
        // 2. PROSES PENILAIAN & REVISI/TEMUAN (LOGIKA FIX)
        // ==========================================

        // Ambil info framework untuk tahu nilai maksimal
        $fwInfo = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
        $maxScore = $fwInfo ? (int) $fwInfo->max_score : 1;
        $fwIsCombo = ($fwInfo && $fwInfo->scoring_type === 'gabungan'); // ✅ BARU

        $needsRevisionCount = 0;
        $temuanCreatedCount = 0;

        foreach ($scores as $assignmentId => $score) {
            if ($score !== '' && is_numeric($score)) {
                $assignment = $db->table('audit_question_assignments')
                    ->where('id', $assignmentId)
                    ->get()->getRow();
                if (!$assignment) continue;

                // ✅ BARU: Ambil score_max PER SOAL (untuk framework gabungan)
                $qMaxInfo = $db->table('audit_questions')
                    ->select('scoring_type, score_max')
                    ->where('id', $assignment->question_id)
                    ->get()->getRow();

                $perfectScore = $maxScore; // default ISO/COBIT
                if ($fwIsCombo && $qMaxInfo && $qMaxInfo->score_max !== null) {
                    $perfectScore = (float) $qMaxInfo->score_max; // pakai range soal
                }

                // "Sudah bertindak" via jalur REVISI (dorongan sampai sempurna berlaku di sini)
                $auditeeRevisedViaRevisi = !empty($assignment->auditee_revisi_sent_at);
                // "Sudah bertindak" via jalur IMPROVE (dianggap selesai setelah ditinjau)
                $improveWasPending = !empty($assignment->is_improve_request);

                $hasFindingData = isset($findings[$assignmentId]) && !empty(trim($findings[$assignmentId]['deskripsi_temuan'] ?? ''));
                $findingData = $findings[$assignmentId] ?? [];

                // ==========================================
                // LOGIKA NEEDS_REVISION (FINAL - UNIVERSAL)
                // Aturan: Nilai sempurna = OTOMATIS selesai
                // ==========================================

                // ATURAN 1 (UNIVERSAL): Nilai sempurna = selalu selesai
                // ✅ Pakai $perfectScore (per soal), bukan $maxScore (per framework)
                if ((float) $score >= $perfectScore) {
                    $newNeedsRevision = 0;
                }
                // ATURAN 2: Auditor isi form revisi baru
                elseif ($hasFindingData) {
                    $newNeedsRevision = 1;
                }
                // ATURAN 3: Auditee sudah bertindak via REVISI, nilai belum sempurna
                elseif ($auditeeRevisedViaRevisi) {
                    $newNeedsRevision = 1;
                }
                // ATURAN 4: Auditee ajukan IMPROVE, auditor sudah tinjau
                elseif ($improveWasPending) {
                    $newNeedsRevision = 0;
                }
                // ATURAN 5 (DEFAULT): Pertahankan nilai lama
                else {
                    $newNeedsRevision = (int) $assignment->needs_revision;
                }
                // ELSE: Tidak ada aksi baru → PERTAHANKAN nilai lama (tidak diubah!)

                // Deadline habis
                if ($isPastDeadline) {
                    if ($assignment->needs_revision == 1 && !$auditeeRevisedViaRevisi) {
                        // ✅ Soal belum direvisi auditee → JADI TEMUAN RESMI
                        $existingTemuan = $db->table('temuans')
                            ->where('audit_id', $id)
                            ->where('question_id', $assignment->question_id)
                            ->get()->getRow();

                        $temuanData = [
                            'audit_id'         => $id,
                            'question_id'      => $assignment->question_id,
                            'deskripsi_temuan' => $assignment->revisi_deskripsi ?? 'Auditee tidak melakukan revisi sesuai catatan auditor.',
                            'tingkat_risiko'   => $hasFindingData ? ($findingData['tingkat_risiko'] ?? 'Sedang') : 'Sedang',
                            'rekomendasi'      => $assignment->revisi_rekomendasi ?? 'Segera lakukan perbaikan.',
                            'status'           => 'Open'
                        ];

                        if ($existingTemuan) {
                            $db->table('temuans')->where('id', $existingTemuan->id)->update($temuanData);
                        } else {
                            $db->table('temuans')->insert($temuanData);
                            $temuanCreatedCount++;
                        }
                        $newNeedsRevision = 1; // tetap 1 karena jadi temuan
                    } elseif ($auditeeRevisedViaRevisi) {
                        // ✅ Soal sudah direvisi auditee → AMAN, kunci nilai
                        $newNeedsRevision = 0;
                    }
                    // else: tidak perlu revisi → biarkan $newNeedsRevision dari logika atas
                }

                $updateData = [
                    'score'              => (float) $score,
                    'note'               => $notes[$assignmentId] ?? null,
                    'needs_revision'     => $newNeedsRevision,
                    'is_improve_request' => 0, // improve selalu dianggap sudah ditinjau saat simpan
                    'revisi_deskripsi'   => $hasFindingData ? $findingData['deskripsi_temuan'] : ($assignment->revisi_deskripsi ?? null),
                    'revisi_rekomendasi' => $hasFindingData ? ($findingData['rekomendasi'] ?? null) : ($assignment->revisi_rekomendasi ?? null),
                ];

                // Item sudah aman → bersihkan catatan revisi & timestamp revisi
                if ($newNeedsRevision == 0) {
                    $updateData['revisi_deskripsi']   = null;
                    $updateData['revisi_rekomendasi'] = null;
                }

                $db->table('audit_question_assignments')->where('id', $assignmentId)->update($updateData);

                if ($newNeedsRevision == 1 && !$isPastDeadline) {
                    $needsRevisionCount++;
                }
            }
        }

        // ==========================================
        // 3. HITUNG SKOR (DINAMIS: COMBO 50/50)
        // ==========================================
        $framework = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();
        $scoringType = $framework ? $framework->scoring_type : 'binary';
        $isCombo = ($scoringType === 'gabungan');

        $allAssignments = $db->table('audit_question_assignments as aqa')
            ->select('aqa.id, aqa.score, aq.scoring_type as q_scoring_type, aq.score_max')
            ->join('audit_questions as aq', 'aq.id = aqa.question_id')
            ->where('aqa.audit_id', $id)
            ->get()->getResult();

        $binaryCorrect = 0;
        $binaryTotal = 0;
        $maturitySum = 0;
        $maturityCount = 0;
        $maturityMax = 0;

        foreach ($allAssignments as $asgn) {
            if ($asgn->score === null) continue;

            // Tentukan tipe: combo pakai q_scoring_type, non-combo pakai framework default
            $qType = $isCombo ? $asgn->q_scoring_type : $scoringType;

            if ($qType === 'biner' || $scoringType === 'binary') {
                // Biner
                $binaryTotal++;
                if ((float) $asgn->score >= 1) $binaryCorrect++;
            } else {
                // Skala
                $maturitySum += (float) $asgn->score;
                $maturityCount++;
                $qMax = (int) ($asgn->score_max ?? 5);
                if ($qMax > $maturityMax) $maturityMax = $qMax;
            }
        }

        // Hitung persentase per dimensi (0-100)
        $finalScoreBinary = $binaryTotal > 0 ? ($binaryCorrect / $binaryTotal) * 100 : 0;
        $finalScoreMaturity = ($maturityCount > 0 && $maturityMax > 0)
            ? (($maturitySum / $maturityCount) / $maturityMax) * 100
            : 0;

        // Skor akhir: gabungan 50/50 (sementara sesuai diskusi)
        if ($isCombo) {
            $currentScore = ($finalScoreBinary * 0.5) + ($finalScoreMaturity * 0.5);
        } else {
            // Non-combo: pakai logika lama
            $totalScore = 0;
            $countScore = 0;
            foreach ($allAssignments as $asgn) {
                if ($asgn->score !== null) {
                    $totalScore += (float) $asgn->score;
                    $countScore++;
                }
            }
            if ($scoringType === 'binary') {
                $currentScore = $countScore > 0 ? round(($totalScore / $countScore) * 100) : 0;
            } else {
                $currentScore = $countScore > 0 ? round($totalScore / $countScore, 2) : 0;
            }
        }

        // ==========================================
        // 4. TENTUKAN STATUS AUDIT BARU (FIX)
        // ==========================================
        $newStatus = $audit->status;

        if ($submitAction === 'final' && $isPastDeadline) {
            $newStatus = 'selesai';
        } elseif (!$isPastDeadline) {
            // ✅ HITUNG LANGSUNG DARI DATABASE (bukan dari loop)
            $totalActiveRevisions = $db->table('audit_question_assignments')
                ->where('audit_id', $id)
                ->where('needs_revision', 1)
                ->countAllResults();

            $newStatus = ($totalActiveRevisions > 0) ? 'menunggu_revisi' : 'menunggu_finalisasi';
        }

        // ==========================================
        // 5. UPDATE DATABASE & LOG ACTIVITY
        // ==========================================
        // ✅ Saat finalisasi, bersihkan needs_revision untuk soal yang SUDAH acted
        //    (auditee pernah kirim revisi/improve) → nilainya dikunci, bukan temuan.
        if ($submitAction === 'final' && $isPastDeadline) {
            $db->table('audit_question_assignments')
                ->where('audit_id', $id)
                ->where('needs_revision', 1)
                ->groupStart()
                ->where('auditee_revisi_sent_at IS NOT NULL')
                ->orWhere('improve_request_sent_at IS NOT NULL')
                ->groupEnd()
                ->update([
                    'needs_revision'     => 0,
                    'revisi_deskripsi'   => null,
                    'revisi_rekomendasi' => null,
                ]);

            // ✅ BARU: audit ditutup → semua improve request tersisa dianggap selesai ditinjau
            if ($submitAction === 'final' && $isPastDeadline) {
                $db->table('audit_question_assignments')
                    ->where('audit_id', $id)
                    ->where('is_improve_request', 1)
                    ->update(['is_improve_request' => 0]);
            }
        }

        $db->table('audits')->where('id', $id)->update([
            'status'                => $newStatus,
            'final_score'           => $currentScore,
            'final_score_binary'    => $isCombo ? $finalScoreBinary : null,
            'final_score_maturity'  => $isCombo ? $finalScoreMaturity : null,
            'updated_at'            => date('Y-m-d H:i:s')
        ]);

        // Logging
        if ($submitAction === 'final' && $isPastDeadline) {
            log_activity('UPDATE', 'audits', "Memfinalisasi audit '{$auditTitle}'. Status: Selesai. Temuan dibuat: {$temuanCreatedCount}.");
            $successMsg = 'Audit berhasil difinalisasi dan ditutup!';
            if ($temuanCreatedCount > 0) {
                $successMsg .= " ({$temuanCreatedCount} temuan resmi dibuat).";
            }
            return redirect()->to('/dashboard')->with('success', $successMsg);
        } else {
            $actionText = ($submitAction === 'final') ? 'Penilaian Sementara' : 'Draft Penilaian';
            log_activity('UPDATE', 'audits', "Menyimpan {$actionText} untuk audit '{$auditTitle}'. Status saat ini: {$newStatus}.");
            return redirect()->back()->with('success', "{$actionText} berhasil disimpan!");
        }
    }

    public function viewEvidence(int $assignmentId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'auditor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $requestedFile = $this->request->getGet('file');

        if (!$requestedFile) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Parameter file tidak ada');
        }

        // Hapus cache buster (?t=...) dari nama file
        $requestedFile = urldecode($requestedFile);
        $requestedFile = explode('?', $requestedFile)[0];
        $requestedFile = trim($requestedFile);

        $fileName = null;

        // STRATEGI 1: Cari di assignment yang diminta
        $assignment = $db->table('audit_question_assignments')
            ->where('id', $assignmentId)
            ->get()->getRow();

        if ($assignment) {
            foreach (parse_evidence($assignment->evidence_filename) as $f) {
                if (strcasecmp(trim($f), $requestedFile) === 0) {
                    $fileName = $f;
                    break;
                }
            }
        }

        // STRATEGI 2: Cari di SELURUH database
        if (!$fileName) {
            $allAssignments = $db->table('audit_question_assignments')
                ->where('evidence_filename IS NOT NULL')
                ->where('evidence_filename !=', '')
                ->get()->getResult();

            foreach ($allAssignments as $asgn) {
                foreach (parse_evidence($asgn->evidence_filename) as $f) {
                    if (strcasecmp(trim($f), $requestedFile) === 0) {
                        $fileName = $f;
                        break 2;
                    }
                }
            }
        }

        // STRATEGI 3: Langsung dari folder
        if (!$fileName) {
            $folderPath = FCPATH . 'uploads/evidence/';
            if (file_exists($folderPath . $requestedFile)) {
                $fileName = $requestedFile;
            }
        }

        if (!$fileName) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File tidak ditemukan: ' . $requestedFile);
        }

        $filePath = FCPATH . 'uploads/evidence/' . $fileName;

        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('File fisik tidak ada: ' . $fileName);
        }

        // SERVE FILE DENGAN HEADER YANG TEPAT
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // TAMBAHKAN HEADER INI UNTUK MENGIZINKAN IFRAME
        header('X-Frame-Options: SAMEORIGIN');
        header('Access-Control-Allow-Origin: *');

        if ($ext === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . $fileName . '"');
            header('Content-Length: ' . filesize($filePath));
            header('Cache-Control: private, max-age=0, must-revalidate');
            readfile($filePath);
            exit;
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $mime = 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext);
            header('Content-Type: ' . $mime);
            header('Content-Disposition: inline; filename="' . $fileName . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;
        } else {
            return $this->response->download($filePath, null);
        }
    }
}
