<?php

if (!function_exists('parse_evidence')) {
    /**
     * Parse kolom evidence_filename menjadi array nama file bersih.
     * Tahan terhadap: single-encoded, double-encoded, dan string legacy.
     */
    function parse_evidence($raw)
    {
        if (empty($raw)) {
            return [];
        }

        $files  = [];
        $decoded = json_decode($raw, true);

        // Guard double-encoding: jika hasil decode masih string, decode lagi
        if (is_string($decoded)) {
            $decoded = json_decode($decoded, true);
        }

        if (is_array($decoded)) {
            foreach ($decoded as $f) {
                if (!is_string($f) || trim($f) === '') {
                    continue;
                }
                // Jika elemen sendiri masih berupa JSON array (kasus campuran), flatten
                $sub = json_decode($f, true);
                if (is_array($sub)) {
                    foreach ($sub as $sf) {
                        if (is_string($sf) && trim($sf) !== '') {
                            $files[] = trim($sf);
                        }
                    }
                } else {
                    $files[] = trim($f);
                }
            }
        } else {
            // Fallback string legacy (bukan JSON)
            $files[] = trim($raw);
        }

        return array_values(array_unique(array_filter($files)));
    }
}

if (!function_exists('tgl_id')) {
    /**
     * Format tanggal Indonesia: "21 Des 2026" (atau "21 Des 2026 08:50" bila $withTime = true).
     * Aman untuk nilai kosong / tidak valid (mengembalikan "-").
     */
    function tgl_id($value, bool $withTime = false): string
    {
        if (empty($value)) {
            return '-';
        }

        $ts = is_numeric($value) ? (int) $value : strtotime((string) $value);
        if (!$ts) {
            return '-';
        }

        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $out   = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

        return $withTime ? $out . ' ' . date('H:i', $ts) : $out;
    }
}

if (!function_exists('format_rupiah')) {
    /** Format angka menjadi "Rp 1.500.000". */
    function format_rupiah($value): string
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}

if (!function_exists('file_icon_info')) {
    /**
     * Ikon & warna kartu file berdasarkan ekstensi.
     * Mengembalikan [kelas ikon bootstrap-icons, kelas warna, apakah gambar].
     */
    function file_icon_info(string $filename): array
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $map = [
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
        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
        [$icon, $color] = $map[$ext] ?? ['bi-file-earmark', 'text-secondary'];

        return [$icon, $color, $isImage, $ext];
    }
}
if (!function_exists('validasi_ukuran_file')) {
    /**
     * Mengecek apakah ukuran file melebihi batas 5 MB.
     * @param int $ukuran_bytes Ukuran file dalam bytes.
     * @return bool True jika aman (<= 5MB), False jika ditolak (> 5MB).
     */
    function validasi_ukuran_file($ukuran_bytes)
    {
        $batas_max_bytes = 5 * 1024 * 1024; // 5 MB dikonversi ke bytes
        return $ukuran_bytes <= $batas_max_bytes;
    }
}
