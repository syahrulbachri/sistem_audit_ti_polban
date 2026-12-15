<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .finding-card {
        border-left: 5px solid #dc3545;
        transition: all 0.3s;
    }

    .finding-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .rtl-box {
        background: #f8f9fa;
        border-left: 4px solid #0d6efd;
        padding: 15px;
        border-radius: 6px;
        margin-top: 15px;
    }

    .closed-box {
        background: #d1fae5;
        border-left: 4px solid #10b981;
        padding: 10px;
        border-radius: 6px;
        margin-top: 10px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: var(--primary-navy);"><?= $page_title ?></h4>
    <a href="/admin/findings" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- Info Audit -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: var(--primary-navy);"><?= esc($audit->title) ?></h5>
                <span class="badge bg-success rounded-pill">Selesai</span>
            </div>
            <span class="badge bg-danger rounded-pill px-3 py-2">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <?= count($findings) ?> Temuan
            </span>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <small class="text-muted d-block">Periode</small>
                <strong><?= esc($audit->nama_periode ?? '-') ?></strong>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Auditee</small>
                <strong><i class="bi bi-building me-1"></i><?= esc($audit->auditee_name ?? '-') ?></strong>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Auditor</small>
                <strong><i class="bi bi-person-check me-1"></i><?= esc($audit->auditor_name ?? '-') ?></strong>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Framework</small>
                <strong><i class="bi bi-book me-1"></i><?= esc($audit->framework) ?></strong>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Temuan -->
<?php if (!empty($findings)): ?>
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Daftar Temuan Audit</h5>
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
                    <div class="list-group-item finding-card p-4">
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
                            <h6 class="fw-bold mb-2 small text-uppercase text-muted">Pertanyaan Audit:</h6>
                            <p class="mb-3"><?= esc($f->question_text ?? '-') ?></p>

                            <h6 class="fw-bold mb-2 small text-uppercase text-muted">Deskripsi Temuan:</h6>
                            <p class="mb-3"><?= nl2br(esc($f->deskripsi_temuan)) ?></p>

                            <h6 class="fw-bold mb-2 small text-uppercase text-muted">Rekomendasi Auditor:</h6>
                            <p class="mb-3"><?= nl2br(esc($f->rekomendasi)) ?></p>

                            <!-- Rencana Tindak Lanjut (RTL) -->
                            <?php if (!empty($f->rtl_description)): ?>
                                <div class="rtl-box">
                                    <h6 class="fw-bold mb-2 small text-primary"><i class="bi bi-arrow-repeat me-1"></i> Rencana Tindak Lanjut (Auditee):</h6>
                                    <p class="mb-2 small"><strong>Rencana Perbaikan:</strong><br> <?= nl2br(esc($f->rtl_description)) ?></p>
                                    <?php if (!empty($f->rtl_deadline)): ?>
                                        <p class="mb-2 small"><strong>Target Selesai:</strong> <?= date('d M Y', strtotime($f->rtl_deadline)) ?></p>
                                    <?php endif; ?>

                                    <!-- ✅ BARU: Bukti Tindak Lanjut dari Auditee -->
                                    <?php if (!empty($f->bukti_perbaikan)): ?>
                                        <hr class="my-2 border-info border-opacity-25">
                                        <small class="text-success fw-bold d-block mb-1">
                                            <i class="bi bi-paperclip me-1"></i> Bukti Tindak Lanjut (<?= count(parse_evidence($f->bukti_perbaikan)) ?> File):
                                        </small>
                                        <?php foreach (parse_evidence($f->bukti_perbaikan) as $file):
                                            if (empty($file)) continue;
                                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            $isPDF = ($ext === 'pdf');
                                            $url = base_url('uploads/bukti_perbaikan/' . $file);
                                        ?>
                                            <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded border mb-1">
                                                <div class="d-flex align-items-center gap-2 text-truncate">
                                                    <?php if ($isImage): ?>
                                                        <i class="bi bi-image text-primary"></i>
                                                    <?php elseif ($isPDF): ?>
                                                        <i class="bi bi-file-pdf text-danger"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-file-earmark text-secondary"></i>
                                                    <?php endif; ?>
                                                    <span class="small text-truncate mb-0" style="max-width: 260px;" title="<?= esc($file) ?>">
                                                        <?= esc($file) ?>
                                                    </span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2"
                                                    onclick="showEvidencePreview('<?= $url ?>', '<?= esc($file) ?>', '<?= $isPDF ? 'pdf' : ($isImage ? 'image' : 'file') ?>')">
                                                    <i class="bi bi-eye me-1"></i>Preview
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="mb-0 small text-muted fst-italic mt-1">
                                            <i class="bi bi-info-circle me-1"></i> Belum ada bukti tindak lanjut dari auditee.
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning py-2 px-3 mb-0 small">
                                    <i class="bi bi-exclamation-circle me-1"></i> Auditee belum membuat Rencana Tindak Lanjut.
                                </div>
                            <?php endif; ?>

                            <!-- Info Penutupan Temuan -->
                            <?php if (($f->status ?? '') === 'Closed' && !empty($f->closed_at)): ?>
                                <div class="closed-box">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                                    <strong class="text-success">Temuan telah ditutup (Verified)</strong> pada <?= date('d M Y', strtotime($f->closed_at)) ?>.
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
        <strong>Sempurna!</strong> Tidak ada temuan dalam audit ini.
    </div>
<?php endif; ?>

<!-- Modal Preview Bukti Tindak Lanjut -->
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

        // Reset semua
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