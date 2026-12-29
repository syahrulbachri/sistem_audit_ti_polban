<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AuditHelperTest extends CIUnitTestCase
{
    /**
     * Load helper sebelum setiap tes dijalankan
     */
    protected function setUp(): void
    {
        parent::setUp();
        helper('audit'); // Load app/Helpers/audit_helper.php
    }

    // Tes 1: Parse JSON array normal (single-encoded)
    public function testParseEvidenceJsonNormal(): void
    {
        $raw = '["bukti1.pdf", "bukti2.jpg"]';
        $hasil = \parse_evidence($raw); // Pakai \ untuk panggil fungsi global
        
        $this->assertEquals(['bukti1.pdf', 'bukti2.jpg'], $hasil);
    }

    // Tes 2: Parse double-encoded JSON (kasus umum di SIATEKSI)
    public function testParseEvidenceDoubleEncoded(): void
    {
        // JSON di dalam JSON (double-encoded)
        $inner = json_encode(['bukti1.pdf', 'bukti2.jpg']);
        $raw = json_encode($inner);
        
        $hasil = \parse_evidence($raw);
        
        $this->assertEquals(['bukti1.pdf', 'bukti2.jpg'], $hasil);
    }

    // Tes 3: Input kosong (harus return array kosong, tidak crash)
    public function testParseEvidenceKosong(): void
    {
        $hasil = \parse_evidence('');
        
        $this->assertEquals([], $hasil);
    }

    // Tes 4: Input null (edge case)
    public function testParseEvidenceNull(): void
    {
        $hasil = \parse_evidence(null);
        
        $this->assertEquals([], $hasil);
    }

    // Tes 5: String legacy (bukan JSON, langsung nama file)
    public function testParseEvidenceLegacyString(): void
    {
        $raw = 'bukti_lama.pdf';
        $hasil = \parse_evidence($raw);
        
        $this->assertEquals(['bukti_lama.pdf'], $hasil);
    }

    // Tes 6: Ada string kosong di dalam array (harus difilter)
    public function testParseEvidenceAdaStringKosong(): void
    {
        $raw = '["bukti1.pdf", "", "  ", "bukti2.jpg"]';
        $hasil = \parse_evidence($raw);
        
        $this->assertEquals(['bukti1.pdf', 'bukti2.jpg'], $hasil);
    }
}