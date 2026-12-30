<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Kinerja Auditee: tren skor kematangan tiap auditee dari periode ke periode.
 *
 * - Lintas periode, tetapi hanya sampai periode yang sedang dipantau (periode_scope():
 *   periode berjalan, atau periode arsip jika sedang membuka arsip). Periode setelahnya
 *   (belum dimulai) tidak ditampilkan.
 * - Skor tiap audit dinormalisasi ke skala 0-5 dengan rumus yang sama seperti
 *   DashboardPimpinanController::buildStats(), lalu skor lintas framework digabung (rata-rata).
 * - Hanya audit berstatus 'selesai' yang punya skor. Periode 'open' ditandai sementara.
 */
class KinerjaAuditeeController extends BaseController
{
    /** Selisih minimal agar dianggap naik/turun (bukan stabil). */
    private const AMBANG_DELTA = 0.1;

    // =====================================================================
    // HALAMAN
    // =====================================================================

    public function index()
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $semuaPeriode = $this->loadPeriodes();

        // ---------- Filter (divalidasi terhadap data yang ada) ----------
        $idPeriodeValid = array_map(static fn($p) => (int) $p['id'], $semuaPeriode);

        $dari   = (int) $this->request->getGet('dari');
        $sampai = (int) $this->request->getGet('sampai');
        if (!in_array($dari, $idPeriodeValid, true)) {
            $dari = 0;
        }
        if (!in_array($sampai, $idPeriodeValid, true)) {
            $sampai = 0;
        }

        $idxDari   = $dari ? (int) array_search($dari, $idPeriodeValid, true) : 0;
        $idxSampai = $sampai ? (int) array_search($sampai, $idPeriodeValid, true) : max(0, count($semuaPeriode) - 1);
        if ($idxDari > $idxSampai) {
            [$idxDari, $idxSampai] = [$idxSampai, $idxDari];
        }
        $periodes = array_values(array_slice($semuaPeriode, $idxDari, $idxSampai - $idxDari + 1));

        // Daftar auditee untuk dropdown
        $daftarAuditee = $this->db()->table('users')
            ->select('id, fullname')
            ->where('role', 'auditee')
            ->orderBy('fullname', 'ASC')
            ->get()->getResultArray();

        $idAuditeeValid = array_map(static fn($u) => (int) $u['id'], $daftarAuditee);
        $filterAuditee  = (int) $this->request->getGet('auditee');
        if (!in_array($filterAuditee, $idAuditeeValid, true)) {
            $filterAuditee = 0;
        }

        $auditeeTampil = $filterAuditee
            ? array_values(array_filter($daftarAuditee, static fn($u) => (int) $u['id'] === $filterAuditee))
            : $daftarAuditee;

        // ---------- Hitung tren ----------
        $trend = $this->buildTrend($periodes);

        $rows = [];
        foreach ($auditeeTampil as $u) {
            $rows[] = $this->susunBaris((int) $u['id'], (string) $u['fullname'], $periodes, $trend);
        }

        // Urutkan: yang punya skor di atas, skor terbaru tertinggi dulu
        usort($rows, static function ($a, $b) {
            if (($a['skor_terbaru'] === null) !== ($b['skor_terbaru'] === null)) {
                return $a['skor_terbaru'] === null ? 1 : -1;
            }
            return ($b['skor_terbaru'] ?? 0) <=> ($a['skor_terbaru'] ?? 0);
        });

        // ---------- Ringkasan kartu ----------
        $membaik = $menurun = $stabil = 0;
        foreach ($rows as $r) {
            if ($r['tren'] === 'naik') {
                $membaik++;
            } elseif ($r['tren'] === 'turun') {
                $menurun++;
            } elseif ($r['tren'] === 'stabil') {
                $stabil++;
            }
        }

        // ---------- Data grafik ----------
        $labels = array_map(static fn($p) => (string) $p['nama_periode'], $periodes);
        $idxSementara = -1;
        foreach ($periodes as $i => $p) {
            if ($p['status'] === 'open' && periode_arsip_id() === 0) {
                $idxSementara = $i;
            }
        }

