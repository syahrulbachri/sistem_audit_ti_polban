<?= $this->extend('layouts/main') ?>

<?= $this->section('page_header') ?>
<div>
    <h4 class="mb-0" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-navy); margin: 0;">
        DETAIL RENCANA TINDAK LANJUT (RTL)
    </h4>
    <small style="font-size: 0.8rem; color: #6c757d;">
        Monitoring dan Evaluasi Perbaikan Temuan Audit
    </small>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    :root {
        --primary-navy: #273272;
        --rd-blue: #3B82F6;
        --rd-green: #10B981;
        --rd-orange: #F59E0B;
        --rd-red: #EF4444;
        --rd-cyan: #06B6D4;
        --gray-50: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-300: #D1D5DB;
        --gray-500: #6B7280;
        --gray-600: #4B5563;
        --gray-700: #374151;
        --gray-900: #111827;
    }

    /* ===== FIX FOOTER OVERLAP ===== */
    html,
    body {
        height: 100%;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .main-wrapper,
    .wrapper,
    #wrapper {
        flex: 1 0 auto;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        flex: 1 0 auto;
    }

    footer {
        margin-top: auto !important;
        flex-shrink: 0;
    }

    .rd-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px 20px 60px;
    }

    @media (max-width: 768px) {
        .rd-container {
            padding: 12px 12px 80px;
        }
    }

    /* ===== Toolbar atas ===== */
    .rd-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .rd-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--gray-600);
        text-decoration: none;
        font-weight: 500;
        font-size: .85rem;
        padding: 7px 12px;
        border-radius: 8px;
        transition: .2s;
    }

    .rd-back:hover {
        background: var(--gray-100);
        color: var(--primary-navy);
    }

    .rd-btn-audit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--primary-navy);
        color: #fff;
        text-decoration: none;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: .78rem;
        font-weight: 600;
        border: 1px solid var(--primary-navy);
        transition: .2s;
    }

    .rd-btn-audit:hover {
        background: #1e2860;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(39, 50, 114, .3);
    }

    /* ===== Banner status ===== */
    .rd-banner {
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: .85rem;
        font-weight: 600;
        border: 1px solid;
    }

    .rd-banner i {
        font-size: 1.2rem;
    }

    .rd-banner.open {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #991B1B;
    }

    .rd-banner.inprogress {
        background: #FFFBEB;
        border-color: #FDE68A;
        color: #92400E;
    }

    .rd-banner.overdue {
        background: #FEE2E2;
        border-color: #FCA5A5;
        color: #991B1B;
    }

    .rd-banner.closed {
        background: #F0FDF4;
        border-color: #86EFAC;
        color: #166534;
    }

    /* ===== Kartu umum ===== */
    .rd-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        margin-bottom: 16px;
    }

    .rd-card:last-child {
        margin-bottom: 0;
    }

    .rd-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .92rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 14px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--gray-100);
    }

    .rd-card-title i {
        color: var(--primary-navy);
        font-size: 1.05rem;
    }

    .rd-card-title .rd-count {
        margin-left: auto;
        font-size: .7rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
        background: var(--gray-100);
        color: var(--gray-600);
    }

    /* ===== Header temuan ===== */
    .rd-header {
        display: grid;
        grid-template-columns: 1fr 190px;
        gap: 18px;
        align-items: stretch;
    }

    @media (max-width: 900px) {
        .rd-header {
            grid-template-columns: 1fr;
        }
    }

    .rd-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
    }

    .rd-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 600;
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1px solid var(--gray-200);
    }

    .rd-chip.id {
        background: #EEF2FF;
        color: var(--primary-navy);
        border-color: #C7D2FE;
    }

    .rd-chip.rendah {
        background: #DCFCE7;
        color: #166534;
        border-color: #86EFAC;
    }

    .rd-chip.sedang {
        background: #FEF3C7;
        color: #92400E;
        border-color: #FCD34D;
    }

    .rd-chip.tinggi {
        background: #FFEDD5;
        color: #C2410C;
        border-color: #FDBA74;
    }

    .rd-chip.kritis {
        background: #FEE2E2;
        color: #991B1B;
        border-color: #FCA5A5;
    }

    .rd-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--gray-900);
        line-height: 1.35;
        margin: 0 0 8px;
        word-break: break-word;
    }

    .rd-sub {
        font-size: .82rem;
        color: var(--gray-600);
        line-height: 1.6;
    }

    .rd-sub strong {
        color: var(--primary-navy);
    }

    .rd-status-box {
        border-radius: 10px;
        border: 2px solid;
        padding: 14px 10px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
    }

    .rd-status-box i {
        font-size: 1.8rem;
        line-height: 1;
    }

    .rd-status-box .lbl {
        font-size: .95rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .rd-status-box .dsc {
        font-size: .72rem;
        font-weight: 500;
        opacity: .9;
    }

    .rd-status-box.open {
        background: linear-gradient(135deg, #FEE2E2, #FECACA);
        border-color: #FCA5A5;
        color: #991B1B;
    }

    .rd-status-box.inprogress {
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        border-color: #FCD34D;
        color: #92400E;
    }

    .rd-status-box.overdue {
        background: linear-gradient(135deg, #FEE2E2, #FCA5A5);
        border-color: #F87171;
        color: #991B1B;
    }

    .rd-status-box.closed {
        background: linear-gradient(135deg, #DCFCE7, #86EFAC);
        border-color: #4ADE80;
        color: #166534;
    }

    /* ===== KPI strip ===== */
    .rd-kpis {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    @media (max-width: 1100px) {
        .rd-kpis {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .rd-kpis {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .rd-kpi {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        padding: 12px 14px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        border-top: 3px solid var(--gray-300);
        min-width: 0;
    }

    .rd-kpi .k-lbl {
        font-size: .66rem;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 600;
        color: var(--gray-500);
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 4px;
    }

    .rd-kpi .k-val {
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--gray-900);
        line-height: 1.25;
        word-break: break-word;
    }

    .rd-kpi .k-note {
        font-size: .72rem;
        font-weight: 600;
        margin-top: 2px;
    }

    .rd-kpi.t-danger {
        border-top-color: var(--rd-red);
    }

    .rd-kpi.t-warning {
        border-top-color: var(--rd-orange);
    }

    .rd-kpi.t-success {
        border-top-color: var(--rd-green);
    }

    .rd-kpi.t-primary {
        border-top-color: var(--primary-navy);
    }

    .rd-kpi.t-muted {
        border-top-color: var(--gray-300);
    }

    .tx-danger {
        color: var(--rd-red) !important;
    }

    .tx-warning {
        color: #D97706 !important;
    }

    .tx-success {
        color: #059669 !important;
    }

    .tx-muted {
        color: var(--gray-500) !important;
    }

    /* ===== Stepper ===== */
    .rd-stepper {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0;
    }

    .rd-step {
        position: relative;
        text-align: center;
        padding: 0 6px;
    }

    .rd-step::before {
        content: '';
        position: absolute;
        top: 17px;
        left: -50%;
        width: 100%;
        height: 3px;
        background: var(--gray-200);
        z-index: 0;
    }

    .rd-step:first-child::before {
        display: none;
    }

    .rd-step.done::before {
        background: var(--rd-green);
    }

    .rd-step.warning::before {
        background: var(--rd-green);
    }

    .rd-step.current::before {
        background: var(--rd-green);
    }

    .rd-dot {
        position: relative;
        z-index: 1;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        margin: 0 auto 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: .85rem;
        background: #fff;
        border: 3px solid var(--gray-300);
        color: var(--gray-500);
    }

    .rd-step.done .rd-dot {
        background: var(--rd-green);
        border-color: var(--rd-green);
        color: #fff;
    }

    .rd-step.current .rd-dot {
        border-color: var(--rd-orange);
        color: #B45309;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, .18);
    }

    .rd-step.warning .rd-dot {
        background: var(--rd-red);
        border-color: var(--rd-red);
        color: #fff;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, .18);
    }

    .rd-step .s-title {
        font-size: .8rem;
        font-weight: 700;
        color: var(--gray-900);
    }

    .rd-step.pending .s-title {
        color: var(--gray-500);
    }

    .rd-step .s-meta {
        font-size: .7rem;
        font-weight: 600;
        color: var(--primary-navy);
        margin-top: 2px;
    }

    .rd-step .s-desc {
        font-size: .7rem;
        color: var(--gray-600);
        line-height: 1.35;
        margin-top: 2px;
    }

    @media (max-width: 800px) {
        .rd-stepper {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .rd-step {
            display: grid;
            grid-template-columns: 36px 1fr;
            gap: 0 12px;
            text-align: left;
            padding: 0 0 12px;
        }

        .rd-step::before {
            top: 36px;
            left: 17px;
            width: 3px;
            height: calc(100% - 28px);
        }

        .rd-step:first-child::before {
            display: none;
        }

        .rd-step:not(:first-child)::before {
            top: -12px;
            height: 12px;
        }

        .rd-dot {
            margin: 0;
            grid-row: 1 / span 3;
        }
    }

    /* ===== Layout 2 kolom ===== */
    .rd-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 1100px) {
        .rd-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ===== Alur ringkasan temuan ===== */
    .rd-flow-item {
        --c: var(--gray-300);
        display: grid;
        grid-template-columns: 24px minmax(0, 1fr);
        gap: 0 12px;
        padding: 14px 0;
        border-bottom: 1px solid var(--gray-100);
    }

    .rd-flow-item:first-child {
        padding-top: 0;
    }

    .rd-flow-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .rd-flow-item.question {
        --c: var(--rd-blue);
    }

    .rd-flow-item.auditee {
        --c: var(--rd-orange);
    }

    .rd-flow-item.auditor {
        --c: var(--primary-navy);
    }

    .rd-flow-item.temuan {
        --c: var(--rd-red);
    }

    .rd-flow-item.rekom {
        --c: var(--rd-green);
    }

    .rd-flow-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--c);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .rd-flow-head {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 5px;
        min-height: 24px;
    }

    .rd-flow-title {
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: var(--c);
    }

    .rd-tag {
        margin-left: auto;
        font-size: .65rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
        background: var(--gray-100);
        color: var(--gray-600);
        white-space: nowrap;
    }

    .rd-tag.auditee {
        background: #FEF3C7;
        color: #92400E;
    }

    .rd-tag.auditor {
        background: #E0E7FF;
        color: #273272;
    }

    .rd-flow-body {
        font-size: .86rem;
        line-height: 1.6;
        color: var(--gray-900);
        word-break: break-word;
    }

    .rd-flow-meta {
        font-size: .7rem;
        color: var(--gray-500);
        margin-top: 3px;
    }

    .rd-empty {
        font-size: .8rem;
        font-style: italic;
        color: #92400E;
    }

    .rd-sub-label {
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 600;
        color: var(--gray-600);
        margin: 12px 0 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .rd-score {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .rd-score.success {
        background: #DCFCE7;
        color: #166534;
    }

    .rd-score.danger {
        background: #FEE2E2;
        color: #991B1B;
    }

    .rd-score.warning {
        background: #FEF3C7;
        color: #92400E;
    }

    .rd-score.info {
        background: #CFFAFE;
        color: #155E75;
    }

    .rd-score.primary {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .rd-score.secondary {
        background: var(--gray-100);
        color: var(--gray-600);
    }

    /* ===== Data grid ===== */
    .rd-data {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 18px;
    }

    .rd-data .full {
        grid-column: 1 / -1;
    }

    @media (max-width: 576px) {
        .rd-data {
            grid-template-columns: 1fr;
        }
    }

    .rd-lbl {
        font-size: .68rem;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .rd-val {
        font-size: .86rem;
        color: var(--gray-900);
        font-weight: 500;
        line-height: 1.4;
        word-break: break-word;
    }

    .rd-hint {
        display: block;
        font-size: .72rem;
        font-weight: 600;
        margin-top: 2px;
    }

    .rd-note {
        border-left: 3px solid var(--gray-300);
        background: var(--gray-50);
        border-radius: 6px;
        padding: 9px 12px;
        font-size: .84rem;
        line-height: 1.55;
        color: var(--gray-700);
        word-break: break-word;
    }

    .rd-note.rtl {
        border-left-color: var(--rd-cyan);
        background: #F0F9FF;
    }

    .rd-note.warn {
        border-left-color: var(--rd-orange);
        background: #FFFBEB;
        color: #92400E;
    }

    .rd-note.ok {
        border-left-color: var(--rd-green);
        background: #F0FDF4;
    }

    /* ===== Berkas bukti (gaya sama dengan detail LHA) ===== */
    .rd-evidence-box {
        background: #e7f3ff;
        border: 1px dashed #0d6efd;
        border-radius: 8px;
        padding: 12px;
    }

    .rd-evidence-box.success {
        background: #F0FDF4;
        border-color: #22C55E;
    }

    .rd-evidence-box.rd-highlight {
        outline: 3px solid #F57E20;
        outline-offset: 3px;
    }

    .rd-evidence-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
        font-size: .78rem;
    }

    .rd-files {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 10px;
    }

    .rd-file-card {
        display: flex;
        gap: 10px;
        align-items: center;
        background: #fff;
        border: 1px solid #cfe2ff;
        border-radius: 8px;
        padding: 8px;
        height: 100%;
    }

    .rd-evidence-box.success .rd-file-card {
        border-color: #BBF7D0;
    }

    .rd-file-card.missing {
        border: 1px dashed #FCA5A5;
        background: #FEF2F2;
    }

    .rd-file-thumb {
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

    .rd-file-thumb.static {
        cursor: default;
    }

    .rd-file-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .rd-file-thumb i {
        font-size: 2rem;
    }

    .rd-file-body {
        min-width: 0;
        flex: 1;
    }

    .rd-file-name {
        font-size: .8rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rd-file-num {
        display: inline-block;
        min-width: 18px;
        text-align: center;
        font-size: .65rem;
        font-weight: 700;
        padding: 1px 5px;
        border-radius: 4px;
        background: var(--gray-500);
        color: #fff;
        margin-right: 5px;
    }

    .rd-file-meta {
        font-size: .68rem;
        color: var(--gray-500);
        margin-top: 1px;
    }

    .rd-file-actions {
        display: flex;
        gap: 6px;
        margin-top: 7px;
    }

    .rd-no-file {
        font-size: .8rem;
        font-style: italic;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .rd-no-file.warn {
        color: #92400E;
    }

    .rd-preview-doc {
        max-height: 75vh;
        overflow: auto;
        background: #f1f3f5;
        text-align: left;
    }

    /* ===== Sidebar ===== */
    .rd-verif {
        background: linear-gradient(135deg, #F0F9FF, #FFFFFF);
        border: 2px solid #BAE6FD;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .rd-verif.closed {
        background: linear-gradient(135deg, #F0FDF4, #FFFFFF);
        border-color: #86EFAC;
    }

    .rd-verif.overdue {
        background: linear-gradient(135deg, #FEF2F2, #FFFFFF);
        border-color: #FCA5A5;
    }

    .rd-verif .v-lbl {
        font-size: .66rem;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .rd-verif .v-status {
        font-size: .88rem;
        font-weight: 700;
        color: var(--primary-navy);
        margin-bottom: 6px;
        display: flex;
        gap: 7px;
        align-items: flex-start;
    }

    .rd-verif .v-note {
        font-size: .76rem;
        color: var(--gray-600);
        line-height: 1.5;
    }

    .rd-verif .v-auditor {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #BAE6FD;
        font-size: .78rem;
        color: var(--gray-700);
        line-height: 1.5;
    }

    .rd-related {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .rd-related a,
    .rd-related .cur {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        border: 1px solid var(--gray-200);
        border-radius: 8px;
        text-decoration: none;
        color: var(--gray-900);
        font-size: .76rem;
        transition: .15s;
    }

    .rd-related a:hover {
        background: var(--gray-50);
        border-color: var(--primary-navy);
    }

    .rd-related .cur {
        background: #EEF2FF;
        border-color: #C7D2FE;
        font-weight: 700;
    }

    .rd-related .code {
        font-weight: 700;
        color: var(--primary-navy);
        white-space: nowrap;
    }

    .rd-related .clause {
        color: var(--gray-500);
        white-space: nowrap;
    }

    .rd-dotr {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .rd-dotr.rendah {
        background: #22C55E;
    }

    .rd-dotr.sedang {
        background: #EAB308;
    }

    .rd-dotr.tinggi {
        background: #F97316;
    }

    .rd-dotr.kritis {
        background: #EF4444;
    }

    .rd-pill {
        margin-left: auto;
        font-size: .64rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .rd-pill.open {
        background: #FEE2E2;
        color: #991B1B;
    }

    .rd-pill.inprogress {
        background: #FEF3C7;
        color: #92400E;
    }

    .rd-pill.overdue {
        background: #FCA5A5;
        color: #7F1D1D;
    }

    .rd-pill.closed {
        background: #DCFCE7;
        color: #166534;
    }

    .rd-bar {
        height: 7px;
        border-radius: 20px;
        background: var(--gray-200);
        overflow: hidden;
        margin: 4px 0 12px;
    }

    .rd-bar>span {
        display: block;
        height: 100%;
        background: var(--rd-green);
        border-radius: 20px;
    }

    #evidenceModal .modal-title {
        font-size: .95rem;
        font-weight: 600;
    }
</style>

<?php
/**
 * Render satu grup berkas bukti (gaya kartu sama seperti detail LHA):
 * thumbnail / ikon, nomor urut, nama, ukuran, tombol Preview (modal) & Unduh.
 * Berkas yang hilang dari server ditandai dan tidak punya tombol.
 */
$renderFiles = static function (array $files, string $group, string $variant = ''): string {
    ob_start(); ?>
    <div class="rd-evidence-box <?= esc($variant, 'attr') ?>" data-evidence-group="<?= esc($group, 'attr') ?>">
        <div class="rd-evidence-head">
            <strong style="color: <?= $variant === 'success' ? '#166534' : '#0d6efd' ?>;">
                <i class="bi bi-paperclip me-1"></i>Berkas (<?= count($files) ?> file)
            </strong>
        </div>
        <div class="rd-files">
            <?php foreach ($files as $f): ?>
                <div class="rd-file-card <?= !empty($f['missing']) ? 'missing' : '' ?>">
                    <?php if (!empty($f['missing'])): ?>
                        <div class="rd-file-thumb static"><i class="bi bi-file-earmark-x text-danger"></i></div>
                    <?php else: ?>
                        <button type="button" class="rd-file-thumb btn-preview-evidence"
                            data-group="<?= esc($group, 'attr') ?>" data-idx="<?= (int) $f['index'] ?>"
                            data-url="<?= esc($f['view_url'], 'attr') ?>" data-dl="<?= esc($f['download_url'], 'attr') ?>"
                            data-name="<?= esc($f['name'], 'attr') ?>" data-ext="<?= esc($f['ext'], 'attr') ?>" title="Preview">
                            <?php if ($f['is_image']): ?>
                                <img src="<?= esc($f['view_url'], 'attr') ?>" alt="<?= esc($f['name'], 'attr') ?>" loading="lazy">
                            <?php else: ?>
                                <i class="bi <?= esc($f['icon'], 'attr') ?> <?= esc($f['color'], 'attr') ?>"></i>
                            <?php endif; ?>
                        </button>
                    <?php endif; ?>

                    <div class="rd-file-body">
                        <div class="rd-file-name" title="<?= esc($f['name'], 'attr') ?>">
                            <span class="rd-file-num"><?= (int) $f['index'] + 1 ?></span><?= esc($f['name']) ?>
                        </div>
                        <?php if (!empty($f['missing'])): ?>
                            <div class="rd-file-meta text-danger">Berkas tidak ditemukan di server</div>
                        <?php else: ?>
                            <?php if ($f['size_label'] !== ''): ?>
                                <div class="rd-file-meta"><?= esc($f['size_label']) ?> &middot; <?= strtoupper(esc($f['ext'])) ?></div>
                            <?php endif; ?>
                            <div class="rd-file-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-preview-evidence"
                                    data-group="<?= esc($group, 'attr') ?>" data-idx="<?= (int) $f['index'] ?>"
                                    data-url="<?= esc($f['view_url'], 'attr') ?>" data-dl="<?= esc($f['download_url'], 'attr') ?>"
                                    data-name="<?= esc($f['name'], 'attr') ?>" data-ext="<?= esc($f['ext'], 'attr') ?>">
                                    <i class="bi bi-eye me-1"></i>Preview
                                </button>
                                <a href="<?= esc($f['download_url'], 'attr') ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-download me-1"></i>Unduh
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php
    return (string) ob_get_clean();
};

// ---- Konfigurasi tampilan per status ----
$statusCfg = match ($rtl['status']) {
    'open'       => ['icon' => 'bi-hourglass-split', 'label' => 'OPEN', 'desc' => 'Menunggu RTL', 'msg' => 'Menunggu Auditee membuat atau mengajukan Rencana Tindak Lanjut (RTL).'],
    'inprogress' => ['icon' => 'bi-arrow-repeat', 'label' => 'IN PROGRESS', 'desc' => 'Sedang diperbaiki', 'msg' => 'RTL telah disetujui. Auditee sedang mengerjakan perbaikan.'],
    'overdue'    => ['icon' => 'bi-exclamation-triangle-fill', 'label' => 'OVERDUE', 'desc' => 'Melebihi deadline', 'msg' => 'Perbaikan melewati target deadline' . ($rtl['rtl_deadline_text'] !== '' ? ' (' . $rtl['rtl_deadline_text'] . ')' : '') . '. Perlu perhatian pimpinan.'],
    'closed'     => ['icon' => 'bi-check-circle-fill', 'label' => 'CLOSED', 'desc' => 'Selesai & terverifikasi', 'msg' => 'Temuan telah selesai dan diverifikasi oleh Auditor.'],
    default      => ['icon' => 'bi-info-circle', 'label' => 'UNKNOWN', 'desc' => 'Status tidak diketahui', 'msg' => 'Status tidak diketahui.'],
};

$riskIcon  = ['kritis' => '🔴', 'tinggi' => '🟠', 'sedang' => '🟡', 'rendah' => '🟢'][$rtl['risiko']] ?? '⚪';
$riskTone  = ['kritis' => 'danger', 'tinggi' => 'danger', 'sedang' => 'warning', 'rendah' => 'success'][$rtl['risiko']] ?? 'muted';
$noBudget  = empty($rtl['rtl_anggaran']);
$jmlBukti  = count($rtl['bukti_files']);
$jmlJawab  = count($rtl['jawaban_files']);
$statusTone = ['open' => 'danger', 'inprogress' => 'warning', 'overdue' => 'danger', 'closed' => 'success'][$rtl['status']] ?? 'muted';
$relTotal  = count($rtl['related']);
$relPct    = $relTotal > 0 ? round(($rtl['related_closed'] / $relTotal) * 100) : 0;
?>

<div class="rd-container">

    <!-- Toolbar -->
    <div class="rd-toolbar">
        <a href="/pimpinan/rtl" class="rd-back"><i class="bi bi-arrow-left"></i> Kembali ke Monitoring Temuan</a>
        <a href="/pimpinan/lha/detail/<?= (int) $rtl['audit_id'] ?>" class="rd-btn-audit" title="Lihat Detail Audit">
            <i class="bi bi-journal-text"></i> Lihat Detail Audit (<?= esc($rtl['lha_kode']) ?>)
        </a>
    </div>

    <!-- Banner status -->
    <div class="rd-banner <?= esc($rtl['status'], 'attr') ?>">
        <i class="bi <?= esc($statusCfg['icon'], 'attr') ?>"></i>
        <div><?= esc($statusCfg['msg']) ?></div>
    </div>

    <!-- Header temuan -->
    <div class="rd-card">
        <div class="rd-header">
            <div>
                <div class="rd-chips">
                    <span class="rd-chip id"><i class="bi bi-hash"></i><?= esc($rtl['id']) ?></span>
                    <span class="rd-chip <?= esc($rtl['risiko'], 'attr') ?>"><?= $riskIcon ?> Risiko <?= esc($rtl['risiko_label']) ?></span>
                    <span class="rd-chip"><i class="bi bi-bookmark"></i>Klausul <?= esc($rtl['clause_code']) ?></span>
                    <span class="rd-chip"><i class="bi bi-diagram-3"></i><?= esc($rtl['sistem']) ?></span>
                    <span class="rd-chip"><i class="bi bi-calendar3"></i><?= esc($rtl['periode']) ?></span>
                </div>
                <h2 class="rd-title"><?= esc($rtl['judul']) ?></h2>
                <div class="rd-sub">
                    Berdasarkan audit: <strong><?= esc($rtl['lha_nama']) ?></strong>
                    <span class="text-muted">&middot;</span> Auditee: <strong><?= esc($rtl['unit']) ?></strong>
                    <span class="text-muted">&middot;</span> Auditor: <strong><?= esc($rtl['auditor_name']) ?></strong>
                </div>
            </div>

            <div class="rd-status-box <?= esc($rtl['status'], 'attr') ?>">
                <i class="bi <?= esc($statusCfg['icon'], 'attr') ?>"></i>
                <div class="lbl"><?= esc($statusCfg['label']) ?></div>
                <div class="dsc"><?= esc($statusCfg['desc']) ?></div>
            </div>
        </div>
    </div>

    <!-- KPI ringkas untuk pimpinan -->
    <div class="rd-kpis">
        <div class="rd-kpi t-<?= $riskTone ?>">
            <div class="k-lbl"><i class="bi bi-shield-exclamation"></i>Tingkat Risiko</div>
            <div class="k-val"><?= esc($rtl['risiko_label']) ?></div>
            <div class="k-note tx-muted">Klausul <?= esc($rtl['clause_code']) ?></div>
        </div>

        <div class="rd-kpi t-<?= $statusTone ?>">
            <div class="k-lbl"><i class="bi bi-activity"></i>Status</div>
            <div class="k-val"><?= esc($rtl['status_label']) ?></div>
            <div class="k-note tx-muted">Tahap <?= (int) $rtl['tahap_aktif'] ?> dari <?= count($rtl['steps']) ?> selesai</div>
        </div>

        <div class="rd-kpi t-<?= $rtl['rtl_deadline_tone'] ?>">
            <div class="k-lbl"><i class="bi bi-calendar-event"></i>Target Deadline</div>
            <div class="k-val"><?= esc($rtl['rtl_deadline']) ?></div>
            <?php if ($rtl['rtl_deadline_text'] !== ''): ?>
                <div class="k-note tx-<?= $rtl['rtl_deadline_tone'] ?>"><?= esc($rtl['rtl_deadline_text']) ?></div>
            <?php endif; ?>
        </div>

        <div class="rd-kpi t-primary">
            <div class="k-lbl"><i class="bi bi-cash-stack"></i>Estimasi Anggaran</div>
            <div class="k-val"><?= $noBudget ? 'Tanpa anggaran' : 'Rp ' . number_format($rtl['rtl_anggaran'], 0, ',', '.') ?></div>
            <div class="k-note tx-muted"><?= $noBudget ? 'Tidak memerlukan anggaran' : 'Diajukan dalam RTL' ?></div>
        </div>

        <div class="rd-kpi t-<?= $jmlBukti > 0 ? 'success' : 'muted' ?>">
            <div class="k-lbl"><i class="bi bi-paperclip"></i>Bukti Perbaikan</div>
            <div class="k-val"><?= $jmlBukti ?> berkas</div>
            <div class="k-note tx-muted"><?= $jmlBukti > 0 ? 'Dapat dipreview & diunduh' : 'Belum diunggah' ?></div>
        </div>
    </div>

    <!-- Timeline penyelesaian -->
    <div class="rd-card">
        <h3 class="rd-card-title"><i class="bi bi-signpost-split"></i>Status & Timeline Penyelesaian</h3>
        <div class="rd-stepper">
            <?php foreach ($rtl['steps'] as $n => $s): ?>
                <div class="rd-step <?= esc($s['state'], 'attr') ?>">
                    <div class="rd-dot">
                        <?php if ($s['state'] === 'done'): ?>
                            <i class="bi bi-check-lg"></i>
                        <?php elseif ($s['state'] === 'warning'): ?>
                            <i class="bi bi-exclamation-lg"></i>
                        <?php else: ?>
                            <?= $n + 1 ?>
                        <?php endif; ?>
                    </div>
                    <div class="s-title"><?= esc($s['title']) ?></div>
                    <?php if ($s['meta'] !== '' && $s['meta'] !== '-'): ?>
                        <div class="s-meta"><?= esc($s['meta']) ?></div>
                    <?php endif; ?>
                    <div class="s-desc"><?= esc($s['desc']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="rd-grid">

        <!-- ================= KOLOM KIRI ================= -->
        <div>

            <!-- Ringkasan Temuan Audit -->
            <div class="rd-card">
                <h3 class="rd-card-title"><i class="bi bi-pin-angle"></i>Ringkasan Temuan Audit</h3>

                <!-- 1. Pertanyaan -->
                <div class="rd-flow-item question">
                    <span class="rd-flow-num">1</span>
                    <div>
                        <div class="rd-flow-head">
                            <span class="rd-flow-title">Pertanyaan Audit</span>
                            <span class="rd-tag">Klausul <?= esc($rtl['clause_code']) ?></span>
                        </div>
                        <div class="rd-flow-body"><?= nl2br(esc($rtl['question_text'])) ?></div>
                    </div>
                </div>

                <!-- 2. Jawaban Auditee + bukti -->
                <div class="rd-flow-item auditee">
                    <span class="rd-flow-num">2</span>
                    <div>
                        <div class="rd-flow-head">
                            <span class="rd-flow-title">Jawaban Auditee</span>
                            <span class="rd-tag auditee">Diisi oleh Auditee</span>
                        </div>
                        <div class="rd-flow-body">
                            <?php if ($rtl['jawaban_auditee'] !== ''): ?>
                                <?= nl2br(esc($rtl['jawaban_auditee'])) ?>
                            <?php else: ?>
                                <div class="rd-empty"><i class="bi bi-exclamation-triangle me-1"></i>Auditee tidak mengisi jawaban untuk pertanyaan ini.</div>
                            <?php endif; ?>
                        </div>
                        <?php if ($rtl['jawaban_at'] !== '-'): ?>
                            <div class="rd-flow-meta"><i class="bi bi-clock me-1"></i>Dijawab <?= esc($rtl['jawaban_at']) ?></div>
                        <?php endif; ?>

                        <div class="rd-sub-label"><i class="bi bi-paperclip"></i>Bukti yang dikirim Auditee
                            <?php if ($rtl['jawaban_upload_at'] !== '-' && $jmlJawab > 0): ?>
                                <span style="text-transform:none;letter-spacing:0;font-weight:500;">&middot; diunggah <?= esc($rtl['jawaban_upload_at']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($jmlJawab > 0): ?>
                            <?= $renderFiles($rtl['jawaban_files'], 'jawaban') ?>
                        <?php else: ?>
                            <div class="rd-no-file warn"><i class="bi bi-exclamation-triangle"></i>Auditee tidak mengunggah bukti pendukung.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 3. Penilaian & Catatan Auditor -->
                <div class="rd-flow-item auditor">
                    <span class="rd-flow-num">3</span>
                    <div>
                        <div class="rd-flow-head">
                            <span class="rd-flow-title">Penilaian &amp; Catatan Auditor</span>
                            <span class="rd-tag auditor">Diisi oleh Auditor</span>
                        </div>
                        <div class="rd-lbl"><?= esc($rtl['penilaian']['jenis']) ?></div>
                        <div class="rd-score <?= esc($rtl['penilaian']['tone'], 'attr') ?>"><?= esc($rtl['penilaian']['label']) ?></div>
                        <div class="rd-flow-body">
                            <?php if ($rtl['catatan_penilaian'] !== ''): ?>
                                <?= nl2br(esc($rtl['catatan_penilaian'])) ?>
                            <?php else: ?>
                                <div class="rd-empty"><i class="bi bi-exclamation-triangle me-1"></i>Auditor tidak mengisi catatan penilaian.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 4. Deskripsi Temuan -->
                <div class="rd-flow-item temuan">
                    <span class="rd-flow-num">4</span>
                    <div>
                        <div class="rd-flow-head">
                            <span class="rd-flow-title">Deskripsi Temuan (Masalah)</span>
                            <span class="rd-tag auditor">Diisi oleh Auditor</span>
                        </div>
                        <div class="rd-flow-body">
                            <?php if ($rtl['deskripsi'] !== ''): ?>
                                <?= nl2br(esc($rtl['deskripsi'])) ?>
                            <?php else: ?>
                                <div class="rd-empty"><i class="bi bi-exclamation-triangle me-1"></i>Auditor tidak mengisi deskripsi temuan.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 5. Rekomendasi -->
                <div class="rd-flow-item rekom">
                    <span class="rd-flow-num">5</span>
                    <div>
                        <div class="rd-flow-head">
                            <span class="rd-flow-title">Rekomendasi Perbaikan</span>
                            <span class="rd-tag auditor">Diisi oleh Auditor</span>
                        </div>
                        <div class="rd-flow-body">
                            <?php if ($rtl['rekomendasi'] !== ''): ?>
                                <?= nl2br(esc($rtl['rekomendasi'])) ?>
                            <?php else: ?>
                                <div class="rd-empty"><i class="bi bi-exclamation-triangle me-1"></i>Auditor tidak mengisi rekomendasi perbaikan.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Komitmen & Target -->
            <div class="rd-card">
                <h3 class="rd-card-title"><i class="bi bi-bullseye"></i>Komitmen &amp; Target Auditee (RTL)</h3>
                <div class="rd-data">
                    <div>
                        <div class="rd-lbl">Unit Kerja PIC</div>
                        <div class="rd-val"><?= esc($rtl['unit']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Framework</div>
                        <div class="rd-val"><?= esc($rtl['sistem']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Target Deadline</div>
                        <div class="rd-val tx-<?= $rtl['rtl_deadline_tone'] ?>"><?= esc($rtl['rtl_deadline']) ?></div>
                        <?php if ($rtl['rtl_deadline_text'] !== ''): ?>
                            <span class="rd-hint tx-<?= $rtl['rtl_deadline_tone'] ?>"><i class="bi bi-alarm me-1"></i><?= esc($rtl['rtl_deadline_text']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="rd-lbl">Estimasi Anggaran</div>
                        <div class="rd-val">
                            <?php if ($noBudget): ?>
                                <em>Tidak memerlukan anggaran</em>
                            <?php else: ?>
                                <strong>Rp <?= number_format($rtl['rtl_anggaran'], 0, ',', '.') ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="full">
                        <div class="rd-lbl">Rencana Aksi (RTL)</div>
                        <?php if ($rtl['rtl_description'] !== ''): ?>
                            <div class="rd-note rtl"><?= nl2br(esc($rtl['rtl_description'])) ?></div>
                        <?php else: ?>
                            <div class="rd-note warn"><i class="bi bi-exclamation-triangle me-1"></i>Belum ada RTL &mdash; Auditee belum membuat RTL.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Hasil Perbaikan & Bukti RTL -->
            <div class="rd-card">
                <h3 class="rd-card-title">
                    <i class="bi bi-patch-check"></i>Hasil Perbaikan &amp; Bukti RTL
                    <span class="rd-count"><?= $jmlBukti ?> berkas</span>
                </h3>

                <?php if ($jmlBukti > 0): ?>
                    <?= $renderFiles($rtl['bukti_files'], 'perbaikan', 'success') ?>
                <?php else: ?>
                    <div class="rd-no-file">
                        <i class="bi bi-folder2-open"></i>
                        <?= $rtl['status'] === 'closed' ? 'Tidak ada berkas bukti.' : 'Belum ada bukti perbaikan yang diunggah Auditee.' ?>
                    </div>
                <?php endif; ?>

                <?php if ($rtl['catatan_verifikasi'] !== ''): ?>
                    <div class="rd-sub-label"><i class="bi bi-chat-left-text"></i>Catatan Auditor atas Perbaikan</div>
                    <div class="rd-note ok"><?= nl2br(esc($rtl['catatan_verifikasi'])) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= KOLOM KANAN ================= -->
        <div>

            <!-- Status verifikasi -->
            <div class="rd-verif <?= $rtl['status'] === 'closed' ? 'closed' : ($rtl['status'] === 'overdue' ? 'overdue' : '') ?>">
                <div class="v-lbl">Status Verifikasi SPI</div>
                <div class="v-status"><i class="bi bi-search"></i><span><?= esc($rtl['status_verifikasi']) ?></span></div>
                <div class="v-note"><?= $rtl['status_verifikasi_note'] ?></div>
                <?php if ($rtl['catatan_verifikasi'] !== ''): ?>
                    <div class="v-auditor"><strong>Catatan Auditor:</strong> <?= esc($rtl['catatan_verifikasi']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Informasi audit -->
            <div class="rd-card">
                <h3 class="rd-card-title"><i class="bi bi-info-circle"></i>Informasi Audit</h3>
                <div class="rd-data">
                    <div class="full">
                        <div class="rd-lbl">Judul Audit</div>
                        <div class="rd-val"><?= esc($rtl['lha_nama']) ?> <span class="text-muted" style="font-weight:500;">(<?= esc($rtl['lha_kode']) ?>)</span></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Auditee</div>
                        <div class="rd-val"><i class="bi bi-building me-1"></i><?= esc($rtl['unit']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Auditor</div>
                        <div class="rd-val"><i class="bi bi-person me-1"></i><?= esc($rtl['auditor_name']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Periode</div>
                        <div class="rd-val"><i class="bi bi-calendar3 me-1"></i><?= esc($rtl['periode']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Status Audit</div>
                        <div class="rd-val"><?= esc($rtl['audit_status']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Audit Dimulai</div>
                        <div class="rd-val"><?= esc($rtl['audit_created_at']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Batas Waktu Audit</div>
                        <div class="rd-val"><?= esc($rtl['audit_deadline']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Tanggal Temuan</div>
                        <div class="rd-val"><i class="bi bi-calendar-plus me-1"></i><?= esc($rtl['created_at']) ?></div>
                    </div>
                    <div>
                        <div class="rd-lbl">Terakhir Diperbarui</div>
                        <div class="rd-val"><?= esc($rtl['updated_at']) ?></div>
                    </div>
                    <?php if (!empty($rtl['revisi_sent_at'])): ?>
                        <div>
                            <div class="rd-lbl">Revisi Dikirim</div>
                            <div class="rd-val"><?= esc($rtl['revisi_sent_at']) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($rtl['closed_at'])): ?>
                        <div>
                            <div class="rd-lbl">Tanggal Ditutup</div>
                            <div class="rd-val tx-success"><i class="bi bi-check-circle me-1"></i><?= esc($rtl['closed_at']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Temuan lain pada audit ini -->
            <div class="rd-card">
                <h3 class="rd-card-title">
                    <i class="bi bi-list-check"></i>Temuan pada Audit Ini
                    <span class="rd-count"><?= $rtl['related_closed'] ?>/<?= $relTotal ?> Closed</span>
                </h3>
                <div class="rd-bar" title="<?= $relPct ?>% temuan Closed"><span style="width: <?= $relPct ?>%"></span></div>
                <div class="rd-related">
                    <?php foreach ($rtl['related'] as $r): ?>
                        <?php if ($r['current']): ?>
                            <div class="cur">
                                <span class="rd-dotr <?= esc($r['risiko'], 'attr') ?>" title="Risiko <?= esc($r['risiko_label'], 'attr') ?>"></span>
                                <span class="code"><?= esc($r['kode']) ?></span>
                                <span class="clause"><?= esc($r['klausul']) ?></span>
                                <span class="rd-pill <?= esc($r['status'], 'attr') ?>"><?= esc($r['status_label']) ?></span>
                            </div>
                        <?php else: ?>
                            <a href="/pimpinan/rtl/detail/<?= esc($r['kode'], 'url') ?>">
                                <span class="rd-dotr <?= esc($r['risiko'], 'attr') ?>" title="Risiko <?= esc($r['risiko_label'], 'attr') ?>"></span>
                                <span class="code"><?= esc($r['kode']) ?></span>
                                <span class="clause"><?= esc($r['klausul']) ?></span>
                                <span class="rd-pill <?= esc($r['status'], 'attr') ?>"><?= esc($r['status_label']) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Bukti (semua jenis file, sama seperti detail LHA) -->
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
                    pre.className = 'rd-preview-doc p-3 text-start';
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
                        box.className = 'rd-preview-doc';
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
                        box.className = 'rd-preview-doc p-2';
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
            if (btn) openPreview(btn);
        });

        // Kosongkan modal saat ditutup (menghentikan PDF & membebaskan memori)
        document.getElementById('evidenceModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('evidenceModalBody').innerHTML = '';
        });

        // Dari Log Aktivitas (?preview=jawaban|perbaikan[&i=NOMOR_FILE]): langsung buka preview bukti terkait.
        document.addEventListener('DOMContentLoaded', function() {
            var qs = new URLSearchParams(window.location.search);
            var grup = qs.get('preview');
            if (grup !== 'jawaban' && grup !== 'perbaikan') return;
            var idx = /^\d+$/.test(qs.get('i') || '') ? qs.get('i') : '0';

            var kotak = document.querySelector('[data-evidence-group="' + grup + '"]');
            if (kotak) {
                kotak.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                kotak.classList.add('rd-highlight');
            }
            var tombol = document.querySelector('button.btn-preview-evidence[data-group="' + grup + '"][data-idx="' + idx + '"]');
            if (tombol) tombol.click();
        });
    })();
</script>

<?= $this->endSection() ?>