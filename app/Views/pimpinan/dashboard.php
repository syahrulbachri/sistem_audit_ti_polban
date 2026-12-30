<?= $this->extend('layouts/main') ?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-navy); margin: 0;">
        DASHBOARD PIMPINAN - POLBAN
    </h4>
    <small style="font-size: 0.8rem; color: #6c757d;">
        <?= !empty($is_archive) ? 'Rekap Kondisi Tata Kelola TI Periode yang Diarsipkan (Baca-Saja)' : 'Ringkasan Kondisi Tata Kelola TI Periode Berjalan' ?>
    </small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<style>
    /* ===== WRAPPER UTAMA - FULL WIDTH ===== */
    .dashboard-wrapper {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0 24px 24px 24px;
    }

    /* ===== STAT CARDS ===== */
    .card-stat-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 24px 28px;
        height: 100%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card-stat-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    }

    .card-stat-item .title {
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-stat-item .value {
        font-size: 2.6rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.1;
    }

    .card-stat-item .value small {
        font-size: 1.1rem;
        font-weight: 500;
        color: #94A3B8;
    }

    /* ===== CARD PANEL ===== */
    .card-panel {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        padding: 24px 28px;
        height: 100%;
    }

    .card-panel h6 {
        color: #1E293B;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 1rem;
    }

    /* ===== BAR KEMATANGAN COBIT ===== */
    .maturity-row {
        display: flex;
        align-items: center;
        margin-bottom: 24px;
    }

    .maturity-row:last-child {
        margin-bottom: 8px;
    }

    .maturity-label {
        width: 160px;
        flex-shrink: 0;
        font-size: 0.85rem;
        color: #334155;
        font-weight: 600;
    }

    .maturity-track {
        position: relative;
        flex-grow: 1;
        height: 12px;
        background: #EEF1F6;
        border-radius: 6px;
        margin-right: 14px;
    }

    .maturity-fill {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        border-radius: 6px;
        background: #3B5BFD;
        z-index: 1;
    }

    .maturity-value {
        width: 32px;
        flex-shrink: 0;
        font-size: 0.9rem;
        font-weight: 700;
        color: #1E293B;
        text-align: right;
    }

    .maturity-target-line {
        position: absolute;
        top: -24px;
        bottom: -6px;
        width: 0;
        border-left: 2px dashed #F57E20;
        z-index: 2;
        pointer-events: none;
    }

    .maturity-target-label {
        position: absolute;
        top: -22px;
        font-size: 0.7rem;
        font-weight: 600;
        color: #F57E20;
        white-space: nowrap;
        transform: translateX(-50%);
    }

    .maturity-chart-area {
        position: relative;
        padding-top: 24px;
    }

    /* ===== BADGE RISIKO ===== */
    .risk-badge {
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .risk-badge .dot {
        width: 10px;
        height: 10px;
        border-radius: 2px;
        display: inline-block;
    }

    .risk-kritis .dot {
        background: #EF4444;
    }

    .risk-kritis {
        color: #EF4444;
    }

    .risk-tinggi .dot {
        background: #F97316;
    }

    .risk-tinggi {
        color: #F97316;
    }

    .risk-sedang .dot {
        background: #EAB308;
    }

    .risk-sedang {
        color: #B45309;
    }

    .risk-rendah .dot {
        background: #22C55E;
    }

    .risk-rendah {
        color: #16A34A;
    }

    /* ===== BADGE STATUS ===== */
    .status-badge {
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-badge .dot {
        width: 10px;
        height: 10px;
        border-radius: 2px;
        display: inline-block;
    }

    .status-progress .dot {
        background: #F59E0B;
    }

    .status-progress {
        color: #B45309;
    }

    .status-overdue .dot {
        background: #DC2626;
    }

    .status-overdue {
        color: #DC2626;
        font-weight: 800;
    }

    .status-closed .dot {
        background: #22C55E;
    }

    .status-closed {
        color: #16A34A;
    }

    /* ===== TABLE ===== */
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

    /* ===== DONUT LEGEND ===== */
    .donut-legend-item {
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .donut-legend-item:last-child {
        margin-bottom: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .dashboard-wrapper {
            padding: 0 16px 16px 16px;
        }

        .card-stat-item {
            padding: 20px;
        }

        .card-stat-item .value {
            font-size: 2.2rem;
        }

        .card-panel {
            padding: 20px;
        }

        .maturity-label {
            width: 130px;
            font-size: 0.8rem;
        }
    }

    /* ===== BANNER PERIODE ===== */
    .periode-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-left: 4px solid #3B5BFD;
        border-radius: 12px;
        padding: 18px 28px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .periode-banner.is-archive {
        border-left-color: #64748B;
    }

    .periode-banner.is-empty {
        border-left-color: #F59E0B;
    }

    .periode-banner .pb-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .periode-banner .pb-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.3;
    }

    .periode-banner .pb-range {
        font-size: 0.85rem;
        color: #475569;
    }

    .periode-banner .pb-side {
        min-width: 240px;
        text-align: right;
    }

    .pb-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .pb-badge.archive {
        background: #E2E8F0;
        color: #475569;
    }

    .pb-progress {
        height: 6px;
        background: #EEF1F6;
        border-radius: 3px;
        margin: 8px 0 4px;
        overflow: hidden;
    }

    .pb-progress>div {
        height: 100%;
        background: #3B5BFD;
        border-radius: 3px;
    }

    .pb-note {
        font-size: 0.78rem;
        color: #64748B;
    }

    .pb-back {
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
    }
</style>

<div class="dashboard-wrapper">
    <?php
    // Variabel dari controller: $periode (array|null), $is_archive (bool), $back_url (string|null)
    /** @var array|null $periode */
    /** @var bool $is_archive */
    /** @var string|null $back_url */
    $periode    = $periode ?? null;
    $is_archive = !empty($is_archive);
    $back_url   = $back_url ?? null;

    $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $fmtTgl = static function (string $d) use ($namaBulan): string {
        $t = strtotime($d);
        return date('j', $t) . ' ' . $namaBulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    };

    $pbNote = '';
    $pbPct  = 0;
    if ($periode) {
        $today = new DateTime('today');
        $start = new DateTime($periode['tanggal_mulai']);
        $end   = new DateTime($periode['tanggal_selesai']);
        $total = max(1, $start->diff($end)->days);

        if ($is_archive) {
            $pbNote = 'Periode telah selesai';
            $pbPct  = 100;
        } elseif ($today < $start) {
            $pbNote = 'Mulai ' . $today->diff($start)->days . ' hari lagi';
        } elseif ($today > $end) {
            $pbNote = 'Melewati tanggal selesai';
            $pbPct  = 100;
        } else {
            $pbNote = 'Sisa ' . $today->diff($end)->days . ' hari';
            $pbPct  = (int) round(($start->diff($today)->days / $total) * 100);
        }
    }
    ?>
    <?php if ($periode): ?>
        <div class="periode-banner <?= $is_archive ? 'is-archive' : '' ?>">
            <div>
                <div class="pb-label">Periode Audit <?= $is_archive ? 'Diarsipkan' : 'Berjalan' ?></div>
                <div class="pb-title"><?= esc($periode['nama_periode']) ?></div>
                <div class="pb-range"><?= esc($fmtTgl($periode['tanggal_mulai'])) ?> &ndash; <?= esc($fmtTgl($periode['tanggal_selesai'])) ?></div>
            </div>
            <div class="pb-side">
                <?php if ($is_archive && $back_url): ?>
                    <span class="pb-badge archive">Arsip</span>
                    <div class="mt-2"><a class="pb-back" href="<?= esc($back_url, 'url') ?>">&larr; Kembali ke Arsip Periode</a></div>
                <?php else: ?>
                    <span class="pb-badge">Berjalan</span>
                    <div class="pb-progress">
                        <div style="width: <?= (int) $pbPct ?>%;"></div>
                    </div>
                    <div class="pb-note"><?= esc($pbNote) ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="periode-banner is-empty">
            <div>
                <div class="pb-label">Periode Audit</div>
                <div class="pb-title">Belum ada periode yang berjalan</div>
                <div class="pb-range">Semua angka di bawah menampilkan 0 sampai admin membuka periode baru.</div>
            </div>
        </div>
    <?php endif; ?>
    <!-- ===== STAT CARDS ROW ===== -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-stat-item">
                <div class="title mb-2">Skor Kematangan TI</div>
                <div class="value"><?= number_format((float) $skor_kematangan, 1) ?> <small>/ 5.0</small></div>
                <div class="text-<?= esc((string) $color_kematangan) ?> small mt-2 fw-semibold">Level:
                    <?= esc((string) $level_kematangan) ?>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-stat-item">
                <div class="title mb-2">Total Temuan Audit</div>
                <div class="value"><?= (int) $total_temuan ?> <small>Isu Risiko</small></div>
                <div class="text-muted small mt-2">
                    <span class="risk-badge risk-kritis"><span class="dot"></span><?= (int) $risiko_counts['Kritis'] ?>
                        Kritis</span>
                    &nbsp;&nbsp;
                    <span class="risk-badge risk-tinggi"><span class="dot"></span><?= (int) $risiko_counts['Tinggi'] ?>
                        Tinggi</span>
                    &nbsp;&nbsp;
                    <?= ((int) $risiko_counts['Sedang'] + (int) $risiko_counts['Rendah']) ?> Lainnya
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card-stat-item">
                <div class="title mb-2">Cakupan Sistem Teraudit</div>
                <div class="value"><?= (int) $caupan_sistem ?> / <?= (int) $target_sistem ?> <small>Unit TI</small>
                </div>
                <div class="text-primary small mt-2 fw-semibold"><?= (int) $persentase_cakupan ?>% dari seluruh aset TI
                    Polban</div>
            </div>
        </div>
    </div>

    <!-- ===== CHARTS ROW ===== -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <div class="card-panel">
                <h6>Tingkat Kematangan Tata Kelola TI per Domain COBIT 2019</h6>
                <div class="maturity-chart-area">
                    <div class="maturity-target-line" style="left: calc(160px + (100% - 160px - 44px) * 0.8);">
                        <span class="maturity-target-label">Target Institusi (4.0)</span>
                    </div>
                    <?php
                    // $domains sekarang dikirim dari DashboardPimpinanController,
                    // dihitung dari audit_question_assignments.score (COBIT 2019)
                    // pada audit yang sudah selesai -- bukan lagi angka tetap.
                    foreach ($domains as $d):
                        $percent = ($d['value'] / 5) * 100;
                    ?>
                        <div class="maturity-row">
                            <div class="maturity-label"><?= esc($d['label']) ?></div>
                            <div class="maturity-track">
                                <div class="maturity-fill" style="width: <?= $percent ?>%;"></div>
                            </div>
                            <div class="maturity-value"><?= number_format($d['value'], 1) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="card-panel">
                <h6>Distribusi Tingkat Risiko Temuan Audit</h6>
                <div class="d-flex align-items-center justify-content-center">
                    <div style="height: 240px; width: 240px; position: relative;" class="flex-shrink-0">
                        <canvas id="riskDonutChart"></canvas>
                    </div>
                    <div class="ms-4 d-flex flex-column">
                        <div class="donut-legend-item risk-badge risk-kritis"><span class="dot"></span> Kritis
                            (<?= (int) $risiko_counts['Kritis'] ?>)</div>
                        <div class="donut-legend-item risk-badge risk-tinggi"><span class="dot"></span> Tinggi
                            (<?= (int) $risiko_counts['Tinggi'] ?>)</div>
                        <div class="donut-legend-item risk-badge risk-sedang"><span class="dot"></span> Sedang
                            (<?= (int) $risiko_counts['Sedang'] ?>)</div>
                        <div class="donut-legend-item risk-badge risk-rendah"><span class="dot"></span> Rendah
                            (<?= (int) $risiko_counts['Rendah'] ?>)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TABLE ROW ===== -->
    <div class="card-panel p-0 mb-4">
        <div class="p-4 border-bottom">
            <h6 class="mb-0">Daftar Temuan Prioritas</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 50px;">No</th>
                        <th>Kode / Area Audit</th>
                        <th>Deskripsi Temuan Audit</th>
                        <th>Tingkat Risiko</th>
                        <th>PIC Unit Kerja</th>
                        <th>Status RTL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($temuan_prioritas)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada temuan prioritas</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($temuan_prioritas as $i => $t): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                                <td class="fw-semibold text-dark"><?= esc($t['kode']) ?> / <?= esc($t['unit']) ?></td>
                                <td class="text-muted">Temuan audit dengan risiko <?= strtolower($t['risiko_label']) ?></td>
                                <td>
                                    <span class="risk-badge risk-<?= $t['risiko'] ?>">
                                        <span class="dot"></span><?= esc($t['risiko_label']) ?>
                                    </span>
                                </td>
                                <td>-</td>
                                <td>
                                    <span class="status-badge status-<?= $t['status'] ?>">
                                        <span class="dot"></span><?= esc($t['status_label']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('riskDonutChart').getContext('2d');

        // Data dinamis dari PHP
        const dataKritis = <?= (int) $risiko_counts['Kritis'] ?>;
        const dataTinggi = <?= (int) $risiko_counts['Tinggi'] ?>;
        const dataSedang = <?= (int) $risiko_counts['Sedang'] ?>;
        const dataRendah = <?= (int) $risiko_counts['Rendah'] ?>;
        const totalTemuan = dataKritis + dataTinggi + dataSedang + dataRendah;

        const centerTextPlugin = {
            id: 'centerText',
            afterDraw(chart) {
                const {
                    ctx,
                    chartArea: {
                        top,
                        bottom,
                        left,
                        right
                    }
                } = chart;
                const centerX = (left + right) / 2;
                const centerY = (top + bottom) / 2;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.font = '700 28px sans-serif';
                ctx.fillStyle = '#0F172A';
                ctx.fillText(totalTemuan.toString(), centerX, centerY - 8);
                ctx.font = '600 11px sans-serif';
                ctx.fillStyle = '#64748B';
                ctx.fillText('Total Temuan', centerX, centerY + 14);
                ctx.restore();
            }
        };

        const chartColors = ['#EF4444', '#F97316', '#EAB308', '#22C55E'];
        const chartData = [dataKritis, dataTinggi, dataSedang, dataRendah];
        const hasData = totalTemuan > 0;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Kritis', 'Tinggi', 'Sedang', 'Rendah'],
                datasets: [{
                    data: hasData ? chartData : [1],
                    backgroundColor: hasData ? chartColors : ['#E2E8F0'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (!hasData) return 'Belum ada data';
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round((context.raw / total) * 100) : 0;
                                return `${context.label}: ${context.raw} (${pct}%)`;
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'center',
                        align: 'center',
                        color: '#FFFFFF',
                        font: {
                            weight: '700',
                            size: 12
                        },
                        display: hasData,
                        formatter: function(value, context) {
                            if (!hasData) return '';
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? Math.round((value / total) * 100) : 0;
                            return pct + '%';
                        }
                    }
                }
            },
            plugins: [centerTextPlugin, ChartDataLabels]
        });
    });
</script>
<?= $this->endSection() ?>