<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

class DashboardPimpinanController extends BaseController
{
    // =====================================================================
    // HALAMAN
    // =====================================================================

    /** Dashboard = rekap SATU periode yang sedang berjalan. */
    public function index()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $this->closeExpiredPeriodes();

        // MODE ARSIP: dashboard yang sama, datanya milik periode arsip
        if ($arsip = periode_arsip()) {
            return view('pimpinan/dashboard', $this->buildStats((int) $arsip['id']) + [
                'page_title' => 'Arsip: ' . $arsip['nama_periode'],
                'periode'    => $arsip,
                'is_archive' => true,
                'back_url'   => base_url('pimpinan/arsip-periode'),
            ]);
        }

        // MODE NORMAL (tetap seperti sebelumnya)
        $periode = $this->getCurrentPeriode();
        $data    = $this->buildStats($periode ? (int) $periode['id'] : null);

        return view('pimpinan/dashboard', $data + [
            'page_title' => 'Dashboard Eksekutif',
            'periode'    => $periode,
            'is_archive' => false,
            'back_url'   => null,
        ]);
    }

    /** Arsip Periode: daftar semua periode yang sudah ditutup + ringkasannya (dengan search & filter). */
    public function arsipPeriode()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $this->closeExpiredPeriodes();

        // ---------- Ambil & validasi parameter filter (GET) ----------
        $keyword  = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $tahun    = (string) $this->request->getGet('tahun');
        $semester = (string) $this->request->getGet('semester');
        $urut     = $this->request->getGet('urut') === 'terlama' ? 'terlama' : 'terbaru';

        if (!ctype_digit($tahun)) {
            $tahun = '';
        }
        if (!in_array($semester, ['Ganjil', 'Genap'], true)) {
            $semester = '';
        }

        // ---------- Pilihan dropdown tahun (dari SEMUA periode closed) ----------
        $daftarTahun = $this->db()->table('periodes')
            ->select('tahun')
            ->where('status', 'closed')
            ->groupBy('tahun')
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $totalArsip = (int) $this->db()->table('periodes')
            ->where('status', 'closed')
            ->countAllResults();

        // ---------- Query periode closed + filter ----------
        $builder = $this->db()->table('periodes')->where('status', 'closed');

        if ($keyword !== '') {
            $builder->like('nama_periode', $keyword); // di-escape otomatis oleh Query Builder
        }
        if ($tahun !== '') {
            $builder->where('tahun', (int) $tahun);
        }
        if ($semester !== '') {
            $builder->like('nama_periode', 'Semester ' . $semester);
        }

        $closed = $builder
            ->orderBy('tanggal_mulai', $urut === 'terlama' ? 'ASC' : 'DESC')
            ->get()->getResultArray();

        // Statistik hanya dihitung untuk periode yang lolos filter
        $rows = [];
        foreach ($closed as $p) {
            $rows[] = ['periode' => $p] + $this->buildStats((int) $p['id']);
        }

        return view('pimpinan/arsip_periode', [
            'page_title'  => 'Arsip Periode',
            'current'     => $this->getCurrentPeriode(),
            'rows'        => $rows,
            'totalArsip'  => $totalArsip,
            'daftarTahun' => $daftarTahun,
            'filter'      => [
                'q'        => $keyword,
                'tahun'    => $tahun,
                'semester' => $semester,
                'urut'     => $urut,
            ],
        ]);
    }

    /** Detail arsip: tampilan dashboard yang sama (read-only) untuk satu periode closed. */
    public function arsipPeriodeDetail($id = 0)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $this->closeExpiredPeriodes();

        $periode = $this->db()->table('periodes')->where('id', (int) $id)->get()->getRowArray();

        if (!$periode) {
            return redirect()->to('/pimpinan/arsip-periode')->with('error', 'Periode tidak ditemukan.');
        }
        if ($periode['status'] === 'open') {
            session()->remove('arsip_periode_id');
            return redirect()->to('/pimpinan/dashboard');
        }
        if ($periode['status'] !== 'closed') {
            return redirect()->to('/pimpinan/arsip-periode')->with('error', 'Periode ini belum masuk arsip.');
        }

        session()->set('arsip_periode_id', (int) $periode['id']);
        return redirect()->to('/pimpinan/dashboard');
    }

    /** Menu sidebar "Kembali ke Periode Saat Ini". */
    public function kembaliKePeriodeSaatIni()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        session()->remove('arsip_periode_id');
        return redirect()->to('/pimpinan/dashboard');
    }

    // =====================================================================
    // HELPER
    // =====================================================================

    private function guard(): ?RedirectResponse
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }
        if (session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda bukan pimpinan.');
        }
        return null;
    }

    private function db()
    {
        return \Config\Database::connect();
    }

    /** Periode 'open' yang tanggal_selesai-nya sudah lewat otomatis menjadi 'closed' (masuk arsip). */
    private function closeExpiredPeriodes(): void
    {
        $this->db()->table('periodes')
            ->where('status', 'open')
            ->where('tanggal_selesai <', date('Y-m-d'))
            ->update(['status' => 'closed']);
    }

    /** Periode berjalan = status 'open'. Jika lebih dari satu, pilih yang rentangnya mencakup hari ini / paling baru. */
    private function getCurrentPeriode(): ?array
    {
        $open = $this->db()->table('periodes')->where('status', 'open')->get()->getResultArray();
        if (empty($open)) {
            return null;
        }

        $today = date('Y-m-d');
        usort($open, static function ($a, $b) use ($today) {
            $aIn = $a['tanggal_mulai'] <= $today && $a['tanggal_selesai'] >= $today;
            $bIn = $b['tanggal_mulai'] <= $today && $b['tanggal_selesai'] >= $today;
            if ($aIn !== $bIn) {
                return $bIn <=> $aIn;
            }
            return strcmp($b['tanggal_mulai'], $a['tanggal_mulai']);
        });

        return $open[0];
    }

    /**
     * Seluruh angka dashboard untuk SATU periode (difilter audits.periode_id).
     * $periodeId = null -> semua angka 0.
     */
    private function buildStats(?int $periodeId): array
    {
        $db  = $this->db();
        $pid = (int) $periodeId; // 0 = tidak cocok dengan periode manapun

        // ---------- 1. CAKUPAN SISTEM TERAUDIT ----------
        $rowCakupan = $db->table('audits')
            ->select('COUNT(DISTINCT auditee_id) as total', false)
            ->where('periode_id', $pid)
            ->where('status', 'selesai')
            ->get()->getRow();
        $unitTeraudit = $rowCakupan ? (int) $rowCakupan->total : 0;

        $rowTarget = $db->table('users')
            ->select('COUNT(*) as total', false)
            ->where('role', 'auditee')
            ->get()->getRow();
        $targetSistem = $rowTarget ? (int) $rowTarget->total : 0;
        $targetSistem = max($targetSistem, $unitTeraudit, 1);

        $persentaseCakupan = (int) round(($unitTeraudit / $targetSistem) * 100);

        // ---------- 2. SKOR KEMATANGAN TI (skala 0-5) ----------
        $frameworkMap = [];
        foreach ($db->table('frameworks')->select('nama, scoring_type, max_score')->get()->getResultArray() as $fw) {
            $frameworkMap[$fw['nama']] = [
                'scoring_type' => $fw['scoring_type'] ?? 'binary',
                'max_score'    => max(1, (int) ($fw['max_score'] ?? 1)),
            ];
        }

        $auditSelesai = $db->table('audits')
            ->select('framework, final_score')
            ->where('periode_id', $pid)
            ->where('status', 'selesai')
            ->where('final_score IS NOT NULL')
            ->get()->getResultArray();

        $totalSkor = 0.0;
        $countSkor = 0;
        foreach ($auditSelesai as $row) {
            $score = (float) $row['final_score'];
            $fw    = $frameworkMap[$row['framework']] ?? ['scoring_type' => 'binary', 'max_score' => 1];

            if ($fw['scoring_type'] === 'scale') {
                $normalized = ($score / $fw['max_score']) * 5;
            } elseif ($fw['scoring_type'] === 'gabungan') {
                // framework gabungan: final_score sudah berupa persen (0-100), sama dengan Kinerja Auditee
                $normalized = ($score / 100) * 5;
            } else {
                $normalized = $score <= 1 ? $score * 5 : ($score / 100) * 5;
            }
            $totalSkor += max(0.0, min(5.0, $normalized));
            $countSkor++;
        }
        $averageScore = $countSkor > 0 ? round($totalSkor / $countSkor, 1) : 0.0;

        if ($averageScore >= 4.0) {
            $level = 'Optimized (Sangat Baik)';
            $color = 'success';
        } elseif ($averageScore >= 3.0) {
            $level = 'Established (Baik)';
            $color = 'primary';
        } elseif ($averageScore >= 2.0) {
            $level = 'Repeatable (Cukup)';
            $color = 'warning';
        } else {
            $level = 'Initial (Perlu Perbaikan)';
            $color = 'danger';
        }

        // ---------- 3. TOTAL TEMUAN & DISTRIBUSI RISIKO ----------
        $risikoCounts = ['Kritis' => 0, 'Tinggi' => 0, 'Sedang' => 0, 'Rendah' => 0];
        $totalTemuan  = 0;
        $temuanClosed = 0;

        $risikoRows = $db->table('temuans')
            ->select('temuans.tingkat_risiko, temuans.status, COUNT(*) as jumlah', false)
            ->join('audits', 'audits.id = temuans.audit_id')
            ->where('audits.periode_id', $pid)
            ->groupBy('temuans.tingkat_risiko, temuans.status')
            ->get()->getResultArray();

        foreach ($risikoRows as $row) {
            $key    = (string) ($row['tingkat_risiko'] ?? '');
            $jumlah = (int) $row['jumlah'];
            if (array_key_exists($key, $risikoCounts)) {
                $risikoCounts[$key] += $jumlah;
            }
            $totalTemuan += $jumlah;
            if (($row['status'] ?? '') === 'Closed') {
                $temuanClosed += $jumlah;
            }
        }

        // ---------- 4. TEMUAN PRIORITAS (belum selesai, risiko tertinggi) ----------
        $prioritasRows = $db->table('temuans')
            ->select('temuans.id, temuans.tingkat_risiko, temuans.status,
                      temuans.rtl_deadline, audits.title as audit_title,
                      auditee.fullname as auditee_name')
            ->join('audits', 'audits.id = temuans.audit_id')
            ->join('users as auditee', 'auditee.id = audits.auditee_id', 'left')
            ->where('audits.periode_id', $pid)
            ->whereIn('temuans.status', ['Open', 'In_Progress'])
            ->get()->getResultArray();

        $bobotRisiko = ['Kritis' => 4, 'Tinggi' => 3, 'Sedang' => 2, 'Rendah' => 1];
        $temuanPrioritas = [];
        foreach ($prioritasRows as $row) {
            $risikoLabel = (string) ($row['tingkat_risiko'] ?? 'Sedang');
            $bobot       = $bobotRisiko[$risikoLabel] ?? 2;
            // Overdue: punya deadline RTL yang sudah lewat & belum Closed (aturan sama dengan RtlController)
            $isOverdue   = !empty($row['rtl_deadline'])
                && $row['status'] !== 'Closed'
                && strtotime($row['rtl_deadline']) < strtotime(date('Y-m-d'));

            $temuanPrioritas[] = [
                'kode'           => 'RTL-' . str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT),
                'unit'           => (string) ($row['auditee_name'] ?? ($row['audit_title'] ?? '-')),
                'risiko'         => strtolower($risikoLabel),
                'risiko_label'   => $risikoLabel,
                'skor_prioritas' => $bobot * 10 + ($isOverdue ? 5 : 0),
                // Temuan yang lewat deadline RTL ditampilkan "Overdue" (sama dengan Monitoring Temuan/RTL)
                'status'         => $isOverdue ? 'overdue' : ($row['status'] === 'Closed' ? 'closed' : 'progress'),
                'status_label'   => $isOverdue ? 'Overdue' : ($row['status'] === 'In_Progress' ? 'In-Progress' : 'Open'),
                'is_overdue'     => $isOverdue,
            ];
        }
        usort($temuanPrioritas, static fn($a, $b) => $b['skor_prioritas'] <=> $a['skor_prioritas']);
        $temuanPrioritas = array_slice($temuanPrioritas, 0, 5);

        // ---------- 5. KEMATANGAN PER DOMAIN COBIT 2019 ----------
        $domainLabels = [
            'EDM' => 'EDM (Tata Kelola)',
            'APO' => 'APO (Perencanaan)',
            'BAI' => 'BAI (Pengembangan)',
            'DSS' => 'DSS (Operasional)',
            'MEA' => 'MEA (Pengawasan)',
        ];

        $domainRows = $db->table('audit_question_assignments as aqa')
            ->select('aqa.score, aq.clause_code')
            ->join('audit_questions as aq', 'aq.id = aqa.question_id')
            ->join('audits', 'audits.id = aqa.audit_id')
            ->where('aq.framework', 'COBIT 2019')
            ->where('audits.periode_id', $pid)
            ->where('audits.status', 'selesai')
            ->where('aqa.score IS NOT NULL')
            ->get()->getResultArray();

        $sums = [];
        $counts = [];
        foreach ($domainRows as $row) {
            if (!preg_match('/^([A-Za-z]+)/', (string) $row['clause_code'], $m)) {
                continue;
            }
            $prefix = strtoupper($m[1]);
            if (!isset($domainLabels[$prefix])) {
                continue;
            }
            $sums[$prefix]   = ($sums[$prefix] ?? 0) + (float) $row['score'];
            $counts[$prefix] = ($counts[$prefix] ?? 0) + 1;
        }

        $domains = [];
        foreach ($domainLabels as $code => $label) {
            $avg = !empty($counts[$code]) ? round($sums[$code] / $counts[$code], 1) : 0.0;
            $domains[] = ['label' => $label, 'value' => $avg];
        }

        $totalAudit = (int) $db->table('audits')->where('periode_id', $pid)->countAllResults();

        return [
            'caupan_sistem'      => $unitTeraudit,
            'target_sistem'      => $targetSistem,
            'persentase_cakupan' => $persentaseCakupan,
            'skor_kematangan'    => (float) $averageScore,
            'level_kematangan'   => $level,
            'color_kematangan'   => $color,
            'total_temuan'       => $totalTemuan,
            'temuan_closed'      => $temuanClosed,
            'risiko_counts'      => $risikoCounts,
            'temuan_prioritas'   => $temuanPrioritas,
            'domains'            => $domains,
            'total_audit'        => $totalAudit,
            'audit_selesai'      => $countSkor,
        ];
    }
}
