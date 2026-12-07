<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .border-navy {
        border-color: var(--primary-navy) !important;
    }

    .badge-navy {
        background-color: var(--primary-navy) !important;
        color: #ffffff !important;
    }

    /* TAMBAHAN BARU AGAR SAMA DENGAN AUDITEE */
    .badge-orange {
        background-color: #f57e20 !important;
        /* Oranye Polban */
        color: #ffffff !important;
    }

    .badge-purple {
        background-color: #6f42c1 !important;
        /* Ungu */
        color: #ffffff !important;
    }

    .border-orange {
        border-color: #f57e20 !important;
    }

    .border-purple {
        border-color: #6f42c1 !important;
    }

    .stat-card {
        border-radius: 12px;
        padding: 24px;
        color: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
</style>
<h4 class="fw-bold mb-4 d-none d-lg-block" style="color: var(--primary-navy);">Dashboard Auditor</h4>

<div class="row g-4 mb-4">

    <!-- 1. AKTIF -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: var(--primary-navy);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold"><?= $stats['audit_aktif'] ?? 0 ?></div>
                    <div class="small opacity-75 mt-1 text-uppercase" style="font-size:0.72rem;">Audit Aktif</div>
                </div>
                <i class="bi bi-clipboard2-pen fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- 2. MENUNGGU PENILAIAN -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: #ffc107;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold" style="color:#000;"><?= $stats['menunggu_penilaian'] ?? 0 ?></div>
                    <div class="small mt-1 text-uppercase" style="color:#000; font-size:0.72rem;">Menunggu Penilaian</div>
                </div>
                <i class="bi bi-pencil-square fs-1 opacity-50" style="color:#000;"></i>
            </div>
        </div>
    </div>

    <!-- 3. MENUNGGU REVISI -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: #f57e20;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold"><?= $stats['menunggu_revisi'] ?? 0 ?></div>
                    <div class="small opacity-75 mt-1 text-uppercase" style="font-size:0.72rem;">Menunggu Revisi</div>
                </div>
                <i class="bi bi-arrow-repeat fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- 4. MENUNGGU FINALISASI -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: #6f42c1;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold"><?= $stats['menunggu_finalisasi'] ?? 0 ?></div>
                    <div class="small opacity-75 mt-1 text-uppercase" style="font-size:0.72rem;">Menunggu Finalisasi</div>
                </div>
                <i class="bi bi-shield-lock fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- 5. SELESAI -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: #198754;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold"><?= $stats['audit_selesai'] ?? 0 ?></div>
                    <div class="small opacity-75 mt-1 text-uppercase" style="font-size:0.72rem;">Selesai</div>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

    <!-- 6. TOTAL -->
    <div class="col-lg-4 col-md-6 col-6">
        <div class="stat-card" style="background: #6c757d;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold"><?= $stats['total_audit'] ?? 0 ?></div>
                    <div class="small opacity-75 mt-1 text-uppercase" style="font-size:0.72rem;">Total Audit</div>
                </div>
                <i class="bi bi-clipboard-data fs-1 opacity-50"></i>
            </div>
        </div>
    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold m-0" style="color: var(--primary-navy);">Daftar Audit Terbaru</h5>
</div>

<!-- Legend / Keterangan Status -->
<div class="d-flex flex-wrap gap-3 mb-4 small text-muted">
    <div class="d-flex align-items-center">
        <span class="badge bg-primary me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Aktif: Auditor sedang memilih pertanyaan</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="badge bg-info text-dark me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Menunggu Jawaban: Pertanyaan sudah dikirim ke Auditee</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="badge bg-warning text-dark me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Menunggu Penilaian: Auditee sudah submit jawaban</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="badge badge-orange me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Menunggu Revisi: Perlu perbaikan dari Auditee</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="badge badge-purple me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Menunggu Finalisasi: Menunggu penyelesaian akhir</span>
    </div>
    <div class="d-flex align-items-center">
        <span class="badge bg-success me-2" style="width: 12px; height: 12px; border-radius: 50%;"></span>
        <span>Selesai: Audit telah finalized</span>
    </div>
</div>

<div class="row g-4">
    <?php if (!empty($audits)): ?>
        <?php foreach ($audits as $audit):
            // 1. Tentukan Border Kiri
            $border = match ($audit->status) {
                'menunggu_jawaban' => 'border-info',
                'menunggu_penilaian' => 'border-warning',
                'menunggu_revisi' => 'border-orange',       // ✅ BARU: Oranye Polban
                'menunggu_finalisasi' => 'border-purple',   // ✅ BARU: Ungu
                'aktif' => 'border-navy',
                'selesai' => 'border-success',
                default => 'border-secondary'
            };

            // 2. Tentukan Warna Badge
            $badgeClass = match ($audit->status) {
                'menunggu_jawaban' => 'bg-info text-dark',
                'menunggu_penilaian' => 'bg-warning text-dark',
                'menunggu_revisi' => 'badge-orange',        // ✅ BARU: Oranye Polban
                'menunggu_finalisasi' => 'badge-purple',    // ✅ BARU: Ungu
                'aktif' => 'badge-navy',
                'selesai' => 'bg-success',
                default => 'bg-secondary'
            };

            // 3. Format Teks Status (Capitalize & Replace Underscore)
            $statusText = ucfirst(str_replace('_', ' ', $audit->status));
        ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-start border-4 <?= $border ?>" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.04);">
                    <div class="card-body p-4">

                        <!-- Badge Status yang sudah diperbaiki -->
                        <span class="badge rounded-pill px-3 py-2 mb-3 <?= $badgeClass ?>">
                            <?= $statusText ?>
                        </span>

                        <?php if (!empty($audit->improve_count) && $audit->improve_count > 0): ?>
                            <span class="badge bg-info text-dark rounded-pill px-3 py-2 mb-3 ms-2">
                                <i class="bi bi-arrow-up-circle me-1"></i>
                                <?= $audit->improve_count ?> Request Improve
                            </span>
                        <?php endif; ?>

                        <h6 class="fw-bold mb-2"><?= esc($audit->title) ?></h6>

                        <!-- Info Auditee -->
                        <p class="text-muted small mb-1">
                            <i class="bi bi-building me-1"></i> Auditee: <?= esc($audit->auditee_name ?? 'N/A') ?>
                        </p>

                        <!-- Info Auditor -->
                        <p class="text-muted small mb-3">
                            <i class="bi bi-person-check me-1"></i> Auditor: <?= esc($audit->auditor_name ?? 'Administrator') ?>
                        </p>

                        <div class="mt-auto pt-3 border-top d-flex gap-2">
                            <a href="/audit/detail/<?= $audit->id ?>" class="btn btn-outline-secondary btn-sm flex-grow-1">Lihat Detail</a>
                            <?php if (in_array($audit->status, ['menunggu_penilaian', 'menunggu_revisi', 'menunggu_finalisasi'])): ?>
                                <a href="/audit/nilai/<?= $audit->id ?>" class="btn btn-warning flex-grow-1 text-black">Nilai Sekarang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class=" col-12 text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i> Belum ada data audit.
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>