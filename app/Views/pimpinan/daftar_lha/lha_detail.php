<?= $this->extend('layouts/main') ?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0"><?= esc((string) $page_title) ?></h4>
    <small class="text-muted"><?= esc((string) $page_subtitle) ?></small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
helper('audit'); // tgl_id(), format_rupiah(), file_icon_info()

// ---------- Pembantu tampilan ----------
$toneBadge = static function (string $tone): string {
    return match ($tone) {
        'success'   => 'bg-success',
        'primary'   => 'bg-primary',
        'info'      => 'bg-info text-dark',
        'warning'   => 'bg-warning text-dark',
        'danger'    => 'bg-danger',
        default     => 'bg-secondary',
    };
};
$toneText = static function (string $tone): string {
    return match ($tone) {
        'success' => 'text-success',
        'primary' => 'text-primary',
        'info'    => 'text-info',
        'warning' => 'text-warning',
        'danger'  => 'text-danger',
        default   => 'text-secondary',
    };
};
$toneBar = static function (string $tone): string {
    return match ($tone) {
        'success' => 'bg-success',
        'primary' => 'bg-primary',
        'info'    => 'bg-info',
        'warning' => 'bg-warning',
        'danger'  => 'bg-danger',
        default   => 'bg-secondary',
    };
};
$pct = static fn($v): float => max(0.0, min(100.0, (float) $v));

$riskTone   = ['kritis' => 'danger', 'tinggi' => 'danger', 'sedang' => 'warning', 'rendah' => 'success'];
$statusTone = ['open' => 'danger', 'in_progress' => 'info', 'closed' => 'success'];
$statusText = ['open' => 'Open', 'in_progress' => 'In Progress', 'closed' => 'Closed'];

$auditStatusClass = match ($audit->status ?? '') {
    'menunggu_jawaban'    => 'bg-info text-dark',
    'aktif'               => 'bg-primary',
    'menunggu_penilaian'  => 'bg-warning text-dark',
    'menunggu_revisi'     => 'bg-danger',
    'menunggu_finalisasi' => 'bg-warning text-dark',
    'selesai'             => 'bg-success',
    default               => 'bg-secondary',
};

$typeLabel = match ($fwType) {
    'binary'   => 'Penilaian Biner (Sesuai / Tidak Sesuai)',
    'scale'    => 'Penilaian Skala Kematangan 0-' . (int) $fwMax,
    'gabungan' => 'Penilaian Gabungan (Biner + Skala)',
    default    => '-',
};

$sc = $scoreCard;
$fs = $findingStats;

