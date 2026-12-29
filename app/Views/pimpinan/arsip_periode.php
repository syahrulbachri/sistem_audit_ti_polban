<?= $this->extend('layouts/main') ?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-navy); margin: 0;">
        ARSIP PERIODE
    </h4>
    <small style="font-size: 0.8rem; color: #6c757d;">
        Rekap Data Audit Periode yang Sudah Ditutup (Baca-Saja)
    </small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array|null $current  periode berjalan (atau null)
 * @var array      $rows     tiap item: ['periode' => [...]] + hasil perhitungan dashboard
 * @var int        $totalArsip   jumlah semua periode closed (tanpa filter)
 * @var array      $daftarTahun  pilihan tahun untuk dropdown
 * @var array      $filter       q, tahun, semester, urut
 */
$filterAktif = ($filter['q'] !== '' || $filter['tahun'] !== '' || $filter['semester'] !== '' || $filter['urut'] !== 'terbaru');
$namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$fmtTgl = static function (string $d) use ($namaBulan): string {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $namaBulan[(int) date('n', $t)] . ' ' . date('Y', $t);
};
?>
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

    .arsip-wrapper {
        width: 100%;
        padding: 0 24px 24px 24px;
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

    .arsip-sub {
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

    .arsip-current {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-left: 4px solid #3B5BFD;
        margin-bottom: 24px;
    }

    .arsip-current.is-empty {
        border-left-color: #F59E0B;
    }
</style>

<div class="arsip-wrapper">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card-panel arsip-current <?= $current ? '' : 'is-empty' ?>">
        <div>
            <div class="arsip-sub text-uppercase fw-bold" style="font-size:0.72rem;letter-spacing:.5px;">Periode berjalan</div>
            <?php if ($current): ?>
                <div class="fw-bold" style="font-size:1.1rem;color:#0F172A;"><?= esc($current['nama_periode']) ?></div>
                <div class="arsip-sub"><?= esc($fmtTgl($current['tanggal_mulai'])) ?> &ndash; <?= esc($fmtTgl($current['tanggal_selesai'])) ?></div>
            <?php else: ?>
                <div class="fw-bold" style="font-size:1.1rem;color:#0F172A;">Belum ada periode yang berjalan</div>
            <?php endif; ?>
        </div>
        <?php if ($current): ?>
            <a href="<?= base_url('pimpinan/dashboard') ?>" class="btn btn-primary btn-sm">Buka Dashboard</a>
        <?php endif; ?>
    </div>

    <div class="card-panel p-0">
        <div class="p-4 border-bottom">
            <h6>Arsip Periode</h6>
            <div class="arsip-sub">Rekap data audit setiap periode yang sudah ditutup. Data bersifat baca-saja.</div>
        </div>

        <!-- SEARCH & FILTER -->
        <form method="get" action="<?= base_url('pimpinan/arsip-periode') ?>" id="arsipFilterForm" class="px-4 py-3 border-bottom" style="background:#F8FAFC;">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-4">
                    <label for="f-q" class="arsip-sub fw-semibold mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.5px;">Cari periode</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" id="f-q" name="q" class="form-control" maxlength="100"
                            placeholder="Contoh: Ganjil 2025/2026" value="<?= esc($filter['q']) ?>">
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="f-tahun" class="arsip-sub fw-semibold mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.5px;">Tahun</label>
                    <select id="f-tahun" name="tahun" class="form-select form-select-sm">
                        <option value="">Semua tahun</option>
                        <?php foreach ($daftarTahun as $t): ?>
                            <option value="<?= (int) $t['tahun'] ?>" <?= (string) $filter['tahun'] === (string) $t['tahun'] ? 'selected' : '' ?>><?= (int) $t['tahun'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="f-semester" class="arsip-sub fw-semibold mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.5px;">Semester</label>
                    <select id="f-semester" name="semester" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="Ganjil" <?= $filter['semester'] === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                        <option value="Genap" <?= $filter['semester'] === 'Genap' ? 'selected' : '' ?>>Genap</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="f-urut" class="arsip-sub fw-semibold mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.5px;">Urutkan</label>
                    <select id="f-urut" name="urut" class="form-select form-select-sm">
                        <option value="terbaru" <?= $filter['urut'] === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="terlama" <?= $filter['urut'] === 'terlama' ? 'selected' : '' ?>>Terlama</option>
                    </select>
                </div>
                <div class="col-6 col-lg-2 d-flex">
                    <a href="<?= base_url('pimpinan/arsip-periode') ?>" id="arsipResetBtn"
                        class="btn-reset-filter w-100 <?= $filterAktif ? '' : 'd-none' ?>">
                        <i class="bi bi-x-circle-fill me-1"></i>Reset Filter
                    </a>
                    <button type="button" id="arsipCleanBtn"
                        class="btn-clean-state w-100 <?= $filterAktif ? 'd-none' : '' ?>" disabled>
                        <i class="bi bi-check-circle-fill me-1"></i>Tanpa Filter
                    </button>
                </div>
            </div>
            <div class="arsip-sub mt-2" style="font-size:0.78rem;">
                Menampilkan <strong id="arsipShown"><?= count($rows) ?></strong> dari <strong><?= (int) $totalArsip ?></strong> periode arsip
            </div>
        </form>
        <div class="table-responsive">
            <table id="arsipTable" class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Periode</th>
                        <th>Rentang Tanggal</th>
                        <th>Audit Selesai</th>
                        <th>Cakupan</th>
                        <th>Skor Kematangan</th>
                        <th>Temuan (Closed / Total)</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <?= $filterAktif
                                    ? 'Tidak ada periode yang cocok dengan pencarian/filter. <a href="' . base_url('pimpinan/arsip-periode') . '">Reset filter</a>'
                                    : 'Belum ada periode yang diarsipkan.' ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): $p = $r['periode']; ?>
                            <tr class="arsip-row">
                                <td class="ps-4 fw-semibold text-dark"><?= esc($p['nama_periode']) ?></td>
                                <td class="text-muted"><?= esc($fmtTgl($p['tanggal_mulai'])) ?> &ndash; <?= esc($fmtTgl($p['tanggal_selesai'])) ?></td>
                                <td><?= (int) $r['audit_selesai'] ?> / <?= (int) $r['total_audit'] ?></td>
                                <td><?= (int) $r['caupan_sistem'] ?> / <?= (int) $r['target_sistem'] ?> unit (<?= (int) $r['persentase_cakupan'] ?>%)</td>
                                <td>
                                    <span class="fw-bold"><?= number_format((float) $r['skor_kematangan'], 1) ?></span> / 5.0
                                    <div class="text-<?= esc($r['color_kematangan']) ?> small fw-semibold"><?= esc($r['level_kematangan']) ?></div>
                                </td>
                                <td><?= (int) $r['temuan_closed'] ?> / <?= (int) $r['total_temuan'] ?></td>
                                <td class="text-end pe-4">
                                    <a href="<?= base_url('pimpinan/arsip-periode/' . (int) $p['id']) ?>" class="btn btn-outline-primary btn-sm">Lihat Arsip</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="arsipNoMatch" style="display:none;">
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada periode yang cocok dengan pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('arsipFilterForm');
        var q = document.getElementById('f-q');
        var tahun = document.getElementById('f-tahun');
        var semester = document.getElementById('f-semester');
        var urut = document.getElementById('f-urut');
        var shown = document.getElementById('arsipShown');
        var noMatch = document.getElementById('arsipNoMatch');
        var resetBtn = document.getElementById('arsipResetBtn');
        var cleanBtn = document.getElementById('arsipCleanBtn');
        var rows = Array.prototype.slice.call(document.querySelectorAll('#arsipTable tbody tr.arsip-row'));
        var timer;

        function updateResetState() {
            var aktif = q.value.trim() !== '' || tahun.value !== '' || semester.value !== '' || urut.value !== 'terbaru';
            resetBtn.classList.toggle('d-none', !aktif);
            cleanBtn.classList.toggle('d-none', aktif);
        }

        // Pencarian: instan di sisi browser (tanpa reload), mencocokkan nama periode
        function applySearch() {
            var term = q.value.toLowerCase().trim();
            var n = 0;
            rows.forEach(function(r) {
                var nama = (r.cells[0].textContent || '').toLowerCase();
                var cocok = nama.indexOf(term) !== -1;
                r.style.display = cocok ? '' : 'none';
                if (cocok) n++;
            });
            shown.textContent = n;
            if (noMatch) noMatch.style.display = (rows.length > 0 && n === 0) ? '' : 'none';
            updateResetState();
        }

        q.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(applySearch, 150);
        });

        // Dropdown: langsung dikirim ke server saat diubah
        [tahun, semester, urut].forEach(function(sel) {
            sel.addEventListener('change', function() {
                form.submit();
            });
        });

        applySearch();
    });
</script>
<?= $this->endSection() ?>