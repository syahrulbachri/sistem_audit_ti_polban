<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .question-item {
        transition: all 0.2s;
        border-left: 3px solid transparent;
    }

    .question-item:hover {
        background-color: #f8f9fa;
    }

    .question-item.selected {
        background-color: #e7f3ff;
        border-left-color: #0d6efd;
    }

    .sticky-header {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        padding: 15px 0;
        border-bottom: 1px solid #dee2e6;
    }

    .badge-navy {
        background-color: var(--primary-navy) !important;
        color: white !important;
    }

    /* =========================================
   PENGATURAN CETAK LAPORAN
   ========================================= */
    @media print {

        /* =====================================
       1. SEMBUNYIKAN ELEMEN NON-CETAK
       ===================================== */
        #actionButtons,
        .no-print,
        footer,
        .sidebar,
        .top-header,
        nav {
            display: none !important;
        }


        /* =====================================
       2. UKURAN KERTAS
       ===================================== */
        @page {
            size: A4 portrait;
            margin: 15mm;
        }


        /* =====================================
       3. RESET BODY / CONTAINER
       ===================================== */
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


        /* =====================================
       4. HEADER STICKY JANGAN STICKY SAAT PRINT
       ===================================== */
        .sticky-header {
            position: static !important;
            top: auto !important;
            z-index: auto !important;
            background: #fff !important;
            padding: 10px 0 !important;
        }


        /* =====================================
       5. HILANGKAN EFEK CARD
       ===================================== */
        .card {
            box-shadow: none !important;
        }


        /* =====================================
       6. PENTING:
          LIST-GROUP JANGAN FLEX SAAT PRINT
       ===================================== */
        .list-group {
            display: block !important;
        }

        .list-group-flush {
            display: block !important;
        }

        .list-group-item {
            display: block !important;
        }


        /* =====================================
       7. PERTANYAAN JANGAN DIPOTONG
       ===================================== */
        .question-item,
        .list-group-item {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }


        /* =====================================
       8. ISI PERTANYAAN JANGAN DIPOTONG
       ===================================== */
        .question-item>div,
        .list-group-item>div {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }


        /* =====================================
       9. TEMUAN JANGAN DIPOTONG
       ===================================== */

        /* Setiap temuan harus dianggap 1 blok */
        .finding-item {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        /* Karena finding kamu sebenarnya menggunakan
       .list-group-item */
        .list-group .list-group-item {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }


        /* =====================================
       10. BAGIAN RTL JANGAN DIPOTONG
       ===================================== */
        .bg-light.p-3.rounded.border {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }


        /* =====================================
       11. JANGAN MEMAKSA CARD-BODY UTUH
       ===================================== */

        .card-body {
            break-inside: auto !important;
            page-break-inside: auto !important;
        }


        /* =====================================
       12. HEADER TEMUAN + ISINYA
       ===================================== */
        .card-header {
            break-after: avoid !important;
            page-break-after: avoid !important;
        }


        /* =====================================
       13. JANGAN BUAT BARIS TEKS TERLALU
           MUDAH TERPISAH
       ===================================== */
        p,
        h6,
        strong {
            orphans: 3;
            widows: 3;
        }


        /* =====================================
       14. MARGIN SUPAYA LEBIH RAPI
       ===================================== */
        .mb-4 {
            margin-bottom: 15px !important;
        }


        /* =====================================
       15. WARNA TETAP DICETAK
       ===================================== */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<h4 class="fw-bold mb-4" style="color: var(--primary-navy);"><?= $page_title ?></h4>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Info Audit -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: var(--primary-navy);"><?= esc($audit->title) ?></h5>
                <span class="badge bg-info text-dark rounded-pill"><?= esc($audit->framework) ?></span>
            </div>
            <span class="badge rounded-pill px-3 py-2 fs-6 
    <?= match ($audit->status) {
        'menunggu_jawaban' => 'bg-info text-dark',
        'aktif' => 'badge-navy',
        'menunggu_penilaian' => 'bg-warning text-dark',
        'selesai' => 'bg-success',
        default => 'bg-secondary'
    } ?>">
                <?= ucfirst(str_replace('_', ' ', $audit->status)) ?>
            </span>
        </div>

        <div class="row g-3">
            <div class="col-md-6"><small class="text-muted d-block">Periode</small><strong><?= esc($audit->nama_periode ?? '-') ?></strong></div>
            <div class="col-md-6"><small class="text-muted d-block">Auditee</small><strong><i class="bi bi-building me-1"></i><?= esc($audit->auditee_name ?? '-') ?></strong></div>
            <div class="col-md-6"><small class="text-muted d-block">Auditor</small><strong><i class="bi bi-person-check me-1"></i><?= esc($audit->auditor_name ?? '-') ?></strong></div>
            <div class="col-md-6"><small class="text-muted d-block">Deadline</small><strong><i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($audit->deadline)) ?></strong></div>
        </div>
    </div>
</div>

<!-- Panel Daftar/Pilih Pertanyaan -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">

    <!-- Header Panel -->
    <div class="sticky-header px-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-list-check me-2"></i>
                    <?= ($audit->status === 'aktif') ? 'Konfigurasi Pertanyaan Audit' : 'Daftar Pertanyaan untuk Audit Ini' ?>
                </h6>
                <small class="text-muted">
                    <?php if ($audit->status === 'aktif'): ?>
                        Total Dipilih: <strong id="selectedCount"><?= $selectedCount ?></strong> pertanyaan
                    <?php else: ?>
                        Total: <strong><?= count($assignedQuestions) ?></strong> pertanyaan
                    <?php endif; ?>
                </small>
            </div>

            <?php if ($audit->status === 'aktif'): ?>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="toggleAll(true)">
                        <i class="bi bi-check-all me-1"></i>Pilih Semua Standar
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAll(false)">
                        <i class="bi bi-x-lg me-1"></i>Hapus Semua Standar
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body p-0">

        <!-- ========================================== -->
        <!-- KONDISI 1: STATUS AKTIF                    -->
        <!-- ========================================== -->
        <?php if ($audit->status === 'aktif'): ?>

            <?php if (isset($isLocked) && $isLocked): ?>
                <!-- === TAMPILAN TERKUNCI (READ-ONLY) === -->
                <div class="alert alert-info border-0 shadow-sm mb-3">
                    <i class="bi bi-lock-fill me-2"></i>
                    <strong>Pertanyaan Telah Dikunci.</strong>
                    Daftar pertanyaan ini sudah disimpan dan dikirim ke auditee, sehingga tidak dapat diubah lagi.
                </div>

                <div class="list-group list-group-flush">
                    <?php foreach ($lockedQuestions as $q): ?>
                        <!-- Gunakan class 'selected' agar berwarna biru sesuai CSS Anda -->
                        <div class="list-group-item question-item selected" style="cursor: default;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="mt-1">
                                    <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <?php if ($q->is_standard == 0): ?>
                                        <span class="badge bg-warning text-dark rounded-pill mb-1 me-2">
                                            <i class="bi bi-star-fill me-1"></i>Custom
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-primary rounded-pill mb-1 me-2">Standar</span>
                                    <?php endif; ?>

                                    <code class="badge bg-secondary mb-1"><?= esc($q->clause_code) ?></code>
                                    <p class="mb-0 fw-medium"><?= esc($q->question_text) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="card-footer bg-white p-4 text-end border-top">
                    <a href="/dashboard" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
                    </a> <!-- ✅ DIPERBAIKI: Ditambahkan tanda < di depan /a -->
                </div>

            <?php else: ?>
                <!-- === TAMPILAN FORM PILIH PERTANYAAN (BELUM PERNAH DISIMPAN) === -->
                <form action="/audit/save-assignments/<?= $audit->id ?>" method="post" id="formAssign">
                    <?= csrf_field() ?>

                    <!-- SECTION 1: PERTANYAAN CUSTOM -->
                    <?php if (!empty($customQuestions)): ?>
                        <div class="list-group list-group-flush border-bottom">
                            <div class="list-group-item bg-warning bg-opacity-10 py-3">
                                <h6 class="fw-bold mb-1 text-warning">
                                    <i class="bi bi-star-fill me-2"></i>Pertanyaan Custom dari Admin
                                </h6>
                            </div>
                            <?php foreach ($customQuestions as $q): ?>
                                <label class="list-group-item question-item selected" style="cursor: default; background-color: #fffbeb;">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" checked disabled>
                                            <input type="hidden" name="question_ids[]" value="<?= $q->id ?>">
                                        </div>
                                        <div class="flex-grow-1">
                                            <code class="badge bg-secondary mb-1"><?= esc($q->clause_code) ?></code>
                                            <p class="mb-0"><?= esc($q->question_text) ?></p>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- SECTION 2: PILIH PERTANYAAN STANDAR -->
                    <div class="list-group list-group-flush">
                        <div class="list-group-item bg-light py-3">
                            <h6 class="fw-bold mb-1">Pilih Pertanyaan Standar (<?= esc($audit->framework) ?>)</h6>
                            <small class="text-muted">Total Dipilih: <strong id="selectedCount"><?= $selectedCount ?></strong></small>
                        </div>
                        <?php if (!empty($standardQuestions)): ?>
                            <?php foreach ($standardQuestions as $q): ?>
                                <label class="list-group-item question-item" for="q-<?= $q->id ?>" style="cursor: pointer;">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="form-check mt-1">
                                            <input class="form-check-input question-checkbox" type="checkbox" name="question_ids[]" value="<?= $q->id ?>" id="q-<?= $q->id ?>" onchange="updateCount()">
                                        </div>
                                        <div class="flex-grow-1">
                                            <code class="badge bg-secondary mb-1"><?= esc($q->clause_code) ?></code>
                                            <p class="mb-0"><?= esc($q->question_text) ?></p>
                                        </div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">
                                <i class="bi bi-check-circle me-2"></i>Semua pertanyaan standar sudah dipilih atau tidak ada template untuk framework ini.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ✅ DIPERBAIKI: Ditambahkan penutup form dan tombol simpan -->
                    <div class="card-footer bg-white p-4 text-end border-top">
                        <a href="/dashboard" class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan & Lanjutkan</button>
                    </div>
                </form> <!-- ✅ Ditambahkan penutup form -->
            <?php endif; ?>

        <?php else: ?>
            <!-- ========================================== -->
            <!-- KONDISI 2: MENUNGGU PENILAIAN / SELESAI    -->
            <!-- ========================================== -->
            <!-- (Kode untuk status menunggu/selesai tetap di sini) -->
            <div class="list-group list-group-flush">
                <?php if (!empty($assignedQuestions)): ?>
                    <?php foreach ($assignedQuestions as $q): ?>
                        <div class="list-group-item">
                            <div class="d-flex align-items-start gap-3">
                                <div class="mt-1">
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <!-- Badge Custom -->
                                    <?php if (isset($q->is_standard) && $q->is_standard == 0): ?>
                                        <span class="badge bg-warning text-dark rounded-pill mb-1 me-2" title="Pertanyaan Custom dari Admin">
                                            <i class="bi bi-star-fill me-1"></i>Custom
                                        </span>
                                    <?php endif; ?>

                                    <code class="badge bg-secondary mb-1"><?= esc($q->clause_code) ?></code>
                                    <p class="mb-0"><?= esc($q->question_text) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">Tidak ada pertanyaan yang di-assign.</div>
                <?php endif; ?>
            </div>

            <div class="card-footer bg-white p-4 text-center border-top">
                <?php if ($audit->status === 'menunggu_penilaian'): ?>
                    <a href="/audit/nilai/<?= $audit->id ?>" class="btn btn-warning text-dark px-4 fw-bold">
                        <i class="bi bi-star me-2"></i>Nilai Sekarang
                    </a>

                <?php elseif ($audit->status === 'menunggu_revisi'): ?>
                    <!-- ========================================== -->
                    <!-- STATUS: MENUNGGU REVISI (NILAI SEMENTARA)  -->
                    <!-- ========================================== -->

                    <!-- 1. Kartu Nilai Sementara -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <div class="card-body p-4 text-white text-center">
                            <h6 class="text-uppercase opacity-75 mb-2">Nilai Sementara Audit</h6>

                            <?php if ($fwIsCombo): ?>
                                <!-- ✅ GABUNGAN: Tampilkan 3 skor -->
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
                            <?php else: ?>
                                <!-- NON-COMBO: Tampilkan 1 skor seperti biasa -->
                                <h1 class="display-4 fw-bold mb-2">
                                    <?php if ($isBinary): ?>
                                        <?= round($audit->final_score ?? 0) ?>%
                                    <?php else: ?>
                                        <?= number_format($audit->final_score ?? 0, 2) ?>
                                    <?php endif; ?>
                                </h1>
                            <?php endif; ?>

                            <p class="mb-0 opacity-75">
                                <i class="bi bi-clock-history me-1"></i>
                                Deadline Revisi: <?= date('d M Y', strtotime($audit->deadline)) ?>
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-warning border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Status: Menunggu Revisi.</strong> Auditee dapat memperbaiki jawaban untuk pertanyaan yang ditandai di bawah ini sebelum deadline. Anda dapat memperbarui penilaian pada item yang direvisi.
                    </div>

                    <!-- 2. Rincian Penilaian & Catatan Revisi -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-4 border-bottom">
                            <h4 class="fw-bold mb-0 text-start"><i class="bi bi-list-check me-2"></i>Rincian Penilaian & Catatan Revisi</h4>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php if (!empty($assignedQuestions)): ?>
                                <?php $no = 1;
                                foreach ($assignedQuestions as $q): ?>
                                    <?php
                                    // Cek apakah item ini perlu action (revisi atau improve)
                                    $needsAction = ($q->needs_revision == 1 || !empty($q->is_improve_request));
                                    $borderClass = $needsAction ? 'border-warning border-start border-4' : '';
                                    $bgClass = $needsAction ? 'bg-warning bg-opacity-10' : '';
                                    ?>

                                    <div class="list-group-item py-4 <?= $borderClass ?> <?= $bgClass ?>">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="flex-grow-1 text-start">
                                                <div class="mb-2">
                                                    <span class="badge bg-primary me-2"><?= $no ?></span>
                                                    <code class="badge bg-secondary"><?= esc($q->clause_code) ?></code>

                                                    <?php
                                                    // ✅ DINAMIS: cek sempurna berdasarkan score_max per soal
                                                    $scoreMaxForQuestion = $q->q_score_max ?? $maxScore; // fallback ke maxScore jika NULL
                                                    $isPerfect = ($q->score !== null && (float)$q->score >= (float)$scoreMaxForQuestion);
                                                    $showRevisiBadge = $needsAction && !$isPerfect && ($q->is_improve_request != 1);
                                                    ?>
                                                    <?php if ($needsAction): ?>
                                                        <?php if ($q->is_improve_request == 1): ?>
                                                            <span class="badge bg-info text-dark ms-2"><i class="bi bi-arrow-up-circle me-1"></i>Request Improve</span>
                                                        <?php elseif ($showRevisiBadge): ?>
                                                            <span class="badge bg-danger ms-2"><i class="bi bi-exclamation-triangle me-1"></i>Perlu Revisi</span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>

                                                <h6 class="fw-bold mb-2"><?= esc($q->question_text) ?></h6>

                                                <!-- Jawaban Auditee -->
                                                <div class="bg-light p-3 rounded mb-2">
                                                    <strong class="text-primary small"><i class="bi bi-reply me-1"></i>Jawaban Auditee:</strong>
                                                    <p class="mb-0 small mt-1"><?= nl2br(esc($q->answer ?? 'Tidak ada jawaban')) ?></p>
                                                </div>

                                                <!-- ✅ KOTAK INFO PERLU REVISI (BARU) -->
                                                <?php if ($showRevisiBadge): ?>
                                                    <div class="alert alert-warning border-warning py-2 mb-2 small">
                                                        <strong class="d-block mb-1">
                                                            <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>
                                                            <span class="text-danger">⚠️ Perlu Revisi</span>
                                                        </strong>
                                                        <?php if (!empty($q->note)): ?>
                                                            <p class="mb-0">
                                                                <strong>Catatan Auditor:</strong> <?= nl2br(esc($q->note)) ?>
                                                            </p>
                                                        <?php else: ?>
                                                            <p class="mb-0 text-muted fst-italic">
                                                                Auditor menandai jawaban ini perlu diperbaiki. Silakan klik "Lanjutkan Penilaian/Revisi" untuk melihat detail.
                                                            </p>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php elseif (!empty($q->note)): ?>
                                                    <!-- Catatan Umum Auditor (jika tidak perlu revisi) -->
                                                    <small class="text-muted fst-italic">
                                                        <i class="bi bi-chat-left-text me-1"></i>Catatan: <?= esc($q->note) ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Skor -->
                                            <div class="text-end">
                                                <?php if ($q->score !== null): ?>
                                                    <?php
                                                    // ✅ DINAMIS: tentukan tipe per soal (bukan per framework)
                                                    $qIsBinary = false;
                                                    if ($fwIsCombo && !empty($q->q_scoring_type)) {
                                                        $qIsBinary = ($q->q_scoring_type === 'biner');
                                                    } else {
                                                        $qIsBinary = $isBinary; // fallback ke framework default
                                                    }

                                                    // ✅ Ambil label custom dari scoring_options
                                                    $scoreLabel = null;
                                                    if (!empty($q->scoring_options[$q->score])) {
                                                        $scoreLabel = $q->scoring_options[$q->score]->label;
                                                    }

                                                    if ($qIsBinary):
                                                    ?>
                                                        <!-- Biner: badge hijau/merah dengan label custom -->
                                                        <span class="badge <?= $q->score == 1 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2">
                                                            <?= $scoreLabel ?? ($q->score == 1 ? 'Sesuai' : 'Tidak Sesuai') ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <!-- Skala: badge biru dengan label custom -->
                                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                                            <?= $scoreLabel ?? 'Level ' . number_format($q->score, 2) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Dinilai</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $no++;
                                endforeach; ?>
                            <?php else: ?>
                                <div class="p-4 text-center text-muted">Tidak ada data pertanyaan.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 3. Tombol Aksi -->
                    <?php
                    // Cek apakah deadline sudah lewat
                    $auditDeadline = strtotime($audit->deadline . ' 23:59:59');
                    $isPastDeadline = (time() > $auditDeadline);
                    ?>

                    <div class="text-center mt-4 mb-5">
                        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary btn-lg px-4 me-2">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>

                        <?php if ($audit->status === 'menunggu_revisi' && $isPastDeadline): ?>
                            <!-- ✅ DEADLINE REVISI: Tombol Finalisasi -->
                            <a href="<?= site_url('audit/nilai/' . $audit->id) ?>" class="btn btn-danger btn-lg px-4">
                                <i class="bi bi-exclamation-triangle me-2"></i>Finalisasi Audit & Buat Temuan
                            </a>
                        <?php elseif ($audit->status === 'menunggu_revisi'): ?>
                            <!-- Revisi normal -->
                            <a href="<?= site_url('audit/nilai/' . $audit->id) ?>" class="btn btn-warning btn-lg px-4">
                                <i class="bi bi-pencil-square me-2"></i>Lanjutkan Penilaian / Revisi
                            </a>
                        <?php elseif ($audit->status === 'menunggu_penilaian'): ?>
                            <!-- Penilaian awal -->
                            <a href="<?= site_url('audit/nilai/' . $audit->id) ?>" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-pencil-square me-2"></i>Mulai Penilaian
                            </a>
                        <?php elseif ($audit->status === 'menunggu_finalisasi'): ?>
                            <!-- Finalisasi -->
                            <a href="<?= site_url('audit/nilai/' . $audit->id) ?>" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-check-circle me-2"></i>Submit Finalisasi
                            </a>
                        <?php endif; ?>
                    </div>

                <?php elseif ($audit->status === 'menunggu_finalisasi'): ?>
                    <!-- ========================================== -->
                    <!-- STATUS: MENUNGGU FINALISASI (SEMUA OKE)    -->
                    <!-- ========================================== -->

                    <!-- 1. Kartu Nilai Sementara (Tema Biru) -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%);">
                        <div class="card-body p-4 text-white text-center">
                            <h6 class="text-uppercase opacity-75 mb-2">Nilai Sementara Audit</h6>

                            <?php if ($fwIsCombo): ?>
                                <!-- ✅ GABUNGAN: Tampilkan 3 skor -->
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
                            <?php else: ?>
                                <!-- NON-COMBO: Tampilkan 1 skor seperti biasa -->
                                <h1 class="display-4 fw-bold mb-2">
                                    <?php if ($isBinary): ?>
                                        <?= round($audit->final_score ?? 0) ?>%
                                    <?php else: ?>
                                        <?= number_format($audit->final_score ?? 0, 2) ?>
                                    <?php endif; ?>
                                </h1>
                            <?php endif; ?>

                            <p class="mb-0 opacity-75">
                                <i class="bi bi-clock-history me-1"></i>
                                Deadline Revisi: <?= date('d M Y', strtotime($audit->deadline)) ?>
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Status: Menunggu Finalisasi.</strong> Tidak ada item yang perlu direvisi saat ini. Auditee masih dapat mengajukan "Request Improve" sebelum deadline tiba.
                    </div>

                    <!-- 2. Rincian Penilaian (Read-Only, TANPA Border Peringatan) -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-4 border-bottom">
                            <h4 class="fw-bold mb-0 text-start"><i class="bi bi-list-check me-2"></i>Rincian Penilaian</h4>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php if (!empty($assignedQuestions)): ?>
                                <?php $no = 1;
                                foreach ($assignedQuestions as $q): ?>
                                    <div class="list-group-item py-4"> <!-- Perhatikan: TIDAK ADA $borderClass di sini -->
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="flex-grow-1 text-start">
                                                <div class="mb-2">
                                                    <span class="badge bg-primary me-2"><?= $nomorSoalMap[$q->id] ?? '—' ?></span>
                                                    <code class="badge bg-secondary"><?= esc($q->clause_code) ?></code>

                                                    <!-- Tetap tampilkan jika ada request improve yang masuk -->
                                                    <?php if (!empty($q->is_improve_request)): ?>
                                                        <span class="badge bg-info text-dark ms-2"><i class="bi bi-arrow-up-circle me-1"></i>Request Improve</span>
                                                    <?php endif; ?>
                                                </div>

                                                <h6 class="fw-bold mb-2"><?= esc($q->question_text) ?></h6>

                                                <div class="bg-light p-3 rounded mb-2">
                                                    <strong class="text-primary small"><i class="bi bi-reply me-1"></i>Jawaban Auditee:</strong>
                                                    <p class="mb-0 small mt-1"><?= nl2br(esc($q->answer ?? 'Tidak ada jawaban')) ?></p>
                                                </div>

                                                <!-- ✅ BARU: Bukti Pendukung (Evidence) -->
                                                <?php if (!empty($q->evidence_files)): ?>
                                                    <div class="mb-2">
                                                        <strong class="text-success small"><i class="bi bi-paperclip me-1"></i>Bukti Pendukung (<?= count($q->evidence_files) ?> File):</strong>
                                                        <div class="mt-2">
                                                            <?php foreach ($q->evidence_files as $fileName):
                                                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                                $isPDF = ($ext === 'pdf');
                                                                $fileUrl = base_url('auditor/view-evidence/' . $q->id . '?file=' . urlencode($fileName));
                                                            ?>
                                                                <div class="d-flex align-items-center gap-2 p-2 bg-white rounded border mb-1">
                                                                    <?php if ($isImage): ?>
                                                                        <i class="bi bi-image text-primary fs-5"></i>
                                                                    <?php elseif ($isPDF): ?>
                                                                        <i class="bi bi-file-pdf text-danger fs-5"></i>
                                                                    <?php else: ?>
                                                                        <i class="bi bi-file-earmark text-secondary fs-5"></i>
                                                                    <?php endif; ?>
                                                                    <span class="small flex-grow-1 text-truncate" style="max-width: 250px;" title="<?= esc($fileName) ?>">
                                                                        <?= esc($fileName) ?>
                                                                    </span>
                                                                    <?php if ($isImage || $isPDF): ?>
                                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="showEvidencePreview('<?= $fileUrl ?>', '<?= esc($fileName) ?>', '<?= $isPDF ? 'pdf' : 'image' ?>')">
                                                                            <i class="bi bi-eye"></i> Preview
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <a href="<?= $fileUrl ?>" class="btn btn-sm btn-outline-secondary" download>
                                                                            <i class="bi bi-download"></i> Download
                                                                        </a>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endforeach; ?>
                                                            <?php if (!empty($q->evidence_uploaded_at)): ?>
                                                                <small class="text-muted">
                                                                    <i class="bi bi-clock me-1"></i>Diupload: <?= date('d M Y H:i', strtotime($q->evidence_uploaded_at)) ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($q->note)): ?>
                                                    <small class="text-muted fst-italic"><i class="bi bi-chat-left-text me-1"></i>Catatan: <?= esc($q->note) ?></small>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Skor -->
                                            <div class="text-end">
                                                <?php if ($q->score !== null): ?>
                                                    <?php
                                                    // ✅ DINAMIS: tentukan tipe per soal (bukan per framework)
                                                    $qIsBinary = false;
                                                    if ($fwIsCombo && !empty($q->q_scoring_type)) {
                                                        $qIsBinary = ($q->q_scoring_type === 'biner');
                                                    } else {
                                                        $qIsBinary = $isBinary; // fallback ke framework default
                                                    }

                                                    // ✅ Ambil label custom dari scoring_options
                                                    $scoreLabel = null;
                                                    if (!empty($q->scoring_options[$q->score])) {
                                                        $scoreLabel = $q->scoring_options[$q->score]->label;
                                                    }

                                                    if ($qIsBinary):
                                                    ?>
                                                        <!-- Biner: badge hijau/merah dengan label custom -->
                                                        <span class="badge <?= $q->score == 1 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2">
                                                            <?= $scoreLabel ?? ($q->score == 1 ? 'Sesuai' : 'Tidak Sesuai') ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <!-- Skala: badge biru dengan label custom -->
                                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                                            <?= $scoreLabel ?? 'Level ' . number_format($q->score, 2) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Dinilai</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $no++;
                                endforeach; ?>
                            <?php else: ?>
                                <div class="p-4 text-center text-muted">Tidak ada data pertanyaan.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 3. Tombol Aksi -->
                    <div class="card-footer bg-white p-4 text-center border-0">
                        <a href="/dashboard" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                        <a href="/audit/nilai/<?= $audit->id ?>" class="btn btn-info text-dark px-4 ms-2 fw-bold">
                            <i class="bi bi-eye me-1"></i> Lihat / Update Penilaian
                        </a>
                    </div>

                    <!-- AUDIT SELESAI -->

                <?php elseif ($audit->status === 'selesai'): ?>
                    <!-- (Kode status 'selesai' yang sudah ada biarkan tetap di sini) -->

                    <!-- 1. Kartu Skor Akhir -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, var(--primary-navy) 0%, #1e3a8a 100%);">
                        <div class="card-body p-4 text-white text-center">
                            <h6 class="text-uppercase opacity-75 mb-2">Skor Akhir Audit</h6>

                            <?php if ($fwIsCombo): ?>
                                <!-- ✅ GABUNGAN: Tampilkan 3 skor -->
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
                            <?php else: ?>
                                <!-- NON-COMBO: Tampilkan 1 skor -->
                                <h1 class="display-4 fw-bold mb-2">
                                    <?php if ($isBinary): ?>
                                        <?= round($audit->final_score ?? 0) ?>%
                                    <?php else: ?>
                                        <?= number_format($audit->final_score ?? 0, 2) ?>
                                    <?php endif; ?>
                                </h1>
                            <?php endif; ?>

                            <p class="mb-0 opacity-75">
                                <?php if ($isBinary): ?>
                                    Tingkat Kepatuhan (Compliance Rate) - Skala 0-100%
                                <?php elseif ($fwIsCombo): ?>
                                    Gabungan: <?= number_format($finalScoreBinary ?? 0, 1) ?>% Kepatuhan + <?= number_format($finalScoreMaturity ?? 0, 1) ?>% Kematangan
                                <?php else: ?>
                                    Rata-rata Tingkat Kematangan (Maturity Level) - Skala 0-<?= $maxScore ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <!-- 2. Rincian Penilaian per Pertanyaan -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white py-4 border-bottom">
                            <h4 class="fw-bold mb-0 text-start"><i class="bi bi-list-check me-2"></i>Rincian Penilaian per Pertanyaan</h4>
                        </div>
                        <div class="list-group list-group-flush">
                            <?php if (!empty($assignedQuestions)): ?>
                                <?php $no = 1;
                                foreach ($assignedQuestions as $q): ?>
                                    <div class="list-group-item py-4">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="flex-grow-1 text-start">
                                                <span class="badge bg-primary me-2"><?= $no ?></span>

                                                <?php if (isset($q->is_standard) && $q->is_standard == 0): ?>
                                                    <span class="badge bg-warning text-dark rounded-pill me-1" title="Pertanyaan Custom dari Admin">
                                                        <i class="bi bi-star-fill me-1"></i>Custom
                                                    </span>
                                                <?php endif; ?>

                                                <code class="badge bg-secondary"><?= esc($q->clause_code) ?></code>
                                                <h6 class="fw-bold mb-2 mt-2"><?= esc($q->question_text) ?></h6>

                                                <div class="bg-light p-3 rounded mb-2">
                                                    <strong class="text-primary small"><i class="bi bi-reply me-1"></i>Jawaban Auditee:</strong>
                                                    <p class="mb-0 small mt-1"><?= nl2br(esc($q->answer ?? 'Tidak ada jawaban')) ?></p>
                                                </div>

                                                <!-- ✅ BUKTI PENDUKUNG (EVIDENCE) -->
                                                <?php if (!empty($q->evidence_files)): ?>
                                                    <div class="mb-2">
                                                        <strong class="text-success small"><i class="bi bi-paperclip me-1"></i>Bukti Pendukung (<?= count($q->evidence_files) ?> File):</strong>
                                                        <div class="mt-2">
                                                            <?php foreach ($q->evidence_files as $fileName):
                                                                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                                $isPDF = ($ext === 'pdf');
                                                                $fileUrl = base_url('auditor/view-evidence/' . $q->id . '?file=' . urlencode($fileName));
                                                            ?>
                                                                <div class="d-flex align-items-center gap-2 p-2 bg-white rounded border mb-1">
                                                                    <?php if ($isImage): ?>
                                                                        <i class="bi bi-image text-primary fs-5"></i>
                                                                    <?php elseif ($isPDF): ?>
                                                                        <i class="bi bi-file-pdf text-danger fs-5"></i>
                                                                    <?php else: ?>
                                                                        <i class="bi bi-file-earmark text-secondary fs-5"></i>
                                                                    <?php endif; ?>
                                                                    <span class="small flex-grow-1 text-truncate" style="max-width: 250px;" title="<?= esc($fileName) ?>">
                                                                        <?= esc($fileName) ?>
                                                                    </span>
                                                                    <?php if ($isImage || $isPDF): ?>
                                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="showEvidencePreview('<?= $fileUrl ?>', '<?= esc($fileName) ?>', '<?= $isPDF ? 'pdf' : 'image' ?>')">
                                                                            <i class="bi bi-eye"></i> Preview
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <a href="<?= $fileUrl ?>" class="btn btn-sm btn-outline-secondary" download>
                                                                            <i class="bi bi-download"></i> Download
                                                                        </a>
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endforeach; ?>
                                                            <?php if (!empty($q->evidence_uploaded_at)): ?>
                                                                <small class="text-muted">
                                                                    <i class="bi bi-clock me-1"></i>Diupload: <?= date('d M Y H:i', strtotime($q->evidence_uploaded_at)) ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($q->note)): ?>
                                                    <small class="text-muted fst-italic"><i class="bi bi-chat-left-text me-1"></i>Catatan Auditor: <?= esc($q->note) ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-end">
                                                <?php if ($q->score !== null): ?>
                                                    <?php
                                                    // ✅ DINAMIS: tentukan tipe per soal (bukan per framework)
                                                    $qIsBinary = false;
                                                    if ($fwIsCombo && !empty($q->q_scoring_type)) {
                                                        $qIsBinary = ($q->q_scoring_type === 'biner');
                                                    } else {
                                                        $qIsBinary = $isBinary; // fallback ke framework default
                                                    }

                                                    // ✅ Ambil label custom dari scoring_options
                                                    $scoreLabel = null;
                                                    if (!empty($q->scoring_options[$q->score])) {
                                                        $scoreLabel = $q->scoring_options[$q->score]->label;
                                                    }

                                                    if ($qIsBinary):
                                                    ?>
                                                        <span class="badge <?= $q->score == 1 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2">
                                                            <i class="bi bi-<?= $q->score == 1 ? 'check-circle' : 'x-circle' ?> me-1"></i>
                                                            <?= $scoreLabel ?? ($q->score == 1 ? 'Sesuai' : 'Tidak Sesuai') ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                                            <?= $scoreLabel ?? 'Level ' . number_format($q->score, 2) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Dinilai</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php $no++;
                                endforeach; ?>
                            <?php else: ?>
                                <div class="p-4 text-center text-muted">Tidak ada data pertanyaan.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 3. Daftar Temuan & Status RTL (Read-Only) -->
                    <?php if (!empty($findings)): ?>
                        <div class="card border-0 shadow-sm" style="border-radius: 12px; border-left: 5px solid #dc3545;">
                            <div class="card-header bg-white py-4 border-bottom">
                                <h4 class="fw-bold mb-0 text-start text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Daftar Temuan & Tindak Lanjut</h4>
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
                                        $statusBadge = match ($f->status) {
                                            'Open' => 'bg-primary',
                                            'In_Progress' => 'bg-info text-dark',
                                            'Closed' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    ?>
                                        <div class="list-group-item p-4 finding-item">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="text-start">
                                                    <span class="badge bg-primary me-2"><?= $nomorSoalMap[$f->question_id] ?? '—' ?></span>
                                                    <span class="badge bg-secondary me-2"><?= esc($f->clause_code ?? 'Umum') ?></span>
                                                    <span class="badge <?= $riskBadge ?> rounded-pill"><?= esc($f->tingkat_risiko) ?></span>
                                                </div>
                                                <span class="badge <?= $statusBadge ?> rounded-pill px-3 py-2">
                                                    Status: <?= str_replace('_', ' ', ucfirst($f->status)) ?>
                                                </span>
                                            </div>

                                            <div class="text-start">
                                                <h6 class="fw-bold mb-2">Deskripsi Temuan:</h6>
                                                <p class="text-muted mb-3"><?= nl2br(esc($f->deskripsi_temuan)) ?></p>

                                                <h6 class="fw-bold mb-2 text-primary">Rekomendasi Auditor:</h6>
                                                <p class="mb-3"><?= nl2br(esc($f->rekomendasi)) ?></p>

                                                <div class="bg-light p-3 rounded border">
                                                    <h6 class="fw-bold mb-2 text-success"><i class="bi bi-arrow-repeat me-1"></i>Rencana Tindak Lanjut (Auditee):</h6>
                                                    <?php if (!empty($f->rtl_description)): ?>
                                                        <p class="mb-2 small"><strong>Rencana:</strong> <?= nl2br(esc($f->rtl_description)) ?></p>
                                                        <?php if (!empty($f->rtl_deadline)): ?>
                                                            <p class="mb-0 small"><strong>Target Selesai:</strong> <?= date('d M Y', strtotime($f->rtl_deadline)) ?></p>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <p class="mb-0 text-muted small fst-italic">Auditee belum membuat Rencana Tindak Lanjut.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php $no++;
                                    endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                        // ✅ Hitung soal yang nilainya BELUM sempurna
                        $nonPerfectCount = 0;
                        foreach ($assignedQuestions as $q) {
                            $maxForQ = $q->q_score_max ?? $maxScore;
                            if ($q->score === null || (float)$q->score < (float)$maxForQ) {
                                $nonPerfectCount++;
                            }
                        }
                        ?>
                        <?php if ($nonPerfectCount > 0): ?>
                            <div class="alert alert-warning border-0 shadow-sm">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <strong>Perhatian:</strong> Tidak ada temuan resmi yang tercatat, namun terdapat
                                <strong><?= $nonPerfectCount ?></strong> pertanyaan dengan nilai belum sempurna.
                                Silakan tinjau rincian penilaian di atas.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success border-0 shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <strong>Sempurna!</strong> Semua pertanyaan dinilai sempurna, tidak ada temuan.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Tombol Aksi (Hanya Navigasi & Cetak) -->
                    <div class="card-footer bg-white p-4 text-center border-0 no-print" id="actionButtons">

                        <a href="/dashboard" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Dashboard
                        </a>

                        <button onclick="window.print()" class="btn btn-primary px-4 ms-2">
                            <i class="bi bi-printer me-1"></i>
                            Cetak Laporan
                        </button>

                    </div>

                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Modal Preview Evidence -->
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
    // Script khusus untuk mode 'Aktif'
    function updateCount() {
        // Hitung custom questions (yang hidden input-nya selalu ada)
        const customCount = document.querySelectorAll('input[type="hidden"][name="question_ids[]"]').length;
        // Hitung standard questions yang dicentang
        const standardCheckboxes = document.querySelectorAll('.question-checkbox:checked');
        const items = document.querySelectorAll('.question-item');

        const totalSelected = customCount + standardCheckboxes.length;

        // Update teks counter jika elemennya ada
        const countElement = document.getElementById('selectedCount');
        if (countElement) {
            countElement.textContent = totalSelected;
        }

        items.forEach(item => {
            const checkbox = item.querySelector('.question-checkbox');
            if (checkbox && checkbox.checked) {
                item.classList.add('selected');
            } else if (!checkbox) {
                // Custom questions tidak punya class .question-checkbox, tapi selalu selected
                item.classList.add('selected');
            } else {
                item.classList.remove('selected');
            }
        });
    }

    function toggleAll(state) {
        document.querySelectorAll('.question-checkbox').forEach(cb => cb.checked = state);
        updateCount();
    }

    // Event listener saat form disubmit (TANPA POPUP)
    document.getElementById('formAssign')?.addEventListener('submit', function(e) {
        const customCount = document.querySelectorAll('input[type="hidden"][name="question_ids[]"]').length;
        const standardChecked = document.querySelectorAll('.question-checkbox:checked');
        const totalChecked = customCount + standardChecked.length;

        // Jika tidak ada yang dipilih, cegah submit (tanpa alert)
        if (totalChecked === 0) {
            e.preventDefault();
            return false;
        }

        // Langsung izinkan submit tanpa confirm()
    });

    // Jalankan saat halaman dimuat untuk menghitung awal
    document.addEventListener('DOMContentLoaded', function() {
        updateCount();
    });

    // Preview Evidence (Gambar & PDF)
    function showEvidencePreview(url, filename, type) {
        document.getElementById('evidencePreviewTitle').innerText = filename;
        document.getElementById('evidenceDownloadBtn').href = url;
        document.getElementById('evidenceDownloadBtn').download = filename;

        const imgEl = document.getElementById('evidencePreviewImg');
        const pdfEl = document.getElementById('evidencePreviewPdf');

        imgEl.style.display = 'none';
        pdfEl.style.display = 'none';
        imgEl.src = '';
        pdfEl.src = '';

        if (type === 'pdf') {
            pdfEl.style.display = 'block';
            pdfEl.src = url + '?t=' + new Date().getTime();
        } else {
            imgEl.style.display = 'block';
            imgEl.src = url + '?t=' + new Date().getTime();
        }

        new bootstrap.Modal(document.getElementById('evidencePreviewModal')).show();
    }

    // Bersihkan modal saat ditutup
    document.getElementById('evidencePreviewModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('evidencePreviewImg').src = '';
        document.getElementById('evidencePreviewPdf').src = '';
    });
</script>

<?= $this->endSection() ?>