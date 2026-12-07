<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .question-card {
        border-left: 4px solid var(--primary-navy);
        transition: all 0.3s;
        margin-bottom: 20px;
    }

    .question-card.has-finding {
        border-left-color: #dc3545;
        background-color: #fff5f5;
    }

    /* Highlight khusus untuk Request Improve */
    .question-card.is-improve-request {
        border-left-color: #0dcaf0;
        background-color: #f0fdff;
    }

    /* Highlight kuning untuk soal yang BELUM dikirim revisinya oleh auditee */
    .question-card.needs-revision-pending {
        border-left-color: #f57e20;
        background-color: #fff8f0;
    }

    .finding-box {
        display: none;
        background: #fff5f5;
        border: 1px solid #ffc107;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
    }

    .finding-box.show {
        display: block;
    }

    .risk-selector label {
        cursor: pointer;
        padding: 8px 12px;
        border: 2px solid #dee2e6;
        border-radius: 6px;
        margin-right: 5px;
        transition: all 0.2s;
        display: inline-block;
    }

    .risk-selector input[type="radio"]:checked+label {
        border-color: var(--primary-navy);
        background-color: var(--primary-navy);
        color: white;
    }

    .answer-box {
        background: #f8f9fa;
        border-left: 3px solid #0d6efd;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .evidence-box {
        background: #e7f3ff;
        border: 1px dashed #0d6efd;
        border-radius: 6px;
        padding: 10px;
        margin-top: 10px;
    }

    .evidence-thumbnail {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 2px solid #dee2e6;
        transition: all 0.2s;
    }

    .evidence-thumbnail:hover {
        border-color: #0d6efd;
        transform: scale(1.05);
    }

    .btn-make-finding.saved {
        pointer-events: none;
        opacity: 0.7;
    }

    .modal-image {
        max-width: 100%;
        max-height: 80vh;
    }
</style>

<h4 class="fw-bold mb-4" style="color: var(--primary-navy);">
    <?php if (!empty($isRevisionMode)): ?>
        <i class="bi bi-pencil-square me-2"></i>
    <?php endif; ?>
    <?= $page_title ?>
</h4>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php
// Hitung pertanyaan yang belum dijawab auditee
$unansweredCount = 0;
foreach ($items as $item) {
    if (empty($item->answer)) {
        $unansweredCount++;
    }
}

// Cek apakah audit sudah melewati deadline
// Deadline berlaku sampai akhir hari (23:59:59), jadi baru besok yang dianggap lewat
$deadline = strtotime($audit->deadline . ' 23:59:59');
$today = time();
$isPastDeadline = ($today > $deadline);

// 🔒 MODE FINALISASI: nilai read-only kecuali ada request improve
$isFinalizationMode = ($audit->status === 'menunggu_finalisasi');
$isDeadlineRevisionMode = $isDeadlineRevisionMode ?? false;
$hasImproveRequest = false;
foreach ($items as $it) {
    if (!empty($it->is_improve_request)) {
        $hasImproveRequest = true;
        break;
    }
}
?>

<?php if ($unansweredCount > 0): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Peringatan!</strong> Masih ada <strong><?= $unansweredCount ?></strong> pertanyaan yang belum dijawab oleh auditee.
        <br>Tombol "Submit Final" dinonaktifkan sampai auditee melengkapi semua jawaban.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Info:</strong>
    <?php if ($isPastDeadline): ?>
        <span class="text-danger fw-bold">Audit sudah melewati deadline (<?= date('d M Y', $deadline) ?>).</span><br>
        <?php if (!empty($isDeadlineRevisionMode)): ?>
            Hanya soal yang <strong>belum direvisi auditee</strong> yang ditampilkan. Soal yang sudah direvisi akan dikunci nilainya.
            Tombol "Buat Temuan" akan membuat temuan resmi untuk soal yang belum direvisi.
        <?php else: ?>
            Tombol "Buat Temuan" akan membuat temuan resmi ke dalam sistem. Jawaban auditee sudah terkunci (Read-Only).
        <?php endif; ?>
    <?php else: ?>
        Audit masih dalam periode aktif (sampai <strong><?= date('d M Y', $deadline) ?></strong>).<br>
        Tombol "Minta Revisi" akan menandai jawaban yang perlu diperbaiki auditee agar nilainya meningkat.
    <?php endif; ?>
</div>

<?php if ($isFinalizationMode): ?>
    <div class="alert alert-primary border-primary shadow-sm mb-4" style="background:#e7f3ff;">
        <h6 class="fw-bold mb-2">
            <i class="bi bi-shield-lock-fill me-2"></i>Mode Finalisasi — Nilai Terkunci
        </h6>
        <p class="mb-0 small">
            Audit sudah selesai dinilai dan berstatus <strong>Menunggu Finalisasi</strong>.
            Semua input nilai <strong>dikunci (read-only)</strong>.
            <?php if ($hasImproveRequest): ?>
                <br><i class="bi bi-arrow-up-circle me-1 text-info"></i>Terdapat <strong>Request Improve</strong> dari auditee — soal tersebut dapat Anda nilai ulang.
            <?php else: ?>
                <br>Tidak ada pengajuan yang perlu ditinjau. Tunggu deadline untuk finalisasi.
            <?php endif; ?>
        </p>
    </div>