        $datasets = [];
        foreach ($rows as $r) {
            if ($r['skor_terbaru'] === null) {
                continue;
            }
            $datasets[] = [
                'label' => $r['nama'],
                'data'  => array_map(static fn($c) => $c['skor'], $r['cells']),
            ];
        }

        return view('pimpinan/kinerja_auditee', [
            'page_title'    => 'Kinerja Auditee',
            'periodes'      => $periodes,
            'semuaPeriode'  => $semuaPeriode,
            'rows'          => $rows,
            'daftarAuditee' => $daftarAuditee,
            'filter'        => ['auditee' => $filterAuditee, 'dari' => $dari, 'sampai' => $sampai],
            'ringkasan'     => ['membaik' => $membaik, 'menurun' => $menurun, 'stabil' => $stabil, 'total' => count($rows)],
            'chart'         => ['labels' => $labels, 'datasets' => $datasets, 'sementara' => $idxSementara],
        ]);
    }

    /** Detail satu auditee: tren + rincian audit per periode. */
    public function detail($id = 0)
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $id = (int) $id;
        $user = $this->db()->table('users')
            ->select('id, fullname')
            ->where('id', $id)
            ->where('role', 'auditee')
            ->get()->getRowArray();

        if (!$user) {
            return redirect()->to('/pimpinan/kinerja-auditee')->with('error', 'Auditee tidak ditemukan.');
        }

        $periodes = $this->loadPeriodes();
        $trend    = $this->buildTrend($periodes, $id);
        $baris    = $this->susunBaris($id, (string) $user['fullname'], $periodes, $trend);

        // Rincian audit per periode (terbaru di atas)
        $rincian = [];
        foreach (array_reverse($periodes) as $p) {
            $pid = (int) $p['id'];
            $rincian[] = [
                'periode' => $p,
                'audits'  => $trend['audits'][$id][$pid] ?? [],
                'skor'    => $baris['cells'][array_search($pid, array_column($periodes, 'id'))]['skor'] ?? null,
            ];
        }

        $idxSementara = -1;
        foreach ($periodes as $i => $p) {
            if ($p['status'] === 'open' && periode_arsip_id() === 0) {
                $idxSementara = $i;
            }
        }

        return view('pimpinan/kinerja_auditee/kinerja_auditee_detail', [
            'page_title' => 'Kinerja: ' . $user['fullname'],
            'auditee'    => $user,
            'baris'      => $baris,
            'rincian'    => $rincian,
            'chart'      => [
                'labels'    => array_map(static fn($p) => (string) $p['nama_periode'], $periodes),
                'data'      => array_map(static fn($c) => $c['skor'], $baris['cells']),
                'sementara' => $idxSementara,
            ],
        ]);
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

    /**
     * Periode open + closed, urut kronologis (lama -> baru), dibatasi sampai periode
     * yang sedang dipantau (periode_scope()). Draft & periode setelahnya tidak ikut.
     * Jika tidak ada periode berjalan/arsip, tampilkan semua periode closed.
     */
    private function loadPeriodes(): array
    {
        helper('periode');

        $q = $this->db()->table('periodes')
            ->whereIn('status', ['open', 'closed'])
            ->orderBy('tanggal_mulai', 'ASC');

        $scope = periode_scope();
        if ($scope) {
            $q->where('tanggal_mulai <=', $scope['tanggal_mulai']);
        } else {
            $q->where('status', 'closed');
        }

        return $q->get()->getResultArray();
    }

    /** Normalisasi final_score ke skala 0-5 (sama dengan DashboardPimpinanController). */
    private function normalisasi(array $frameworkMap, ?string $framework, float $score): float
    {
        $fw = $frameworkMap[(string) $framework] ?? ['scoring_type' => 'binary', 'max_score' => 1];

        if ($fw['scoring_type'] === 'scale') {
            $n = ($score / $fw['max_score']) * 5;
        } elseif ($fw['scoring_type'] === 'gabungan') {
            // framework gabungan: final_score sudah berupa persen (0-100)
            $n = ($score / 100) * 5;
        } else {
            $n = $score <= 1 ? $score * 5 : ($score / 100) * 5;
        }

        return max(0.0, min(5.0, $n));
    }

    /** Label level + warna Bootstrap (sama dengan dashboard). */
    private function level(float $skor): array
    {
        if ($skor >= 4.0) {
            return ['Optimized (Sangat Baik)', 'success'];
        }
        if ($skor >= 3.0) {
            return ['Established (Baik)', 'primary'];
        }
        if ($skor >= 2.0) {
            return ['Repeatable (Cukup)', 'warning'];
        }
        return ['Initial (Perlu Perbaikan)', 'danger'];
    }

    /**
     * Kumpulkan skor audit & statistik temuan, dikelompokkan per auditee per periode.
     *
     * @return array{audits: array, temuan: array}
     */
    private function buildTrend(array $periodes, ?int $auditeeId = null): array
    {
        $hasil = ['audits' => [], 'temuan' => []];
        if (empty($periodes)) {
            return $hasil;
        }

        $db         = $this->db();
        $periodeIds = array_map(static fn($p) => (int) $p['id'], $periodes);

        $frameworkMap = [];
        foreach ($db->table('frameworks')->select('nama, scoring_type, max_score')->get()->getResultArray() as $fw) {
            $frameworkMap[$fw['nama']] = [
                'scoring_type' => $fw['scoring_type'] ?? 'binary',
                'max_score'    => max(1, (int) ($fw['max_score'] ?? 1)),
            ];
        }

        // ---------- Audit selesai yang punya skor ----------
        $qAudit = $db->table('audits')
            ->select('id, title, auditee_id, periode_id, framework, final_score')
            ->where('status', 'selesai')
            ->where('final_score IS NOT NULL')
            ->whereIn('periode_id', $periodeIds);
        if ($auditeeId) {
            $qAudit->where('auditee_id', $auditeeId);
        }

        $temuanPerAudit = $this->temuanPerAudit($periodeIds, $auditeeId);

        foreach ($qAudit->get()->getResultArray() as $a) {
            $aid = (int) $a['auditee_id'];
            $pid = (int) $a['periode_id'];

            $hasil['audits'][$aid][$pid][] = [
                'id'        => (int) $a['id'],
                'title'     => (string) $a['title'],
                'framework' => (string) ($a['framework'] ?? '-'),
                'skor'      => round($this->normalisasi($frameworkMap, $a['framework'], (float) $a['final_score']), 2),
                'temuan'    => $temuanPerAudit[(int) $a['id']]['total'] ?? 0,
                'closed'    => $temuanPerAudit[(int) $a['id']]['closed'] ?? 0,
            ];
        }

        // ---------- Statistik temuan per auditee per periode ----------
        $qTemuan = $db->table('temuans t')
            ->select("a.auditee_id, a.periode_id, COUNT(*) AS total,
                      SUM(CASE WHEN t.status = 'Closed' THEN 1 ELSE 0 END) AS closed,
                      AVG(CASE WHEN t.status = 'Closed' AND t.closed_at IS NOT NULL
                               THEN DATEDIFF(t.closed_at, t.created_at) END) AS rata_hari", false)
            ->join('audits a', 'a.id = t.audit_id')
            ->where('a.status', 'selesai')
            ->whereIn('a.periode_id', $periodeIds)
            ->groupBy('a.auditee_id, a.periode_id');
        if ($auditeeId) {
            $qTemuan->where('a.auditee_id', $auditeeId);
        }

        foreach ($qTemuan->get()->getResultArray() as $t) {
            $hasil['temuan'][(int) $t['auditee_id']][(int) $t['periode_id']] = [
                'total'     => (int) $t['total'],
                'closed'    => (int) $t['closed'],
                'rata_hari' => $t['rata_hari'] !== null ? (float) $t['rata_hari'] : null,
            ];
        }

        return $hasil;
    }

    /** Jumlah temuan (total & closed) per audit. */
    private function temuanPerAudit(array $periodeIds, ?int $auditeeId): array
    {
        $q = $this->db()->table('temuans t')
            ->select("t.audit_id, COUNT(*) AS total,
                      SUM(CASE WHEN t.status = 'Closed' THEN 1 ELSE 0 END) AS closed", false)
            ->join('audits a', 'a.id = t.audit_id')
            ->where('a.status', 'selesai')
            ->whereIn('a.periode_id', $periodeIds)
            ->groupBy('t.audit_id');
        if ($auditeeId) {
            $q->where('a.auditee_id', $auditeeId);
        }

        $out = [];
        foreach ($q->get()->getResultArray() as $r) {
            $out[(int) $r['audit_id']] = ['total' => (int) $r['total'], 'closed' => (int) $r['closed']];
        }
        return $out;
    }

    /** Susun satu baris (satu auditee) lengkap dengan delta tiap periode. */
    private function susunBaris(int $auditeeId, string $nama, array $periodes, array $trend): array
    {
        $cells        = [];
        $prev         = null;
        $skorTerbaru  = null;
        $skorSebelum  = null;
        $totalTemuan  = 0;
        $totalClosed  = 0;
        $jumlahHari   = 0.0;
        $pembagiHari  = 0;

        foreach ($periodes as $p) {
            $pid  = (int) $p['id'];
            $list = $trend['audits'][$auditeeId][$pid] ?? [];

            $skor = null;
            if (!empty($list)) {
                $skor = round(array_sum(array_column($list, 'skor')) / count($list), 1);
            }

            $delta = ($skor !== null && $prev !== null) ? round($skor - $prev, 1) : null;

            $tm = $trend['temuan'][$auditeeId][$pid] ?? null;
            if ($tm) {
                $totalTemuan += $tm['total'];
                $totalClosed += $tm['closed'];
                if ($tm['rata_hari'] !== null && $tm['closed'] > 0) {
                    $jumlahHari  += $tm['rata_hari'] * $tm['closed'];
                    $pembagiHari += $tm['closed'];
                }
            }

            $cells[] = [
                'periode_id' => $pid,
                'skor'       => $skor,
                'delta'      => $delta,
                'jumlah_audit' => count($list),
                'temuan'     => $tm,
            ];

            if ($skor !== null) {
                $skorSebelum = $skorTerbaru;
                $skorTerbaru = $skor;
                $prev        = $skor;
            }
        }

        $deltaTerakhir = ($skorTerbaru !== null && $skorSebelum !== null) ? round($skorTerbaru - $skorSebelum, 1) : null;

        if ($skorTerbaru === null) {
            $tren = 'kosong';
        } elseif ($deltaTerakhir === null) {
            $tren = 'baru';
        } elseif ($deltaTerakhir >= self::AMBANG_DELTA) {
            $tren = 'naik';
        } elseif ($deltaTerakhir <= -self::AMBANG_DELTA) {
            $tren = 'turun';
        } else {
            $tren = 'stabil';
        }

        [$levelLabel, $levelColor] = $skorTerbaru !== null ? $this->level($skorTerbaru) : ['-', 'secondary'];

        return [
            'id'            => $auditeeId,
            'nama'          => $nama,
            'cells'         => $cells,
            'skor_terbaru'  => $skorTerbaru,
            'delta_terakhir' => $deltaTerakhir,
            'tren'          => $tren,
            'level_label'   => $levelLabel,
            'level_color'   => $levelColor,
            'total_temuan'  => $totalTemuan,
            'total_closed'  => $totalClosed,
            'closure_rate'  => $totalTemuan > 0 ? (int) round(($totalClosed / $totalTemuan) * 100) : null,
            'rata_hari'     => $pembagiHari > 0 ? round($jumlahHari / $pembagiHari, 1) : null,
        ];
    }
}
