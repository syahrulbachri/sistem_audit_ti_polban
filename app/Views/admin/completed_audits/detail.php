<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    /* =========================================
       PENGATURAN CETAK LAPORAN (ADMIN)
       Disamakan dengan standar Auditor
       ========================================= */
    @media print {

        /* 1. SEMBUNYIKAN ELEMEN NON-CETAK */
        #actionButtons,
        .no-print,
        footer,
        .sidebar,
        .top-header,
        nav,
        .btn-close,
        .btn-preview-evidence {
            display: none !important;
        }

        /* 2. UKURAN KERTAS */
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        /* 3. RESET BODY / CONTAINER */
        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        .main-content {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* 4. HILANGKAN EFEK CARD & SHADOW */
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            margin-bottom: 15px !important;
        }

        /* 5. PENTING: LIST-GROUP JANGAN FLEX SAAT PRINT */
        .list-group,
        .list-group-flush,
        .list-group-item {
            display: block !important;
        }

        /* 6. PERTANYAAN & TEMUAN JANGAN DIPOTONG */
        .list-group-item,
        .finding-item,
        .bg-light.p-3.rounded.border-start {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        /* 7. JANGAN MEMAKSA CARD-BODY UTUH (agar bisa wrap antar halaman) */
        .card-body {
            break-inside: auto !important;
            page-break-inside: auto !important;
        }

        /* 8. HEADER TEMUAN + ISINYA MENYATU */
        .card-header {
            break-after: avoid !important;
            page-break-after: avoid !important;
        }

        /* 9. JANGAN BUAT BARIS TEKS TERLALU MUDAH TERPISAH */
        p,
        h6,
        strong,
        h5,
        h4 {
            orphans: 3;
            widows: 3;
        }

        /* 10. MARGIN SUPAYA LEBIH RAPI */
        .mb-4 {
            margin-bottom: 15px !important;
        }

        /* 11. WARNA TETAP DICETAK (PENTING UNTUK BADGE & BACKGROUND) */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h4 class="fw-bold mb-0" style="color: var(--primary-navy);"><?= $page_title ?></h4>
    <div>
        <a href="/admin/completed-audits" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="handlePrintAndLog(<?= $audit->id ?>)" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

<!-- Area yang akan dicetak -->
<div id="print-area">
    <!-- Header Laporan (Hanya muncul saat print) -->
    <div class="d-none d-print-block text-center mb-4">
        <h4 class="fw-bold">LAPORAN HASIL AUDIT IT</h4>
        <h5 class="text-muted">POLITEKNIK NEGERI BANDUNG</h5>
        <hr>
    </div>

    <!-- Info Audit -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="color: var(--primary-navy);"><?= esc($audit->title) ?></h5>
                    <span class="badge bg-success rounded-pill">Selesai</span>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6"><small class="text-muted d-block">Periode</small><strong><?= esc($audit->nama_periode ?? '-') ?></strong></div>
                <div class="col-md-6"><small class="text-muted d-block">Framework</small><strong><?= esc($audit->framework ?? '-') ?></strong></div> <!-- ✅ DITAMBAHKAN -->
                <div class="col-md-6"><small class="text-muted d-block">Auditee</small><strong><?= esc($audit->auditee_name ?? '-') ?></strong></div>
                <div class="col-md-6"><small class="text-muted d-block">Auditor</small><strong><?= esc($audit->auditor_name ?? '-') ?></strong></div>
                <div class="col-md-6"><small class="text-muted d-block">Tanggal Selesai</small><strong><?= date('d M Y', strtotime($audit->updated_at)) ?></strong></div>
            </div>

            <div class="mt-4 p-4 text-center text-white" style="background: var(--primary-navy); border-radius: 8px;">
                <h6 class="mb-3 opacity-75 text-uppercase">Skor Akhir Audit</h6>
                <?php if (!empty($fwIsCombo)): ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <h3 class="fw-bold mb-1"><?= number_format($finalScoreBinary ?? 0, 1) ?>%</h3>
                            <small class="opacity-75">Kepatuhan (Biner)</small>
                        </div>
                        <div class="col-md-4">
                            <h3 class="fw-bold mb-1"><?= number_format($finalScoreMaturity ?? 0, 1) ?>%</h3>
                            <small class="opacity-75">Kematangan (Skala)</small>
                        </div>
                        <div class="col-md-4">
                            <h3 class="fw-bold mb-1"><?= number_format($audit->final_score ?? 0, 2) ?></h3>
                            <small class="opacity-75">Gabungan (50/50)</small>
                        </div>
                    </div>
                    <p class="mb-0 opacity-75">Gabungan: <?= number_format($finalScoreBinary ?? 0, 1) ?>% Kepatuhan + <?= number_format($finalScoreMaturity ?? 0, 1) ?>% Kematangan</p>
                <?php elseif ($isBinary): ?>
                    <h1 class="display-4 fw-bold mb-2"><?= round($audit->final_score ?? 0) ?>%</h1>
                    <small class="opacity-75">Tingkat Kepatuhan (Compliance Rate)</small>
                <?php else: ?>
                    <h1 class="display-4 fw-bold mb-2"><?= number_format($audit->final_score ?? 0, 2) ?></h1>
                    <small class="opacity-75">Rata-rata Tingkat Kematangan</small>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Daftar Pertanyaan -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-check me-2"></i>Hasil Penilaian</h5>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                <?php if (!empty($assignedQuestions)): ?>
                    <?php $no = 1;
                    foreach ($assignedQuestions as $q): ?>
                        <div class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <span class="badge bg-primary me-2"><?= $no++ ?></span>
                                    <code class="badge bg-secondary"><?= esc($q->clause_code) ?></code>
                                    <p class="fw-bold mb-2 mt-2"><?= esc($q->question_text) ?></p>

                                    <?php if (!empty($q->answer)): ?>
                                        <div class="bg-light p-3 rounded mb-2">
                                            <small class="text-primary fw-bold">Jawaban Auditee:</small>
                                            <p class="mb-0 small mt-1"><?= nl2br(esc($q->answer)) ?></p>

                                            <!-- ✅ BARU: Bukti Pendukung -->
                                            <?php if (!empty($q->evidence_files)): ?>
                                                <div class="mt-2">
                                                    <small class="text-success fw-bold d-block mb-1">
                                                        <i class="bi bi-paperclip me-1"></i> Bukti Pendukung (<?= count($q->evidence_files) ?> File):
                                                    </small>
                                                    <?php foreach ($q->evidence_files as $fileName):
                                                        if (empty($fileName)) continue;
                                                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                        $isPDF = ($ext === 'pdf');
                                                        $fileUrl = base_url('uploads/evidence/' . $fileName);
                                                    ?>
                                                        <div class="d-flex align-items-center gap-2 p-2 bg-white rounded border mb-1">
                                                            <?php if ($isImage): ?>
                                                                <i class="bi bi-image text-primary"></i>
                                                            <?php elseif ($isPDF): ?>
                                                                <i class="bi bi-file-pdf text-danger"></i>
                                                            <?php else: ?>
                                                                <i class="bi bi-file-earmark text-secondary"></i>
                                                            <?php endif; ?>
                                                            <span class="small mb-0" title="<?= esc($fileName) ?>">
                                                                <?= esc($fileName) ?>
                                                            </span>
                                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-preview-evidence"
                                                                onclick="showEvidencePreview('<?= $fileUrl ?>', '<?= esc($fileName) ?>', '<?= $isPDF ? 'pdf' : ($isImage ? 'image' : 'file') ?>')">
                                                                <i class="bi bi-eye me-1"></i>Preview
                                                            </button>
                                                        </div>
                                                    <?php endforeach; ?>
                                                    <?php if (!empty($q->evidence_uploaded_at)): ?>
                                                        <small class="text-muted">
                                                            <i class="bi bi-clock me-1"></i>Diupload: <?= date('d M Y H:i', strtotime($q->evidence_uploaded_at)) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- ✅ PERBAIKAN LOGIKA BADGE DI SINI -->
                                <div class="text-end ms-3">
                                    <?php if ($isBinary): ?>
                                        <!-- Jika Framework Biner (ISO): Tampilkan Sesuai / Tidak Sesuai -->
                                        <span class="badge <?= ($q->score ?? 0) == 1 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2">
                                            <?= ($q->score ?? 0) == 1 ? 'Sesuai' : 'Tidak Sesuai' ?>
                                        </span>
                                    <?php else: ?>
                                        <!-- Jika Framework Skala (COBIT): Tampilkan Angka Skor -->
                                        <span class="badge bg-primary rounded-pill px-3 py-2" style="font-size: 0.9rem;">
                                            Skor: <?= esc($q->score ?? 0) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <!-- ✅ AKHIR PERBAIKAN BADGE -->

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data pertanyaan untuk audit ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Temuan Audit -->
    <?php if (!empty($findings)): ?>
        <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 5px solid #dc3545;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Temuan & Tindak Lanjut Audit</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php $no = 1;
                    foreach ($findings as $f):
                        $riskBadge = match ($f->tingkat_risiko) {
                            'Rendah' => 'bg-success',
                            'Sedang' => 'bg-warning text-dark',
                            'Tinggi' => 'bg-danger',
                            'Kritis' => 'bg-dark',
                            default => 'bg-secondary'
                        };
                        $statusBadge = match ($f->status ?? 'Open') {
                            'Open' => 'bg-primary',
                            'In_Progress' => 'bg-info text-dark',
                            'Closed' => 'bg-success',
                            default => 'bg-secondary'
                        };
                    ?>
                        <!-- ✅ TAMBAHKAN class 'finding-item' DI SINI agar tidak terpotong -->
                        <div class="list-group-item p-4 finding-item">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-primary me-2"><?= $no++ ?></span>
                                    <span class="badge bg-secondary me-2"><?= esc($f->clause_code ?? 'Umum') ?></span>
                                    <span class="badge <?= $riskBadge ?> rounded-pill"><?= esc($f->tingkat_risiko) ?></span>
                                </div>
                                <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-2">
                                    Status: <?= str_replace('_', ' ', ucfirst($f->status ?? 'Open')) ?>
                                </span>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1 small text-uppercase text-muted">Deskripsi Temuan:</h6>
                                <p class="mb-3"><?= nl2br(esc($f->deskripsi_temuan)) ?></p>

                                <h6 class="fw-bold mb-1 small text-uppercase text-muted">Rekomendasi Auditor:</h6>
                                <p class="mb-3"><?= nl2br(esc($f->rekomendasi)) ?></p>

                                <!-- Rencana Tindak Lanjut (RTL) dari Auditee -->
                                <div class="bg-light p-3 rounded border-start border-4 border-info mb-3">
                                    <h6 class="fw-bold mb-2 small text-info"><i class="bi bi-arrow-repeat me-1"></i> Rencana Tindak Lanjut (Auditee):</h6>
                                    <?php if (!empty($f->rtl_description)): ?>
                                        <p class="mb-2 small"><strong>Rencana Perbaikan:</strong><br> <?= nl2br(esc($f->rtl_description)) ?></p>
                                        <?php if (!empty($f->rtl_deadline)): ?>
                                            <p class="mb-0 small"><strong>Target Selesai:</strong> <?= date('d M Y', strtotime($f->rtl_deadline)) ?></p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="mb-0 text-muted small fst-italic">Auditee belum membuat Rencana Tindak Lanjut.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Info Penutupan Temuan -->
                                <?php if (($f->status ?? '') === 'Closed' && !empty($f->closed_at)): ?>
                                    <div class="alert alert-success py-2 px-3 mb-0 small">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        <strong>Temuan telah ditutup (Verified)</strong> pada <?= date('d M Y', strtotime($f->closed_at)) ?>.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Sempurna!</strong> Tidak ada temuan ketidaksesuaian dalam audit ini.
        </div>
    <?php endif; ?>
</div>

<script>
    function handlePrintAndLog(auditId) {
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mencatat...';
        btn.disabled = true;

        fetch('/admin/completed-audits/log-export/' + auditId)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    window.print();
                } else {
                    alert('Gagal mencatat log. Silakan coba lagi.');
                }
            })
            .catch(error => {
                console.error('Error logging:', error);
                window.print();
            })
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    }
</script>

