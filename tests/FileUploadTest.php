<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class FileUploadTest extends CIUnitTestCase
{
    // Load helper sebelum tes dimulai
    protected function setUp(): void
    {
        parent::setUp();
        helper('audit'); 
    }

    // SKENARIO 1: File 6 MB (Harusnya DITOLAK)
    public function testFile6MBHarusDitolak(): void
    {
        // 1. Simulasikan ukuran file 6 MB (dalam bytes)
        $ukuran_6mb = 6 * 1024 * 1024; 
        
        // 2. Suruh robot ngecek pakai fungsi kita
        $hasil = \validasi_ukuran_file($ukuran_6mb);
        
        // 3. Assert: Hasilnya HARUS FALSE (ditolak)
        $this->assertFalse($hasil, "File 6MB harusnya DITOLAK (false)");
    }

    // SKENARIO 2: File 2 MB (Harusnya DITERIMA)
    public function testFile2MBHarusDiterima(): void
    {
        $ukuran_2mb = 2 * 1024 * 1024; 
        $hasil = \validasi_ukuran_file($ukuran_2mb);
        
        // Assert: Hasilnya HARUS TRUE (diterima)
        $this->assertTrue($hasil, "File 2MB harusnya DITERIMA (true)");
    }

    // SKENARIO 3: File Tepat 5 MB (Harusnya DITERIMA / Batas Aman)
    public function testFileTepat5MBHarusDiterima(): void
    {
        $ukuran_5mb = 5 * 1024 * 1024; 
        $hasil = \validasi_ukuran_file($ukuran_5mb);
        
        // Assert: Hasilnya HARUS TRUE (diterima)
        $this->assertTrue($hasil, "File tepat 5MB harusnya DITERIMA (true)");
    }
}