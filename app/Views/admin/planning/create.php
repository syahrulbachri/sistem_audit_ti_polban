<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4" style="color: var(--primary-navy);"><?= $page_title ?></h4>

<div class="card border-0 shadow-sm" style="border-radius: 12px; max-width: 800px;">
    <div class="card-body p-4">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form action="/admin/planning/store" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Judul Audit </label>
                <input type="text" name="title" class="form-control" value="<?= old('title') ?>" required placeholder="Contoh: Audit Infrastruktur Jaringan Kampus">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Periode Audit </label>
                    <select name="periode_id" class="form-select" required>
                        <option value="">-- Pilih Periode (Hanya Open) --</option>
                        <?php foreach ($periodes as $p): ?>
                            <option value="<?= $p->id ?>" <?= old('periode_id') == $p->id ? 'selected' : '' ?>><?= esc($p->nama_periode) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (empty($periodes)): ?>
                        <small class="text-danger">⚠️ Tidak ada periode yang berstatus Open. Silakan buat periode baru di menu Manajemen Periode.</small>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Framework </label>
                    <select name="framework" id="framework" class="form-select" required onchange="updateFrameworkInfo()">
                        <option value="">-- Pilih Framework --</option>
                        <?php if(!empty($frameworks)): ?>
                            <?php foreach($frameworks as $fw): ?>
                                <option value="<?= esc($fw->nama) ?>" 
                                        data-type="<?= $fw->scoring_type ?>" 
                                        data-max="<?= $fw->max_score ?>"
                                        <?= old('framework') == $fw->nama ? 'selected' : '' ?>>
                                    <?= esc($fw->nama) ?> 
                                    (<?= $fw->scoring_type === 'binary' ? 'Biner' : ($fw->scoring_type === 'scale' ? 'Skala ' . $fw->max_score : 'Gabungan') ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small class="text-muted" id="framework_info">Pilih framework untuk melihat detail penilaian</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Auditee (Unit TI) </label>
                    <select name="auditee_id" class="form-select" required>
                        <option value="">-- Pilih Auditee --</option>
                        <?php foreach ($auditees as $u): ?>
                            <option value="<?= $u->id ?>" <?= old('auditee_id') == $u->id ? 'selected' : '' ?>><?= esc($u->fullname) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Auditor Penanggung Jawab </label>
                    <select name="created_by_auditor" class="form-select" required>
                        <option value="">-- Pilih Auditor --</option>
                        <?php foreach ($auditors as $u): ?>
                            <option value="<?= $u->id ?>" <?= old('created_by_auditor') == $u->id ? 'selected' : '' ?>><?= esc($u->fullname) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Deadline Audit </label>
                <input type="date" name="deadline" class="form-control" value="<?= old('deadline') ?>" required>
            </div>

            <!-- ========================================== -->
            <!-- SECTION: PERTANYAAN CUSTOM (MULTIPLE)     -->
            <!-- ========================================== -->
            <div class="card border-0 shadow-sm mb-4" style="border-left: 5px solid #ffc107; background: #fffbeb;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-warning">
                        <i class="bi bi-plus-circle me-2"></i>Pertanyaan Custom dari Admin
                    </h5>
                    <p class="text-muted small mb-3">
                        Tambahkan pertanyaan khusus untuk audit ini. Pertanyaan custom akan otomatis ditugaskan dan tidak bisa diubah oleh Auditor.
                    </p>
                    
                    <div id="custom-questions-container">
                        <!-- Baris pertanyaan custom akan muncul di sini -->
                    </div>

                    <button type="button" class="btn btn-outline-warning btn-sm mt-2" id="btn-add-custom">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Pertanyaan Custom
                    </button>
                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle me-1"></i>Anda bisa menambahkan banyak pertanyaan custom
                    </small>
                </div>
            </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('custom-questions-container');
    const btnAdd = document.getElementById('btn-add-custom');
    let questionCounter = 1;

    btnAdd.addEventListener('click', function() {
        const frameworkSelect = document.getElementById('framework');
        const fwType = frameworkSelect.options[frameworkSelect.selectedIndex].dataset.type;
        
        const row = document.createElement('div');
        row.className = 'row g-2 mb-3 p-3 border rounded bg-white custom-q-row align-items-end shadow-sm';
        
        let html = `
            <div class="col-md-3">
                <label class="form-label small fw-bold">Kode Klausul (Opsional)</label>
                <input type="text" name="custom_clause_code[]" class="form-control form-control-sm" placeholder="Cth: CUST-${questionCounter}">
            </div>
            <div class="col-md-${fwType === 'gabungan' ? '5' : '8'}">
                <label class="form-label small fw-bold">Teks Pertanyaan <span class="text-danger">*</span></label>
                <textarea name="custom_question_text[]" class="form-control form-control-sm" rows="2" required placeholder="Ketik pertanyaan custom..."></textarea>
            </div>
        `;
        
        // ✅ Jika Gabungan: tambah dropdown Tipe + range + label
        if (fwType === 'gabungan') {
            html += `
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Tipe</label>
                    <select name="custom_scoring_type[]" class="form-select form-select-sm" required>
                        <option value="biner">Biner</option>
                        <option value="skala">Skala</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100 btn-remove-custom" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
        } else {
            html += `
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100 btn-remove-custom" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
        }
        
        row.innerHTML = html;
        container.appendChild(row);
        questionCounter++;
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-custom')) {
            if (confirm('Hapus pertanyaan custom ini?')) {
                e.target.closest('.custom-q-row').remove();
            }
        }
    });
});
</script>

            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Info:</strong> Status audit akan otomatis diset <strong>Aktif</strong> saat dibuat. Auditor dapat mulai mengerjakan setelah ini.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Rencana</button>
                <a href="/admin/planning" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    let customIdxCounter = 0;

    // ===== TAMBAH BARIS PERTANYAAN CUSTOM =====
    function addCustomQuestion() {
        const frameworkSelect = document.getElementById('framework');
        const selected = frameworkSelect.options[frameworkSelect.selectedIndex];
        const isCombo = (selected && selected.dataset.type === 'gabungan');
        const idx = customIdxCounter++;

        const row = document.createElement('div');
        row.className = 'custom-q-row border rounded bg-white shadow-sm p-3 mb-3';
        row.dataset.idx = idx;
        row.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kode Klausul (Opsional)</label>
                    <input type="text" name="custom_clause_code[${idx}]" class="form-control form-control-sm" placeholder="Cth: CUST-${idx + 1}">
                </div>
                <div class="col-md-${isCombo ? '5' : '8'}">
                    <label class="form-label small fw-bold">Teks Pertanyaan <span class="text-danger">*</span></label>
                    <textarea name="custom_question_text[${idx}]" class="form-control form-control-sm" rows="2" required placeholder="Ketik pertanyaan custom..."></textarea>
                </div>
                <div class="col-md-2 custom-type-col" style="display:${isCombo ? 'block' : 'none'}">
                    <label class="form-label small fw-bold">Tipe Penilaian <span class="text-danger">*</span></label>
                    <select name="custom_scoring_type[${idx}]" class="form-select form-select-sm custom-type-select" onchange="handleCustomTypeChange(this)">
                        <option value="">-- Pilih --</option>
                        <option value="biner">Biner</option>
                        <option value="skala">Skala</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100 btn-remove-custom" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>

            <!-- ✅ BLOK SKOR + LABEL (muncul saat tipe dipilih) -->
            <div class="custom-scoring-extra mt-3" style="display:none;">
                <div class="row g-2 custom-range-row" style="display:none;">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Nilai Minimum <span class="text-danger">*</span></label>
                        <input type="number" name="custom_score_min[${idx}]" class="form-control form-control-sm custom-min" min="0" max="10" value="0" onchange="handleCustomRangeChange(this)">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Nilai Maksimum <span class="text-danger">*</span></label>
                        <input type="number" name="custom_score_max[${idx}]" class="form-control form-control-sm custom-max" min="1" max="10" value="3" onchange="handleCustomRangeChange(this)">
                    </div>
                </div>
                <div class="mt-2">
                    <label class="form-label small fw-bold">Label untuk Setiap Nilai <span class="text-danger">*</span></label>
                    <div class="custom-labels-container"></div>
                </div>
            </div>
        `;
        document.getElementById('custom-questions-container').appendChild(row);
    }

    // ===== SAAT TIPE DIPILIH → TAMPILKAN FORM SKOR & LABEL =====
    function handleCustomTypeChange(sel) {
        const row = sel.closest('.custom-q-row');
        const extra = row.querySelector('.custom-scoring-extra');
        const rangeRow = row.querySelector('.custom-range-row');
        const type = sel.value;

        if (!type) { extra.style.display = 'none'; return; }
        extra.style.display = 'block';

        if (type === 'skala') {
            rangeRow.style.display = 'flex';
            generateCustomLabels(row, 'skala');
        } else {
            rangeRow.style.display = 'none';
            row.querySelector('.custom-min').value = 0;
            row.querySelector('.custom-max').value = 1;
            generateCustomLabels(row, 'biner');
        }
    }

    function handleCustomRangeChange(input) {
        generateCustomLabels(input.closest('.custom-q-row'), 'skala');
    }

    // ===== GENERATE INPUT LABEL (persis seperti questions/create) =====
    function generateCustomLabels(row, type) {
        const idx = row.dataset.idx;
        const container = row.querySelector('.custom-labels-container');
        let html = '';

        if (type === 'biner') {
            html = `
            <div class="alert alert-light border small mb-2">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Tipe Biner:</strong> Admin bebas menentukan label untuk nilai <code>1</code> dan <code>0</code>.
            </div>
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="p-2 border rounded bg-light">
                        <strong class="text-success small">Nilai = 1</strong>
                        <input type="text" name="custom_labels[${idx}][1]" class="form-control form-control-sm mt-1" value="Ya" placeholder="Ketik label" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-2 border rounded bg-light">
                        <strong class="text-danger small">Nilai = 0</strong>
                        <input type="text" name="custom_labels[${idx}][0]" class="form-control form-control-sm mt-1" value="Tidak" placeholder="Ketik label" required>
                    </div>
                </div>
            </div>`;
        } else {
            const min = parseInt(row.querySelector('.custom-min').value) || 0;
            const max = parseInt(row.querySelector('.custom-max').value) || 3;
            if (min >= max) {
                container.innerHTML = '<div class="alert alert-warning small mb-0">Nilai minimum harus lebih kecil dari maksimum.</div>';
                return;
            }
            html = '<div class="row g-2">';
            for (let i = min; i <= max; i++) {
                const def = i === min ? 'Belum Ada' : (i === max ? 'Optimal' : `Level ${i}`);
                html += `
                <div class="col-md-4">
                    <label class="small fw-bold">Label untuk nilai ${i}:</label>
                    <input type="text" name="custom_labels[${idx}][${i}]" class="form-control form-control-sm" value="${def}" required>
                </div>`;
            }
            html += '</div>';
        }
        container.innerHTML = html;
    }

    // ===== SAAT FRAMEWORK BERUBAH =====
    function updateFrameworkInfo() {
        const select = document.getElementById('framework');
        const opt = select.options[select.selectedIndex];
        const infoDiv = document.getElementById('framework_info');
        const isCombo = (opt.value && opt.dataset.type === 'gabungan');

        if (opt.value) {
            const type = opt.getAttribute('data-type');
            const max = opt.getAttribute('data-max');
            if (type === 'binary') {
                infoDiv.innerHTML = '<strong>Penilaian:</strong> Biner (Ya/Tidak) <br><strong>Skor Akhir:</strong> 0-100%';
            } else if (type === 'scale') {
                infoDiv.innerHTML = '<strong>Penilaian:</strong> Skala 0-' + max + '<br><strong>Skor Akhir:</strong> 0-100% (rata-rata)';
            } else {
                infoDiv.innerHTML = '<strong>Penilaian:</strong> Gabungan — <strong>setiap pertanyaan custom wajib dipilih tipe & labelnya</strong>';
            }
        } else {
            infoDiv.textContent = 'Pilih framework untuk melihat detail penilaian';
        }

        // Sinkronkan semua baris custom yang sudah ada
        document.querySelectorAll('.custom-q-row').forEach(row => {
            const typeCol = row.querySelector('.custom-type-col');
            const extra = row.querySelector('.custom-scoring-extra');
            const sel = row.querySelector('.custom-type-select');
            if (isCombo) {
                typeCol.style.display = 'block';
                if (sel && sel.value) handleCustomTypeChange(sel);
            } else {
                typeCol.style.display = 'none';
                extra.style.display = 'none';
            }
        });
    }

    // ===== INIT =====
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('btn-add-custom').addEventListener('click', addCustomQuestion);

        document.getElementById('custom-questions-container').addEventListener('click', function(e) {
            if (e.target.closest('.btn-remove-custom')) {
                if (confirm('Hapus pertanyaan custom ini?')) {
                    e.target.closest('.custom-q-row').remove();
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>