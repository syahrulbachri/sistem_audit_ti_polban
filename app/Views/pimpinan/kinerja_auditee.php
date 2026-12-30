<?= $this->extend('layouts/main') ?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-navy); margin: 0;">
        KINERJA AUDITEE
    </h4>
    <small style="font-size: 0.8rem; color: #6c757d;">
        Perbandingan Skor Kematangan Antar Auditee dan Periode
    </small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $periodes      periode yang ditampilkan (kronologis)
 * @var array $semuaPeriode  semua periode (untuk dropdown)
 * @var array $rows          satu baris per auditee
 * @var array $daftarAuditee
 * @var array $filter        auditee, dari, sampai
 * @var array $ringkasan     membaik, menurun, stabil, total
 * @var array $chart         labels, datasets, sementara
 */
$filterAktif = ($filter['auditee'] || $filter['dari'] || $filter['sampai']);

$fmtSkor = static fn($v) => $v === null ? '-' : number_format((float) $v, 1);

$badgeTren = static function (string $tren, ?float $delta): string {
    switch ($tren) {
        case 'naik':
            return '<span class="trend-badge trend-up"><i class="bi bi-arrow-up-right"></i> Naik ' . number_format(abs((float) $delta), 1) . '</span>';
        case 'turun':
            return '<span class="trend-badge trend-down"><i class="bi bi-arrow-down-right"></i> Turun ' . number_format(abs((float) $delta), 1) . '</span>';
        case 'stabil':
            return '<span class="trend-badge trend-flat"><i class="bi bi-dash"></i> Stabil</span>';
        case 'baru':
            return '<span class="trend-badge trend-new">Data pertama</span>';
        default:
            return '<span class="trend-badge trend-none">Belum ada skor</span>';
    }
};
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    /* ===== TOMBOL RESET FILTER / TANPA FILTER (sama seperti Daftar LHA) ===== */
    .btn-reset-filter,
    .btn-clean-state {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-reset-filter {
        background-color: #f57e20;
        color: #ffffff;
        border: 1px solid #f57e20;
        box-shadow: 0 2px 4px rgba(245, 126, 32, 0.2);
        transition: all 0.2s ease;
    }

    .btn-reset-filter:hover {
        background-color: #d96a15;
        border-color: #d96a15;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(245, 126, 32, 0.3);
    }

    .btn-clean-state {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #a5d6a7;
        cursor: default;
        opacity: 1;
    }

    .kinerja-wrapper {
        width: 100%;
        padding: 0 24px 24px 24px;
    }

    .card-stat-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 22px 26px;
        height: 100%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .card-stat-item .title {
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-stat-item .value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.1;
    }

    .card-stat-item .value small {
        font-size: 1rem;
        font-weight: 500;
        color: #94A3B8;
    }

    .card-panel {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        padding: 24px 28px;
    }

    .card-panel h6 {
        color: #1E293B;
        font-weight: 700;
        margin-bottom: 4px;
        font-size: 1rem;
    }

    .kinerja-sub {
        color: #64748B;
        font-size: 0.85rem;
    }

    .filter-label {
        color: #64748B;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }

    .table th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748B;
        font-weight: 700;
        background-color: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }

    .table td {
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .cell-skor {
        font-weight: 800;
        color: #0F172A;
        font-size: 1rem;
    }

    .cell-delta {
        font-size: 0.72rem;
        font-weight: 700;
    }

    .cell-delta.up {
        color: #16A34A;
    }

    .cell-delta.down {
        color: #EF4444;
    }

    .cell-delta.flat {
        color: #94A3B8;
    }

    .th-sementara {
        display: inline-block;
        margin-left: 4px;
        font-size: 0.62rem;
        padding: 1px 6px;
        border-radius: 999px;
        background: #DBEAFE;
        color: #1D4ED8;
        text-transform: none;
        letter-spacing: 0;
    }

    .trend-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .trend-up {
        background: #DCFCE7;
        color: #15803D;
    }

    .trend-down {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .trend-flat {
        background: #F1F5F9;
        color: #475569;
    }

    .trend-new {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .trend-none {
        background: #F1F5F9;
        color: #94A3B8;
    }

    .chart-box {
        position: relative;
        height: 340px;
    }

    @media (max-width: 768px) {
        .kinerja-wrapper {
            padding: 0 12px 16px 12px;
        }

        .card-panel {
            padding: 18px;
        }
    }
</style>

<div class="kinerja-wrapper">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Auditee Dipantau</div>
                <div class="value"><?= (int) $ringkasan['total'] ?> <small>unit</small></div>
                <div class="kinerja-sub mt-1"><?= count($periodes) ?> periode ditampilkan</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Skor Membaik</div>
                <div class="value text-success"><?= (int) $ringkasan['membaik'] ?> <small>unit</small></div>
                <div class="kinerja-sub mt-1"><?= (int) $ringkasan['stabil'] ?> unit stabil</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Skor Menurun</div>
                <div class="value text-danger"><?= (int) $ringkasan['menurun'] ?> <small>unit</small></div>
                <div class="kinerja-sub mt-1">Perlu perhatian pimpinan</div>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <form method="get" action="<?= base_url('pimpinan/kinerja-auditee') ?>" id="filterForm" class="card-panel mb-4" style="padding:16px 24px;">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-lg-4">
                <div class="filter-label">Auditee</div>
                <select name="auditee" class="form-select form-select-sm">
                    <option value="">Semua auditee</option>
                    <?php foreach ($daftarAuditee as $u): ?>
                        <option value="<?= (int) $u['id'] ?>" <?= (int) $filter['auditee'] === (int) $u['id'] ? 'selected' : '' ?>><?= esc($u['fullname']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <div class="filter-label">Dari periode</div>
                <select name="dari" class="form-select form-select-sm">
                    <option value="">Paling awal</option>
                    <?php foreach ($semuaPeriode as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" <?= (int) $filter['dari'] === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama_periode']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <div class="filter-label">Sampai periode</div>
                <select name="sampai" class="form-select form-select-sm">
                    <option value="">Paling akhir</option>
                    <?php foreach ($semuaPeriode as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" <?= (int) $filter['sampai'] === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama_periode']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-lg-2 d-flex">
                <?php if ($filterAktif): ?>
                    <a href="<?= base_url('pimpinan/kinerja-auditee') ?>" class="btn-reset-filter w-100">
                        <i class="bi bi-x-circle-fill me-1"></i>Reset Filter
                    </a>
                <?php else: ?>
                    <button type="button" class="btn-clean-state w-100" disabled>
                        <i class="bi bi-check-circle-fill me-1"></i>Tanpa Filter
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <!-- GRAFIK TREN -->
    <div class="card-panel mb-4">
        <h6>Tren Skor Kematangan per Periode</h6>
        <div class="kinerja-sub mb-3">
            Skor 0&ndash;5, rata-rata seluruh audit selesai milik auditee pada periode tersebut (semua framework digabung dan dinormalisasi).
            Garis putus-putus = periode berjalan (sementara).
        </div>
        <?php if (empty($chart['datasets']) || count($chart['labels']) < 1): ?>
            <div class="text-center text-muted py-5">Belum ada skor audit selesai yang bisa ditampilkan.</div>
        <?php else: ?>
            <div class="chart-box"><canvas id="trenChart"></canvas></div>
        <?php endif; ?>
    </div>

    <!-- MATRIKS -->
    <div class="card-panel p-0">
        <div class="p-4 border-bottom">
            <h6>Matriks Kinerja Auditee</h6>
            <div class="kinerja-sub">Skor tiap periode beserta selisih terhadap periode sebelumnya. Klik nama auditee untuk melihat rincian.</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Auditee</th>
                        <?php foreach ($periodes as $p): ?>
                            <th class="text-center">
                                <?= esc($p['nama_periode']) ?>
                                <?php if ($p['status'] === 'open' && periode_arsip_id() === 0): ?><span class="th-sementara">Berjalan</span><?php endif; ?>
                            </th>
                        <?php endforeach; ?>
                        <th>Tren Terakhir</th>
                        <th>Level Terbaru</th>
                        <th>Temuan Closed</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="<?= count($periodes) + 5 ?>" class="text-center text-muted py-4">Tidak ada data auditee.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark" style="max-width:280px;"><?= esc($r['nama']) ?></td>
                                <?php foreach ($r['cells'] as $c): ?>
                                    <td class="text-center">
                                        <?php if ($c['skor'] === null): ?>
                                            <span class="text-muted">-</span>
                                        <?php else: ?>
                                            <div class="cell-skor"><?= $fmtSkor($c['skor']) ?></div>
                                            <?php if ($c['delta'] !== null): ?>
                                                <?php if ($c['delta'] >= 0.1): ?>
                                                    <div class="cell-delta up">&#9650; +<?= number_format($c['delta'], 1) ?></div>
                                                <?php elseif ($c['delta'] <= -0.1): ?>
                                                    <div class="cell-delta down">&#9660; <?= number_format($c['delta'], 1) ?></div>
                                                <?php else: ?>
                                                    <div class="cell-delta flat">&#9644; 0.0</div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td><?= $badgeTren($r['tren'], $r['delta_terakhir']) ?></td>
                                <td>
                                    <?php if ($r['skor_terbaru'] !== null): ?>
                                        <span class="text-<?= esc($r['level_color']) ?> fw-semibold small"><?= esc($r['level_label']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($r['total_temuan'] > 0): ?>
                                        <?= (int) $r['total_closed'] ?> / <?= (int) $r['total_temuan'] ?>
                                        <span class="text-muted small">(<?= (int) $r['closure_rate'] ?>%)</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('pimpinan/kinerja-auditee/' . (int) $r['id']) ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($chart['datasets'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode($chart['labels'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var series = <?= json_encode($chart['datasets'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var sementara = <?= (int) $chart['sementara'] ?>;
            var palette = ['#3B5BFD', '#F97316', '#10B981', '#8B5CF6', '#EAB308', '#EC4899', '#0EA5E9', '#64748B'];

            var datasets = series.map(function(s, i) {
                var warna = palette[i % palette.length];
                return {
                    label: s.label,
                    data: s.data,
                    borderColor: warna,
                    backgroundColor: warna,
                    borderWidth: 2.5,
                    tension: 0.25,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    spanGaps: true,
                    segment: {
                        borderDash: function(ctx) {
                            return (sementara >= 0 && ctx.p1DataIndex === sementara) ? [6, 6] : undefined;
                        }
                    }
                };
            });

            // Garis target institusi (4.0), sama dengan dashboard
            datasets.push({
                label: 'Target Institusi (4.0)',
                data: labels.map(function() {
                    return 4.0;
                }),
                borderColor: '#F57E20',
                borderDash: [4, 4],
                borderWidth: 1.5,
                pointRadius: 0,
                fill: false
            });

            new Chart(document.getElementById('trenChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'nearest',
                        intersect: false
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 5,
                            ticks: {
                                stepSize: 1
                            },
                            title: {
                                display: true,
                                text: 'Skor kematangan (0-5)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(c) {
                                    return c.parsed.y === null ? c.dataset.label + ': -' : c.dataset.label + ': ' + c.parsed.y.toFixed(1);
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
<?php endif; ?>

<!-- Auto-submit: filter langsung diterapkan saat dropdown diubah (harus di dalam section content) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('filterForm');
        if (!form) return;
        form.querySelectorAll('select').forEach(function(sel) {
            sel.addEventListener('change', function() {
                form.submit();
            });
        });
    });
</script>
<?= $this->endSection() ?>