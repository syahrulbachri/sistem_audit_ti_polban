<?php

if (! function_exists('periode_arsip')) {
    /**
     * Baris periode arsip yang sedang dibuka, atau null jika mode normal.
     * Hanya periode berstatus 'closed' yang valid; selain itu session dibersihkan.
     */
    function periode_arsip(): ?array
    {
        static $cache = [];

        $id = (int) session()->get('arsip_periode_id');
        if ($id <= 0) {
            return null;
        }

        if (! array_key_exists($id, $cache)) {
            $row = \Config\Database::connect()
                ->table('periodes')
                ->where('id', $id)
                ->where('status', 'closed')
                ->get()
                ->getRowArray();

            $cache[$id] = $row ?: null;
        }

        if ($cache[$id] === null) {
            session()->remove('arsip_periode_id'); // periode sudah tidak valid
            return null;
        }

        return $cache[$id];
    }
}

if (! function_exists('periode_arsip_id')) {
    /** Id periode arsip yang sedang dibuka, 0 jika mode normal. */
    function periode_arsip_id(): int
    {
        $p = periode_arsip();

        return $p ? (int) $p['id'] : 0;
    }
}

if (! function_exists('periode_berjalan')) {
    /**
     * Periode yang sedang berjalan (status 'open'), atau null jika tidak ada.
     * Aturan sama dengan DashboardPimpinanController::getCurrentPeriode():
     * jika ada lebih dari satu, pilih yang rentang tanggalnya mencakup hari ini / paling baru.
     * Periode 'open' yang tanggal_selesai-nya sudah lewat otomatis menjadi 'closed'
     * (sama dengan DashboardPimpinanController::closeExpiredPeriodes()).
     */
    function periode_berjalan(): ?array
    {
        static $loaded = false;
        static $row    = null;

        if ($loaded) {
            return $row;
        }
        $loaded = true;

        $db = \Config\Database::connect();

        $db->table('periodes')
            ->where('status', 'open')
            ->where('tanggal_selesai <', date('Y-m-d'))
            ->update(['status' => 'closed']);

        $open = $db->table('periodes')->where('status', 'open')->get()->getResultArray();
        if (empty($open)) {
            return $row = null;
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

        return $row = $open[0];
    }
}

if (! function_exists('periode_scope')) {
    /**
     * Periode yang sedang dipantau Pimpinan: periode arsip (mode arsip)
     * atau, jika tidak sedang membuka arsip, periode berjalan. Null jika keduanya tidak ada.
     */
    function periode_scope(): ?array
    {
        return periode_arsip() ?? periode_berjalan();
    }
}

if (! function_exists('periode_scope_id')) {
    /**
     * Id periode yang dipantau. Jika tidak ada periode sama sekali mengembalikan -1
     * (tidak cocok dengan periode manapun, jadi daftar kosong, bukan "semua periode").
     */
    function periode_scope_id(): int
    {
        $p = periode_scope();

        return $p ? (int) $p['id'] : -1;
    }
}

if (! function_exists('periode_scope_info')) {
    /**
     * Teks informasi periode yang sedang dibuka, untuk textbox "Periode" di halaman Pimpinan.
     * @return array{label: string, title: string}  label = isi textbox, title = tooltip (rentang tanggal)
     */
    function periode_scope_info(): array
    {
        $p = periode_scope();
        if (! $p) {
            return ['label' => 'Belum ada periode berjalan', 'title' => 'Belum ada periode berjalan'];
        }

        $label = (string) $p['nama_periode'] . (periode_arsip() ? ' (Arsip)' : '');
        $fmt   = static fn(string $d): string => date('j M Y', strtotime($d));

        return [
            'label' => $label,
            'title' => $label . ' - ' . $fmt($p['tanggal_mulai']) . ' s/d ' . $fmt($p['tanggal_selesai']),
        ];
    }
}
