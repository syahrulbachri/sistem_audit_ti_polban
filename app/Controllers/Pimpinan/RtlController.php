<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use Config\Database;

class RtlController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda bukan pimpinan.');
        }

        $db = Database::connect();

        // Ambil parameter filter
        $search = (string) ($this->request->getGet('search') ?? '');
        $filterFramework = (string) ($this->request->getGet('framework') ?? '');
        $filterPeriode = (string) ($this->request->getGet('periode') ?? '');
        $filterRisiko = (string) ($this->request->getGet('risiko') ?? '');
        $filterStatus = (string) ($this->request->getGet('status') ?? '');
        $filterAuditee = (string) ($this->request->getGet('auditee') ?? '');
        // Selalu dikunci ke periode yang dipantau: periode arsip (mode arsip) atau periode berjalan.
        // -1 = tidak ada periode -> hasil kosong.
        $arsipId       = periode_scope_id();
        $filterPeriode = (string) $arsipId;

        $currentPage = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        if ($currentPage < 1) $currentPage = 1;

        // Ambil daftar periode untuk dropdown
        $periodes = $db->table('periodes')
            ->select('id, nama_periode')
            ->orderBy('nama_periode', 'DESC')
            ->get()
            ->getResult();

        $periodes = array_values(array_filter(
            $periodes,
            static fn($p) => (int) $p->id === $arsipId
        ));

        // Ambil SEMUA framework yang ada di database (dinamis)
        $frameworks = $db->table('audits')
            ->distinct()
            ->select('framework')
            ->where('framework IS NOT NULL')
            ->where('framework !=', '')
            ->orderBy('framework', 'ASC')
            ->get()
            ->getResult();

        // BARU: Ambil daftar auditee untuk filter dropdown
        $auditees = $db->table('audits')
            ->distinct()
            ->select('users.id, users.fullname')
            ->join('users', 'users.id = audits.auditee_id', 'left')
            ->where('audits.status', 'selesai')
            ->orderBy('users.fullname', 'ASC')
            ->get()
            ->getResult();

        // ==========================================================
        // STATISTIK CARD
        // ==========================================================
        $cardScope = static function () use ($db, $arsipId) {
            return $db->table('temuans')
                ->join('audits', 'audits.id = temuans.audit_id')
                ->where('audits.periode_id', $arsipId);
        };

        $totalTemuan = (int) $cardScope()->countAllResults();
        $open        = (int) $cardScope()->where('temuans.status', 'Open')->countAllResults();
        $inProgress  = (int) $cardScope()->where('temuans.status', 'In_Progress')->countAllResults();
        $closed      = (int) $cardScope()->where('temuans.status', 'Closed')->countAllResults();
        $overdue     = (int) $cardScope()
            ->where('temuans.status', 'In_Progress')
            ->where('temuans.rtl_deadline <', date('Y-m-d'))
            ->countAllResults();

        $overallPct = $totalTemuan > 0 ? round(($closed / $totalTemuan) * 100, 1) : 0;

        $summary = [
            'open'          => $open,
            'in_progress'   => $inProgress,
            'overdue'       => $overdue,
            'closed'        => $closed,
            'overall_pct'   => $overallPct,
            'total_temuan'  => $totalTemuan,
        ];

        // ==========================================================
        // BUILD QUERY DENGAN FILTER
        // ==========================================================
        $builder = $db->table('temuans')
            ->select('temuans.*, 
                      audits.title as audit_title,
                      audits.framework,
                      audits.periode_id,
                      periodes.nama_periode,
                      auditee.fullname as auditee_name,
                      audit_questions.clause_code')
            ->join('audits', 'audits.id = temuans.audit_id', 'left')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->join('audit_questions', 'audit_questions.id = temuans.question_id', 'left');

        // Terapkan filter
        if (!empty($filterFramework)) {
            $builder->where('audits.framework', $filterFramework);
        }

        if (!empty($filterPeriode)) {
            $builder->where('audits.periode_id', $filterPeriode);
        }

        // BARU: Terapkan filter Auditee
        if (!empty($filterAuditee)) {
            $builder->where('audits.auditee_id', $filterAuditee);
        }

        if (!empty($filterRisiko)) {
            $builder->where('temuans.tingkat_risiko', $filterRisiko);
        }

        if (!empty($filterStatus)) {
            if ($filterStatus === 'overdue') {
                $builder->where('temuans.status', 'In_Progress');
                $builder->where('temuans.rtl_deadline <', date('Y-m-d'));
            } else {
                $builder->where('temuans.status', ucfirst(str_replace('_', ' ', $filterStatus)));
            }
        }

        // Hapus pagination di server - kirim SEMUA data ke client
        $rtlList = $builder
            ->orderBy('temuans.created_at', 'DESC')
            ->get()
            ->getResult();

        // Format data untuk view
        $formattedList = [];
        foreach ($rtlList as $r) {
            $deadlineNote = '';
            $isOverdue = false;
            if ($r->rtl_deadline) {
                $deadlineDate = strtotime($r->rtl_deadline);
                $today = strtotime(date('Y-m-d'));
                $diff = (int) ceil(($deadlineDate - $today) / (60 * 60 * 24));

                if ($diff < 0 && $r->status !== 'Closed') {
                    $isOverdue = true;
                    $deadlineNote = '(Lewat ' . abs($diff) . ' Hari)';
                } elseif ($diff > 0 && $r->status === 'In_Progress') {
                    $deadlineNote = '(Sisa ' . $diff . ' Hari)';
                } elseif ($diff === 0 && $r->status === 'In_Progress') {
                    $deadlineNote = '(Hari Ini)';
                }
            }

            $progress = (int) ($r->progress ?? 0);
            if ($r->status === 'Closed') {
                $progress = 100;
            } elseif ($r->status === 'Open') {
                $progress = 0;
            }

            $formattedList[] = [
                'id'            => 'RTL-' . str_pad($r->id, 4, '0', STR_PAD_LEFT),
                'clause_code'   => (string) ($r->clause_code ?? '-'),
                'audit_title'   => (string) ($r->audit_title ?? '-'),
                'framework'     => (string) ($r->framework ?? '-'),
                'periode'       => (string) ($r->nama_periode ?? '-'),
                'risiko'        => strtolower((string) ($r->tingkat_risiko ?? 'sedang')),
                'risiko_label'  => ucfirst((string) ($r->tingkat_risiko ?? 'Sedang')),
                'status'        => $isOverdue ? 'overdue' : strtolower(str_replace('_', '', (string) ($r->status ?? 'open'))),
                'status_label'  => $isOverdue ? 'Overdue' : str_replace('_', ' ', ucfirst((string) ($r->status ?? 'Open'))),
                'auditee_name'  => (string) ($r->auditee_name ?? '-'),
                'deskripsi'     => (string) ($r->deskripsi_temuan ?? '-'),
                'rtl_deadline'  => $r->rtl_deadline ? date('d M Y', strtotime($r->rtl_deadline)) : '-',
                'deadline_note' => $deadlineNote,
                'is_overdue'    => $isOverdue,
                'progress'      => $progress,
                'progress_color' => $this->getProgressColor($r->status, $isOverdue),
                'temuan_id'     => (int) $r->id,
                'tanggal_temuan' => $r->created_at ? date('d M Y', strtotime($r->created_at)) : '-',
            ];
        }

        return view('pimpinan/monitoring_rtl', [
            'page_title'      => 'PELACAKAN TINDAK LANJUT / REMEDIASI TEMUAN (RTL TRACKER)',
            'page_subtitle'   => 'Sistem Monitoring Audit TI - Politeknik Negeri Bandung | Role: Pimpinan / SPI',
            'rtlList'         => $formattedList,
            'summary'         => $summary,
            'periodes'        => $periodes,
            'frameworks'      => $frameworks,
            'auditees'        => $auditees,
            'search'          => $search,
            'filterFramework' => $filterFramework,
            'filterPeriode'   => $filterPeriode,
            'filterRisiko'    => $filterRisiko,
            'filterStatus'    => $filterStatus,
            'filterAuditee'   => $filterAuditee,
            'totalData'       => count($formattedList),
        ]);
    }

    private function getProgressColor(string $status, bool $isOverdue): string
    {
        if ($status === 'Closed') return 'green';
        if ($isOverdue) return 'red';
        if ($status === 'In_Progress') return 'orange';
        return 'empty';
    }

    public function detail(string $id)
    {
        if ($redirect = $this->guardPimpinan()) {
            return $redirect;
        }

        helper('audit'); // parse_evidence()

        $numericId = (int) preg_replace('/[^0-9]/', '', $id);
        $db        = Database::connect();

        $rtl = $db->table('temuans')
            ->select('temuans.*,
                audits.title as audit_title,
                audits.framework,
                audits.periode_id,
                audits.status as audit_status,
                audits.deadline as audit_deadline,
                audits.created_at as audit_created_at,
                periodes.nama_periode,
                auditee.fullname as auditee_name,
                auditor.fullname as auditor_name,
                audit_questions.clause_code,
                audit_questions.question_text')
            ->join('audits', 'audits.id = temuans.audit_id', 'left')
            ->join('periodes', 'periodes.id = audits.periode_id', 'left')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->join('users as auditor', 'auditor.id = audits.created_by_auditor', 'left')
            ->join('audit_questions', 'audit_questions.id = temuans.question_id', 'left')
            ->where('temuans.id', $numericId)
            ->get()
            ->getRowArray();

        if (!$rtl) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ((int) $rtl['periode_id'] !== periode_scope_id()) {
            return redirect()->to('/pimpinan/rtl')
                ->with('error', periode_arsip()
                    ? 'Temuan ini bukan bagian dari periode arsip yang sedang dibuka.'
                    : 'Temuan ini bukan bagian dari periode saat ini. Buka melalui menu Arsip Periode untuk melihat periode lain.');
        }

        $statusRaw = (string) ($rtl['status'] ?? 'Open');

        // ==========================================================
        // BUKTI PERBAIKAN (bisa lebih dari satu file: JSON array nama file)
        // Semua akses lewat controller: viewBukti()/downloadBukti() dengan ?i=NOMOR_FILE
        // ==========================================================
        $namaBukti   = parse_evidence($rtl['bukti_perbaikan'] ?? '');
        $buktiFiles  = [];
        $dirBukti    = [FCPATH . 'uploads/bukti_perbaikan/', WRITEPATH . 'uploads/bukti_perbaikan/'];

        // ==========================================================
        // JAWABAN, BUKTI & PENILAIAN AUDITOR (dari proses audit sebelumnya)
        // BLOB tidak ikut di-select (berat); cukup LENGTH()-nya.
        // ==========================================================
        $jawaban = $db->table('audit_question_assignments')
            ->select('id, answer, answered_at, evidence_filename, evidence_uploaded_at, note, score, LENGTH(evidence_file) AS evidence_size', false)
            ->where('audit_id', $rtl['audit_id'])
            ->where('question_id', $rtl['question_id'])
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray() ?: [];

        $jawabanAuditee   = trim((string) ($jawaban['answer'] ?? ''));
        $catatanPenilaian = trim((string) ($jawaban['note'] ?? ''));
        $evSize           = (int) ($jawaban['evidence_size'] ?? 0);

        // Bukti perbaikan: tandai file yang tidak ditemukan di server
        foreach ($namaBukti as $i => $nama) {
            $nama    = basename($nama);
            $path    = $this->locateFile($nama, $dirBukti);
            $missing = ($path === null) && !($i === 0 && $evSize > 0); // file pertama boleh jatuh ke BLOB (alur revisi)
            $buktiFiles[] = $this->buildFileItem(
                $nama,
                $i,
                site_url('pimpinan/rtl/view-bukti/' . $rtl['id']) . '?i=' . $i,
                site_url('pimpinan/rtl/download-bukti/' . $rtl['id']) . '?i=' . $i,
                $path !== null ? (int) @filesize($path) : null,
                $missing
            );
        }

        // Bukti jawaban auditee: alur baru = file fisik (JSON array), data lama = BLOB
        $jawabanFiles = [];
        $namaJawaban  = parse_evidence($jawaban['evidence_filename'] ?? '');
        if ($evSize > 0) {
            $nama = basename($namaJawaban[0] ?? trim((string) ($jawaban['evidence_filename'] ?? '')) ?: 'bukti-jawaban');
            $jawabanFiles[] = $this->buildFileItem(
                $nama,
                0,
                site_url('pimpinan/rtl/view-jawaban/' . $rtl['id']) . '?i=0',
                site_url('pimpinan/rtl/download-jawaban/' . $rtl['id']) . '?i=0',
                $evSize,
                false
            );
        } else {
            foreach ($namaJawaban as $i => $nama) {
                $nama = basename($nama);
                $path = $this->locateFile($nama, [FCPATH . 'uploads/evidence/', WRITEPATH . 'uploads/evidence/']);
                $jawabanFiles[] = $this->buildFileItem(
                    $nama,
                    $i,
                    site_url('pimpinan/rtl/view-jawaban/' . $rtl['id']) . '?i=' . $i,
                    site_url('pimpinan/rtl/download-jawaban/' . $rtl['id']) . '?i=' . $i,
                    $path !== null ? (int) @filesize($path) : null,
                    $path === null
                );
            }
        }

        // ==========================================================
        // HASIL PENILAIAN AUDITOR UNTUK KLAUSUL INI (skor / tingkat kematangan)
        // ==========================================================
        $penilaian = ['label' => 'Belum Dinilai', 'tone' => 'secondary', 'jenis' => 'Penilaian'];
        $fw        = $db->table('frameworks')->where('nama', $rtl['framework'])->get()->getRow();
        $isBinary  = $fw && ($fw->scoring_type ?? '') === 'binary';
        if (isset($jawaban['score']) && $jawaban['score'] !== null) {
            $skor = (int) round((float) $jawaban['score']);
            if ($isBinary) {
                $penilaian = [
                    'label' => $skor > 0 ? 'Sesuai' : 'Tidak Sesuai',
                    'tone'  => $skor > 0 ? 'success' : 'danger',
                    'jenis' => 'Hasil Penilaian',
                ];
            } else {
                $opt = $fw ? $db->table('framework_options')
                    ->where('framework_id', $fw->id)
                    ->where('score_value', $skor)
                    ->get()->getRow() : null;
                $tone = [0 => 'danger', 1 => 'warning', 2 => 'info', 3 => 'primary', 4 => 'success', 5 => 'success'][$skor] ?? 'secondary';
                $penilaian = [
                    'label' => 'Level ' . $skor . ($opt ? ' - ' . $opt->label : ''),
                    'tone'  => $tone,
                    'jenis' => 'Tingkat Kematangan',
                ];
            }
        }

        // ==========================================================
        // DEADLINE & STATUS
        // ==========================================================
        $hariKeDeadline = null; // negatif = lewat
        if (!empty($rtl['rtl_deadline'])) {
            $hariKeDeadline = (int) (new \DateTime(date('Y-m-d')))
                ->diff(new \DateTime(date('Y-m-d', strtotime($rtl['rtl_deadline']))))
                ->format('%r%a');
        }

        $isOverdue = ($statusRaw === 'In_Progress' && $hariKeDeadline !== null && $hariKeDeadline < 0);
        $statusKey = $statusRaw === 'Closed' ? 'closed' : ($isOverdue ? 'overdue' : ($statusRaw === 'In_Progress' ? 'inprogress' : 'open'));

        $deadlineText  = '';
        $deadlineTone  = 'muted';
        if ($hariKeDeadline !== null) {
            if ($statusRaw === 'Closed') {
                if (!empty($rtl['closed_at'])) {
                    $selisih = (int) (new \DateTime(date('Y-m-d', strtotime($rtl['rtl_deadline']))))
                        ->diff(new \DateTime(date('Y-m-d', strtotime($rtl['closed_at']))))
                        ->format('%r%a');
                    if ($selisih > 0) {
                        $deadlineText = 'Selesai terlambat ' . $selisih . ' hari';
                        $deadlineTone = 'danger';
                    } else {
                        $deadlineText = 'Selesai tepat waktu';
                        $deadlineTone = 'success';
                    }
                }
            } elseif ($hariKeDeadline < 0) {
                $deadlineText = 'Terlambat ' . abs($hariKeDeadline) . ' hari';
                $deadlineTone = 'danger';
            } elseif ($hariKeDeadline === 0) {
                $deadlineText = 'Jatuh tempo hari ini';
                $deadlineTone = 'warning';
            } elseif ($hariKeDeadline <= 7) {
                $deadlineText = 'Sisa ' . $hariKeDeadline . ' hari';
                $deadlineTone = 'warning';
            } else {
                $deadlineText = 'Sisa ' . $hariKeDeadline . ' hari';
                $deadlineTone = 'success';
            }
        }

        $statusVerifMap = [
            'Open'        => 'Menunggu Tindak Lanjut Auditee',
            'In_Progress' => 'Sedang dalam Perbaikan oleh Auditee',
            'Closed'      => 'Terverifikasi & Ditutup oleh Auditor',
        ];

        // ==========================================================
        // TEMUAN LAIN PADA AUDIT YANG SAMA
        // ==========================================================
        $temuanAudit = $db->table('temuans')
            ->select('temuans.id, temuans.tingkat_risiko, temuans.status, temuans.rtl_deadline, audit_questions.clause_code')
            ->join('audit_questions', 'audit_questions.id = temuans.question_id', 'left')
            ->where('temuans.audit_id', $rtl['audit_id'])
            ->orderBy('temuans.id', 'ASC')
            ->get()
            ->getResultArray();

        $relatedList  = [];
        $relatedClosed = 0;
        foreach ($temuanAudit as $t) {
            if ($t['status'] === 'Closed') {
                $relatedClosed++;
            }
            $overdueT = $t['status'] === 'In_Progress' && !empty($t['rtl_deadline']) && $t['rtl_deadline'] < date('Y-m-d');
            $relatedList[] = [
                'kode'    => 'RTL-' . str_pad((string) $t['id'], 4, '0', STR_PAD_LEFT),
                'klausul' => (string) ($t['clause_code'] ?? '-'),
                'risiko'  => strtolower((string) ($t['tingkat_risiko'] ?? 'sedang')),
                'risiko_label' => (string) ($t['tingkat_risiko'] ?? 'Sedang'),
                'status'  => $t['status'] === 'Closed' ? 'closed' : ($overdueT ? 'overdue' : ($t['status'] === 'In_Progress' ? 'inprogress' : 'open')),
                'status_label' => $t['status'] === 'Closed' ? 'Closed' : ($overdueT ? 'Overdue' : str_replace('_', ' ', (string) $t['status'])),
                'current' => (int) $t['id'] === (int) $rtl['id'],
            ];
        }

        // ==========================================================
        // TIMELINE PENYELESAIAN
        // ==========================================================
        $hasRtl      = trim((string) ($rtl['rtl_description'] ?? '')) !== '';
        $approved    = in_array($statusRaw, ['In_Progress', 'Closed'], true);
        $jmlBukti    = count($buktiFiles);
        $auditorName = (string) ($rtl['auditor_name'] ?? 'Auditor');

        $steps = [
            [
                'title' => 'Temuan Dibuat',
                'state' => 'done',
                'meta'  => $this->tgl($rtl['created_at'] ?? null, true),
                'desc'  => 'Dicatat oleh ' . $auditorName,
            ],
            [
                'title' => 'RTL Diajukan',
                'state' => $hasRtl ? 'done' : 'current',
                'meta'  => '',
                'desc'  => $hasRtl ? 'Auditee menyusun rencana aksi' : 'Menunggu Auditee menyusun RTL',
            ],
            [
                'title' => 'RTL Disetujui',
                'state' => $approved ? 'done' : ($hasRtl ? 'current' : 'pending'),
                'meta'  => '',
                'desc'  => $approved ? 'Disetujui oleh Auditor' : ($hasRtl ? 'Menunggu review Auditor' : 'Belum diajukan'),
            ],
            [
                'title' => 'Perbaikan & Bukti',
                'state' => $statusRaw === 'Closed' ? 'done' : ($statusRaw === 'In_Progress' ? ($isOverdue ? 'warning' : 'current') : 'pending'),
                'meta'  => !empty($rtl['rtl_deadline']) ? 'Target ' . $this->tgl($rtl['rtl_deadline']) : '',
                'desc'  => $jmlBukti > 0 ? $jmlBukti . ' berkas bukti diunggah' : ($statusRaw === 'Open' ? 'Belum dimulai' : 'Belum ada bukti diunggah'),
            ],
            [
                'title' => 'Verifikasi & Closed',
                'state' => $statusRaw === 'Closed' ? 'done' : 'pending',
                'meta'  => $statusRaw === 'Closed' ? $this->tgl($rtl['closed_at'] ?? null, true) : '',
                'desc'  => $statusRaw === 'Closed' ? 'Diverifikasi oleh Auditor' : 'Menunggu verifikasi Auditor',
            ],
        ];

        $tahapAktif = 0;
        foreach ($steps as $i => $s) {
            if ($s['state'] === 'done') {
                $tahapAktif = $i + 1;
            }
        }

        $rtlData = [
            'id'                     => 'RTL-' . str_pad((string) $rtl['id'], 4, '0', STR_PAD_LEFT),
            'audit_id'               => (int) ($rtl['audit_id'] ?? 0),
            'risiko'                 => strtolower((string) ($rtl['tingkat_risiko'] ?? 'sedang')),
            'risiko_label'           => ucfirst((string) ($rtl['tingkat_risiko'] ?? 'Sedang')),
            'status'                 => $statusKey,
            'status_label'           => $statusKey === 'overdue' ? 'Overdue' : str_replace('_', ' ', $statusRaw),
            'judul'                  => (string) ($rtl['deskripsi_temuan'] ?? '-'),
            'lha_kode'               => 'LHA-' . date('Y', strtotime($rtl['audit_created_at'] ?? $rtl['created_at'] ?? 'now')) . '-' . str_pad((string) ($rtl['audit_id'] ?? 0), 3, '0', STR_PAD_LEFT),
            'lha_nama'               => (string) ($rtl['audit_title'] ?? '-'),
            'unit'                   => (string) ($rtl['auditee_name'] ?? '-'),
            'sistem'                 => (string) ($rtl['framework'] ?? '-'),
            'deskripsi'              => trim((string) ($rtl['deskripsi_temuan'] ?? '')),
            'rekomendasi'            => trim((string) ($rtl['rekomendasi'] ?? '')),
            'question_text'          => (string) ($rtl['question_text'] ?? '-'),
            'clause_code'            => (string) ($rtl['clause_code'] ?? '-'),
            'jawaban_auditee'        => $jawabanAuditee,
            'jawaban_at'             => $this->tgl($jawaban['answered_at'] ?? null, true),
            'jawaban_files'          => $jawabanFiles,
            'jawaban_upload_at'      => $this->tgl($jawaban['evidence_uploaded_at'] ?? null, true),
            'catatan_penilaian'      => $catatanPenilaian,
            'penilaian'              => $penilaian,
            'rtl_description'        => trim((string) ($rtl['rtl_description'] ?? '')),
            'rtl_anggaran'           => (float) ($rtl['rtl_anggaran'] ?? 0),
            'rtl_deadline'           => $this->tgl($rtl['rtl_deadline'] ?? null),
            'rtl_deadline_text'      => $deadlineText,
            'rtl_deadline_tone'      => $deadlineTone,
            'bukti_files'            => $buktiFiles,
            'catatan_verifikasi'     => trim((string) ($rtl['auditor_note'] ?? '')),
            'periode'                => (string) ($rtl['nama_periode'] ?? '-'),
            'auditor_name'           => $auditorName,
            'audit_status'           => ucfirst(str_replace('_', ' ', (string) ($rtl['audit_status'] ?? '-'))),
            'audit_deadline'         => $this->tgl($rtl['audit_deadline'] ?? null),
            'audit_created_at'       => $this->tgl($rtl['audit_created_at'] ?? null),
            'created_at'             => $this->tgl($rtl['created_at'] ?? null, true),
            'updated_at'             => $this->tgl($rtl['updated_at'] ?? null, true),
            'revisi_sent_at'         => !empty($rtl['revisi_sent_at']) ? $this->tgl($rtl['revisi_sent_at'], true) : null,
            'closed_at'              => !empty($rtl['closed_at']) ? $this->tgl($rtl['closed_at'], true) : null,
            'status_verifikasi'      => $statusVerifMap[$statusRaw] ?? 'Belum diketahui',
            'status_verifikasi_note' => $this->getStatusNote($statusRaw),
            'steps'                  => $steps,
            'tahap_aktif'            => $tahapAktif,
            'related'                => $relatedList,
            'related_closed'         => $relatedClosed,
        ];

        return view('pimpinan/monitoring_rtl/rtl_detail', [
            'page_title'    => 'DETAIL RENCANA TINDAK LANJUT (RTL)',
            'page_subtitle' => $rtlData['id'] . ' — ' . $rtlData['judul'],
            'rtl'           => $rtlData,
        ]);
    }

    // ==========================================================
    // PREVIEW / DOWNLOAD BUKTI PERBAIKAN  (?i=NOMOR_FILE)
    // ==========================================================
    public function viewBukti(int $temuanId)
    {
        return $this->serveBukti($temuanId, false);
    }

    public function downloadBukti(int $temuanId)
    {
        return $this->serveBukti($temuanId, true);
    }

    // ==========================================================
    // PREVIEW / DOWNLOAD BUKTI JAWABAN AUDITEE  (?i=NOMOR_FILE)
    // (URL memakai ID temuan, bukan ID assignment)
    // ==========================================================
    public function viewJawaban(int $temuanId)
    {
        return $this->serveJawabanEvidence($temuanId, false);
    }

    public function downloadJawaban(int $temuanId)
    {
        return $this->serveJawabanEvidence($temuanId, true);
    }

    private function guardPimpinan()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }
        if (session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        return null;
    }

    /**
     * Bukti perbaikan.
     * Urutan: file fisik (public/ lalu writable/uploads/bukti_perbaikan) ->
     * untuk file pertama, fallback ke BLOB hasil alur revisi auditee.
     */
    private function serveBukti(int $temuanId, bool $download)
    {
        if ($redirect = $this->guardPimpinan()) {
            return $redirect;
        }

        helper('audit');
        $db = Database::connect();

        $temuan = $db->table('temuans')
            ->select('id, audit_id, question_id, bukti_perbaikan')
            ->where('id', $temuanId)
            ->get()
            ->getRowArray();

        if (!$temuan || empty($temuan['bukti_perbaikan'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Bukti perbaikan untuk temuan ini tidak tersedia.'
            );
        }

        $files = parse_evidence($temuan['bukti_perbaikan']);
        $index = (int) ($this->request->getGet('i') ?? 0);

        if (!isset($files[$index])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $filename = basename($files[$index]); // cegah ../ traversal
        $path     = $this->locateFile($filename, [FCPATH . 'uploads/bukti_perbaikan/', WRITEPATH . 'uploads/bukti_perbaikan/']);
        $content  = null;

        if ($path !== null) {
            $content = (string) file_get_contents($path);
        } elseif ($index === 0) {
            $blobRow = $db->table('audit_question_assignments')
                ->select('evidence_file, evidence_filename')
                ->where('audit_id', $temuan['audit_id'])
                ->where('question_id', $temuan['question_id'])
                ->where('evidence_file IS NOT NULL')
                ->orderBy('evidence_uploaded_at', 'DESC')
                ->get()
                ->getRowArray();

            if ($blobRow && !empty($blobRow['evidence_file'])) {
                $content = (string) $blobRow['evidence_file'];
                $nama    = parse_evidence($blobRow['evidence_filename'] ?? '')[0] ?? '';
                if ($nama !== '') {
                    $filename = basename($nama);
                }
            }
        }

        if ($content === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'File bukti "' . $filename . '" tercatat di database, tetapi berkasnya tidak ditemukan di server.'
            );
        }

        return $this->sendEvidence($content, $filename, $download, 'perbaikan', $temuan);
    }

    /**
     * Bukti yang dikirim auditee saat menjawab.
     * - Alur baru : file fisik di uploads/evidence, evidence_filename = JSON array.
     * - Data lama : BLOB di kolom evidence_file.
     */
    private function serveJawabanEvidence(int $temuanId, bool $download)
    {
        if ($redirect = $this->guardPimpinan()) {
            return $redirect;
        }

        helper('audit');
        $db = Database::connect();

        $temuan = $db->table('temuans')
            ->select('id, audit_id, question_id')
            ->where('id', $temuanId)
            ->get()
            ->getRowArray();

        if (!$temuan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $row = $db->table('audit_question_assignments')
            ->select('evidence_file, evidence_filename')
            ->where('audit_id', $temuan['audit_id'])
            ->where('question_id', $temuan['question_id'])
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Auditee tidak mengunggah bukti untuk pertanyaan ini.'
            );
        }

        $files = parse_evidence($row['evidence_filename'] ?? '');

        if (!empty($row['evidence_file'])) {
            $content  = (string) $row['evidence_file'];
            $filename = basename($files[0] ?? trim((string) ($row['evidence_filename'] ?? '')) ?: 'bukti-jawaban');
        } else {
            $index = (int) ($this->request->getGet('i') ?? 0);
            if (!isset($files[$index])) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                    'Auditee tidak mengunggah bukti untuk pertanyaan ini.'
                );
            }
            $filename = basename($files[$index]);
            $path     = $this->locateFile($filename, [FCPATH . 'uploads/evidence/', WRITEPATH . 'uploads/evidence/']);
            if ($path === null) {
                log_message('error', 'Bukti jawaban tidak ditemukan di disk: ' . $filename . ' (temuan ' . $temuanId . ')');
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            $content = (string) file_get_contents($path);
        }

        return $this->sendEvidence($content, $filename, $download, 'jawaban', $temuan);
    }

    /**
     * Kirim isi file ke browser (sama seperti penyajian bukti di detail LHA):
     * - tipe ditentukan dari ISI file, fallback ke ekstensi
     * - hanya gambar & PDF yang tampil inline; selain itu selalu attachment
     * - unduhan (bukan preview) dicatat ke Log Aktivitas
     */
    private function sendEvidence(string $content, string $filename, bool $download, string $jenis, array $temuan)
    {
        $ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = $this->guessMime($filename, $content);

        $inlineMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
        $disposition = ($download || !in_array($mime, $inlineMimes, true)) ? 'attachment' : 'inline';

        // Fetch dari modal preview menandai dirinya dengan header X-Preview: tidak dicatat sebagai unduhan.
        $isPreviewFetch = $this->request->getHeaderLine('X-Preview') === '1';

        if ($disposition === 'attachment' && !$isPreviewFetch) {
            helper('download_log');
            catat_download_bukti($jenis, (int) $temuan['audit_id'], (int) $temuan['question_id'], (int) $temuan['id'], $filename);
        }

        $asciiName = preg_replace('/[^\x20-\x7E]/', '_', $filename);
        $asciiName = str_replace(['"', '\\', '%', ';'], '_', $asciiName);

        return $this->response
            ->setContentType($mime, '')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . rawurlencode($filename))
            ->setHeader('Content-Length', (string) strlen($content))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setBody($content);
    }

    /** Cari file di daftar folder; hanya nama file (tanpa path) yang diterima. */
    private function locateFile(string $filename, array $dirs): ?string
    {
        $filename = basename($filename);
        if ($filename === '') {
            return null;
        }
        foreach ($dirs as $dir) {
            if (is_file($dir . $filename)) {
                return $dir . $filename;
            }
        }

        return null;
    }

    /** Data satu kartu berkas untuk view (ikon, warna, URL preview/unduh). */
    private function buildFileItem(string $name, int $i, string $viewUrl, string $dlUrl, ?int $size, bool $missing): array
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $iconMap = [
            'pdf'  => ['bi-file-earmark-pdf', 'text-danger'],
            'doc'  => ['bi-file-earmark-word', 'text-primary'],
            'docx' => ['bi-file-earmark-word', 'text-primary'],
            'xls'  => ['bi-file-earmark-excel', 'text-success'],
            'xlsx' => ['bi-file-earmark-excel', 'text-success'],
            'csv'  => ['bi-file-earmark-excel', 'text-success'],
            'ppt'  => ['bi-file-earmark-ppt', 'text-warning'],
            'pptx' => ['bi-file-earmark-ppt', 'text-warning'],
            'zip'  => ['bi-file-earmark-zip', 'text-secondary'],
            'rar'  => ['bi-file-earmark-zip', 'text-secondary'],
            'txt'  => ['bi-file-earmark-text', 'text-secondary'],
        ];
        [$icon, $color] = $iconMap[$ext] ?? ['bi-file-earmark', 'text-secondary'];

        return [
            'name'         => $name,
            'index'        => $i,
            'ext'          => $ext,
            'is_image'     => in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true),
            'icon'         => $icon,
            'color'        => $color,
            'size_label'   => $size !== null && $size > 0 ? $this->formatBytes($size) : '',
            'missing'      => $missing,
            'view_url'     => $viewUrl,
            'download_url' => $dlUrl,
        ];
    }

    private function tgl($value, bool $withTime = false): string
    {
        if (empty($value) || strpos((string) $value, '0000-00-00') === 0) {
            return '-';
        }
        $ts = strtotime((string) $value);
        if ($ts === false) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts)
            . ($withTime ? ' ' . date('H:i', $ts) : '');
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024) . ' KB';
        }

        return $bytes . ' B';
    }

    private function guessMime(string $filename, string $content = ''): string
    {
        $mime = '';
        if ($content !== '' && class_exists('finfo')) {
            $detected = (new \finfo(FILEINFO_MIME_TYPE))->buffer($content);
            if (is_string($detected)) {
                $mime = $detected;
            }
        }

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

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($mime === '' || in_array($mime, ['application/octet-stream', 'application/zip', 'text/plain', 'application/x-empty'], true)) {
            $mime = $mimeMap[$ext] ?? ($mime !== '' && $mime !== 'application/x-empty' ? $mime : 'application/octet-stream');
        }

        return $mime;
    }

    private function getStatusNote(string $status): string
    {
        return match ($status) {
            'Open'        => 'Temuan ini <b>menunggu Auditee</b> untuk membuat Rencana Tindak Lanjut (RTL). Auditor akan me-review RTL yang diajukan.',
            'In_Progress' => 'RTL telah <b>disetujui Auditor</b>. Auditee sedang mengerjakan perbaikan sesuai rencana yang telah disepakati.',
            'Closed'      => 'RTL telah dinyatakan <b>Closed (Selesai)</b> setelah bukti perbaikan diverifikasi oleh Auditor.',
            default       => 'Status tidak diketahui.',
        };
    }
}
