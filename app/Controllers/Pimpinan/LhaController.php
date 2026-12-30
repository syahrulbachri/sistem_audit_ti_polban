<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use Config\Database;

class LhaController extends BaseController
{
    public function index()
    {
        // 1. Validasi Login & Role
        if (!session()->get('logged_in') || session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = Database::connect();

        // 2. Ambil Parameter Filter
        $search          = (string) ($this->request->getGet('search') ?? '');
        $filterFramework = (string) ($this->request->getGet('framework') ?? '');
        $filterPeriode   = (string) ($this->request->getGet('periode') ?? '');
        $filterAuditee   = (string) ($this->request->getGet('auditee') ?? '');
        // Selalu dikunci ke periode yang dipantau: periode arsip (mode arsip) atau periode berjalan.
        $scopeId       = periode_scope_id();
        $filterPeriode = (string) $scopeId; // paksa, abaikan ?periode= dari URL

        $currentPage = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        if ($currentPage < 1) $currentPage = 1;

        // Ambil nama periode untuk label card
        $selectedPeriodeName = '';
        if (!empty($filterPeriode)) {
            $pRow = $db->table('periodes')->select('nama_periode')->where('id', $filterPeriode)->get()->getRow();
            $selectedPeriodeName = $pRow ? (string) $pRow->nama_periode : '';
        }

        // Ambil nama auditee untuk label card (BARU)
        $selectedAuditeeName = '';
        if (!empty($filterAuditee)) {
            $aRow = $db->table('users')->select('fullname')->where('id', $filterAuditee)->get()->getRow();
            $selectedAuditeeName = $aRow ? (string) $aRow->fullname : '';
        }

        // ==========================================================
        // BASE BUILDER (Hanya untuk Card & Filter Dropdown - TIDAK menerima $search)
        // ==========================================================
        $baseBuilder = $db->table('audits')
            ->select('audits.*, periodes.nama_periode, auditee.fullname as auditee_name')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->where('audits.status', 'selesai');

        if (!empty($filterPeriode)) {
            $baseBuilder->where('audits.periode_id', $filterPeriode);
        }
        if (!empty($filterFramework)) {
            $baseBuilder->where('audits.framework', $filterFramework);
        }
        if (!empty($filterAuditee)) {
            $baseBuilder->where('audits.auditee_id', $filterAuditee);
        }

        // ==========================================================
        // HITUNG STATISTIK CARD
        // ==========================================================

        // Card 1: Total Audit
        $q1 = clone $baseBuilder;
        $totalAudit = (int) $q1->countAllResults();

        // Card 2: Periode
        if (!empty($filterPeriode)) {
            $q2 = clone $baseBuilder;
            $countPeriode = (int) $q2->countAllResults();
            $labelPeriode = 'Periode: ' . $selectedPeriodeName;
            $notePeriode  = 'Audit pada periode ini';
        } else {
            $q2 = clone $baseBuilder;
            $row2 = $q2->select('COUNT(DISTINCT periode_id) as total', false)->get()->getRow();
            $countPeriode = $row2 ? (int) $row2->total : 0;
            $labelPeriode = 'Total Periode';
            $notePeriode  = 'Periode dengan audit selesai';
        }

        // Card 3: Auditee (DINAMIS - Sama seperti Periode & Framework)
        if (!empty($filterAuditee)) {
            // Jika difilter: Hitung total audit untuk auditee tersebut
            $q3 = clone $baseBuilder;
            $countAuditee = (int) $q3->countAllResults();
            $labelAuditee = 'Unit Teraudit: ' . $selectedAuditeeName;
            $noteAuditee  = 'Audit untuk unit ini';
        } else {
            // Jika TIDAK difilter: Hitung jumlah unit unik yang diaudit
            $q3 = clone $baseBuilder;
            $row3 = $q3->select('COUNT(DISTINCT auditee_id) as total', false)->get()->getRow();
            $countAuditee = $row3 ? (int) $row3->total : 0;
            $labelAuditee = 'Total Unit Teraudit';
            $noteAuditee  = 'Unit kerja unik diaudit';
        }

        // Card 4: Framework
        if (!empty($filterFramework)) {
            $q4 = clone $baseBuilder;
            $countFramework = (int) $q4->countAllResults();
            $labelFramework = 'Framework: ' . $filterFramework;
            $noteFramework  = 'Audit menggunakan framework ini';
        } else {
            $q4 = clone $baseBuilder;
            $row4 = $q4->select('COUNT(DISTINCT framework) as total', false)->get()->getRow();
            $countFramework = $row4 ? (int) $row4->total : 0;
            $labelFramework = 'Total Framework';
            $noteFramework  = 'Framework digunakan dalam audit';
        }

        // ==========================================================
        // TABEL (Menerima Search + Filter Dropdown)
        // ==========================================================
        $tableBuilder = clone $baseBuilder;

        if (!empty($search)) {
            $tableBuilder->groupStart()
                ->like('audits.title', $search)
                ->orLike('auditee.fullname', $search)
                ->groupEnd();
        }

        $total = (int) $tableBuilder->countAllResults(false);
        $totalPages = (int) ceil($total / $perPage);
        if ($totalPages < 1) $totalPages = 1;
        if ($currentPage > $totalPages) $currentPage = $totalPages;

        $audits = $tableBuilder
            ->orderBy('audits.created_at', 'DESC')
            ->limit($perPage, ($currentPage - 1) * $perPage)
            ->get()
            ->getResult();

        // ==========================================================
        // AMBIL DATA DROPDOWN DARI AUDIT YANG SUDAH SELESAI (DINAMIS)
        // ==========================================================

        // 1. Framework: Ambil DISTINCT framework dari audit yang status='selesai'
        $frameworks = $db->table('audits')
            ->distinct()                                    // ✅ Method terpisah
            ->select('framework')                           // ✅ Tanpa kata DISTINCT
            ->where('status', 'selesai')
            ->where('framework IS NOT NULL')
            ->where('framework !=', '')
            ->orderBy('framework', 'ASC')
            ->get()
            ->getResult();

        // 2. Periode: Ambil DISTINCT periode dari audit yang status='selesai'
        $periodes = $db->table('audits')
            ->distinct()                                    // ✅ Method terpisah
            ->select('periodes.id, periodes.nama_periode', false)  // ✅ false = jangan escape
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->where('audits.status', 'selesai')
            ->where('audits.periode_id IS NOT NULL')
            ->orderBy('periodes.nama_periode', 'DESC')
            ->get()
            ->getResult();

        $periodes = array_values(array_filter(
            $periodes,
            static fn($p) => (int) $p->id === $scopeId
        ));

        // 3. Unit/Auditee: Ambil DISTINCT auditee dari audit yang status='selesai'
        $auditees = $db->table('audits')
            ->distinct()                                    // ✅ Method terpisah
            ->select('users.id, users.fullname', false)     // ✅ false = jangan escape
            ->join('users', 'users.id = audits.auditee_id', 'left')
            ->where('audits.status', 'selesai')
            ->where('audits.auditee_id IS NOT NULL')
            ->orderBy('users.fullname', 'ASC')
            ->get()
            ->getResult();

        // Kirim Data ke View
        return view('pimpinan/daftar_lha', [
            'page_title'      => 'DAFTAR LAPORAN HASIL AUDIT (LHA) - POLBAN',
            'page_subtitle'   => 'Portal Pimpinan (Monitoring Laporan Akhir Audit)',
            'audits'          => $audits,
            'search'          => $search,
            'filterFramework' => $filterFramework,
            'filterPeriode'   => $filterPeriode,
            'filterAuditee'   => $filterAuditee,
            'periodes'        => $periodes,
            'auditees'        => $auditees,
            'frameworks'      => $frameworks,
            'currentPage'     => $currentPage,
            'totalPages'      => $totalPages,
            'total'           => $total,
            'perPage'         => $perPage,
            'summary' => [
                'total_audit'     => (int) $totalAudit,
                'count_periode'   => (int) $countPeriode,
                'label_periode'   => (string) $labelPeriode,
                'note_periode'    => (string) $notePeriode,
                'count_auditee'   => (int) $countAuditee,
                'label_auditee'   => (string) $labelAuditee,
                'note_auditee'    => (string) $noteAuditee,
                'count_framework' => (int) $countFramework,
                'label_framework' => (string) $labelFramework,
                'note_framework'  => (string) $noteFramework,
            ]
        ]);
    }

    public function detail(int $id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        helper('audit'); // parse_evidence(), tgl_id(), format_rupiah()

        $db = Database::connect();

        // 1. Data audit + semua relasi
        $audit = $db->table('audits')
            ->select('audits.*,
              periodes.nama_periode,
              periodes.tanggal_mulai as periode_mulai,
              periodes.tanggal_selesai as periode_selesai,
              auditee.fullname as auditee_name,
              auditor.fullname as auditor_name')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->join('users as auditor', 'auditor.id = audits.created_by_auditor', 'left')
            ->where('audits.id', $id)
            ->get()
            ->getRow();

        if (!$audit) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ((int) $audit->periode_id !== periode_scope_id()) {
            return redirect()->to('/pimpinan/lha')
                ->with('error', periode_arsip()
                    ? 'LHA ini bukan bagian dari periode arsip yang sedang dibuka.'
                    : 'LHA ini bukan bagian dari periode saat ini. Buka melalui menu Arsip Periode untuk melihat periode lain.');
        }

        // Pimpinan HANYA boleh melihat LHA yang sudah berstatus 'selesai' (final)
        if ($audit->status !== 'selesai') {
            return redirect()->to('/pimpinan/lha')
                ->with('error', 'Laporan Hasil Audit yang Anda akses belum final atau sedang dalam proses.');
        }

        // 2. Framework & jenis penilaian (binary = ISO, scale = COBIT, gabungan = biner + skala)
        $fw = $db->table('frameworks')->where('nama', $audit->framework)->get()->getRow();

        $fwType = $fw->scoring_type ?? 'binary';
        if (!in_array($fwType, ['binary', 'scale', 'gabungan'], true)) {
            $fwType = 'binary';
        }
        $isBinary = ($fwType === 'binary');
        $isCombo  = ($fwType === 'gabungan');
        $isScale  = ($fwType === 'scale');
        $fwMax    = max(1, (int) ($fw->max_score ?? 1));

        // Label tingkat kematangan / penilaian tingkat framework, key = score_value
        $frameworkOptions = [];
        if ($fw) {
            $opts = $db->table('framework_options')
                ->where('framework_id', $fw->id)
                ->orderBy('score_value', 'ASC')
                ->get()
                ->getResult();
            foreach ($opts as $o) {
                $frameworkOptions[(int) $o->score_value] = [
                    'label' => (string) $o->label,
                    'desc'  => (string) ($o->description ?? ''),
                ];
            }
        }

        // 3. Pertanyaan yang di-assign (tanpa kolom BLOB agar ringan)
        $assigned = $db->table('audit_question_assignments as aqa')
            ->select('aqa.id, aqa.audit_id, aqa.question_id, aqa.answer, aqa.answered_at, aqa.score, aqa.note,
                  aqa.evidence_filename, aqa.evidence_uploaded_at,
                  (aqa.evidence_file IS NOT NULL) AS has_blob,
                  aqa.needs_revision, aqa.revisi_deskripsi, aqa.revisi_rekomendasi,
                  aqa.auditee_revisi_sent_at, aqa.improve_request_sent_at, aqa.is_improve_request,
                  aq.clause_code, aq.question_text, aq.is_standard,
                  aq.scoring_type as q_scoring_type, aq.score_min as q_score_min, aq.score_max as q_score_max', false)
            ->join('audit_questions as aq', 'aq.id = aqa.question_id', 'left')
            ->where('aqa.audit_id', $id)
            ->orderBy('aq.clause_code', 'ASC')
            ->orderBy('aqa.id', 'ASC')
            ->get()
            ->getResult();

        // Label kustom per pertanyaan (question_scoring_options)
        $customOptions = [];
        $questionIds   = array_values(array_unique(array_map(static fn($q) => (int) $q->question_id, $assigned)));
        if (!empty($questionIds)) {
            $rows = $db->table('question_scoring_options')
                ->whereIn('question_id', $questionIds)
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResult();
            foreach ($rows as $r) {
                $customOptions[(int) $r->question_id][(int) $r->score_value] = [
                    'label' => (string) $r->label,
                    'desc'  => '',
                ];
            }
        }

        // 4. Olah tiap pertanyaan: tipe nilai, label, warna, bukti
        $totalQuestions = count($assigned);
        $binTotal = $binOk = 0;
        $skSum = 0.0;
        $skCount = 0;
        $skMax = 0;
        $ratedCount = 0;
        $totalFiles = 0;
        $questionsWithEvidence = 0;
        $revisiCount = 0;
        $improveCount = 0;
        $dist = ['biner_ok' => 0, 'biner_no' => 0, 'skala' => [], 'skala_max' => 0, 'belum' => 0];
        $questionNo = []; // question_id => nomor urut
        $no = 0;

        foreach ($assigned as $q) {
            $no++;
            $q->no = $no;
            $questionNo[(int) $q->question_id] = $no;

            // Tipe penilaian soal: gabungan memakai tipe per soal, selain itu mengikuti framework
            if ($isCombo) {
                $qType = $q->q_scoring_type ?: (((int) ($q->q_score_max ?? 1)) <= 1 ? 'biner' : 'skala');
            } else {
                $qType = $isBinary ? 'biner' : 'skala';
            }
            $qMax = ($qType === 'biner') ? 1 : (int) ($q->q_score_max ?? $fwMax);
            if ($qMax < 1) {
                $qMax = max(1, $fwMax);
            }
            $q->q_type = $qType;
            $q->q_max  = $qMax;

            // Opsi label: kustom soal -> opsi framework -> default
            $opts = $customOptions[(int) $q->question_id] ?? ($frameworkOptions ?: []);

            $hasScore = ($q->score !== null);
            $q->has_score = $hasScore;
            $q->score_val = $hasScore ? (float) $q->score : null;
            $q->label     = null;
            $q->label_desc = '';
            $q->tone      = 'secondary';
            $q->pct       = 0.0;
            $q->is_perfect = false;
            $q->positive  = false;

            if ($hasScore) {
                $ratedCount++;
                $sv = (int) round((float) $q->score);

                if ($qType === 'biner') {
                    $q->positive = ((float) $q->score >= 1);
                    $q->label = $opts[$sv]['label'] ?? ($q->positive ? 'Sesuai' : 'Tidak Sesuai');
                    $q->label_desc = $opts[$sv]['desc'] ?? '';
                    $q->tone = $q->positive ? 'success' : 'danger';
                    $q->pct  = $q->positive ? 100.0 : 0.0;
                    $q->is_perfect = $q->positive;
                    $binTotal++;
                    if ($q->positive) {
                        $binOk++;
                        $dist['biner_ok']++;
                    } else {
                        $dist['biner_no']++;
                    }
                } else {
                    $q->label = $opts[$sv]['label'] ?? ('Level ' . $sv);
                    $q->label_desc = $opts[$sv]['desc'] ?? '';
                    $q->pct = max(0.0, min(100.0, ((float) $q->score / $qMax) * 100));
                    $q->tone = $q->pct >= 80 ? 'success' : ($q->pct >= 60 ? 'primary' : ($q->pct >= 40 ? 'info' : ($q->pct >= 20 ? 'warning' : 'danger')));
                    $q->is_perfect = ((float) $q->score >= (float) $qMax);
                    $skSum += (float) $q->score;
                    $skCount++;
                    if ($qMax > $skMax) {
                        $skMax = $qMax;
                    }
                    $dist['skala'][$sv] = ($dist['skala'][$sv] ?? 0) + 1;
                    if ($qMax > $dist['skala_max']) {
                        $dist['skala_max'] = $qMax;
                    }
                }
            } else {
                $dist['belum']++;
            }

            // Bukti auditee
            $files = parse_evidence($q->evidence_filename ?? '');
            if (empty($files) && !empty($q->has_blob)) {
                $files = ['bukti-' . (int) $q->id]; // data lama: isi file di BLOB
            }
            $q->files = $files;
            if (!empty($files)) {
                $questionsWithEvidence++;
                $totalFiles += count($files);
            }

            if (!empty($q->auditee_revisi_sent_at)) {
                $revisiCount++;
            }
            if (!empty($q->improve_request_sent_at)) {
                $improveCount++;
            }
        }

        // 5. Kartu skor akhir sesuai framework
        $binPct = $binTotal > 0 ? ($binOk / $binTotal) * 100 : 0.0;
        $skAvg  = $skCount > 0 ? $skSum / $skCount : 0.0;
        $skPct  = ($skCount > 0 && $skMax > 0) ? ($skAvg / $skMax) * 100 : 0.0;
        $stored = ($audit->final_score !== null) ? (float) $audit->final_score : null;

        $scoreCard = [
            'type'       => $fwType,
            'framework'  => (string) ($audit->framework ?? '-'),
            'main'       => 0.0,
            'normalized' => 0.0,   // setara skala 0-5 (sama seperti Dashboard Pimpinan)
            'bin_pct'    => $binPct,
            'bin_ok'     => $binOk,
            'bin_total'  => $binTotal,
            'sk_avg'     => $skAvg,
            'sk_pct'     => $skPct,
            'sk_count'   => $skCount,
            'sk_max'     => $isScale ? $fwMax : $skMax,
            'level_label' => '',
            'level_desc'  => '',
        ];

        if ($isCombo) {
            $cBin = ($audit->final_score_binary !== null) ? (float) $audit->final_score_binary : $binPct;
            $cSk  = ($audit->final_score_maturity !== null) ? (float) $audit->final_score_maturity : $skPct;
            $scoreCard['bin_pct'] = $cBin;
            $scoreCard['sk_pct']  = $cSk;
            $scoreCard['main']    = $stored ?? (($cBin + $cSk) / 2);
            $scoreCard['normalized'] = ($scoreCard['main'] / 100) * 5;
        } elseif ($isBinary) {
            $main = $stored ?? round($binPct);
            if ($main > 0 && $main <= 1) {
                $main *= 100; // data lama tersimpan sebagai pecahan
            }
            $scoreCard['main'] = $main;
            $scoreCard['normalized'] = ($main / 100) * 5;
        } else {
            $main = $stored ?? round($skAvg, 2);
            $scoreCard['main'] = $main;
            $scoreCard['normalized'] = ($main / $fwMax) * 5;

            $lv = (int) floor($main);
            $scoreCard['level_label'] = $frameworkOptions[$lv]['label'] ?? ('Level ' . $lv);
            $scoreCard['level_desc']  = $frameworkOptions[$lv]['desc'] ?? '';
            $scoreCard['level_no']    = $lv;
        }

        // Kategori: ambang sama dengan Dashboard Pimpinan
        $norm = round(max(0.0, min(5.0, $scoreCard['normalized'])), 1);
        if ($norm >= 4.0) {
            [$catLabel, $catTone] = ['Optimized (Sangat Baik)', 'success'];
        } elseif ($norm >= 3.0) {
            [$catLabel, $catTone] = ['Established (Baik)', 'primary'];
        } elseif ($norm >= 2.0) {
            [$catLabel, $catTone] = ['Repeatable (Cukup)', 'warning'];
        } else {
            [$catLabel, $catTone] = ['Initial (Perlu Perbaikan)', 'danger'];
        }
        $scoreCard['normalized'] = $norm;
        $scoreCard['cat_label']  = $catLabel;
        $scoreCard['cat_tone']   = $catTone;

        // 6. Temuan + RTL
        $findings = $db->table('temuans')
            ->select('temuans.*, aq.clause_code, aq.question_text')
            ->join('audit_questions as aq', 'aq.id = temuans.question_id', 'left')
            ->where('temuans.audit_id', $id)
            ->orderBy("FIELD(temuans.tingkat_risiko, 'Kritis', 'Tinggi', 'Sedang', 'Rendah')", '', false)
            ->orderBy('temuans.id', 'ASC')
            ->get()
            ->getResult();

        $today = new \DateTimeImmutable('today');
        $fs = [
            'total' => 0,
            'open' => 0,
            'in_progress' => 0,
            'closed' => 0,
            'overdue' => 0,
            'kritis' => 0,
            'tinggi' => 0,
            'sedang' => 0,
            'rendah' => 0,
            'anggaran' => 0.0,
            'closure_pct' => 0,
        ];

        foreach ($findings as $f) {
            $fs['total']++;
            $st = strtolower((string) $f->status);
            if (isset($fs[$st])) {
                $fs[$st]++;
            }
            $rk = strtolower((string) $f->tingkat_risiko);
            if (isset($fs[$rk])) {
                $fs[$rk]++;
            }
            $fs['anggaran'] += (float) ($f->rtl_anggaran ?? 0);

            $f->files = parse_evidence($f->bukti_perbaikan ?? '');
            $f->question_no = $questionNo[(int) $f->question_id] ?? null;

            // Ketepatan waktu RTL
            $f->deadline_state = null; // [tone, teks]
            if (!empty($f->rtl_deadline)) {
                $dl = new \DateTimeImmutable((string) $f->rtl_deadline);
                if ($st === 'closed' && !empty($f->closed_at)) {
                    $cl   = new \DateTimeImmutable(date('Y-m-d', strtotime((string) $f->closed_at)));
                    $diff = (int) $dl->diff($cl)->format('%r%a');
                    $f->deadline_state = $diff > 0
                        ? ['danger', 'Selesai terlambat ' . $diff . ' hari']
                        : ['success', 'Selesai tepat waktu'];
                } elseif ($st !== 'closed') {
                    $diff = (int) $today->diff($dl)->format('%r%a');
                    if ($diff < 0) {
                        $fs['overdue']++;
                        $f->deadline_state = ['danger', 'Terlambat ' . abs($diff) . ' hari'];
                    } elseif ($diff === 0) {
                        $f->deadline_state = ['warning', 'Jatuh tempo hari ini'];
                    } else {
                        $f->deadline_state = ['info', 'Sisa ' . $diff . ' hari'];
                    }
                }
            }
        }
        $fs['closure_pct'] = $fs['total'] > 0 ? (int) round(($fs['closed'] / $fs['total']) * 100) : 0;

        $findingByQuestion = [];
        foreach ($findings as $f) {
            $findingByQuestion[(int) $f->question_id][] = $f;
        }
        foreach ($assigned as $q) {
            $q->findings = $findingByQuestion[(int) $q->question_id] ?? [];
        }

        // 7. Riwayat (disusun dari catatan waktu yang tersimpan di database)
        $events = [];
        $addEvent = static function (?string $ts, string $title, string $desc, string $by, string $icon, string $tone) use (&$events): void {
            if (empty($ts) || !strtotime($ts)) {
                return;
            }
            $events[] = ['ts' => $ts, 'title' => $title, 'desc' => $desc, 'by' => $by, 'icon' => $icon, 'tone' => $tone];
        };

        $auditorName = (string) ($audit->auditor_name ?? '-');
        $auditeeName = (string) ($audit->auditee_name ?? '-');
        $qLabel = static fn($q) => ($q->clause_code !== null && $q->clause_code !== '') ? (string) $q->clause_code : ('Pertanyaan ' . $q->no);

        $addEvent($audit->created_at, 'Audit Dibuat', 'Rencana audit dibuat untuk periode ' . (string) ($audit->nama_periode ?? '-') . ' dengan framework ' . (string) ($audit->framework ?? '-') . '.', $auditorName, 'bi-journal-plus', 'primary');

        $uploadTimes = [];
        foreach ($assigned as $q) {
            if (!empty($q->evidence_uploaded_at)) {
                $uploadTimes[] = (string) $q->evidence_uploaded_at;
            }
            if (!empty($q->auditee_revisi_sent_at)) {
                $addEvent((string) $q->auditee_revisi_sent_at, 'Auditee Mengirim Revisi', 'Revisi jawaban/bukti untuk ' . $qLabel($q) . '.', $auditeeName, 'bi-arrow-repeat', 'info');
            }
            if (!empty($q->improve_request_sent_at)) {
                $addEvent((string) $q->improve_request_sent_at, 'Pengajuan Peninjauan Ulang Nilai', 'Auditee meminta nilai ' . $qLabel($q) . ' ditinjau ulang.', $auditeeName, 'bi-arrow-up-circle', 'warning');
            }
        }
        if (!empty($uploadTimes)) {
            sort($uploadTimes);
            $first = $uploadTimes[0];
            $last  = end($uploadTimes);
            $addEvent($first, 'Auditee Mengunggah Jawaban & Bukti', 'Unggahan pertama dari ' . $questionsWithEvidence . ' pertanyaan yang dilampiri bukti (' . $totalFiles . ' file).', $auditeeName, 'bi-cloud-upload', 'info');
            if ($last !== $first) {
                $addEvent($last, 'Unggahan Jawaban & Bukti Terakhir', 'Unggahan terakhir dari auditee sebelum penilaian ditutup.', $auditeeName, 'bi-cloud-check', 'info');
            }
        }

        foreach ($findings as $f) {
            $kode = (!empty($f->clause_code)) ? (string) $f->clause_code : ('Pertanyaan ' . ($f->question_no ?? '-'));
            $addEvent($f->created_at, 'Temuan Dicatat', 'Temuan risiko ' . (string) $f->tingkat_risiko . ' pada ' . $kode . '.', $auditorName, 'bi-exclamation-triangle', 'danger');
            if (!empty($f->revisi_sent_at)) {
                $addEvent((string) $f->revisi_sent_at, 'Auditor Meminta Revisi RTL', 'Revisi RTL untuk temuan pada ' . $kode . '.', $auditorName, 'bi-reply', 'warning');
            }
            if (strtolower((string) $f->status) === 'closed' && !empty($f->closed_at)) {
                $addEvent((string) $f->closed_at, 'Temuan Ditutup (Closed)', 'Perbaikan temuan pada ' . $kode . ' diverifikasi auditor.', $auditorName, 'bi-check-circle', 'success');
            }
        }

        $addEvent($audit->updated_at, 'Audit Difinalisasi', 'Status terakhir: Selesai. Laporan Hasil Audit final dan dapat ditinjau pimpinan.', $auditorName, 'bi-flag', 'success');

        usort($events, static fn($a, $b) => strtotime($a['ts']) <=> strtotime($b['ts']));

        // 8. Kirim data ke view
        return view('pimpinan/daftar_lha/lha_detail', [
            'page_title'    => 'DETAIL LAPORAN HASIL AUDIT (LHA)',
            'page_subtitle' => (string) ($audit->title ?? 'Detail Audit')
                . ' — '
                . (string) ($audit->auditee_name ?? ''),
            'audit'             => $audit,
            'assignedQuestions' => $assigned,
            'totalQuestions'    => $totalQuestions,
            'ratedCount'        => $ratedCount,
            'isBinary'          => $isBinary,
            'isCombo'           => $isCombo,
            'isScale'           => $isScale,
            'fwType'            => $fwType,
            'fwMax'             => $fwMax,
            'frameworkOptions'  => $frameworkOptions,
            'scoreCard'         => $scoreCard,
            'dist'              => $dist,
            'totalFiles'        => $totalFiles,
            'questionsWithEvidence' => $questionsWithEvidence,
            'revisiCount'       => $revisiCount,
            'improveCount'      => $improveCount,
            'findings'          => $findings,
            'findingStats'      => $fs,
            'events'            => $events,
        ]);
    }

    // ==========================================================
    // PREVIEW / DOWNLOAD BUKTI AUDITEE (khusus Pimpinan)
    // ==========================================================
    public function viewEvidence(int $id)
    {
        return $this->serveEvidence($id, false);
    }

    public function downloadEvidence(int $id)
    {
        return $this->serveEvidence($id, true);
    }

    /**
     * Sajikan SATU file bukti milik satu assignment.
     * - Nomor file dipilih lewat query string ?i=0,1,2,... (urutan di daftar evidence_filename).
     * - Alur baru : file fisik di public/uploads/evidence, evidence_filename = JSON array nama acak.
     * - Data lama : isi file di kolom BLOB evidence_file (tetap didukung).
     */
    private function serveEvidence(int $assignmentId, bool $download)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        helper('audit');

        $db = Database::connect();

        // Hanya bukti dari audit yang sudah selesai (LHA final) yang boleh dibuka pimpinan
        $row = $db->table('audit_question_assignments as aqa')
            ->select('aqa.audit_id, aqa.question_id, aqa.evidence_file, aqa.evidence_filename')
            ->join('audits as a', 'a.id = aqa.audit_id')
            ->where('aqa.id', $assignmentId)
            ->where('a.status', 'selesai')
            ->get()
            ->getRow();

        if (!$row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $files = parse_evidence($row->evidence_filename);
        $index = (int) ($this->request->getGet('i') ?? 0);

        $blob     = null;
        $filename = '';

        if (!empty($row->evidence_file)) {
            // ---- Data lama: file tersimpan sebagai BLOB ----
            $blob     = (string) $row->evidence_file;
            $filename = $files[0] ?? trim((string) $row->evidence_filename);
        } else {
            // ---- Alur baru: file fisik di disk ----
            if (!isset($files[$index])) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $filename = basename($files[$index]); // cegah ../ traversal
            $path     = null;
            foreach ([FCPATH . 'uploads/evidence/', WRITEPATH . 'uploads/evidence/'] as $dir) {
                if (is_file($dir . $filename)) {
                    $path = $dir . $filename;
                    break;
                }
            }

            if ($path === null) {
                log_message('error', 'Bukti tidak ditemukan di disk: ' . $filename . ' (assignment ' . $assignmentId . ')');
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $blob = (string) file_get_contents($path);
        }

        if ($filename === '') {
            $filename = 'bukti-' . $assignmentId;
        }
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // 1) Tipe file ditentukan dari ISI file (bukan dari ekstensi yang bisa dipalsukan)
        $mime = '';
        if (class_exists('finfo')) {
            $detected = (new \finfo(FILEINFO_MIME_TYPE))->buffer($blob);
            if (is_string($detected)) {
                $mime = $detected;
            }
        }

        // 2) Fallback ke ekstensi bila deteksi gagal / generik
        $mimeMap = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls'  => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt'  => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'csv'  => 'text/csv',
            'txt'  => 'text/plain',
            'zip'  => 'application/zip',
        ];
        if ($mime === '' || $mime === 'application/octet-stream' || $mime === 'application/zip' || $mime === 'text/plain') {
            $mime = $mimeMap[$ext] ?? ($mime !== '' ? $mime : 'application/octet-stream');
        }

        // Hanya gambar & PDF yang boleh tampil inline di browser; selain itu selalu 'attachment'.
        // (Preview docx/xlsx/zip dirender oleh JavaScript dari hasil fetch, jadi tetap aman.)
        $inlineMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
        $disposition = ($download || !in_array($mime, $inlineMimes, true)) ? 'attachment' : 'inline';

        // Fetch dari modal preview menandai dirinya dengan header X-Preview: tidak dicatat sebagai unduhan.
        $isPreviewFetch = $this->request->getHeaderLine('X-Preview') === '1';

        // Catat ke Log Aktivitas hanya bila file benar-benar diunduh (bukan sekadar preview)
        if ($disposition === 'attachment' && !$isPreviewFetch) {
            helper('download_log');
            catat_download_bukti('jawaban', (int) $row->audit_id, (int) $row->question_id, null, $filename);
        }

        // Nama file aman untuk header: fallback ASCII + versi UTF-8 (emoji, tanda kutip, dsb.)
        $asciiName = preg_replace('/[^\x20-\x7E]/', '_', $filename);
        $asciiName = str_replace(['"', '\\', '%', ';'], '_', $asciiName);

        return $this->response
            ->setContentType($mime, '') // '' = jangan tambahkan "; charset=UTF-8" pada file biner
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . rawurlencode($filename))
            ->setHeader('Content-Length', (string) strlen($blob))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setBody($blob);
    }
}