<?php endif; ?>

<?php if (!empty($isRevisionMode)): ?>
    <div class="alert alert-warning border-warning shadow-sm mb-4">
        <h6 class="fw-bold mb-2">
            <i class="bi bi-info-circle-fill me-2"></i>Mode Perbaikan Revisi
        </h6>
        <p class="mb-1 small">
            Anda sedang berada di halaman <strong>Input Nilai Perbaikan</strong>.
            Hanya pertanyaan yang <strong>perlu direvisi</strong> atau yang
            <strong>diajukan Request Improve</strong> oleh auditee yang ditampilkan di sini.
        </p>
        <p class="mb-0 small text-muted">
            <i class="bi bi-lightbulb me-1"></i>
            Jika jawaban auditee sudah diperbaiki dengan baik, berikan nilai yang lebih tinggi.
            Jika masih belum memenuhi, Anda dapat meminta revisi ulang.
        </p>
    </div>
<?php endif; ?>

<form action="<?= site_url('audit/simpan-nilai/' . $audit->id) ?>" method="post" id="formPenilaian">
    <?= csrf_field() ?>

    <?php if (empty($items) && !empty($isDeadlineRevisionMode)): ?>
        <div class="alert alert-success border-success shadow-sm mb-4">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-check-circle-fill me-2"></i>Semua Revisi Sudah Ditindaklanjuti
            </h6>
            <p class="mb-0 small">
                Tidak ada soal yang perlu dijadikan temuan karena auditee <strong>sudah memperbaiki</strong>
                semua item yang diminta revisi. Nilai sudah dikunci.
                Silakan klik tombol <strong>Submit</strong> di bawah untuk menutup audit.
            </p>
        </div>
    <?php endif; ?>

    <?php
    $questionNumber = 1;
    foreach ($items as $item):
        $scoreValue = ($item->score === null || $item->score === '') ? null : (float) $item->score;
        $showFindingBtn = false;
        $hasFindingClass = '';
        $btnDisabled = '';
        $btnClass = 'btn-outline-secondary';
        // Di mode deadline revisi, selalu "Buat Temuan"
        if (!empty($isDeadlineRevisionMode)) {
            $btnText = 'Buat Temuan';
            $btnIcon = 'bi-exclamation-triangle';
            $btnClass = 'btn-outline-danger';
        } else {
            $btnText = $isPastDeadline ? 'Buat Temuan' : 'Minta Revisi';
            $btnIcon = $isPastDeadline ? 'bi-exclamation-triangle' : 'bi-arrow-repeat';
        }

        // Cek apakah sudah ada temuan/revisi untuk question ini (berdasarkan needs_revision)
        $hasExistingFinding = (($item->needs_revision ?? 0) == 1);

        //  MODE DEADLINE REVISI: anggap "belum ada revisi" supaya tombol "Buat Temuan"
        //    muncul & badge "Menunggu Auditee Memperbaiki" hilang.
        if (!empty($isDeadlineRevisionMode)) {
            $hasExistingFinding = false;
        }

        // ✅ DEFINISI $isBinary & $scoringOptions (DIPINDAH DARI BAWAH)
        $isBinary = false;
        $scoringOptions = $item->scoring_options ?? ($frameworkOptions ?? []);

        if (!empty($fwIsCombo) && !empty($item->q_scoring_type)) {
            // Framework gabungan: pakai tipe per question
            $isBinary = ($item->q_scoring_type === 'biner');
        } else {
            // Framework non-combo (ISO/COBIT): pakai default framework
            $isBinary = (!empty($fwInfo) && $fwInfo->scoring_type === 'binary');
        }

        // ✅ LOGIKA DINAMIS: tombol revisi/temuan berdasarkan tipe scoring
        if ($isBinary) {
            // Biner: tombol muncul kalau nilai 0, disabled kalau 1
            if ($scoreValue === 0) {
                $showFindingBtn = true;
                $hasFindingClass = 'has-finding';
                $btnClass = $isPastDeadline ? 'btn-outline-danger' : 'btn-outline-warning';
            } else if ($scoreValue === 1) {
                $showFindingBtn = false;
                $btnDisabled = 'disabled';
            } else {
                $showFindingBtn = false;
                $btnDisabled = 'disabled';
            }
        } else {
            // Skala: tombol selalu muncul
            $showFindingBtn = true;
            $btnClass = $isPastDeadline ? 'btn-outline-danger' : 'btn-outline-warning';
        }

        // Cek jika ada request improve dari auditee
        $isImproveRequest = !empty($item->is_improve_request ?? 0);
        $improveClass = $isImproveRequest ? 'is-improve-request' : '';
        $isScoreLocked = $isFinalizationMode && !$isImproveRequest;

        // ✅ BARU: Deteksi "belum dikirim" untuk warna kuning
        $auditeeSent = !empty($item->auditee_revisi_sent_at) || !empty($item->improve_request_sent_at);
        $needsRevisionPending = $hasExistingFinding && !$auditeeSent;
        $pendingClass = $needsRevisionPending ? 'needs-revision-pending' : '';
    ?>
        <?php $isUnanswered = empty($item->answer); ?>
        <div class="card question-card <?= $hasFindingClass ?> <?= $improveClass ?> <?= $pendingClass ?> <?= $isUnanswered ? 'border-danger' : '' ?>"
            id="question-<?= $item->assignment_id ?>"
            data-is-binary="<?= $isBinary ? '1' : '0' ?>"
            style="<?= $isUnanswered ? 'opacity: 0.6;' : '' ?>">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="fw-bold mb-0">
                        <span class="badge bg-primary me-2"><?= $item->nomor_asli ?></span>
                        <code><?= esc($item->clause_code) ?></code>
                        <?php if ($isUnanswered): ?>
                            <span class="badge bg-danger ms-2">
                                <i class="bi bi-exclamation-circle me-1"></i>Belum Dijawab
                            </span>
                        <?php endif; ?>

                        <!-- BADGE REQUEST IMPROVE (BARU) -->
                        <?php if ($isImproveRequest): ?>
                            <span class="badge bg-info text-dark ms-2">
                                <i class="bi bi-arrow-up-circle me-1"></i>Request Improve
                            </span>
                        <?php endif; ?>
                    </h6>
                    <span class="badge bg-info text-dark"><?= esc($item->framework) ?></span>
                </div>
            </div>
            <div class="card-body">
                <!-- Pertanyaan -->
                <p class="fw-bold mb-3"><?= esc($item->question_text) ?></p>

                <!-- ✅ KOTAK CATATAN REVISI AUDITOR (LOGIKA BARU) -->
                <?php if (!empty($isRevisionMode) && $item->needs_revision == 1): ?>
                    <?php
                    $auditeeSent = !empty($item->auditee_revisi_sent_at) || !empty($item->improve_request_sent_at);
                    $boxClass = $auditeeSent ? 'alert-success border-success' : 'alert-warning border-warning';
                    $badgeClass = $auditeeSent ? 'bg-success' : 'bg-warning text-dark';
                    $badgeText = $auditeeSent ? '✅ Auditee Sudah Revisi' : '⏳ Menunggu Revisi Auditee';
                    ?>

                    <div class="alert <?= $boxClass ?> py-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong class="d-block text-dark">
                                <i class="bi bi-pencil-square me-1"></i>Catatan Revisi Anda Sebelumnya:
                            </strong>
                            <span class="badge <?= $badgeClass ?>">
                                <?= $badgeText ?>
                            </span>
                        </div>

                        <?php if (!empty($item->revisi_deskripsi)): ?>
                            <p class="mb-1 small">
                                <strong>Alasan:</strong> <?= nl2br(esc($item->revisi_deskripsi)) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($item->revisi_rekomendasi)): ?>
                            <p class="mb-2 small">
                                <strong>Saran Perbaikan:</strong> <?= nl2br(esc($item->revisi_rekomendasi)) ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($auditeeSent): ?>
                            <hr class="my-2">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Auditee mengirim perbaikan pada:
                                <strong>
                                    <?php
                                    $sentAt = $item->auditee_revisi_sent_at ?? $item->improve_request_sent_at;
                                    echo date('d M Y H:i', strtotime($sentAt));
                                    ?>
                                </strong>
                            </small>
                        <?php endif; ?>
                    </div>

                <?php elseif (!empty($isRevisionMode) && !empty($item->is_improve_request)): ?>
                    <div class="alert alert-info border-info py-2 mb-3 small">
                        <strong class="d-block mb-1">
                            <i class="bi bi-arrow-up-circle me-1"></i>Auditee Mengajukan Request Improve
                        </strong>
                        Auditee merasa jawaban ini layak mendapat nilai lebih tinggi. Tinjau bukti tambahan.
                    </div>
                <?php endif; ?>

                <!-- Jawaban Auditee -->
                <?php if (!empty($item->answer)): ?>
                    <div class="answer-box">
                        <strong class="text-primary"><i class="bi bi-reply me-2"></i>Jawaban Auditee:</strong>
                        <p class="mb-0 mt-2"><?= nl2br(esc($item->answer)) ?></p>

                        <!-- Bukti yang Diupload (Support Multi-File) -->
                        <?php
                        // 1. Decode JSON menjadi Array
                        $evidenceFiles = parse_evidence($item->evidence_filename);
                        ?>

                        <?php if (!empty($evidenceFiles)): ?>
                            <div class="evidence-box">
                                <strong class="text-primary"><i class="bi bi-paperclip me-2"></i>Bukti Pendukung (<?= count($evidenceFiles) ?> File):</strong>
                                <div class="mt-2">
                                    <?php foreach ($evidenceFiles as $fileName): ?>
                                        <?php
                                        // 2. Cek ekstensi per file
                                        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        $isPDF = ($ext === 'pdf');

                                        // 3. Buat URL dengan parameter ?file= agar controller tahu file mana yang diminta
                                        $fileUrl = base_url('auditor/view-evidence/' . $item->assignment_id . '?file=' . urlencode($fileName));
                                        ?>

                                        <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-white rounded border">
                                            <?php if ($isImage): ?>
                                                <i class="bi bi-image text-primary fs-4"></i>
                                                <span class="small flex-grow-1 text-truncate" style="max-width: 200px;" title="<?= esc($fileName) ?>"><?= esc($fileName) ?></span>
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="showPreviewModal('<?= $fileUrl ?>', '<?= esc($fileName) ?>', 'image')">
                                                    <i class="bi bi-eye"></i> Preview
                                                </button>
                                            <?php elseif ($isPDF): ?>
                                                <i class="bi bi-file-pdf text-danger fs-4"></i>
                                                <span class="small flex-grow-1 text-truncate" style="max-width: 200px;" title="<?= esc($fileName) ?>"><?= esc($fileName) ?></span>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="showPreviewModal('<?= $fileUrl ?>', '<?= esc($fileName) ?>', 'pdf')">
                                                    <i class="bi bi-eye"></i> Preview PDF
                                                </button>
                                            <?php else: ?>
                                                <i class="bi bi-file-earmark text-secondary fs-4"></i>
                                                <span class="small flex-grow-1 text-truncate" style="max-width: 200px;" title="<?= esc($fileName) ?>"><?= esc($fileName) ?></span>
                                                <a href="<?= $fileUrl ?>" class="btn btn-sm btn-outline-secondary" download>
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>

                                    <?php if (!empty($item->evidence_uploaded_at)): ?>
                                        <small class="text-muted d-block mt-2">
                                            <i class="bi bi-clock me-1"></i>Terakhir diupdate: <?= date('d M Y H:i', strtotime($item->evidence_uploaded_at)) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning alert-sm mt-2 mb-0">
                                <i class="bi bi-exclamation-circle me-1"></i> Auditee belum upload bukti
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>Auditee belum menjawab pertanyaan ini.
                    </div>
                <?php endif; ?>

                <!-- Input Nilai -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <?php
                        // ✅ LOGIKA DINAMIS: tentukan tipe per question
                        // Prioritas: q_scoring_type (dari audit_questions) > framework default
                        $isBinary = false;
                        $scoringOptions = $item->scoring_options ?? $frameworkOptions;

                        if ($fwIsCombo && !empty($item->q_scoring_type)) {
                            // Framework gabungan: pakai tipe per question
                            $isBinary = ($item->q_scoring_type === 'biner');
                        } else {
                            // Framework non-combo (ISO/COBIT): pakai default framework
                            $isBinary = ($fwInfo && $fwInfo->scoring_type === 'binary');
                        }
                        ?>

                        <label class="form-label fw-bold">
                            <?php if ($isBinary): ?>
                                Penilaian <span class="text-danger">*</span>
                            <?php else: ?>
                                Tingkat Kematangan <span class="text-danger">*</span>
                            <?php endif; ?>
                        </label>

                        <?php if ($isBinary): ?>
                            <!-- RADIO BUTTON untuk Biner -->
                            <div class="d-flex gap-2">
                                <?php
                                // Urutkan: nilai 1 dulu, baru 0
                                $sortedOptions = $scoringOptions;
                                krsort($sortedOptions);
                                foreach ($sortedOptions as $scoreVal => $opt):
                                    $isChecked = ($scoreValue !== null && $scoreValue == $scoreVal);
                                    $btnClass = $isChecked
                                        ? ($scoreVal == 1 ? 'btn-success' : 'btn-danger')
                                        : ($scoreVal == 1 ? 'btn-outline-success' : 'btn-outline-danger');
                                ?>
                                    <div class="form-check flex-fill">
                                        <input class="form-check-input score-input"
                                            type="radio"
                                            name="scores[<?= $item->assignment_id ?>]"
                                            value="<?= $scoreVal ?>"
                                            id="score-<?= $scoreVal ?>-<?= $item->assignment_id ?>"
                                            <?= $isChecked ? 'checked' : '' ?>
                                            onchange="handleScoreChange(<?= $item->assignment_id ?>, <?= $scoreVal ?>)">
                                        <label class="form-check-label w-100 btn <?= $btnClass ?>"
                                            for="score-<?= $scoreVal ?>-<?= $item->assignment_id ?>"
                                            style="cursor: pointer;">
                                            <?= $scoreVal == 1 ? '✅' : '' ?> <?= esc($opt->label) ?> (<?= $scoreVal ?>)
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php else: ?>
                            <!-- DROPDOWN untuk Skala -->
                            <select name="scores[<?= $item->assignment_id ?>]"
                                class="form-select score-input"
                                onchange="handleScoreChange(<?= $item->assignment_id ?>, this.value)">
                                <option value="">-- Pilih Level --</option>
                                <?php foreach ($scoringOptions as $scoreVal => $opt): ?>
                                    <option value="<?= $scoreVal ?>" <?= $scoreValue == $scoreVal ? 'selected' : '' ?>>
                                        <?= esc($opt->label) ?> (<?= $scoreVal ?>)
                                        <?php if (!empty($opt->description)): ?> - <?= esc($opt->description) ?><?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php
                            $auditeeHasActed = !empty($item->auditee_revisi_sent_at) || !empty($item->improve_request_sent_at);
                            ?>
                            <?php if ($auditeeHasActed): ?>
                                <small class="text-success d-block mt-1">
                                    <i class="bi bi-check-circle me-1"></i>Auditee sudah mengajukan perbaikan
                                </small>
                            <?php else: ?>
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-info-circle me-1"></i>Auditee belum mengajukan perbaikan (Anda tetap bisa mengubah nilai)
                                </small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Catatan Auditor -->
                <div class="mb-3">
                    <label class="form-label small">
                        <?= $isPastDeadline ? 'Catatan Temuan' : 'Catatan Revisi untuk Auditee' ?> (Opsional)
                    </label>
                    <textarea name="notes[<?= $item->assignment_id ?>]" class="form-control form-control-sm" rows="2"><?= esc($item->note ?? '') ?></textarea>
                </div>

                <!-- Tombol Buat Temuan/Revisi (LOGIKA BARU) -->
                <?php if (!$isFinalizationMode): ?>
                    <div class="finding-section" data-assignment-id="<?= $item->assignment_id ?>">
                        <?php if ($hasExistingFinding): ?>

                            <?php if ($auditeeSent): ?>
                                <!-- ✅ AUDITEE SUDAH KIRIM REVISI → Auditor bisa edit/hapus -->
                                <button type="button" class="btn btn-sm btn-warning btn-edit-finding"
                                    id="btn-finding-<?= $item->assignment_id ?>"
                                    onclick="toggleFindingForm(<?= $item->assignment_id ?>)">
                                    <i class="bi bi-pencil me-2"></i>Edit Revisi
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-1"
                                    onclick="removeRevisi(<?= $item->assignment_id ?>)">
                                    <i class="bi bi-trash me-1"></i>Hapus Revisi
                                </button>
                            <?php else: ?>
                                <!-- ⏳ AUDITEE BELUM KIRIM → Tombol edit disembunyikan -->
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="bi bi-hourglass-split me-1"></i>Menunggu Auditee Memperbaiki
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Form buat revisi baru (jika belum ada revisi sama sekali) -->
                            <button type="button" class="btn btn-sm <?= $btnClass ?> btn-make-finding"
                                id="btn-finding-<?= $item->assignment_id ?>"
                                onclick="toggleFindingForm(<?= $item->assignment_id ?>)"
                                style="<?= $showFindingBtn ? 'display: inline-block;' : 'display: none;' ?>"
                                <?= $btnDisabled ?>>
                                <i class="bi <?= $btnIcon ?> me-2"></i><?= $btnText ?>
                            </button>
                        <?php endif; ?>

                        <!-- Form Temuan/Revisi Inline -->
                        <?php
                        // Form hanya muncul jika: (Sudah ada revisi DAN auditee sudah kirim) ATAU (Belum ada revisi sama sekali)
                        $showForm = ($hasExistingFinding && $auditeeSent) || !$hasExistingFinding;
                        ?>

                        <?php if ($showForm): ?>
                            <div class="finding-box <?= $hasExistingFinding && $auditeeSent ? '' : '' ?>" id="finding-form-<?= $item->assignment_id ?>">
                                <h6 class="fw-bold text-danger mb-3">
                                    <i class="bi <?= $hasExistingFinding ? 'bi-pencil' : $btnIcon ?> me-2"></i>
                                    <?= $hasExistingFinding ? 'Edit' : 'Form' ?> <?= $isPastDeadline ? 'Temuan Audit' : 'Catatan Revisi' ?>
                                </h6>

                                <input type="hidden" name="findings[<?= $item->assignment_id ?>][question_id]" value="<?= $item->question_id ?>">

                                <?php if ($isPastDeadline): ?>
                                    <!-- FORM TEMUAN (Setelah Deadline) -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Tingkat Risiko <span class="text-danger">*</span></label>
                                        <div class="risk-selector">
                                            <?php
                                            $currentRisk = $findingQuestionIds[$item->question_id]->tingkat_risiko ?? 'Sedang';
                                            foreach (['Rendah' => 'bg-success', 'Sedang' => 'bg-warning text-dark', 'Tinggi' => 'bg-danger', 'Kritis' => 'bg-dark'] as $val => $color):
                                            ?>
                                                <input type="radio" name="findings[<?= $item->assignment_id ?>][tingkat_risiko]"
                                                    value="<?= $val ?>" id="risk-<?= strtolower($val) ?>-<?= $item->assignment_id ?>"
                                                    class="d-none" <?= $currentRisk === $val ? 'checked' : '' ?>>
                                                <label for="risk-<?= strtolower($val) ?>-<?= $item->assignment_id ?>" class="badge <?= $color ?>">
                                                    <?= $val ?>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small">
                                        <?= $isPastDeadline ? 'Deskripsi Temuan' : 'Alasan Perlu Revisi' ?> <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="findings[<?= $item->assignment_id ?>][deskripsi_temuan]" class="form-control form-control-sm" rows="3"
                                        placeholder="<?= $isPastDeadline ? 'Jelaskan ketidaksesuaian...' : 'Jelaskan mengapa perlu diperbaiki...' ?>"><?= esc($item->revisi_deskripsi ?? '') ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small">
                                        <?= $isPastDeadline ? 'Rekomendasi Perbaikan' : 'Saran Perbaikan' ?> <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="findings[<?= $item->assignment_id ?>][rekomendasi]" class="form-control form-control-sm" rows="2"
                                        placeholder="<?= $isPastDeadline ? 'Berikan rekomendasi...' : 'Berikan saran perbaikan...' ?>"><?= esc($item->revisi_rekomendasi ?? '') ?></textarea>
                                </div>

                                <button type="button" class="btn btn-sm btn-danger" onclick="markFindingAsSaved(<?= $item->assignment_id ?>)">
                                    <i class="bi bi-save me-2"></i><?= $hasExistingFinding ? 'Update' : 'Simpan' ?> <?= $isPastDeadline ? 'Temuan' : 'Revisi' ?>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleFindingForm(<?= $item->assignment_id ?>)">
                                    Batal
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>

    <!-- Tombol Submit -->
    <div class="card mb-4">
        <div class="card-body text-center p-4">
            <div class="d-flex justify-content-center gap-3 flex-wrap">

                <?php if (!empty($isDeadlineRevisionMode)): ?>
                    <!-- MODE DEADLINE REVISI -->
                    <a href="<?= site_url('audit/detail/' . $audit->id) ?>" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Detail Audit
                    </a>
                    <button type="submit" name="submit_action" value="final" class="btn btn-danger btn-lg px-4" id="btnFinal">
                        <i class="bi bi-check-circle me-2"></i>Submit
                    </button>

                <?php elseif (!empty($isRevisionMode)): ?>
                    <!-- MODE REVISI NORMAL -->
                    <a href="<?= site_url('audit/detail/' . $audit->id) ?>" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Detail Audit
                    </a>
                    <button type="submit" name="submit_action" value="final" class="btn btn-primary btn-lg px-4" id="btnFinal">
                        <i class="bi bi-check-circle me-2"></i>Simpan Penilaian Perbaikan
                    </button>

                <?php elseif ($isFinalizationMode): ?>
                    <!-- MODE FINALISASI -->
                    <a href="<?= site_url('audit/detail/' . $audit->id) ?>" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Detail Audit
                    </a>
                    <?php if ($hasImproveRequest): ?>
                        <!--  ADA IMPROVE: tombol biru, aktif (karena ada yang perlu ditinjau) -->
                        <button type="submit" name="submit_action" value="final" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-check-circle me-2"></i>Update Penilaian (Improve)
                        </button>
                    <?php elseif ($isPastDeadline): ?>
                        <!--  DEADLINE SUDAH LEWAT: tombol hijau, selalu aktif -->
                        <button type="submit" name="submit_action" value="final" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-check-circle me-2"></i>Submit Finalisasi
                        </button>
                    <?php else: ?>
                        <!--  BELUM DEADLINE: tombol biru, disabled awal, aktif kalau ada perubahan nilai -->
                        <button type="submit" name="submit_action" value="final"
                            class="btn btn-primary btn-lg px-4"
                            id="btnUpdatePenilaian"
                            disabled>
                            <i class="bi bi-check-circle me-2"></i>Update Penilaian
                        </button>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- MODE PENILAIAN AWAL -->
                    <button type="submit" name="submit_action" value="draft" class="btn btn-warning btn-lg px-4" id="btnDraft">
                        <i class="bi bi-save me-2"></i>Simpan Draft
                    </button>
                    <?php if ($isPastDeadline): ?>
                        <button type="submit" name="submit_action" value="final" class="btn btn-success btn-lg px-4" id="btnFinal" <?= $unansweredCount > 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-check-circle me-2"></i>Finalisasi Audit & Buat Temuan
                        </button>
                    <?php else: ?>
                        <button type="submit" name="submit_action" value="final" class="btn btn-success btn-lg px-4" id="btnFinal" <?= $unansweredCount > 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-check-circle me-2"></i>Submit Penilaian Sementara
                        </button>
                    <?php endif; ?>
                <?php endif; ?>

            </div>

            <!-- Keterangan Tombol -->
            <p class="text-muted small mt-3 mb-0">
                <?php if (!empty($isDeadlineRevisionMode)): ?>
                    <strong class="text-danger">Submit:</strong> Audit akan ditutup. Soal yang belum direvisi auditee akan menjadi temuan resmi. Soal yang sudah direvisi akan dikunci nilainya.
                <?php elseif (!empty($isRevisionMode)): ?>
                    <strong>Simpan Penilaian Perbaikan:</strong> Nilai yang Anda input akan memperbarui skor audit.<br>
                    Status akan tetap <strong>Menunggu Revisi</strong> jika masih ada item yang belum dinilai ulang.
                <?php elseif ($isFinalizationMode): ?>
                    <strong>Mode Finalisasi:</strong> Klik untuk menutup audit.
                <?php else: ?>
                    <strong>Draft:</strong> Progress tersimpan, status audit tetap "Menunggu Penilaian"<br>
                    <?php if ($isPastDeadline): ?>
                        <strong class="text-danger">Final:</strong> Audit ditutup, nilai dikunci, temuan resmi dibuat
                    <?php else: ?>
                        <strong>Final:</strong> Penilaian tersimpan, auditee dapat melakukan revisi sebelum deadline
                    <?php endif; ?>
                <?php endif; ?>
            </p>
        </div>
    </div>
