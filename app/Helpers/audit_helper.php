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