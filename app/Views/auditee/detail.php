<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .badge-orange {
        background-color: #f57e20 !important;
        color: #ffffff !important;
    }

    .badge-purple {
        background-color: #6f42c1 !important;
        color: #ffffff !important;
    }

    .border-orange {
        border-color: #f57e20 !important;
    }

    .border-purple {
        border-color: #6f42c1 !important;
    }

    /* Box Nilai Agregat */
    .score-box {
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        color: white;
        margin-bottom: 2rem;
    }

    .score-box.bg-menunggu-finalisasi {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    }

    /* Biru */
    .score-box.bg-menunggu-revisi {
        background: linear-gradient(135deg, #f57e20 0%, #d97706 100%);
    }

    /* Oranye Polban */
    .score-box.bg-selesai {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
    }

    /* Hijau */
</style>

<?php
// Tentukan warna badge & border header berdasarkan status
$badgeClass = match ($audit->status) {
    'aktif' => 'badge-navy',
    'menunggu_jawaban' => 'bg-info text-dark',
    'menunggu_penilaian' => 'bg-warning text-dark',
    'menunggu_revisi' => 'badge-orange',
    'menunggu_finalisasi' => 'badge-purple',
    'selesai' => 'bg-success',
    default => 'bg-secondary'
};
$statusText = ucfirst(str_replace('_', ' ', $audit->status));

// Tentukan kelas warna untuk kotak nilai besar
$scoreBoxClass = match ($audit->status) {
    'menunggu_revisi' => 'bg-menunggu-revisi',
    'menunggu_finalisasi' => 'bg-menunggu-finalisasi',
    'selesai' => 'bg-selesai',
    default => 'bg-secondary'
};
?>

<!-- Header Info Audit -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-navy);"><?= esc($audit->title) ?></h4>
                <span class="badge bg-secondary"><?= esc($audit->framework) ?></span>
            </div>
            <span class="badge rounded-pill px-3 py-2 fs-6 <?= $badgeClass ?>"><?= $statusText ?></span>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <p class="mb-1 text-muted small">Periode</p>
                <p class="fw-bold mb-0"><?= esc($audit->nama_periode ?? '-') ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1 text-muted small">Auditor</p>
                <p class="fw-bold mb-0"><i class="bi bi-person-check me-1"></i><?= esc($audit->auditor_name ?? '-') ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1 text-muted small">Auditee</p>
                <p class="fw-bold mb-0"><i class="bi bi-building me-1"></i><?= esc($audit->auditee_name ?? '-') ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1 text-muted small">Deadline</p>
                <p class="fw-bold mb-0"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($audit->deadline)) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Kotak Nilai Agregat -->
<div class="score-box <?= $scoreBoxClass ?>">
    <h6 class="text-uppercase opacity-75 mb-2">Nilai Sementara Audit</h6>
    <?php if ($fwIsCombo): ?>
        <div class="row g-3 mb-2">
            <div class="col-4">
                <h2 class="fw-bold mb-0"><?= number_format($finalScoreBinary ?? 0, 1) ?>%</h2>
                <small class="opacity-75">Kepatuhan</small>
            </div>
            <div class="col-4">
                <h2 class="fw-bold mb-0"><?= number_format($finalScoreMaturity ?? 0, 1) ?>%</h2>
                <small class="opacity-75">Kematangan</small>
            </div>
            <div class="col-4">
                <h2 class="fw-bold mb-0"><?= number_format($audit->final_score ?? 0, 2) ?></h2>
                <small class="opacity-75">Gabungan</small>
            </div>
        </div>
    <?php else: ?>
        <h1 class="display-3 fw-bold mb-2"><?= number_format($audit->final_score ?? 0, 2) ?></h1>
    <?php endif; ?>
    <p class="mb-0 opacity-75">
        <?php if ($audit->status === 'selesai'): ?>
            <i class="bi bi-check-circle me-1"></i> Audit Telah Selesai
        <?php elseif ($audit->status === 'menunggu_revisi'): ?>
            <i class="bi bi-clock-history me-1"></i> Deadline Revisi: <?= date('d M Y', strtotime($audit->deadline)) ?>
        <?php else: ?>
            <i class="bi bi-info-circle me-1"></i> Menunggu Finalisasi (Deadline: <?= date('d M Y', strtotime($audit->deadline)) ?>)
        <?php endif; ?>
    </p>
