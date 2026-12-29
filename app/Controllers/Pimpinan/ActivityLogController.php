<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use Config\Database;

class ActivityLogController extends BaseController
{
    public function index()
    {
        // Validasi role pimpinan
        if (!session()->get('logged_in') || session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda bukan pimpinan.');
        }

        $db = Database::connect();
        $userId = session()->get('id');

        // Ambil parameter filter
        $filterDateFrom = $this->request->getGet('date_from') ?? '';
        $filterDateTo = $this->request->getGet('date_to') ?? '';
        $filterAction = $this->request->getGet('action') ?? '';

        // Aksi yang diperbolehkan untuk pimpinan
        $allowedActions = ['LOGIN', 'LOGOUT', 'EXPORT', 'DOWNLOAD'];

        // Build query
        $builder = $db->table('activity_logs')
            ->where('user_id', $userId)
            ->whereIn('action', $allowedActions);

        // Riwayat dibatasi ke periode yang sedang dipantau (periode arsip yang dibuka, atau periode berjalan),
        // sama seperti halaman Pimpinan lainnya. Tanpa periode sama sekali -> daftar kosong.
        $scope = periode_scope();
        if ($scope) {
            [$logMulai, $logSelesai] = $this->rentangLog($scope);
            $builder->where('created_at >=', $logMulai . ' 00:00:00')
                ->where('created_at <=', $logSelesai . ' 23:59:59');
        } else {
            $builder->where('id', -1);
        }

        // Terapkan filter tanggal
        if (!empty($filterDateFrom)) {
            $builder->where('created_at >=', $filterDateFrom . ' 00:00:00');
        }
        if (!empty($filterDateTo)) {
            $builder->where('created_at <=', $filterDateTo . ' 23:59:59');
        }

        // Terapkan filter aksi
        if (!empty($filterAction) && in_array($filterAction, $allowedActions)) {
            $builder->where('action', $filterAction);
        }

        // Ambil data dengan pagination
        $totalLogs = $builder->countAllResults(false);

        $logs = $builder
            ->orderBy('created_at', 'DESC')
            ->limit(50)
            ->get()
            ->getResult();

        // Format data untuk view
        $formattedLogs = [];
        foreach ($logs as $log) {
            [$deskripsi, $bukaBuktiUrl] = $this->parseDeskripsi((int) $log->id, (string) $log->action, (string) ($log->description ?? ''));

            $formattedLogs[] = [
                'id' => (int) $log->id,
                'action' => $log->action,
                'table_name' => $log->table_name ?? '-',
                'description' => $deskripsi !== '' ? $deskripsi : '-',
                'bukti_url' => $bukaBuktiUrl,
                'ip_address' => $log->ip_address ?? '-',
                'user_agent' => $log->user_agent ?? '-',
                'created_at' => $log->created_at ? date('d M Y H:i', strtotime($log->created_at)) : '-',
            ];
        }

        return view('pimpinan/activity_log', [
            'page_title' => 'RIWAYAT AKTIVITAS',
            'page_subtitle' => 'Log Aktivitas User Pimpinan',
            'logs' => $formattedLogs,
            'totalLogs' => $totalLogs,
            'filterDateFrom' => $filterDateFrom,
            'filterDateTo' => $filterDateTo,
            'filterAction' => $filterAction,
            'allowedActions' => $allowedActions,
        ]);
    }

    /**
     * Rentang tanggal log untuk periode yang dipantau.
     *
     * - Mode arsip / periode berjalan yang sudah dimulai: persis tanggal_mulai s/d tanggal_selesai periode.
     * - Periode berjalan yang BELUM dimulai (status 'open' tapi tanggal_mulai masih di depan):
     *   aktivitas yang terjadi sekarang belum punya rentang sendiri, jadi dihitung sejak hari setelah
     *   periode terakhir yang sudah berakhir (tanpa itu, riwayat selalu kosong sampai periode dimulai).
     *
     * @return array{0: string, 1: string} [tanggal mulai, tanggal selesai] format Y-m-d
     */
    private function rentangLog(array $periode): array
    {
        $mulai = (string) $periode['tanggal_mulai'];

        if (!periode_arsip() && $mulai > date('Y-m-d')) {
            $row = Database::connect()->table('periodes')
                ->selectMax('tanggal_selesai', 'terakhir')
                ->where('id !=', (int) $periode['id'])
                ->where('tanggal_selesai <', date('Y-m-d'))
                ->get()->getRow();

            $mulai = ($row && !empty($row->terakhir))
                ? date('Y-m-d', strtotime($row->terakhir . ' +1 day'))
                : '1970-01-01';
        }

        return [$mulai, (string) $periode['tanggal_selesai']];
    }

