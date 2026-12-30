<?php

use Config\Database;

if (!function_exists('catat_download_bukti')) {
    /**
     * Mencatat aksi DOWNLOAD bukti oleh Pimpinan ke tabel activity_logs.
     *
     * @param string   $jenis      'jawaban' (bukti jawaban auditee) | 'perbaikan' (bukti perbaikan RTL)
     * @param int      $auditId    audits.id
     * @param int|null $questionId audit_questions.id (opsional, dicari dari temuan bila kosong)
     * @param int|null $temuanId   temuans.id (opsional, dicari dari audit+pertanyaan bila kosong)
     * @param string   $filename   nama file yang diunduh
     *
     * Kegagalan mencatat log TIDAK boleh menggagalkan proses download.
     */
    function catat_download_bukti(string $jenis, int $auditId, ?int $questionId = null, ?int $temuanId = null, string $filename = ''): void
    {
        try {
            $userId = session()->get('id');
            if (!$userId) {
                return;
            }

            $db = Database::connect();

            // Audit + auditee + auditor
            $audit = $db->table('audits')
                ->select('audits.title, auditee.fullname AS auditee_name, auditor.fullname AS auditor_name')
                ->join('users AS auditee', 'auditee.id = audits.auditee_id', 'left')
                ->join('users AS auditor', 'auditor.id = audits.created_by_auditor', 'left')
                ->where('audits.id', $auditId)
                ->get()->getRow();

            $temuanIdAsal = $temuanId; // null = klik berasal dari halaman detail LHA

            // Lengkapi temuan / pertanyaan
            if ($temuanId !== null && $questionId === null) {
                $t = $db->table('temuans')->select('question_id')->where('id', $temuanId)->get()->getRow();
                $questionId = $t ? (int) $t->question_id : null;
            }
            if ($temuanId === null && $questionId !== null) {
                $t = $db->table('temuans')->select('id')
                    ->where('audit_id', $auditId)->where('question_id', $questionId)
                    ->orderBy('id', 'DESC')->get()->getRow();
                $temuanId = $t ? (int) $t->id : null;
            }

            $klausul = '';
            if ($questionId !== null) {
                $q = $db->table('audit_questions')->select('clause_code')->where('id', $questionId)->get()->getRow();
                $klausul = $q ? trim((string) $q->clause_code) : '';
            }

            $jenisLabel = $jenis === 'perbaikan' ? 'bukti perbaikan RTL' : 'bukti jawaban auditee';

            $bagian = ['Mengunduh ' . $jenisLabel . ($filename !== '' ? ' "' . $filename . '"' : '')];
            $bagian[] = 'Audit: ' . ($audit->title ?? '-');
            if ($temuanId !== null) {
                $bagian[] = 'Temuan: RTL-' . str_pad((string) $temuanId, 4, '0', STR_PAD_LEFT) . ($klausul !== '' ? ' (' . $klausul . ')' : '');
            } elseif ($klausul !== '') {
                $bagian[] = 'Klausul: ' . $klausul;
            }
            $bagian[] = 'Auditee: ' . ($audit->auditee_name ?? '-');
            $bagian[] = 'Auditor: ' . ($audit->auditor_name ?? '-');

            // Penanda mesin di akhir deskripsi: dibaca tombol "Lihat Bukti" di Log Aktivitas Pimpinan
            // (halaman Pimpinan menyembunyikannya dari tampilan).
            $sumber = $temuanIdAsal !== null ? 'rtl' : 'lha';
            $ref    = ' {ref:' . $sumber . '|' . $jenis . '|' . $auditId . '|' . (int) $questionId . '|' . (int) $temuanId . '}';

            $deskripsi = implode(' | ', $bagian);
            $batas     = 255 - mb_strlen($ref); // jaga-jaga bila kolom description VARCHAR(255)
            if (mb_strlen($deskripsi) > $batas) {
                $deskripsi = mb_substr($deskripsi, 0, $batas - 3) . '...';
            }
            $deskripsi .= $ref;

            // Cegah log ganda: browser / download manager kadang mengirim 2 request untuk 1 klik unduh.
            // Unduhan identik oleh user yang sama dalam 10 detik dicatat satu kali saja.
            $sudahAda = $db->table('activity_logs')
                ->where('user_id', $userId)
                ->where('action', 'DOWNLOAD')
                ->where('description', $deskripsi)
                ->where('created_at >=', date('Y-m-d H:i:s', time() - 10))
                ->countAllResults();
            if ($sudahAda > 0) {
                return;
            }

            $request = service('request');

            $db->table('activity_logs')->insert([
                'user_id'     => $userId,
                'username'    => session()->get('username') ?? 'System',
                'role'        => session()->get('role'),
                'action'      => 'DOWNLOAD',
                'table_name'  => $temuanId !== null ? 'temuans' : 'audit_question_assignments',
                'description' => $deskripsi,
                'ip_address'  => $request->getIPAddress(),
                'user_agent'  => (string) $request->getUserAgent()->getAgentString(),
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'catat_download_bukti gagal: ' . $e->getMessage());
        }
    }
}