</form>

<!-- MODAL PREVIEW UNIFIED (GAMBAR & PDF) -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="filePreviewTitle">Preview Bukti</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark d-flex justify-content-center align-items-center" style="min-height: 80vh;">
                <!-- Container untuk Gambar -->
                <img id="previewImg" src="" class="img-fluid p-3" style="max-height: 80vh; display: none;">

                <!-- Container untuk PDF (Iframe) - TANPA SANDBOX -->
                <iframe id="previewPdf" src="" style="width: 100%; height: 80vh; border: none; display: none;"></iframe>
            </div>
            <div class="modal-footer bg-light">
                <a id="downloadFileBtn" href="#" class="btn btn-primary" download>
                    <i class="bi bi-download me-1"></i>Download File
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function removeRevisi(id) {
        if (!confirm('Hapus catatan revisi untuk soal ini?')) return;

        // Kosongkan form revisi
        const form = document.getElementById(`finding-form-${id}`);
        if (form) {
            form.querySelectorAll('textarea').forEach(t => t.value = '');
        }

        // Update tampilan tombol
        const btn = document.getElementById(`btn-finding-${id}`);
        if (btn) {
            btn.className = 'btn btn-sm btn-outline-warning btn-make-finding';
            btn.innerHTML = '<i class="bi bi-arrow-repeat me-2"></i>Minta Revisi';
            btn.onclick = () => toggleFindingForm(id);
        }

        // Hapus tombol hapus jika ada
        const delBtn = btn?.parentElement.querySelector('.btn-outline-danger');
        if (delBtn) delBtn.remove();

        // Tandai bahwa revisi dihapus (untuk diproses di controller)
        const hiddenInput = form?.querySelector('input[type="hidden"]');
        if (hiddenInput) {
            hiddenInput.value = hiddenInput.value; // tetap ada
        }

        alert('✅ Revisi dihapus. Klik "Simpan Penilaian Perbaikan" untuk menyimpan perubahan.');
    }

    const framework = '<?= $audit->framework ?>';
    const isPastDeadline = <?= $isPastDeadline ? 'true' : 'false' ?>;

    // Fungsi Preview File
    function showPreviewModal(url, filename, type) {
        document.getElementById('filePreviewTitle').innerText = filename;
        document.getElementById('downloadFileBtn').href = url;
        document.getElementById('downloadFileBtn').download = filename;

        const imgEl = document.getElementById('previewImg');
        const pdfEl = document.getElementById('previewPdf');

        // Reset tampilan dulu
        imgEl.style.display = 'none';
        pdfEl.style.display = 'none';
        imgEl.src = '';
        pdfEl.src = '';

        // Cek tipe file, lalu tampilkan yang sesuai
        if (type === 'pdf') {
            // Untuk PDF, gunakan iframe
            pdfEl.style.display = 'block';
            pdfEl.src = url + '?t=' + new Date().getTime(); // Cache buster
        } else {
            // Untuk gambar, gunakan img tag
            imgEl.style.display = 'block';
            imgEl.src = url + '?t=' + new Date().getTime(); // Cache buster
        }

        // Tampilkan Modal Bootstrap
        var myModal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
        myModal.show();
    }

    // Inisialisasi tampilan score
    function initializeScoreDisplay() {
        document.querySelectorAll('.score-input').forEach(input => {
            if (input.type === 'radio') {
                if (input.checked) {
                    const assignmentId = input.name.match(/\[(\d+)\]/)[1];
                    handleScoreChange(assignmentId, input.value);
                }
            } else if (input.tagName === 'SELECT') {
                if (input.value !== '') {
                    const assignmentId = input.name.match(/\[(\d+)\]/)[1];
                    handleScoreChange(assignmentId, input.value);
                }
            }
        });
    }

    // Logic Tampilan Tombol Temuan/Revisi
    function handleScoreChange(assignmentId, value) {
        const card = document.getElementById(`question-${assignmentId}`);
        const findingBtn = document.getElementById(`btn-finding-${assignmentId}`);

        if (!findingBtn) {
            return;
        }

        // ✅ DINAMIS: cek tipe scoring dari data attribute di card
        const questionCard = card;
        const isBinaryCard = questionCard.dataset.isBinary === '1';

        if (isBinaryCard) {
            // Biner: tombol muncul kalau nilai 0, hilang kalau 1
            if (value == 0) {
                findingBtn.style.display = 'inline-block';
                findingBtn.disabled = false;
                if (card) card.classList.add('has-finding');
            } else if (value == 1) {
                findingBtn.style.display = 'none';
                findingBtn.disabled = true;
                if (card) card.classList.remove('has-finding');
            }
        } else {
            // Skala: tombol selalu muncul
            findingBtn.style.display = 'inline-block';
            findingBtn.disabled = false;
        }
    }

    // Buka / Tutup Form Temuan/Revisi
    function toggleFindingForm(id) {
        const form = document.getElementById(`finding-form-${id}`);
        const btn = document.getElementById(`btn-finding-${id}`);

        if (!form) {
            console.error('Form temuan tidak ditemukan untuk assignment ID:', id);
            return;
        }

        if (btn && btn.classList.contains('saved')) {
            return;
        }

        form.classList.toggle('show');
    }

    // Simpan Temuan/Revisi
    function markFindingAsSaved(id) {
        const form = document.getElementById(`finding-form-${id}`);

        if (!form) {
            console.error('Form temuan tidak ditemukan:', id);
            return;
        }

        const desc = form.querySelector('textarea[name*="deskripsi_temuan"]');
        const rec = form.querySelector('textarea[name*="rekomendasi"]');

        if (desc.value.trim() === '' || rec.value.trim() === '') {
            alert('Deskripsi dan Rekomendasi wajib diisi!');
            return;
        }

        const card = document.getElementById(`question-${id}`);
        const findingBtn = document.getElementById(`btn-finding-${id}`);

        if (card) card.classList.add('has-finding');

        if (findingBtn) {
            const btnText = isPastDeadline ? 'Temuan' : 'Revisi';
            findingBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>' + btnText + ' Sudah Dicatat';
            findingBtn.disabled = true;
            findingBtn.classList.remove('btn-outline-danger', 'btn-outline-warning', 'btn-danger');
            findingBtn.classList.add('btn-success', 'saved');
        }

        form.classList.remove('show');
    }

    // Validasi Submit Final
    document.getElementById('formPenilaian').addEventListener('submit', function(e) {
        const submitter = e.submitter;
        if (!submitter) return;
        const action = submitter.value;
        const isRevision = <?= !empty($isRevisionMode) ? 'true' : 'false' ?>;

        // Validasi: Semua soal yang ditampilkan harus dinilai
        if (action === 'final' || isRevision) {
            let allFilled = true;
            let firstEmpty = null;

            document.querySelectorAll('.score-input').forEach(input => {
                if (input.type === 'radio') {
                    const name = input.name;
                    const isChecked = document.querySelector(`input[name="${name}"]:checked`);
                    if (!isChecked) {
                        allFilled = false;
                        if (!firstEmpty) firstEmpty = document.querySelector(`input[name="${name}"]`);
                    }
                } else if (input.tagName === 'SELECT') {
                    if (input.value === '') {
                        allFilled = false;
                        if (!firstEmpty) firstEmpty = input;
                    }
                }
            });

            if (!allFilled) {
                e.preventDefault();
                const msg = isRevision ?
                    "⚠️ Semua jawaban yang direvisi HARUS dinilai ulang sebelum disimpan!" :
                    "⚠️ Peringatan: Masih ada soal yang belum dinilai!";
                alert(msg);

                if (firstEmpty) {
                    firstEmpty.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstEmpty.focus();
                }
            }
        }
    });

    // Initialize on load
    document.addEventListener('DOMContentLoaded', function() {
        initializeScoreDisplay();

        //  LOGIKA TOMBOL "UPDATE PENILAIAN" (berlaku untuk revisi & finalisasi)
        const btnUpdate = document.getElementById('btnUpdatePenilaian');
        if (btnUpdate) {
            const scoreInputs = document.querySelectorAll('.score-input');

            scoreInputs.forEach(input => {
                input.addEventListener('change', function() {
                    btnUpdate.disabled = false;
                    btnUpdate.classList.remove('btn-secondary');
                    // Tetap biru (btn-primary) — tidak perlu ubah class
                });
            });
        }
    });

    // Bersihkan modal saat ditutup
    document.getElementById('filePreviewModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('previewImg').src = '';
        document.getElementById('previewPdf').src = '';
    });
</script>

<?= $this->endSection() ?>