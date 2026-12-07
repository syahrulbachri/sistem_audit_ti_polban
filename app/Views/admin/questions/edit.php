<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4" style="color: var(--primary-navy);"><?= $page_title ?></h4>

<div class="card border-0 shadow-sm" style="border-radius: 12px; max-width: 900px;">
    <div class="card-body p-4">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form action="/admin/questions/update/<?= $question->id ?>" method="post">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Framework <span class="text-danger">*</span></label>
                    <select name="framework" id="framework_select" class="form-select" required onchange="handleFrameworkChange()">
                        <option value="">-- Pilih Framework --</option>
                        <?php if (!empty($frameworks)): ?>
                            <?php foreach ($frameworks as $fw): ?>
                                <option value="<?= esc($fw->nama) ?>"
                                    data-type="<?= esc($fw->scoring_type) ?>"
                                    data-max="<?= $fw->max_score ?? 5 ?>"
                                    <?= old('framework', $question->framework) == $fw->nama ? 'selected' : '' ?>>
                                    <?= esc($fw->nama) ?>
                                    (<?= $fw->scoring_type === 'binary' ? 'Biner' : ($fw->scoring_type === 'scale' ? 'Skala' : 'Gabungan') ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Klausul <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" name="clause_code" class="form-control"
                        value="<?= old('clause_code', $question->clause_code ?? '') ?>"
                        placeholder="Contoh: 5.1 atau A.8.1.1">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Teks Pertanyaan <span class="text-danger">*</span></label>
                <textarea name="question_text" class="form-control" rows="4" required
                    placeholder="Tulis pertanyaan audit di sini..."><?= old('question_text', $question->question_text ?? '') ?></textarea>
            </div>

            <!-- ✅ SECTION: Tipe Penilaian -->
            <div id="scoring_type_section" class="mb-4" style="display: none;">
                <label class="form-label fw-bold">Tipe Penilaian untuk Pertanyaan Ini <span class="text-danger">*</span></label>
                <select name="scoring_type" id="scoring_type" class="form-select" onchange="handleScoringTypeChange()">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="biner" <?= old('scoring_type', $question->scoring_type) === 'biner' ? 'selected' : '' ?>>Biner (Ya/Tidak)</option>
                    <option value="skala" <?= old('scoring_type', $question->scoring_type) === 'skala' ? 'selected' : '' ?>>Skala (Tingkat Kematangan)</option>
                </select>
            </div>

            <!-- ✅ SECTION: Range Nilai -->
            <div id="score_range_section" class="row mb-4" style="display: none;">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nilai Minimum <span class="text-danger">*</span></label>
                    <input type="number" name="score_min" id="score_min" class="form-control" min="0" max="10" value="<?= old('score_min', $question->score_min ?? 0) ?>" onchange="handleRangeChange()">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nilai Maksimum <span class="text-danger">*</span></label>
                    <input type="number" name="score_max" id="score_max" class="form-control" min="1" max="10" value="<?= old('score_max', $question->score_max ?? 3) ?>" onchange="handleRangeChange()">
                </div>
            </div>

            <!-- ✅ SECTION: Label Custom -->
            <div id="labels_section" class="mb-4" style="display: none;">
                <label class="form-label fw-bold">Label untuk Setiap Nilai <span class="text-danger">*</span></label>
                <div id="labels_container"></div>
                <small class="text-muted">Ketik label untuk setiap pilihan nilai</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Update</button>
                <a href="/admin/questions" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Data existing labels dari PHP
    const existingLabels = <?= json_encode($existingLabels ?? []) ?>;

    function handleFrameworkChange() {
        const select = document.getElementById('framework_select');
        const selectedOption = select.options[select.selectedIndex];
        const fwType = selectedOption.dataset.type;

        const scoringTypeSection = document.getElementById('scoring_type_section');
        const scoreRangeSection = document.getElementById('score_range_section');
        const labelsSection = document.getElementById('labels_section');

        scoringTypeSection.style.display = 'none';
        scoreRangeSection.style.display = 'none';
        labelsSection.style.display = 'none';

        if (fwType === 'binary') {
            generateBinaryLabels();
            labelsSection.style.display = 'block';
        } else if (fwType === 'scale') {
            document.getElementById('score_min').value = 0;
            document.getElementById('score_max').value = selectedOption.dataset.max || 5;
            scoreRangeSection.style.display = 'flex';
            generateScaleLabels();
            labelsSection.style.display = 'block';
        } else if (fwType === 'gabungan') {
            scoringTypeSection.style.display = 'block';
            // Trigger scoring type change kalau sudah ada value
            const scoringType = document.getElementById('scoring_type').value;
            if (scoringType) {
                handleScoringTypeChange();
            }
        }
    }

    function handleScoringTypeChange() {
        const scoringType = document.getElementById('scoring_type').value;
        const scoreRangeSection = document.getElementById('score_range_section');
        const labelsSection = document.getElementById('labels_section');

        scoreRangeSection.style.display = 'none';
        labelsSection.style.display = 'none';

        if (scoringType === 'biner') {
            generateBinaryLabels();
            labelsSection.style.display = 'block';
        } else if (scoringType === 'skala') {
            scoreRangeSection.style.display = 'flex';
            generateScaleLabels();
            labelsSection.style.display = 'block';
        }
    }

    function handleRangeChange() {
        generateScaleLabels();
    }

    function generateBinaryLabels() {
        const container = document.getElementById('labels_container');
        const label1 = existingLabels[1] || '';
        const label0 = existingLabels[0] || '';

        container.innerHTML = `
        <div class="alert alert-light border small mb-3">
            <i class="bi bi-info-circle me-1"></i>
            <strong>Tipe Biner:</strong> Admin bebas menentukan label untuk nilai <code>1</code> dan <code>0</code>. 
            Tidak harus "Ya/Tidak" — bisa "Sesuai/Tidak Sesuai", "Terlaksana/Belum", dll.
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 border rounded bg-light">
                    <strong class="text-success">Nilai = 1</strong>
                    <input type="text" name="labels[1]" class="form-control mt-2" 
                           value="${label1}" 
                           placeholder="Ketik label, contoh: Sesuai / Ya / Terlaksana" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 border rounded bg-light">
                    <strong class="text-danger">Nilai = 0</strong>
                    <input type="text" name="labels[0]" class="form-control mt-2" 
                           value="${label0}" 
                           placeholder="Ketik label, contoh: Tidak Sesuai / Tidak / Belum" required>
                </div>
            </div>
        </div>
    `;
    }

    function generateScaleLabels() {
        const min = parseInt(document.getElementById('score_min').value) || 0;
        const max = parseInt(document.getElementById('score_max').value) || 3;
        const container = document.getElementById('labels_container');

        if (min >= max) {
            container.innerHTML = '<div class="alert alert-warning">Nilai minimum harus lebih kecil dari maksimum</div>';
            return;
        }

        let html = '<div class="row g-2">';
        for (let i = min; i <= max; i++) {
            const existingLabel = existingLabels[i] || `Level ${i}`;
            html += `
            <div class="col-md-4 mb-2">
                <label class="small fw-bold">Label untuk nilai ${i}:</label>
                <input type="text" name="labels[${i}]" class="form-control" value="${existingLabel}" required>
            </div>
        `;
        }
        html += '</div>';
        container.innerHTML = html;
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('framework_select');
        if (select.value) {
            handleFrameworkChange();
        }
    });
</script>

<?= $this->endSection() ?>