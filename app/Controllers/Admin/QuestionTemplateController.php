<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class QuestionTemplateController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('audit_questions');

        $frameworks = $db->table('frameworks')
            ->where('is_active', 1)
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResult();

        $frameworkFilter = $this->request->getGet('framework');
        if ($frameworkFilter) {
            $builder->where('framework', $frameworkFilter);
        }

        $search = $this->request->getGet('search');
        if ($search) {
            $builder->groupStart()
                ->like('question_text', $search)
                ->orLike('clause_code', $search)
                ->groupEnd();
        }

        $perPage = 10;
        $currentPage = (int) ($this->request->getGet('page') ?? 1);
        if ($currentPage < 1) $currentPage = 1;
        $offset = ($currentPage - 1) * $perPage;

        $total = $builder->countAllResults(false);

        // ✅ PERBAIKAN: pakai ALIAS agar tidak konflik nama kolom
        $questions = $builder
            ->select('audit_questions.*, frameworks.scoring_type as fw_scoring_type, frameworks.max_score as fw_max_score')
            ->join('frameworks', 'frameworks.nama = audit_questions.framework', 'left')
            ->orderBy('audit_questions.framework', 'ASC')
            ->orderBy('audit_questions.clause_code', 'ASC')
            ->limit($perPage, $offset)
            ->get()
            ->getResult();

        // ✅ POST-PROCESS: hitung tipe & range untuk tampilan
        foreach ($questions as $q) {
            if ($q->fw_scoring_type === 'gabungan') {
                // Framework gabungan → pakai tipe per-soal
                $q->display_type  = $q->scoring_type;  // 'biner' / 'skala'
                if ($q->scoring_type === 'biner') {
                    $q->display_range = '0-1';
                } elseif ($q->scoring_type === 'skala') {
                    $q->display_range = ($q->score_min ?? 0) . '-' . ($q->score_max ?? 5);
                } else {
                    $q->display_range = '-';
                }
            } else {
                // Framework seragam (binary/scale) → fallback ke framework
                if ($q->fw_scoring_type === 'binary') {
                    $q->display_type  = 'biner';
                    $q->display_range = '0-1';
                } elseif ($q->fw_scoring_type === 'scale') {
                    $q->display_type  = 'skala';
                    $q->display_range = '0-' . ($q->fw_max_score ?? 5);
                } else {
                    $q->display_type  = null;
                    $q->display_range = '-';
                }
            }
        }

        $pager = \Config\Services::pager();
        $pager->setPath('/admin/questions');

        return view('admin/questions/index', [
            'title'       => 'Template Pertanyaan - Sistem Audit IT POLBAN',
            'page_title'  => 'Manajemen Template Pertanyaan',
            'questions'   => $questions,
            'frameworks'  => $frameworks,
            'filter'      => $frameworkFilter,
            'search'      => $search,
            'pager'       => $pager,
            'total'       => $total,
            'perPage'     => $perPage,
            'currentPage' => $currentPage
        ]);
    }

    public function create()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        // ✅ Kirim data lengkap framework (scoring_type, max_score) untuk JS
        $frameworks = $db->table('frameworks')
            ->select('id, nama, scoring_type, max_score')
            ->where('is_active', 1)
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResult();

        return view('admin/questions/create', [
            'title'      => 'Tambah Pertanyaan - Sistem Audit IT POLBAN',
            'page_title' => 'Tambah Pertanyaan Baru',
            'frameworks' => $frameworks
        ]);
    }

    public function store()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        $framework = trim($this->request->getPost('framework'));
        $clauseCode = trim($this->request->getPost('clause_code'));
        $questionText = trim($this->request->getPost('question_text'));

        // Validasi dasar
        if (empty($framework)) {
            return redirect()->back()->withInput()->with('error', 'Framework harus dipilih!');
        }

        if (empty($questionText) || strlen($questionText) < 10) {
            return redirect()->back()->withInput()->with('error', 'Pertanyaan minimal 10 karakter!');
        }

        // ✅ Ambil info framework untuk tentukan scoring_type
        $fw = $db->table('frameworks')
            ->where('nama', $framework)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$fw) {
            return redirect()->back()->withInput()->with('error', 'Framework tidak valid!');
        }

        // ✅ Tentukan scoring_type berdasarkan framework
        $scoringType = null;
        $scoreMin = null;
        $scoreMax = null;

        if ($fw->scoring_type === 'binary') {
            $scoringType = 'biner';
            $scoreMin = 0;
            $scoreMax = 1;
        } elseif ($fw->scoring_type === 'scale') {
            $scoringType = 'skala';
            $scoreMin = 0;
            $scoreMax = $fw->max_score ?? 5;
        } elseif ($fw->scoring_type === 'gabungan') {
            // ✅ Admin pilih sendiri tipe per pertanyaan
            $scoringType = $this->request->getPost('scoring_type');
            if (empty($scoringType) || !in_array($scoringType, ['biner', 'skala'])) {
                return redirect()->back()->withInput()->with('error', 'Tipe penilaian wajib dipilih untuk framework Gabungan!');
            }

            if ($scoringType === 'skala') {
                $scoreMin = (int) $this->request->getPost('score_min');
                $scoreMax = (int) $this->request->getPost('score_max');
                if ($scoreMin >= $scoreMax) {
                    return redirect()->back()->withInput()->with('error', 'Nilai minimum harus lebih kecil dari maksimum!');
                }
            } else {
                // Biner
                $scoreMin = 0;
                $scoreMax = 1;
            }
        }

        // Insert ke audit_questions
        $insertData = [
            'framework'     => $framework,
            'clause_code'   => $clauseCode,
            'question_text' => $questionText,
            'is_standard'   => 1,
            'scoring_type'  => $scoringType,
            'score_min'     => $scoreMin,
            'score_max'     => $scoreMax,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $db->table('audit_questions')->insert($insertData);
        $questionId = $db->insertID();

        // ✅ Simpan label custom ke question_scoring_options (HANYA untuk Gabungan)
        if ($fw->scoring_type === 'gabungan') {
            $labels = $this->request->getPost('labels');
            if ($labels && is_array($labels)) {
                $sortOrder = 0;
                foreach ($labels as $scoreValue => $label) {
                    if (!empty(trim($label))) {
                        $db->table('question_scoring_options')->insert([
                            'question_id' => $questionId,
                            'score_value' => (int) $scoreValue,
                            'label'       => trim($label),
                            'sort_order'  => $sortOrder++,
                        ]);
                    }
                }
            }
        }

        log_activity('CREATE', 'audit_questions', 'Menambahkan pertanyaan: ' . substr($questionText, 0, 50) . '...');

        return redirect()->to('/admin/questions')->with('success', 'Pertanyaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        $question = $db->table('audit_questions')->where('id', $id)->get()->getRow();
        if (!$question) {
            return redirect()->to('/admin/questions')->with('error', 'Pertanyaan tidak ditemukan.');
        }

        // ✅ Kirim data lengkap framework
        $frameworks = $db->table('frameworks')
            ->select('id, nama, scoring_type, max_score')
            ->where('is_active', 1)
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResult();

        // ✅ Load existing labels dari question_scoring_options
        $existingLabels = $db->table('question_scoring_options')
            ->where('question_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResult();

        $labelsArray = [];
        foreach ($existingLabels as $opt) {
            $labelsArray[$opt->score_value] = $opt->label;
        }

        return view('admin/questions/edit', [
            'title'         => 'Edit Pertanyaan - Sistem Audit IT POLBAN',
            'page_title'    => 'Edit Pertanyaan',
            'question'      => $question,
            'frameworks'    => $frameworks,
            'existingLabels' => $labelsArray
        ]);
    }

    public function update($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        $question = $db->table('audit_questions')->where('id', $id)->get()->getRow();
        if (!$question) {
            return redirect()->to('/admin/questions')->with('error', 'Pertanyaan tidak ditemukan.');
        }

        $framework = trim($this->request->getPost('framework'));
        $clauseCode = trim($this->request->getPost('clause_code'));
        $questionText = trim($this->request->getPost('question_text'));

        // Validasi
        if (empty($framework)) {
            return redirect()->back()->withInput()->with('error', 'Framework harus dipilih!');
        }

        if (empty($questionText) || strlen($questionText) < 10) {
            return redirect()->back()->withInput()->with('error', 'Pertanyaan minimal 10 karakter!');
        }

        // ✅ Ambil info framework
        $fw = $db->table('frameworks')
            ->where('nama', $framework)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$fw) {
            return redirect()->back()->withInput()->with('error', 'Framework tidak valid!');
        }

        // ✅ Tentukan scoring_type
        $scoringType = null;
        $scoreMin = null;
        $scoreMax = null;

        if ($fw->scoring_type === 'binary') {
            $scoringType = 'biner';
            $scoreMin = 0;
            $scoreMax = 1;
        } elseif ($fw->scoring_type === 'scale') {
            $scoringType = 'skala';
            $scoreMin = 0;
            $scoreMax = $fw->max_score ?? 5;
        } elseif ($fw->scoring_type === 'gabungan') {
            $scoringType = $this->request->getPost('scoring_type');
            if (empty($scoringType) || !in_array($scoringType, ['biner', 'skala'])) {
                return redirect()->back()->withInput()->with('error', 'Tipe penilaian wajib dipilih untuk framework Gabungan!');
            }

            if ($scoringType === 'skala') {
                $scoreMin = (int) $this->request->getPost('score_min');
                $scoreMax = (int) $this->request->getPost('score_max');
                if ($scoreMin >= $scoreMax) {
                    return redirect()->back()->withInput()->with('error', 'Nilai minimum harus lebih kecil dari maksimum!');
                }
            } else {
                $scoreMin = 0;
                $scoreMax = 1;
            }
        }

        // Update audit_questions
        $db->table('audit_questions')->where('id', $id)->update([
            'framework'     => $framework,
            'clause_code'   => $clauseCode,
            'question_text' => $questionText,
            'scoring_type'  => $scoringType,
            'score_min'     => $scoreMin,
            'score_max'     => $scoreMax,
        ]);

        // ✅ Hapus labels lama, insert yang baru (HANYA untuk Gabungan)
        $db->table('question_scoring_options')->where('question_id', $id)->delete();

        if ($fw->scoring_type === 'gabungan') {
            $labels = $this->request->getPost('labels');
            if ($labels && is_array($labels)) {
                $sortOrder = 0;
                foreach ($labels as $scoreValue => $label) {
                    if (!empty(trim($label))) {
                        $db->table('question_scoring_options')->insert([
                            'question_id' => $id,
                            'score_value' => (int) $scoreValue,
                            'label'       => trim($label),
                            'sort_order'  => $sortOrder++,
                        ]);
                    }
                }
            }
        }

        log_activity('UPDATE', 'audit_questions', 'Mengubah pertanyaan ID: ' . $id);

        return redirect()->to('/admin/questions')->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db = \Config\Database::connect();

        // Ambil data sebelum dihapus
        $question = $db->table('audit_questions')
            ->where('id', $id)
            ->get()
            ->getRow();

        if (!$question) {
            return redirect()->to('/admin/questions')
                ->with('error', 'Pertanyaan tidak ditemukan.');
        }

        // Hapus
        $db->table('audit_questions')
            ->where('id', $id)
            ->delete();

        log_activity(
            'DELETE',
            'audit_questions',
            'Menghapus pertanyaan template ID: ' . $id
        );

        return redirect()->to('/admin/questions')
            ->with('success', 'Pertanyaan berhasil dihapus!');
    }
}