</div>

<!-- Daftar Pertanyaan & Rincian Nilai -->
<h5 class="fw-bold mb-3" style="color: var(--primary-navy);">
    <i class="bi bi-list-check me-2"></i>Rincian Penilaian Per Pertanyaan
</h5>

<div class="list-group list-group-flush mb-4">
    <?php $no = 1;
    foreach ($questions as $q):
        // Logika Highlight Kuning untuk Revisi
        $needsRevision = ($q->needs_revision == 1);
        //  Pakai score_max PER SOAL (bukan framework)
        $scoreMaxForQuestion = $q->q_score_max ?? $maxScore;
        $isPerfect = ($q->score !== null && (float)$q->score >= (float)$scoreMaxForQuestion);
        $showRevisionBadge = $needsRevision && !$isPerfect;

        //  TAMBAH: Class card untuk highlight kuning
        $cardClass = ($needsRevision && !$isPerfect) ? 'border-warning border-start border-4 bg-warning bg-opacity-10' : 'border-0 shadow-sm';
    ?>
        <!-- ✅ CARD PEMBUNGKUS PER SOAL -->
        <div class="list-group-item p-4 mb-3 rounded-3 <?= $cardClass ?>" style="border-radius: 12px !important;">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-primary me-2"><?= $no ?></span>
                    <code class="badge bg-secondary"><?= esc($q->clause_code) ?></code>
                    <?php if ($showRevisionBadge): ?>
                        <span class="badge bg-danger ms-2"><i class="bi bi-exclamation-triangle me-1"></i>Perlu Revisi</span>
                    <?php endif; ?>
                </div>
                <?php if ($q->score !== null): ?>
                    <?php
                    // ✅ Tipe per soal
                    $qIsBinary = false;
                    if ($fwIsCombo && !empty($q->q_scoring_type)) {
                        $qIsBinary = ($q->q_scoring_type === 'biner');
                    } else {
                        $qIsBinary = $isBinary;
                    }
                    // ✅ Label custom
                    $scoreLabel = null;
                    if (!empty($q->scoring_options[$q->score])) {
                        $scoreLabel = $q->scoring_options[$q->score]->label;
                    }
                    ?>
                    <?php if ($qIsBinary): ?>
                        <span class="badge <?= $q->score == 1 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2 fs-6">
                            <?= $scoreLabel ?? ($q->score == 1 ? 'Sesuai' : 'Tidak Sesuai') ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-info text-dark rounded-pill px-3 py-2 fs-6">
                            <?= $scoreLabel ?? 'Level ' . number_format($q->score, 2) ?>
                        </span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Dinilai</span>
                <?php endif; ?>
            </div>

            <!-- Pertanyaan -->
            <h6 class="fw-bold mb-3"><?= esc($q->question_text) ?></h6>

            <!-- Jawaban Auditee -->
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted mb-1">Jawaban Anda:</label>
                <div class="p-3 bg-light rounded border">
                    <?= nl2br(esc($q->answer ?? '(Belum dijawab)')) ?>
                </div>
            </div>

            <!-- Bukti Pendukung -->
            <?php if (!empty($q->evidence_filename)): ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted mb-1">File Bukti Pendukung:</label>
                    <?php
                    $files = json_decode($q->evidence_filename, true);
                    if (!is_array($files)) $files = [$q->evidence_filename];
                    foreach ($files as $file):
                    ?>
                        <div class="d-flex justify-content-between align-items-center p-2 bg-white rounded border mb-1">
                            <span class="small text-truncate" style="max-width: 300px;"><i class="bi bi-file-earmark me-1"></i><?= esc($file) ?></span>
                            <a href="<?= base_url('uploads/evidence/' . $file) ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0">Lihat/Unduh</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Catatan Revisi Auditor (Highlight Kuning) -->
            <?php if ($needsRevision && !$isPerfect): ?>
                <div class="alert alert-warning border-warning py-3 mb-3">
                    <strong class="d-block mb-2 text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Catatan Revisi Auditor:</strong>
                    <?php if (!empty($q->revisi_deskripsi)): ?>
                        <p class="mb-1 small"><strong>Alasan:</strong> <?= nl2br(esc($q->revisi_deskripsi)) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($q->revisi_rekomendasi)): ?>
                        <p class="mb-0 small"><strong>Saran Perbaikan:</strong> <?= nl2br(esc($q->revisi_rekomendasi)) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Status Request Improve -->
            <?php if (!empty($q->improve_request_sent_at)): ?>
                <div class="alert alert-light border py-2 small mb-3">
                    <strong><i class="bi bi-clock-history me-1"></i>Status Pengajuan Terakhir:</strong>
                    <p class="mb-1 mt-1">Diajukan pada: <?= date('d M Y H:i', strtotime($q->improve_request_sent_at)) ?></p>
                    <?php if ($q->is_improve_request == 1): ?>
                        <span class="badge bg-warning text-dark">Menunggu Tinjauan Auditor</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Sudah Ditinjau Auditor</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Area Aksi: Tombol Ajukan Perbaikan / Alert Sempurna -->
            <div class="mt-3 pt-3 border-top">
                <?php if ($isPerfect): ?>
                    <div class="alert alert-success py-2 small mb-0">
                        <i class="bi bi-trophy-fill me-1"></i> <strong>Nilai Sempurna!</strong> Tidak perlu perbaikan.
                    </div>
                <?php elseif ($q->is_improve_request == 1): ?>
                    <button type="button" class="btn btn-warning btn-sm" disabled>
                        <i class="bi bi-hourglass-split me-1"></i> Sedang Diajukan (Menunggu Auditor)
                    </button>
                <?php elseif ($audit->status === 'selesai'): ?>
                    <div class="alert alert-secondary py-2 small mb-0">
                        <i class="bi bi-lock-fill me-1"></i> Audit telah selesai. Tidak dapat mengajukan perbaikan.
                    </div>
                <?php else: ?>
                    <!-- Tombol & Form Expand -->
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleImproveForm(<?= $q->assignment_id ?>)">
                        <i class="bi bi-arrow-up-circle me-1"></i> Ajukan Perbaikan Nilai
                    </button>

                    <form action="<?= site_url('auditee/save-answer/' . $audit->id) ?>" method="post" enctype="multipart/form-data" id="improve-form-<?= $q->assignment_id ?>" class="mt-3 p-3 border rounded bg-white" style="display: none;">
                        <?= csrf_field() ?>
                        <h6 class="fw-bold mb-3"><i class="bi bi-pencil-square me-1"></i>Form Pengajuan Perbaikan</h6>
                        <p class="small text-muted mb-3">
                            <i class="bi bi-info-circle me-1"></i> <strong>Wajib:</strong> Perbaiki teks jawaban DI BAWAH INI <strong>ATAU</strong> unggah bukti baru.
                        </p>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Perbarui Jawaban Anda (Opsional jika upload bukti):</label>
                            <textarea name="answers[<?= $q->assignment_id ?>]" class="form-control form-control-sm" rows="3"><?= esc($q->answer ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Upload Bukti Tambahan (Opsional jika perbaiki teks):</label>
                            <input type="file" name="evidence[<?= $q->assignment_id ?>][]" class="form-control form-control-sm" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx,.zip">
                            <small class="text-muted">File akan ditambahkan ke bukti yang sudah ada.</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="action" value="improve_<?= $q->assignment_id ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-send me-1"></i> Kirim Pengajuan
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleImproveForm(<?= $q->assignment_id ?>)">Batal</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div> <!-- ✅ TUTUP CARD PEMBUNGKUS -->
    <?php $no++;
    endforeach; ?>
</div>

<!-- Tombol Kembali -->
<div class="text-center mb-5">
    <a href="<?= site_url('auditee/dashboard') ?>" class="btn btn-outline-secondary btn-lg px-5">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>

<script>
    function toggleImproveForm(assignmentId) {
        const form = document.getElementById(`improve-form-${assignmentId}`);
        if (form) {
            if (form.style.display === 'none') {
                form.style.display = 'block';
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            } else {
                form.style.display = 'none';
            }
        }
    }
</script>

<?= $this->endSection() ?>