<!-- Modal Preview Bukti -->
<div class="modal fade" id="evidencePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="evidencePreviewTitle">Preview Bukti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark d-flex justify-content-center align-items-center" style="min-height: 80vh;">
                <img id="evidencePreviewImg" src="" class="img-fluid p-3" style="max-height: 80vh; display: none;">
                <iframe id="evidencePreviewPdf" src="" style="width: 100%; height: 80vh; border: none; display: none;"></iframe>
                <div id="evidencePreviewFallback" class="text-white p-4 text-center" style="display: none;">
                    <i class="bi bi-file-earmark display-4"></i>
                    <p class="mt-3">File tidak dapat di-preview. Silakan download untuk melihat.</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <a id="evidenceDownloadBtn" href="#" class="btn btn-primary" download>
                    <i class="bi bi-download me-1"></i>Download File
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showEvidencePreview(url, filename, type) {
        document.getElementById('evidencePreviewTitle').innerText = filename;
        document.getElementById('evidenceDownloadBtn').href = url;
        document.getElementById('evidenceDownloadBtn').download = filename;

        const imgEl = document.getElementById('evidencePreviewImg');
        const pdfEl = document.getElementById('evidencePreviewPdf');
        const fallbackEl = document.getElementById('evidencePreviewFallback');

        imgEl.style.display = 'none';
        pdfEl.style.display = 'none';
        fallbackEl.style.display = 'none';
        imgEl.src = '';
        pdfEl.src = '';

        const cacheBuster = '?t=' + new Date().getTime();

        if (type === 'image') {
            imgEl.style.display = 'block';
            imgEl.src = url + cacheBuster;
        } else if (type === 'pdf') {
            pdfEl.style.display = 'block';
            pdfEl.src = url + cacheBuster;
        } else {
            fallbackEl.style.display = 'block';
        }

        new bootstrap.Modal(document.getElementById('evidencePreviewModal')).show();
    }

    document.getElementById('evidencePreviewModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('evidencePreviewImg').src = '';
        document.getElementById('evidencePreviewPdf').src = '';
    });
</script>

<?= $this->endSection() ?>