    /**
     * Pisahkan penanda {ref:...} dari deskripsi dan siapkan URL tombol "Lihat Bukti".
     * Log lama (tanpa penanda) tetap bisa ditelusuri lewat teks "Temuan: RTL-xxxx".
     *
     * @return array{0: string, 1: ?string} [deskripsi bersih, url tombol atau null]
     */
    private function parseDeskripsi(int $logId, string $action, string $deskripsi): array
    {
        $url    = null;
        $bersih = $deskripsi;

        if ($action !== 'DOWNLOAD') {
            return [$bersih, null];
        }

        if (preg_match('/\s*\{ref:(rtl|lha)\|(jawaban|perbaikan)\|(\d+)\|(\d+)\|(\d+)\}\s*$/', $deskripsi)) {
            $bersih = trim((string) preg_replace('/\s*\{ref:[^}]*\}\s*$/', '', $deskripsi));
            $url    = '/pimpinan/activity-logs/buka-bukti/' . $logId;
        } elseif (preg_match('/Temuan: RTL-(\d+)/', $deskripsi)) {
            $url = '/pimpinan/activity-logs/buka-bukti/' . $logId; // fallback log lama
        }

        return [$bersih, $url];
    }

    /**
     * Tombol "Lihat Bukti": buka halaman tempat bukti diunduh (detail RTL / detail LHA)
     * pada periode yang benar, lalu halaman itu otomatis membuka preview bukti.
     */
    public function bukaBukti(int $logId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'pimpinan') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda bukan pimpinan.');
        }

        $db   = Database::connect();
        $back = redirect()->to('/pimpinan/activity-logs');

        // Hanya log DOWNLOAD milik user ini sendiri (cegah IDOR antar user)
        $log = $db->table('activity_logs')
            ->where('id', $logId)
            ->where('user_id', session()->get('id'))
            ->where('action', 'DOWNLOAD')
            ->get()->getRow();

        if (!$log) {
            return $back->with('error', 'Log tidak ditemukan.');
        }

        $desk   = (string) ($log->description ?? '');
        $sumber = $jenis = '';
        $auditId = $questionId = $temuanId = 0;

        if (preg_match('/\{ref:(rtl|lha)\|(jawaban|perbaikan)\|(\d+)\|(\d+)\|(\d+)\}\s*$/', $desk, $m)) {
            [, $sumber, $jenis, $auditId, $questionId, $temuanId] = $m;
        } elseif (preg_match('/Temuan: RTL-(\d+)/', $desk, $m)) {
            // Log lama tanpa penanda
            $sumber   = 'rtl';
            $temuanId = $m[1];
            $jenis    = stripos($desk, 'bukti perbaikan') !== false ? 'perbaikan' : 'jawaban';
        } else {
            return $back->with('error', 'Bukti untuk log ini tidak dapat ditelusuri.');
        }

        if ($sumber === 'rtl') {
            $temuan = $db->table('temuans')->select('id, audit_id')->where('id', (int) $temuanId)->get()->getRow();
            if (!$temuan) {
                return $back->with('error', 'Temuan terkait sudah tidak tersedia.');
            }
            $auditId = (int) $temuan->audit_id;
            $target  = '/pimpinan/rtl/detail/' . (int) $temuan->id . '?preview=' . $jenis;
        } else {
            $asg = $db->table('audit_question_assignments')->select('id')
                ->where('audit_id', (int) $auditId)->where('question_id', (int) $questionId)
                ->orderBy('id', 'DESC')->get()->getRow();
            if (!$asg) {
                return $back->with('error', 'Bukti terkait sudah tidak tersedia.');
            }
            $target = '/pimpinan/lha/detail/' . (int) $auditId . '?preview=' . (int) $asg->id;
        }

        $audit   = $db->table('audits')->select('periode_id')->where('id', (int) $auditId)->get()->getRow();
        $periode = $audit ? $db->table('periodes')->where('id', (int) $audit->periode_id)->get()->getRowArray() : null;
        if (!$periode) {
            return $back->with('error', 'Periode audit terkait tidak ditemukan.');
        }

        // Arahkan sesi ke periode yang benar (halaman detail dikunci per periode)
        $berjalan = periode_berjalan();
        if ($berjalan && (int) $berjalan['id'] === (int) $periode['id']) {
            session()->remove('arsip_periode_id');
        } elseif ($periode['status'] === 'closed') {
            session()->set('arsip_periode_id', (int) $periode['id']);
        } else {
            return $back->with('error', 'Periode audit terkait belum berjalan atau belum diarsipkan.');
        }

        return redirect()->to($target);
    }
}
