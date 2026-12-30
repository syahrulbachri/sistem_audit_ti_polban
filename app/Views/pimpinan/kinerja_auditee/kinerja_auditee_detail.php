<?= $this->extend('layouts/main') ?>
<?php
/** @var array $auditee id, fullname */
?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-navy); margin: 0;">
        KINERJA AUDITEE - <?= esc(mb_strtoupper((string) $auditee['fullname'])) ?>
    </h4>
    <small style="font-size: 0.8rem; color: #6c757d;">
        Tren Skor dan Rincian Audit per Periode
    </small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $baris    hasil susunBaris() untuk auditee ini
 * @var array $rincian  per periode (terbaru di atas): periode, audits, skor
 * @var array $chart    labels, data, sementara
 */
$fmtSkor = static fn($v) => $v === null ? '-' : number_format((float) $v, 1);
$namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$fmtTgl = static function (string $d) use ($namaBulan): string {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $namaBulan[(int) date('n', $t)] . ' ' . date('Y', $t);
};
$adaSkor = array_filter($chart['data'], static fn($v) => $v !== null);
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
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

    .periode-head {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
        padding: 12px 24px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        align-items: center;
    }

    .pb-badge {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
        background: #DBEAFE;
        color: #1D4ED8;
        margin-left: 6px;
    }

    .chart-box {
        position: relative;
        height: 300px;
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
    <div class="d-flex justify-content-end mb-3">
        <a href="<?= base_url('pimpinan/kinerja-auditee') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Skor Terbaru</div>
                <div class="value"><?= $fmtSkor($baris['skor_terbaru']) ?> <small>/ 5.0</small></div>
                <div class="mt-1 small fw-semibold text-<?= esc($baris['level_color']) ?>"><?= esc($baris['level_label']) ?></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Perubahan dari Periode Sebelumnya</div>
                <?php $d = $baris['delta_terakhir']; ?>
                <div class="value <?= $d === null ? '' : ($d >= 0.1 ? 'text-success' : ($d <= -0.1 ? 'text-danger' : '')) ?>">
                    <?= $d === null ? '-' : (($d > 0 ? '+' : '') . number_format($d, 1)) ?>
                </div>
                <div class="kinerja-sub mt-1">
                    <?php
                    $tekstren = ['naik' => 'Skor membaik', 'turun' => 'Skor menurun', 'stabil' => 'Relatif stabil', 'baru' => 'Baru satu periode terskor', 'kosong' => 'Belum ada skor'];
                    echo esc($tekstren[$baris['tren']] ?? '-');
                    ?>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card-stat-item">
                <div class="title">Penyelesaian Temuan</div>
                <div class="value">
                    <?= $baris['closure_rate'] === null ? '-' : (int) $baris['closure_rate'] . '<small>%</small>' ?>
                </div>
                <div class="kinerja-sub mt-1">
                    <?= (int) $baris['total_closed'] ?> dari <?= (int) $baris['total_temuan'] ?> temuan Closed
                    <?php if ($baris['rata_hari'] !== null): ?>
                        &middot; rata-rata <?= number_format($baris['rata_hari'], 0) ?> hari
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="card-panel mb-4">
        <h6>Tren Skor per Periode</h6>
        <div class="kinerja-sub mb-3">Garis putus-putus = periode berjalan (sementara).</div>
        <?php if (empty($adaSkor)): ?>
            <div class="text-center text-muted py-5">Belum ada audit selesai untuk auditee ini.</div>
        <?php else: ?>
            <div class="chart-box"><canvas id="trenChart"></canvas></div>
        <?php endif; ?>
    </div>

    <!-- RINCIAN PER PERIODE -->
    <div class="card-panel p-0">
        <div class="p-4 border-bottom">
            <h6>Rincian Audit per Periode</h6>
            <div class="kinerja-sub">Skor tiap audit sudah dinormalisasi ke skala 0&ndash;5.</div>
        </div>

        <?php foreach ($rincian as $item): $p = $item['periode']; ?>
            <div class="periode-head">
                <div class="fw-semibold text-dark">
                    <?= esc($p['nama_periode']) ?>
                    <?php if ($p['status'] === 'open' && periode_arsip_id() === 0): ?><span class="pb-badge">Berjalan</span><?php endif; ?>
                    <span class="kinerja-sub ms-2"><?= esc($fmtTgl($p['tanggal_mulai'])) ?> &ndash; <?= esc($fmtTgl($p['tanggal_selesai'])) ?></span>
                </div>
                <div class="small">
                    Skor periode: <strong><?= $fmtSkor($item['skor']) ?></strong> / 5.0
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Audit</th>
                            <th>Framework</th>
                            <th>Skor (0-5)</th>
                            <th>Temuan (Closed / Total)</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($item['audits'])): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Tidak ada audit selesai pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($item['audits'] as $a): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-dark"><?= esc($a['title']) ?></td>
                                    <td><?= esc($a['framework']) ?></td>
                                    <td class="fw-bold"><?= number_format((float) $a['skor'], 1) ?></td>
                                    <td><?= (int) $a['closed'] ?> / <?= (int) $a['temuan'] ?></td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('pimpinan/lha/detail/' . (int) $a['id']) ?>" class="btn btn-outline-primary btn-sm">Lihat Audit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if (!empty($adaSkor)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode($chart['labels'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var data = <?= json_encode($chart['data']) ?>;
            var sementara = <?= (int) $chart['sementara'] ?>;

            new Chart(document.getElementById('trenChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Skor kematangan',
                        data: data,
                        borderColor: '#3B5BFD',
                        backgroundColor: '#3B5BFD',
                        borderWidth: 2.5,
                        tension: 0.25,
                        pointRadius: 5,
                        spanGaps: true,
                        segment: {
                            borderDash: function(ctx) {
                                return (sementara >= 0 && ctx.p1DataIndex === sementara) ? [6, 6] : undefined;
                            }
                        }
                    }, {
                        label: 'Target Institusi (4.0)',
                        data: labels.map(function() {
                            return 4.0;
                        }),
                        borderColor: '#F57E20',
                        borderDash: [4, 4],
                        borderWidth: 1.5,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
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
                        }
                    }
                }
            });
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>