// Render kartu file bukti (dipakai bukti auditee & bukti perbaikan RTL)
$renderFiles = static function (array $files, string $viewBase, string $dlBase, string $idAttr, int $idVal): void {
    echo '<div class="row g-2">';
    foreach ($files as $i => $fname) {
        [$iconCls, $iconColor, $isImage, $fext] = file_icon_info((string) $fname);
        $viewUrl = $viewBase . $idVal . '?i=' . (int) $i;
        $dlUrl   = $dlBase . $idVal . '?i=' . (int) $i;
        $data = ' data-' . $idAttr . '="' . $idVal . '" data-idx="' . (int) $i . '"'
            . ' data-url="' . esc($viewUrl, 'attr') . '" data-dl="' . esc($dlUrl, 'attr') . '"'
            . ' data-name="' . esc((string) $fname, 'attr') . '" data-ext="' . esc($fext, 'attr') . '"';
?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="lha-file-card">
                <button type="button" class="lha-file-thumb btn-preview-evidence" <?= $data ?> title="Preview">
                    <?php if ($isImage): ?>
                        <img src="<?= esc($viewUrl, 'attr') ?>" alt="<?= esc((string) $fname, 'attr') ?>" loading="lazy">
                    <?php else: ?>
                        <i class="bi <?= $iconCls ?> <?= $iconColor ?>"></i>
                    <?php endif; ?>
                </button>
                <div class="lha-file-body">
                    <div class="small fw-semibold text-truncate" title="<?= esc((string) $fname, 'attr') ?>">
                        <span class="badge bg-secondary me-1"><?= (int) $i + 1 ?></span><?= esc((string) $fname) ?>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-preview-evidence" <?= $data ?>>
                            <i class="bi bi-eye me-1"></i>Preview
                        </button>
                        <a href="<?= esc($dlUrl, 'attr') ?>" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-download me-1"></i>Unduh
                        </a>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
    echo '</div>';
};
?>

<div class="container-fluid py-4">

    <!-- ===================== HEADER AUDIT ===================== -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h3 class="fw-bold mb-2" style="color: var(--primary-navy, #273272);">
                        <?= esc((string) ($audit->title ?? '-')) ?>
                    </h3>
                    <span class="badge bg-primary rounded-pill"><?= esc((string) ($audit->framework ?? '-')) ?></span>
                    <span class="badge bg-light text-dark border rounded-pill"><?= esc($typeLabel) ?></span>
                    <span class="badge bg-light text-muted border rounded-pill">ID Audit #<?= (int) $audit->id ?></span>
                </div>
                <span class="badge <?= $auditStatusClass ?> rounded-pill fs-6 px-3 py-2">
                    <?= ucfirst(str_replace('_', ' ', (string) ($audit->status ?? ''))) ?>
                </span>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Periode</small>
                    <strong><?= esc((string) ($audit->nama_periode ?? '-')) ?></strong>
                    <?php if (!empty($audit->periode_mulai) && !empty($audit->periode_selesai)): ?>
                        <small class="text-muted d-block"><?= tgl_id($audit->periode_mulai) ?> - <?= tgl_id($audit->periode_selesai) ?></small>
                    <?php endif; ?>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Auditee (Unit yang Diaudit)</small>
                    <strong><i class="bi bi-building me-1"></i><?= esc((string) ($audit->auditee_name ?? '-')) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Auditor</small>
                    <strong><i class="bi bi-person-badge me-1"></i><?= esc((string) ($audit->auditor_name ?? '-')) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Framework</small>
                    <strong><i class="bi bi-diagram-3 me-1"></i><?= esc((string) ($audit->framework ?? '-')) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Audit Dibuat</small>
                    <strong><i class="bi bi-calendar-plus me-1"></i><?= tgl_id($audit->created_at) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Deadline Pengisian</small>
                    <strong><i class="bi bi-calendar-event me-1"></i><?= tgl_id($audit->deadline) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Difinalisasi</small>
                    <strong><i class="bi bi-calendar-check me-1"></i><?= tgl_id($audit->updated_at ?? null, true) ?></strong>
                </div>
                <div class="col-6 col-md-4 col-xl-3">
                    <small class="text-muted d-block">Jenis Penilaian</small>
                    <strong><i class="bi bi-sliders me-1"></i><?= $fwType === 'binary' ? 'Biner' : ($fwType === 'scale' ? 'Skala 0-' . (int) $fwMax : 'Gabungan') ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== SKOR AKHIR + RINGKASAN ===================== -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm h-100" style="background: var(--primary-navy, #273272); color: white;">
                <div class="card-body py-4">
                    <h6 class="text-uppercase text-center mb-3" style="letter-spacing: 1px;">Skor Akhir Audit</h6>

                    <?php if ($sc['type'] === 'gabungan'): ?>
                        <!-- GABUNGAN: Kepatuhan (biner) + Kematangan (skala) + Gabungan 50/50 -->
                        <div class="row text-center g-3 align-items-end">
                            <div class="col-4">
                                <div class="fs-2 fw-bold"><?= number_format((float) $sc['bin_pct'], 1) ?>%</div>
                                <small class="opacity-75 d-block">Kepatuhan (Biner)</small>
                                <?php if ($sc['bin_total'] > 0): ?>
                                    <small class="opacity-50"><?= (int) $sc['bin_ok'] ?> dari <?= (int) $sc['bin_total'] ?> sesuai</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-4">
                                <div class="display-5 fw-bold"><?= number_format((float) $sc['main'], 2) ?>%</div>
                                <small class="opacity-75 d-block">Gabungan (50/50)</small>
                            </div>
                            <div class="col-4">
                                <div class="fs-2 fw-bold"><?= number_format((float) $sc['sk_pct'], 1) ?>%</div>
                                <small class="opacity-75 d-block">Kematangan (Skala)</small>
                                <?php if ($sc['sk_count'] > 0): ?>
                                    <small class="opacity-50">rata-rata <?= number_format((float) $sc['sk_avg'], 2) ?> dari <?= (int) $sc['sk_max'] ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="progress mt-4" style="height:10px;background:rgba(255,255,255,.2)">
                            <div class="progress-bar bg-warning" style="width: <?= $pct($sc['main']) ?>%"></div>
                        </div>
                        <p class="text-center mb-0 mt-3 opacity-75 small">
                            Gabungan: <?= number_format((float) $sc['bin_pct'], 1) ?>% Kepatuhan + <?= number_format((float) $sc['sk_pct'], 1) ?>% Kematangan (bobot masing-masing 50%) - Skala 0-100%
                        </p>

                    <?php elseif ($sc['type'] === 'binary'): ?>
                        <!-- BINER (mis. ISO 27001): tingkat kepatuhan -->
                        <div class="text-center">
                            <div class="display-3 fw-bold"><?= number_format((float) $sc['main'], 0) ?>%</div>
                            <p class="mb-3 opacity-75">Tingkat Kepatuhan (Compliance Rate) - Skala 0-100%</p>
                        </div>
                        <div class="progress" style="height:10px;background:rgba(255,255,255,.2)">
                            <div class="progress-bar bg-warning" style="width: <?= $pct($sc['main']) ?>%"></div>
                        </div>
                        <?php if ($sc['bin_total'] > 0): ?>
                            <div class="d-flex justify-content-center gap-4 mt-3 small">
                                <span><i class="bi bi-check-circle-fill text-success me-1"></i><?= (int) $sc['bin_ok'] ?> kontrol Sesuai</span>
                                <span><i class="bi bi-x-circle-fill text-danger me-1"></i><?= (int) ($sc['bin_total'] - $sc['bin_ok']) ?> Tidak Sesuai</span>
                                <span class="opacity-75">dari <?= (int) $sc['bin_total'] ?> kontrol dinilai</span>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <!-- SKALA (mis. COBIT 2019): rata-rata tingkat kematangan -->
                        <div class="text-center">
                            <div class="display-3 fw-bold"><?= number_format((float) $sc['main'], 2) ?><small class="fs-4 opacity-75"> / <?= (int) $fwMax ?></small></div>
                            <p class="mb-2 opacity-75">Rata-rata Tingkat Kematangan (Maturity Level) - Skala 0-<?= (int) $fwMax ?></p>
                            <?php if (!empty($sc['level_label'])): ?>
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                    Setara Level <?= (int) ($sc['level_no'] ?? 0) ?> - <?= esc((string) $sc['level_label']) ?>
                                </span>
                                <?php if (!empty($sc['level_desc'])): ?>
                                    <div class="small opacity-75 mt-2"><?= esc((string) $sc['level_desc']) ?></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="progress mt-3" style="height:10px;background:rgba(255,255,255,.2)">
                            <div class="progress-bar bg-warning" style="width: <?= $pct($fwMax > 0 ? ($sc['main'] / $fwMax) * 100 : 0) ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small opacity-75 mt-1">
                            <?php for ($lv = 0; $lv <= (int) $fwMax; $lv++): ?>
                                <span><?= $lv ?></span>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-4">
                        <span class="badge bg-<?= esc($sc['cat_tone']) ?> <?= in_array($sc['cat_tone'], ['warning', 'info'], true) ? 'text-dark' : '' ?> rounded-pill px-3 py-2">
                            Kategori: <?= esc((string) $sc['cat_label']) ?>
                        </span>
                        <div class="small opacity-50 mt-1">Setara <?= number_format((float) $sc['normalized'], 1) ?> dari 5 (kategori sama dengan Dashboard)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="row g-3 h-100">
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-list-check me-1"></i>Pertanyaan</small>
                            <div class="fs-3 fw-bold"><?= (int) $totalQuestions ?></div>
                            <small class="text-muted"><?= (int) $ratedCount ?> sudah dinilai</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-paperclip me-1"></i>Bukti Auditee</small>
                            <div class="fs-3 fw-bold"><?= (int) $totalFiles ?> <small class="fs-6 text-muted">file</small></div>
                            <small class="text-muted">pada <?= (int) $questionsWithEvidence ?> pertanyaan</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-exclamation-triangle me-1"></i>Temuan</small>
                            <div class="fs-3 fw-bold <?= $fs['total'] > 0 ? 'text-danger' : 'text-success' ?>"><?= (int) $fs['total'] ?></div>
                            <small class="text-muted">
                                <?= $fs['total'] > 0 ? ((int) ($fs['kritis'] + $fs['tinggi']) . ' risiko kritis/tinggi') : 'Tidak ada temuan' ?>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-check2-circle me-1"></i>RTL Selesai</small>
                            <?php if ($fs['total'] > 0): ?>
                                <div class="fs-3 fw-bold"><?= (int) $fs['closed'] ?>/<?= (int) $fs['total'] ?></div>
                                <div class="progress" style="height:6px">
                                    <div class="progress-bar bg-success" style="width: <?= (int) $fs['closure_pct'] ?>%"></div>
                                </div>
                                <small class="text-muted"><?= (int) $fs['closure_pct'] ?>% ditutup<?= $fs['overdue'] > 0 ? ', ' . (int) $fs['overdue'] . ' terlambat' : '' ?></small>
                            <?php else: ?>
                                <div class="fs-3 fw-bold text-muted">-</div>
                                <small class="text-muted">Tidak ada RTL</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-cash-coin me-1"></i>Anggaran RTL</small>
                            <div class="fs-5 fw-bold"><?= $fs['anggaran'] > 0 ? format_rupiah($fs['anggaran']) : '-' ?></div>
                            <small class="text-muted">total seluruh temuan</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted d-block"><i class="bi bi-arrow-repeat me-1"></i>Revisi Auditee</small>
                            <div class="fs-3 fw-bold"><?= (int) $revisiCount ?></div>
                            <small class="text-muted"><?= (int) $improveCount ?> pengajuan tinjau ulang nilai</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== TAB ===================== -->
    <ul class="nav nav-tabs mb-3" id="detailTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="ringkasan-tab" data-bs-toggle="tab" data-bs-target="#ringkasan" type="button" role="tab">
                <i class="bi bi-file-earmark-text me-1"></i>Ringkasan & Penilaian
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="temuan-tab" data-bs-toggle="tab" data-bs-target="#temuan" type="button" role="tab">
                <i class="bi bi-exclamation-triangle me-1"></i>Temuan & Tindak Lanjut
                <span class="badge <?= $fs['total'] > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill ms-1"><?= (int) $fs['total'] ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab">
                <i class="bi bi-clock-history me-1"></i>Riwayat
            </button>
        </li>
    </ul>

    <div class="tab-content" id="detailTabsContent">

        <!-- ============ TAB 1: Ringkasan & Penilaian ============ -->
        <div class="tab-pane fade show active" id="ringkasan" role="tabpanel">

            <div class="row g-3 mb-4">
                <!-- Distribusi hasil -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2"></i>Distribusi Hasil Penilaian</h6>
                        </div>
                        <div class="card-body pt-0">
                            <?php
                            $bars = [];
                            if ($isBinary || $isCombo) {
                                $bars[] = ['Sesuai' . ($isCombo ? ' (soal biner)' : ''), $dist['biner_ok'], 'success'];
                                $bars[] = ['Tidak Sesuai' . ($isCombo ? ' (soal biner)' : ''), $dist['biner_no'], 'danger'];
                            }
                            if ($isScale || $isCombo) {
                                $maxLv = max((int) $dist['skala_max'], $isScale ? (int) $fwMax : 0);
                                for ($lv = 0; $lv <= $maxLv; $lv++) {
                                    $cnt = (int) ($dist['skala'][$lv] ?? 0);
                                    if ($isCombo && $cnt === 0) {
                                        continue;
                                    }
                                    $lvPct = $maxLv > 0 ? ($lv / $maxLv) * 100 : 0;
                                    $tone  = $lvPct >= 80 ? 'success' : ($lvPct >= 60 ? 'primary' : ($lvPct >= 40 ? 'info' : ($lvPct >= 20 ? 'warning' : 'danger')));
                                    $lvLabel = $frameworkOptions[$lv]['label'] ?? '';
                                    $bars[] = ['Level ' . $lv . ($lvLabel !== '' ? ' - ' . $lvLabel : '') . ($isCombo ? ' (soal skala)' : ''), $cnt, $tone];
                                }
                            }
                            if ((int) $dist['belum'] > 0) {
                                $bars[] = ['Belum dinilai', (int) $dist['belum'], 'secondary'];
                            }
                            $barMax = 1;
                            foreach ($bars as $b) {
                                $barMax = max($barMax, (int) $b[1]);
                            }
                            ?>
                            <?php if (!empty($bars) && $totalQuestions > 0): ?>
                                <?php foreach ($bars as $b): ?>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <div class="small" style="flex:0 0 46%"><?= esc((string) $b[0]) ?></div>
                                        <div class="progress flex-grow-1" style="height:14px">
                                            <div class="progress-bar <?= $toneBar($b[2]) ?>" style="width: <?= $pct(((int) $b[1] / $barMax) * 100) ?>%"></div>
                                        </div>
                                        <div class="small fw-bold" style="width:28px;text-align:right"><?= (int) $b[1] ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-muted small fst-italic">Belum ada data penilaian.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Butir terendah -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-flag me-2"></i>Butir yang Perlu Perhatian</h6>
                            <small class="text-muted">Pertanyaan dengan nilai belum maksimal (terendah lebih dulu)</small>
                        </div>
                        <div class="card-body pt-0">
                            <?php
                            $weak = array_values(array_filter($assignedQuestions, static fn($q) => $q->has_score && !$q->is_perfect));
                            usort($weak, static fn($a, $b) => $a->pct <=> $b->pct);
                            $weakTotal = count($weak);
                            $weak = array_slice($weak, 0, 5);
                            ?>
                            <?php if (!empty($weak)): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($weak as $q): ?>
                                        <a href="#q-<?= (int) $q->id ?>" class="list-group-item list-group-item-action px-0 d-flex gap-2 align-items-start">
                                            <span class="badge bg-primary mt-1"><?= (int) $q->no ?></span>
                                            <div class="flex-grow-1 small">
                                                <?php if (!empty($q->clause_code)): ?><span class="badge bg-secondary me-1"><?= esc((string) $q->clause_code) ?></span><?php endif; ?>
                                                <?= esc(mb_strimwidth((string) $q->question_text, 0, 90, '...')) ?>
                                            </div>
                                            <span class="badge <?= $toneBadge($q->tone) ?> rounded-pill"><?= esc((string) $q->label) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <?php if ($weakTotal > 5): ?>
                                    <small class="text-muted d-block mt-2">+ <?= (int) ($weakTotal - 5) ?> butir lain, lihat daftar di bawah.</small>
                                <?php endif; ?>
                            <?php elseif ($ratedCount > 0): ?>
                                <div class="text-success"><i class="bi bi-check-circle me-1"></i>Semua butir yang dinilai mencapai nilai maksimal.</div>
                            <?php else: ?>
                                <div class="text-muted small fst-italic">Belum ada penilaian.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Pertanyaan (ringkas) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Daftar Pertanyaan untuk Audit Ini</h6>
                    <small class="text-muted">Total: <?= (int) $totalQuestions ?> pertanyaan. Klik baris untuk melompat ke rincian penilaiannya.</small>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($assignedQuestions)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:48px">No</th>
                                        <th style="width:110px">Kode</th>
                                        <th>Pertanyaan</th>
                                        <th style="width:170px">Hasil</th>
                                        <th class="text-center" style="width:80px">Bukti</th>
                                        <th class="text-center" style="width:90px">Temuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($assignedQuestions as $q): ?>
                                        <tr class="lha-row-link" data-href="#q-<?= (int) $q->id ?>">
                                            <td><span class="badge bg-primary"><?= (int) $q->no ?></span></td>
                                            <td>
                                                <?php if (!empty($q->clause_code)): ?>
                                                    <span class="badge bg-secondary"><?= esc((string) $q->clause_code) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc((string) ($q->question_text ?? '-')) ?></td>
                                            <td>
                                                <?php if ($q->has_score): ?>
                                                    <span class="badge <?= $toneBadge($q->tone) ?> rounded-pill"><?= esc((string) $q->label) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill">Belum Dinilai</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (!empty($q->files)): ?>
                                                    <span class="badge bg-info text-dark"><i class="bi bi-paperclip"></i> <?= count($q->files) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (!empty($q->findings)): ?>
                                                    <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> <?= count($q->findings) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada pertanyaan yang di-assign untuk audit ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Rincian Penilaian per Pertanyaan -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-list-ol me-2"></i>Rincian Penilaian per Pertanyaan</h6>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($assignedQuestions)): ?>
                        <?php foreach ($assignedQuestions as $q):
                            $aid   = (int) $q->id;
                            $files = $q->files;
                        ?>
                            <div class="border-bottom p-4 lha-q" id="q-<?= $aid ?>">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <span class="badge bg-primary"><?= (int) $q->no ?></span>
                                        <?php if (!empty($q->clause_code)): ?>
                                            <span class="badge bg-secondary"><?= esc((string) $q->clause_code) ?></span>
                                        <?php endif; ?>
                                        <?php if ($isCombo): ?>
                                            <span class="badge bg-light text-dark border"><?= $q->q_type === 'biner' ? 'Biner' : 'Skala 0-' . (int) $q->q_max ?></span>
                                        <?php endif; ?>
                                        <?php if ((int) ($q->is_standard ?? 1) === 0): ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Custom</span>
                                        <?php endif; ?>
                                        <?php foreach ($q->findings as $tf): ?>
                                            <a href="#temuan-<?= (int) $tf->id ?>" class="badge bg-danger text-decoration-none js-goto-temuan" data-tid="<?= (int) $tf->id ?>">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Temuan #<?= (int) $tf->id ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if ($q->has_score): ?>
                                        <span class="badge <?= $toneBadge($q->tone) ?> rounded-pill px-3 py-2">
                                            <?php if ($q->q_type === 'biner'): ?>
                                                <i class="bi bi-<?= $q->positive ? 'check-circle' : 'x-circle' ?> me-1"></i>
                                            <?php endif; ?>
                                            <?= esc((string) $q->label) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Dinilai</span>
                                    <?php endif; ?>
                                </div>

                                <h6 class="fw-bold mb-3"><?= esc((string) ($q->question_text ?? '-')) ?></h6>

                                <div class="row g-3">
                                    <!-- Kolom kiri: jawaban + bukti -->
                                    <div class="col-12 col-xl-7">
                                        <div class="bg-light p-3 rounded">
                                            <div class="d-flex justify-content-between flex-wrap gap-1">
                                                <small class="text-primary fw-bold"><i class="bi bi-reply me-1"></i>Jawaban Auditee:</small>
                                                <?php if (!empty($q->answered_at)): ?>
                                                    <small class="text-muted"><i class="bi bi-clock me-1"></i><?= tgl_id($q->answered_at, true) ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (($q->answer ?? '') !== ''): ?>
                                                <p class="mb-0 mt-1"><?= nl2br(esc((string) $q->answer)) ?></p>
                                            <?php else: ?>
                                                <p class="mb-0 mt-1 text-muted fst-italic">(Belum dijawab)</p>
                                            <?php endif; ?>
                                        </div>

                                        <?php if (!empty($files)): ?>
                                            <div class="lha-evidence-box mt-3" data-evidence-box="<?= $aid ?>">
                                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                                    <strong class="text-primary small">
                                                        <i class="bi bi-paperclip me-1"></i>Bukti Pendukung (<?= count($files) ?> file)
                                                    </strong>
                                                    <?php if (!empty($q->evidence_uploaded_at)): ?>
                                                        <small class="text-muted">
                                                            <i class="bi bi-clock me-1"></i>Diupload: <?= tgl_id($q->evidence_uploaded_at, true) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                                <?php $renderFiles($files, '/pimpinan/lha/view-evidence/', '/pimpinan/lha/download-evidence/', 'aid', $aid); ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="mt-2">
                                                <small class="text-muted fst-italic"><i class="bi bi-paperclip me-1"></i>Auditee tidak melampirkan bukti.</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Kolom kanan: penilaian auditor -->
                                    <div class="col-12 col-xl-5">
                                        <div class="lha-auditor-box h-100">
                                            <strong class="small" style="color: var(--primary-navy, #273272);">
                                                <i class="bi bi-clipboard-check me-1"></i>Penilaian Auditor
                                            </strong>

                                            <div class="mt-2">
                                                <small class="text-muted d-block"><?= $q->q_type === 'biner' ? 'Hasil Penilaian' : 'Tingkat Kematangan' ?></small>
                                                <?php if ($q->has_score): ?>
                                                    <span class="badge <?= $toneBadge($q->tone) ?> rounded-pill"><?= esc((string) $q->label) ?></span>
                                                    <?php if ($q->q_type === 'skala'): ?>
                                                        <span class="small text-muted ms-1">(nilai <?= rtrim(rtrim(number_format((float) $q->score_val, 2, '.', ''), '0'), '.') ?> dari <?= (int) $q->q_max ?>)</span>
                                                        <div class="progress mt-2" style="height:6px">
                                                            <div class="progress-bar <?= $toneBar($q->tone) ?>" style="width: <?= $pct($q->pct) ?>%"></div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($q->label_desc)): ?>
                                                        <small class="text-muted d-block mt-1"><?= esc((string) $q->label_desc) ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill">Belum Dinilai</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2">
                                                <small class="text-muted d-block">Catatan Auditor</small>
                                                <?php if (!empty($q->note)): ?>
                                                    <div><?= nl2br(esc((string) $q->note)) ?></div>
                                                <?php else: ?>
                                                    <span class="text-muted fst-italic small">Tidak ada catatan.</span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if (!empty($q->revisi_deskripsi) || !empty($q->revisi_rekomendasi)): ?>
                                                <div class="mt-2">
                                                    <small class="text-muted d-block">Catatan Revisi dari Auditor</small>
                                                    <?php if (!empty($q->revisi_deskripsi)): ?>
                                                        <div class="small"><strong>Temuan:</strong> <?= nl2br(esc((string) $q->revisi_deskripsi)) ?></div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($q->revisi_rekomendasi)): ?>
                                                        <div class="small"><strong>Rekomendasi:</strong> <?= nl2br(esc((string) $q->revisi_rekomendasi)) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($q->auditee_revisi_sent_at) || !empty($q->improve_request_sent_at)): ?>
                                                <div class="mt-2 d-flex flex-column gap-1">
                                                    <?php if (!empty($q->auditee_revisi_sent_at)): ?>
                                                        <small class="text-info"><i class="bi bi-arrow-repeat me-1"></i>Auditee mengirim revisi: <?= tgl_id($q->auditee_revisi_sent_at, true) ?></small>
                                                    <?php endif; ?>
                                                    <?php if (!empty($q->improve_request_sent_at)): ?>
                                                        <small class="text-warning"><i class="bi bi-arrow-up-circle me-1"></i>Pengajuan tinjau ulang nilai: <?= tgl_id($q->improve_request_sent_at, true) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada penilaian untuk audit ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ============ TAB 2: Temuan & Tindak Lanjut ============ -->
        <div class="tab-pane fade" id="temuan" role="tabpanel">

            <?php if (!empty($findings)): ?>
                <!-- Ringkasan temuan -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body py-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-lg-5">
                                <small class="text-muted d-block mb-1">Status Temuan</small>
                                <span class="badge bg-danger rounded-pill me-1">Open <?= (int) $fs['open'] ?></span>
                                <span class="badge bg-info text-dark rounded-pill me-1">In Progress <?= (int) $fs['in_progress'] ?></span>
                                <span class="badge bg-success rounded-pill me-1">Closed <?= (int) $fs['closed'] ?></span>
                                <?php if ($fs['overdue'] > 0): ?>
                                    <span class="badge bg-dark rounded-pill">Terlambat <?= (int) $fs['overdue'] ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-12 col-lg-4">
                                <small class="text-muted d-block mb-1">Tingkat Risiko</small>
                                <span class="badge bg-danger rounded-pill me-1">Kritis <?= (int) $fs['kritis'] ?></span>
                                <span class="badge bg-danger rounded-pill me-1" style="opacity:.8">Tinggi <?= (int) $fs['tinggi'] ?></span>
                                <span class="badge bg-warning text-dark rounded-pill me-1">Sedang <?= (int) $fs['sedang'] ?></span>
                                <span class="badge bg-success rounded-pill">Rendah <?= (int) $fs['rendah'] ?></span>
                            </div>
                            <div class="col-12 col-lg-3">
                                <small class="text-muted d-block mb-1">Penyelesaian RTL (<?= (int) $fs['closure_pct'] ?>%)</small>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar bg-success" style="width: <?= (int) $fs['closure_pct'] ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $fno = 0;
                foreach ($findings as $f):
                    $fno++;
                    $rk   = strtolower((string) $f->tingkat_risiko);
                    $st   = strtolower((string) $f->status);
                    $tid  = (int) $f->id;
                    $isClosed = ($st === 'closed');
                    $stepNow  = $isClosed ? 4 : (($st === 'in_progress') ? 3 : ((!empty($f->rtl_description)) ? 2 : 1));
                ?>
                    <div class="card border-0 shadow-sm mb-3 lha-finding" id="temuan-<?= $tid ?>">
                        <div class="card-header bg-white border-0 pt-3 pb-0">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                    <span class="badge bg-primary"><?= (int) $fno ?></span>
                                    <span class="badge <?= $toneBadge($riskTone[$rk] ?? 'secondary') ?> rounded-pill"><?= esc((string) $f->tingkat_risiko) ?></span>
                                    <?php if (!empty($f->clause_code)): ?>
                                        <span class="badge bg-secondary"><?= esc((string) $f->clause_code) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($f->question_no)): ?>
                                        <a href="#q-<?= (int) ($assignedQuestions[$f->question_no - 1]->id ?? 0) ?>" class="small text-decoration-none js-goto-q" data-q="<?= (int) ($assignedQuestions[$f->question_no - 1]->id ?? 0) ?>">
                                            <i class="bi bi-link-45deg"></i>Pertanyaan No. <?= (int) $f->question_no ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                    <?php if (!empty($f->deadline_state)): ?>
                                        <span class="badge <?= $toneBadge($f->deadline_state[0]) ?> rounded-pill"><?= esc($f->deadline_state[1]) ?></span>
                                    <?php endif; ?>
                                    <span class="badge <?= $toneBadge($statusTone[$st] ?? 'secondary') ?> rounded-pill">Status: <?= esc($statusText[$st] ?? (string) $f->status) ?></span>
                                </div>
                            </div>

                            <!-- Tahapan -->
                            <div class="lha-steps mt-3">
                                <?php foreach ([1 => 'Temuan', 2 => 'RTL Diajukan', 3 => 'Perbaikan', 4 => 'Closed'] as $n => $lbl): ?>
                                    <div class="lha-step <?= $n < $stepNow ? 'done' : ($n === $stepNow ? 'now' : '') ?>">
                                        <span class="dot"><?= $n < $stepNow || ($n === $stepNow && $isClosed) ? '<i class="bi bi-check"></i>' : $n ?></span>
                                        <span class="small"><?= $lbl ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Temuan auditor -->
                                <div class="col-12 col-xl-6">
                                    <?php if (!empty($f->question_text)): ?>
                                        <div class="mb-3">
                                            <small class="text-muted d-block">Pertanyaan Terkait</small>
                                            <div class="small"><?= esc((string) $f->question_text) ?></div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mb-3">
                                        <strong class="text-dark">Deskripsi Temuan:</strong>
                                        <p class="mb-0 mt-1"><?= nl2br(esc((string) ($f->deskripsi_temuan ?? '-'))) ?></p>
                                    </div>
                                    <div class="mb-0">
                                        <strong class="text-primary"><i class="bi bi-lightbulb me-1"></i>Rekomendasi Auditor:</strong>
                                        <p class="mb-0 mt-1"><?= !empty($f->rekomendasi) ? nl2br(esc((string) $f->rekomendasi)) : '<span class="text-muted fst-italic">-</span>' ?></p>
                                    </div>
                                    <small class="text-muted d-block mt-2"><i class="bi bi-calendar-plus me-1"></i>Temuan dicatat: <?= tgl_id($f->created_at, true) ?></small>
                                </div>

                                <!-- RTL auditee -->
                                <div class="col-12 col-xl-6">
                                    <div class="bg-light p-3 rounded h-100">
                                        <strong class="text-success"><i class="bi bi-arrow-repeat me-1"></i>Rencana Tindak Lanjut (Auditee):</strong>
                                        <?php if (!empty($f->rtl_description)): ?>
                                            <p class="mb-2 mt-1"><?= nl2br(esc((string) $f->rtl_description)) ?></p>
                                        <?php else: ?>
                                            <p class="mb-2 mt-1 text-muted fst-italic">Auditee belum membuat Rencana Tindak Lanjut.</p>
                                        <?php endif; ?>
                                        <div class="row g-2 small">
                                            <div class="col-6">
                                                <span class="text-muted d-block">Target Penyelesaian</span>
                                                <strong><?= tgl_id($f->rtl_deadline) ?></strong>
                                            </div>
                                            <div class="col-6">
                                                <span class="text-muted d-block">Anggaran</span>
                                                <strong><?= $f->rtl_anggaran !== null ? format_rupiah($f->rtl_anggaran) : '-' ?></strong>
                                            </div>
                                            <?php if ($isClosed && !empty($f->closed_at)): ?>
                                                <div class="col-6">
                                                    <span class="text-muted d-block">Ditutup (Closed)</span>
                                                    <strong><?= tgl_id($f->closed_at, true) ?></strong>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($f->revisi_sent_at)): ?>
                                                <div class="col-6">
                                                    <span class="text-muted d-block">Revisi RTL Diminta</span>
                                                    <strong><?= tgl_id($f->revisi_sent_at, true) ?></strong>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bukti perbaikan -->
                            <div class="mt-3">
                                <?php if (!empty($f->files)): ?>
                                    <div class="lha-evidence-box lha-evidence-ok">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                            <strong class="text-success small">
                                                <i class="bi bi-check2-circle me-1"></i>Bukti Perbaikan (<?= count($f->files) ?> file)
                                            </strong>
                                        </div>
                                        <?php $renderFiles($f->files, '/pimpinan/rtl/view-bukti/', '/pimpinan/rtl/download-bukti/', 'tid', $tid); ?>
                                    </div>
                                <?php else: ?>
                                    <small class="text-muted fst-italic"><i class="bi bi-check2-circle me-1"></i>Belum ada bukti perbaikan yang diunggah.</small>
                                <?php endif; ?>
                            </div>

                            <!-- Verifikasi auditor -->
                            <?php if (!empty($f->auditor_note)): ?>
                                <div class="lha-auditor-box mt-3">
                                    <strong class="small" style="color: var(--primary-navy, #273272);"><i class="bi bi-clipboard-check me-1"></i>Catatan Verifikasi Auditor</strong>
                                    <div class="mt-1"><?= nl2br(esc((string) $f->auditor_note)) ?></div>
                                </div>
                            <?php endif; ?>

                            <div class="mt-3 text-end">
                                <a href="/pimpinan/rtl/detail/<?= $tid ?>" class="btn btn-sm btn-outline-primary" title="Lihat Detail Monitoring Temuan">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail Monitoring
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                        <h5>Tidak Ada Temuan</h5>
                        <p class="mb-0">Audit ini tidak memiliki temuan ketidaksesuaian.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- ============ TAB 3: Riwayat ============ -->
        <div class="tab-pane fade" id="riwayat" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Audit</h6>
                    <small class="text-muted">Disusun dari catatan waktu pembuatan, unggahan, revisi, temuan, dan finalisasi.</small>
                </div>
                <div class="card-body">
                    <?php if (!empty($events)): ?>
                        <ul class="lha-timeline list-unstyled mb-0">
                            <?php foreach ($events as $ev): ?>
                                <li class="lha-tl-item">
                                    <span class="lha-tl-dot bg-<?= esc($ev['tone']) ?>"><i class="bi <?= esc($ev['icon']) ?>"></i></span>
                                    <div class="lha-tl-body">
                                        <div class="d-flex justify-content-between flex-wrap gap-1">
                                            <strong><?= esc($ev['title']) ?></strong>
                                            <small class="text-muted"><?= tgl_id($ev['ts'], true) ?></small>
                                        </div>
                                        <div class="small"><?= esc($ev['desc']) ?></div>
                                        <small class="text-muted"><i class="bi bi-person me-1"></i><?= esc($ev['by']) ?></small>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-muted fst-italic">Belum ada riwayat.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .lha-evidence-box {
        background: #e7f3ff;
        border: 1px dashed #0d6efd;
        border-radius: 6px;
        padding: 12px;
    }

    .lha-evidence-box.lha-evidence-ok {
        background: #e9f7ef;
        border-color: #198754;
    }

    .lha-file-card {
        display: flex;
        gap: 10px;
        align-items: center;
        background: #fff;
        border: 1px solid #cfe2ff;
        border-radius: 8px;
        padding: 8px;
        height: 100%;
    }

    .lha-file-thumb {
        flex: 0 0 64px;
        width: 64px;
        height: 64px;
        padding: 0;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background: #f8f9fa;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .lha-file-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .lha-file-thumb i {
        font-size: 2rem;
    }

    .lha-file-body {
        min-width: 0;
        flex: 1;
    }

    .lha-preview-doc {
        max-height: 75vh;
        overflow: auto;
        background: #f1f3f5;
        text-align: left;
    }

    .lha-auditor-box {
        background: #f8f9ff;
        border-left: 4px solid var(--primary-navy, #273272);
        border-radius: 6px;
        padding: 12px 14px;
    }

    .lha-row-link {
        cursor: pointer;
    }

    .lha-q:target,
    .lha-finding:target {
        outline: 2px solid #F57E20;
        outline-offset: -2px;
    }

    /* Tahapan temuan */
    .lha-steps {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .lha-step {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #adb5bd;
        flex: 1 1 120px;
        padding-bottom: 10px;
        border-bottom: 3px solid #e9ecef;
    }

    .lha-step .dot {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #e9ecef;
        color: #6c757d;
        font-size: .75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .lha-step.done,
    .lha-step.now {
        color: #212529;
    }

    .lha-step.done {
        border-bottom-color: #198754;
    }

    .lha-step.done .dot {
        background: #198754;
        color: #fff;
    }

    .lha-step.now {
        border-bottom-color: #0d6efd;
        font-weight: 600;
    }

    .lha-step.now .dot {
        background: #0d6efd;
        color: #fff;
    }

    /* Timeline riwayat */
    .lha-timeline {
        position: relative;
        padding-left: 8px;
    }

    .lha-timeline::before {
        content: "";
        position: absolute;
        left: 22px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        background: #dee2e6;
    }

    .lha-tl-item {
        position: relative;
        display: flex;
        gap: 14px;
        padding: 0 0 18px 0;
    }

    .lha-tl-dot {
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
        font-size: .85rem;
    }

    .lha-tl-dot.bg-warning,
    .lha-tl-dot.bg-info {
        color: #212529;
    }

    .lha-tl-body {
        flex: 1;
        min-width: 0;
    }
</style>

<!-- Modal Preview Bukti (semua jenis file) -->
<div class="modal fade" id="evidenceModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-truncate" id="evidenceModalTitle">Preview Bukti</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" id="evidenceModalBody"></div>
            <div class="modal-footer">
                <a href="#" id="evidenceModalDl" class="btn btn-sm btn-success"><i class="bi bi-download me-1"></i>Unduh</a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        var LIBS = {
            jszip: 'https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js',
            docx: 'https://cdn.jsdelivr.net/npm/docx-preview@0.3.3/dist/docx-preview.min.js',
            xlsx: 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js'
        };
        var loaded = {};

        function loadLib(name) {
            if (!loaded[name]) {
                loaded[name] = new Promise(function(resolve, reject) {
                    var s = document.createElement('script');
                    s.src = LIBS[name];
                    s.onload = resolve;
                    s.onerror = function() {
                        reject(new Error('Gagal memuat library ' + name));
                    };
                    document.head.appendChild(s);
                });
            }
            return loaded[name];
        }

        function fetchRes(url) {
            return fetch(url, {
                    headers: {
                        'X-Preview': '1'
                    },
                    credentials: 'same-origin'
                })
                .then(function(r) {
                    if (!r.ok) throw new Error('File tidak ditemukan (HTTP ' + r.status + ')');
                    return r;
                });
        }

        function msg(body, text, cls) {
            body.innerHTML = '';
            var d = document.createElement('div');
            d.className = 'py-4 ' + (cls || 'text-muted');
            d.textContent = text;
            body.appendChild(d);
        }

        function render(url, ext, name, body) {
            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) > -1) {
                var img = document.createElement('img');
                img.src = url;
                img.alt = name;
                img.className = 'img-fluid rounded';
                body.innerHTML = '';
                body.appendChild(img);
                return Promise.resolve();
            }
            if (ext === 'pdf') {
                var f = document.createElement('iframe');
                f.src = url;
                f.style.cssText = 'width:100%;height:75vh;border:0';
                body.innerHTML = '';
                body.appendChild(f);
                return Promise.resolve();
            }
            msg(body, 'Memuat preview...');
            if (['txt', 'log', 'md', 'json', 'xml'].indexOf(ext) > -1) {
                return fetchRes(url).then(function(r) {
                    return r.text();
                }).then(function(t) {
                    var pre = document.createElement('pre');
                    pre.className = 'lha-preview-doc p-3 text-start';
                    pre.textContent = t;
                    body.innerHTML = '';
                    body.appendChild(pre);
                });
            }
            if (ext === 'docx') {
                return Promise.all([loadLib('jszip'), fetchRes(url).then(function(r) {
                        return r.arrayBuffer();
                    })])
                    .then(function(res) {
                        return loadLib('docx').then(function() {
                            return res[1];
                        });
                    })
                    .then(function(buf) {
                        var box = document.createElement('div');
                        box.className = 'lha-preview-doc';
                        body.innerHTML = '';
                        body.appendChild(box);
                        return window.docx.renderAsync(buf, box);
                    });
            }
            if (['xlsx', 'xls', 'csv'].indexOf(ext) > -1) {
                return Promise.all([loadLib('xlsx'), fetchRes(url).then(function(r) {
                        return r.arrayBuffer();
                    })])
                    .then(function(res) {
                        var wb = XLSX.read(res[1], {
                            type: 'array'
                        });
                        var sel = document.createElement('select');
                        sel.className = 'form-select form-select-sm mb-2 w-auto';
                        var box = document.createElement('div');
                        box.className = 'lha-preview-doc p-2';
                        wb.SheetNames.forEach(function(n, i) {
                            var o = document.createElement('option');
                            o.value = i;
                            o.textContent = n;
                            sel.appendChild(o);
                        });

                        function show() {
                            box.innerHTML = XLSX.utils.sheet_to_html(wb.Sheets[wb.SheetNames[sel.value]]);
                            var t = box.querySelector('table');
                            if (t) t.className = 'table table-sm table-bordered bg-white mb-0';
                        }
                        sel.onchange = show;
                        body.innerHTML = '';
                        body.appendChild(sel);
                        body.appendChild(box);
                        show();
                    });
            }
            if (ext === 'zip') {
                return Promise.all([loadLib('jszip'), fetchRes(url).then(function(r) {
                        return r.arrayBuffer();
                    })])
                    .then(function(res) {
                        return JSZip.loadAsync(res[1]);
                    })
                    .then(function(zip) {
                        var ul = document.createElement('ul');
                        ul.className = 'list-group text-start';
                        var n = 0;
                        zip.forEach(function(path, entry) {
                            n++;
                            var li = document.createElement('li');
                            li.className = 'list-group-item py-1 small';
                            li.textContent = (entry.dir ? '[folder] ' : '') + path;
                            ul.appendChild(li);
                        });
                        var h = document.createElement('div');
                        h.className = 'text-start fw-semibold mb-2';
                        h.textContent = 'Isi arsip ZIP (' + n + ' item)';
                        body.innerHTML = '';
                        body.appendChild(h);
                        body.appendChild(ul);
                    });
            }
            msg(body, 'Preview untuk file .' + ext + ' belum bisa ditampilkan di browser. Silakan gunakan tombol Unduh.');
            return Promise.resolve();
        }

        function openPreview(btn) {
            var url = btn.dataset.url,
                dl = btn.dataset.dl,
                name = btn.dataset.name,
                ext = btn.dataset.ext;
            document.getElementById('evidenceModalTitle').textContent = name;
            document.getElementById('evidenceModalDl').href = dl;
            var body = document.getElementById('evidenceModalBody');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('evidenceModal')).show();
            render(url, ext, name, body).catch(function(e) {
                msg(body, 'Preview gagal dimuat: ' + e.message + '. Coba tombol Unduh.', 'text-danger');
            });
        }

        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-preview-evidence');
            if (btn) {
                openPreview(btn);
                return;
            }

            // Baris daftar pertanyaan -> lompat ke rincian
            var row = e.target.closest('.lha-row-link');
            if (row && row.dataset.href) {
                var el = document.querySelector(row.dataset.href);
                if (el) {
                    el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    history.replaceState(null, '', row.dataset.href);
                }
                return;
            }

            // Badge "Temuan #n" di rincian pertanyaan -> buka tab Temuan lalu lompat ke kartunya
            var goT = e.target.closest('.js-goto-temuan');
            if (goT) {
                e.preventDefault();
                showTab('temuan', 'temuan-' + goT.dataset.tid);
                return;
            }

            // Tautan "Pertanyaan No. n" di kartu temuan -> kembali ke tab Ringkasan
            var goQ = e.target.closest('.js-goto-q');
            if (goQ) {
                e.preventDefault();
                showTab('ringkasan', 'q-' + goQ.dataset.q);
            }
        });

        function showTab(tabId, anchorId) {
            var trigger = document.getElementById(tabId + '-tab');
            if (!trigger) return;
            var go = function() {
                var el = document.getElementById(anchorId);
                if (el) {
                    el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    history.replaceState(null, '', '#' + anchorId);
                }
            };
            if (trigger.classList.contains('active')) {
                go();
                return;
            }
            trigger.addEventListener('shown.bs.tab', go, {
                once: true
            });
            bootstrap.Tab.getOrCreateInstance(trigger).show();
        }

        // Kosongkan modal saat ditutup (menghentikan PDF & membebaskan memori)
        document.getElementById('evidenceModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('evidenceModalBody').innerHTML = '';
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Tautan langsung dengan #temuan-ID / #riwayat membuka tab yang sesuai
            var h = (window.location.hash || '').replace('#', '');
            if (h === 'riwayat') showTab('riwayat', 'riwayat');
            else if (h === 'temuan' || h.indexOf('temuan-') === 0) showTab('temuan', h);

            // Dari Log Aktivitas (?preview=ID_ASSIGNMENT[&i=NOMOR_FILE]): langsung buka preview bukti terkait.
            var qs = new URLSearchParams(window.location.search);
            var id = qs.get('preview');
            if (!id || !/^\d+$/.test(id)) return;
            var idx = /^\d+$/.test(qs.get('i') || '') ? qs.get('i') : '0';

            var kotak = document.querySelector('[data-evidence-box="' + id + '"]');
            if (kotak) {
                kotak.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                kotak.style.outline = '3px solid #F57E20';
                kotak.style.outlineOffset = '3px';
            }
            var tombol = document.querySelector('button.btn-preview-evidence[data-aid="' + id + '"][data-idx="' + idx + '"]');
            if (tombol) tombol.click();
        });
    })();
</script>

<?= $this->endSection() ?>