@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    :root {
        --mds-navy: #1c2a3a;
        --mds-navy-soft: #26394e;
        --mds-blue: #0284c7;
        --mds-blue-dark: #0369a1;
        --mds-blue-soft: #e0f2fe;
        --mds-bg: #f1f5f9;
        --mds-surface: #ffffff;
        --mds-surface-2: #f8fafc;
        --mds-border: #e2e8f0;
        --mds-text: #0f172a;
        --mds-muted: #64748b;
        --mds-card-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        --mds-panel-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    html[data-theme="dark"],
    html.dark,
    body.dark,
    body.dark-mode,
    [data-bs-theme="dark"] {
        --mds-navy: #e6f0f8;
        --mds-navy-soft: #26394e;
        --mds-blue: #38bdf8;
        --mds-blue-dark: #7dd3fc;
        --mds-blue-soft: rgba(56, 189, 248, 0.16);
        --mds-bg: #101924;
        --mds-surface: #172433;
        --mds-surface-2: #1e2f42;
        --mds-border: rgba(125, 211, 252, 0.16);
        --mds-text: #e6f0f8;
        --mds-muted: #9ab0c6;
        --mds-card-shadow: 0 8px 22px rgba(7, 13, 21, 0.35);
        --mds-panel-shadow: 0 12px 30px rgba(7, 13, 21, 0.42);
    }

    @keyframes mdsFadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes mdsBackdropIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes mdsBackdropOut {
        from { opacity: 1; }
        to   { opacity: 0; }
    }
    @keyframes mdsGenieIn {
        0% {
            opacity: 0;
            transform: translate(var(--genie-tx, 0px), var(--genie-ty, 120px))
                       scale(var(--genie-sx, 0.22), var(--genie-sy, 0.14))
                       skewX(var(--genie-skew, 8deg));
            clip-path: polygon(18% 100%, 82% 100%, 96% 78%, 4% 78%);
            filter: blur(2px);
        }
        58% {
            opacity: 1;
            clip-path: polygon(2% 100%, 98% 100%, 100% 0%, 0% 0%);
            filter: blur(0px);
        }
        100% {
            opacity: 1;
            transform: translate(0px, 0px) scale(1, 1) skewX(0deg);
            clip-path: polygon(0% 100%, 100% 100%, 100% 0%, 0% 0%);
            filter: blur(0px);
        }
    }
    @keyframes mdsGenieOut {
        0% {
            opacity: 1;
            transform: translate(0px, 0px) scale(1, 1) skewX(0deg);
            clip-path: polygon(0% 100%, 100% 100%, 100% 0%, 0% 0%);
            filter: blur(0px);
        }
        45% {
            opacity: 0.92;
            clip-path: polygon(8% 100%, 92% 100%, 100% 18%, 0% 18%);
        }
        100% {
            opacity: 0;
            transform: translate(var(--genie-tx, 0px), var(--genie-ty, 120px))
                       scale(var(--genie-sx, 0.18), var(--genie-sy, 0.1))
                       skewX(calc(var(--genie-skew, 8deg) * -1));
            clip-path: polygon(32% 100%, 68% 100%, 86% 84%, 14% 84%);
            filter: blur(2.5px);
        }
    }
    @keyframes mdsPulseRing {
        0%   { transform: scale(0.92); opacity: 0.7; }
        70%  { transform: scale(1.26); opacity: 0; }
        100% { transform: scale(1.26); opacity: 0; }
    }

    .mds-void-wrap {
        flex: 1;
        height: 100%;
        width: 100%;
        min-width: 0;
        padding: 20px 26px 24px;
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 15px;
        box-sizing: border-box;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .num { font-variant-numeric: tabular-nums; }

    /* Header */
    .mds-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .mds-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .mds-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25);
        flex-shrink: 0;
    }
    .mds-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .mds-subtitle {
        font-size: 12px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }
    .mds-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .mds-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .mds-btn-primary:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32); }

    .mds-btn-secondary {
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        text-decoration: none;
        padding: 9px 15px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.16s ease;
    }
    .mds-btn-secondary:hover { background: var(--mds-surface-2); border-color: rgba(148, 163, 184, 0.55); }

    /* KPI Strip */
    .mds-kpi-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr 1fr 1fr;
        gap: 14px;
        flex-shrink: 0;
    }
    .mds-kpi-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 15px 18px;
        box-shadow: var(--mds-card-shadow);
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.24s ease, box-shadow 0.24s ease;
    }
    .mds-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08); }
    .mds-kpi-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .mds-kpi-card.accent-emerald { border-top: 3px solid #10b981; }
    .mds-kpi-card.accent-rose    { border-top: 3px solid #ef4444; }
    .mds-kpi-card.accent-blue    { border-top: 3px solid var(--mds-blue); }

    .mds-kpi-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--mds-muted);
    }
    .mds-kpi-card.is-hero .mds-kpi-top { color: rgba(255, 255, 255, 0.85); }
    .mds-kpi-val { font-size: 23px; font-weight: 800; color: var(--mds-navy); margin: 8px 0 3px; }
    .mds-kpi-card.is-hero .mds-kpi-val { color: #ffffff; }
    .mds-kpi-sub { font-size: 11px; color: var(--mds-muted); }
    .mds-kpi-card.is-hero .mds-kpi-sub { color: rgba(255, 255, 255, 0.82); }

    /* Panel */
    .mds-panel {
        flex: 1;
        min-height: 0;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
    }
    .mds-panel-head {
        padding: 15px 20px;
        border-bottom: 1px solid var(--mds-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: var(--mds-surface-2);
        flex-shrink: 0;
    }
    .mds-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .mds-search-wrap { position: relative; display: flex; align-items: center; }
    .mds-search-wrap i { position: absolute; left: 12px; font-size: 12px; color: var(--mds-muted); }
    .mds-input, .mds-select {
        height: 38px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .mds-input { padding: 0 12px 0 34px; width: 245px; }
    .mds-select { padding: 0 12px; cursor: pointer; font-weight: 600; color: var(--mds-navy); }
    .mds-input:focus, .mds-select:focus {
        border-color: var(--mds-blue);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
    }

    /* Feed — Scrollbar abu polos */
    .mds-list {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .mds-list,
    html.dark .mds-list,
    body.dark .mds-list,
    body.dark-mode .mds-list {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .mds-list::-webkit-scrollbar { width: 7px; }
    .mds-list::-webkit-scrollbar-track { background: transparent; }
    .mds-list::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .mds-list::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .mds-list::-webkit-scrollbar-thumb,
    html.dark .mds-list::-webkit-scrollbar-thumb,
    body.dark .mds-list::-webkit-scrollbar-thumb,
    body.dark-mode .mds-list::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    .mds-req-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-left: 4px solid #f97316;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        gap: 11px;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .mds-req-card:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08); }
    .mds-req-card.status-approved { border-left-color: #10b981; opacity: 0.92; }
    .mds-req-card.status-rejected { border-left-color: #64748b; opacity: 0.92; }

    .mds-req-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
    .mds-id-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10.5px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        color: var(--mds-muted);
        padding: 2px 7px;
        border-radius: 6px;
        font-weight: 600;
    }
    .badge-mds {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-pending  { background: rgba(249, 115, 22, 0.14); color: #c2410c; border: 1px solid rgba(249, 115, 22, 0.32); }
    .badge-approved { background: rgba(16, 185, 129, 0.16); color: #15803d; }
    .badge-rejected { background: var(--mds-surface-2); color: var(--mds-muted); border: 1px solid var(--mds-border); }

    html[data-theme="dark"] .badge-pending, html.dark .badge-pending, body.dark .badge-pending, body.dark-mode .badge-pending { color: #fdba74; }
    html[data-theme="dark"] .badge-approved, html.dark .badge-approved, body.dark .badge-approved, body.dark-mode .badge-approved { color: #6ee7b7; }

    .mds-reason-box {
        background: rgba(249, 115, 22, 0.08);
        border: 1px solid rgba(249, 115, 22, 0.28);
        color: #9a3412;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 12px;
        line-height: 1.5;
    }
    html[data-theme="dark"] .mds-reason-box, html.dark .mds-reason-box, body.dark .mds-reason-box, body.dark-mode .mds-reason-box {
        color: #fed7aa;
    }

    .mds-items-box {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 10px;
        padding: 9px 13px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        font-size: 12px;
    }
    .mds-item-row { display: flex; justify-content: space-between; gap: 10px; color: var(--mds-text); }

    .mds-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .btn-approve {
        height: 35px;
        padding: 0 14px;
        border-radius: 9px;
        border: none;
        background: #059669;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
        transition: background 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-approve:hover { background: #047857; transform: translateY(-1px); box-shadow: 0 6px 14px rgba(5, 150, 105, 0.25); }
    .btn-approve-confirm {
        height: 37px;
        padding: 0 16px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #047857 0%, #10b981 100%);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-family: inherit;
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.28);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-approve-confirm:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(16, 185, 129, 0.36); }
    .btn-reject {
        height: 35px;
        padding: 0 14px;
        border-radius: 9px;
        border: 1px solid rgba(239, 68, 68, 0.3);
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
        transition: all 0.15s ease;
    }
    .btn-reject:hover { background: #dc2626; color: #ffffff; border-color: #dc2626; }
    html[data-theme="dark"] .btn-reject, html.dark .btn-reject, body.dark .btn-reject, body.dark-mode .btn-reject { color: #fecaca; }

    /* Modal Genie */
    .mds-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 18, 28, 0.62);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }
    .mds-modal-backdrop.is-open { display: flex; animation: mdsBackdropIn 0.24s ease forwards; }
    .mds-modal-backdrop.is-closing { display: flex; animation: mdsBackdropOut 0.28s ease forwards; pointer-events: none; }
    .mds-modal-card {
        width: 100%;
        max-width: 430px;
        background: var(--mds-surface);
        border-radius: 18px;
        border: 1px solid var(--mds-border);
        box-shadow: 0 28px 60px rgba(7, 13, 21, 0.45);
        overflow: hidden;
        transform-origin: center bottom;
    }
    .mds-modal-backdrop.is-open .mds-modal-card { animation: mdsGenieIn 0.42s cubic-bezier(0.19, 1, 0.22, 1) forwards; }
    .mds-modal-backdrop.is-closing .mds-modal-card { animation: mdsGenieOut 0.34s cubic-bezier(0.36, 0, 0.66, -0.56) forwards; }
    .mds-modal-head {
        padding: 15px 18px;
        background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mds-modal-head.is-emerald {
        background: linear-gradient(135deg, #1c2a3a 0%, #047857 62%, #10b981 100%);
    }
    .mds-modal-head h5 { font-size: 14px; font-weight: 700; margin: 0; display: inline-flex; align-items: center; gap: 8px; }
    .mds-modal-close { background: none; border: none; color: #fff; font-size: 16px; cursor: pointer; }
    .mds-modal-body { padding: 20px; font-size: 12.5px; color: var(--mds-muted); }
    .mds-modal-textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        color: var(--mds-text);
        font-size: 12px;
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .mds-modal-textarea:focus {
        border-color: var(--mds-blue);
        background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
    }
    .mds-modal-foot {
        padding: 12px 20px;
        background: var(--mds-surface-2);
        border-top: 1px solid var(--mds-border);
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    /* Custom Confirm Hero */
    .mds-confirm-hero { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
    .mds-confirm-ring {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 15px;
        background: rgba(16, 185, 129, 0.14);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }
    .mds-confirm-ring::after {
        content: "";
        position: absolute;
        inset: -3px;
        border-radius: 17px;
        border: 2px solid rgba(16, 185, 129, 0.45);
        animation: mdsPulseRing 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        pointer-events: none;
    }
    .mds-meta-grid {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 12px;
        padding: 11px 14px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 12px;
    }
    .mds-meta-lbl { font-size: 10px; text-transform: uppercase; letter-spacing: 0.04em; color: var(--mds-muted); font-weight: 700; }
    .mds-meta-val { font-size: 12.5px; font-weight: 700; color: var(--mds-navy); margin-top: 2px; }
    .mds-impact-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 11.5px;
        color: var(--mds-text);
    }
    .mds-impact-list li { display: flex; align-items: center; gap: 8px; }
    .mds-impact-list i { color: #10b981; font-size: 12px; }

    @media (max-width: 1024px) { .mds-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 768px) {
        .mds-void-wrap { height: auto; overflow: visible; padding: 12px 10px 28px; }
        .mds-kpi-grid { grid-template-columns: minmax(0, 1fr); }
        .mds-toolbar, .mds-search-wrap, .mds-input, .mds-select { width: 100%; }
    }
</style>
@endsection

@section('content')
@php
    $reqsCol = collect($voidRequests ?? []);
    $pendingCol = $reqsCol->where('status', 'pending');
    $approvedToday = $reqsCol->where('status', 'approved')->filter(fn($r) => optional($r->reviewed_at)->isToday())->count();
    $rejectedToday = $reqsCol->where('status', 'rejected')->filter(fn($r) => optional($r->reviewed_at)->isToday())->count();
    $pendingNominal = $pendingCol->sum(fn($r) => (float) ($r->order->total_amount ?? 0));
@endphp

<div class="mds-void-wrap">
    <header class="mds-header">
        <div class="mds-header-left">
            <div class="mds-header-icon">
                <i class="fa-solid fa-file-shield"></i>
            </div>
            <div>
                <h1 class="mds-title">Persetujuan Void Transaksi</h1>
                <p class="mds-subtitle">Verifikasi pengajuan pembatalan order dari kasir sebelum stok &amp; utang di-rollback</p>
            </div>
        </div>

        <div class="mds-header-actions">
            @if(\Illuminate\Support\Facades\Route::has('cashier.summary'))
                <a href="{{ route('cashier.summary') }}" class="mds-btn-secondary">
                    <i class="fa-solid fa-clock-rotate-left"></i> Ringkasan Shift
                </a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="mds-btn-primary">
                    <i class="fa-solid fa-arrow-left"></i> Dashboard Admin
                </a>
            @endif
        </div>
    </header>

    <section class="mds-kpi-grid">
        <div class="mds-kpi-card is-hero">
            <div class="mds-kpi-top">
                <span>Menunggu Persetujuan</span>
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div class="mds-kpi-val num">{{ $pendingCol->count() }} Ajuan</div>
            <div class="mds-kpi-sub num">Nominal pending: Rp {{ number_format($pendingNominal, 0, ',', '.') }}</div>
        </div>

        <div class="mds-kpi-card accent-emerald">
            <div class="mds-kpi-top"><span>Disetujui Hari Ini</span><i class="fa-solid fa-circle-check" style="color:#10b981;"></i></div>
            <div class="mds-kpi-val num">{{ $approvedToday }}</div>
            <div class="mds-kpi-sub">Stok &amp; bon dikembalikan</div>
        </div>

        <div class="mds-kpi-card accent-rose">
            <div class="mds-kpi-top"><span>Ditolak Hari Ini</span><i class="fa-solid fa-circle-xmark" style="color:#ef4444;"></i></div>
            <div class="mds-kpi-val num">{{ $rejectedToday }}</div>
            <div class="mds-kpi-sub">Transaksi tetap valid</div>
        </div>

        <div class="mds-kpi-card accent-blue">
            <div class="mds-kpi-top"><span>Total Riwayat</span><i class="fa-solid fa-clipboard-check" style="color:var(--mds-blue);"></i></div>
            <div class="mds-kpi-val num">{{ $reqsCol->count() }}</div>
            <div class="mds-kpi-sub">Tercatat di audit trail</div>
        </div>
    </section>

    <section class="mds-panel">
        <div class="mds-panel-head">
            <div>
                <h3 style="font-size:14.5px;font-weight:700;color:var(--mds-navy);margin:0;">Antrean &amp; Riwayat Pengajuan Void</h3>
                <span style="font-size:11px;color:var(--mds-muted);">Setiap keputusan tercatat otomatis di Activity Logs</span>
            </div>

            <div class="mds-toolbar">
                <div class="mds-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="voidSearchInput" oninput="filterVoidRequests()" placeholder="Cari order, kasir, pelanggan..." class="mds-input">
                </div>
                <select id="voidStatusFilter" onchange="filterVoidRequests()" class="mds-select">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <div class="mds-list" id="voidRequestsList">
            @forelse($reqsCol as $req)
                @php
                    $order = $req->order;
                    $status = $req->status ?? 'pending';
                    $orderFormattedTotal = 'Rp ' . number_format($order->total_amount ?? 0, 0, ',', '.');
                @endphp
                <article class="mds-req-card void-req-card status-{{ $status }}"
                    data-search="{{ strtolower(($order->id ?? '') . ' ' . ($req->requester->name ?? '') . ' ' . ($order->user->name ?? '') . ' ' . $req->reason) }}"
                    data-status="{{ $status }}">

                    <div class="mds-req-top">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <span style="font-size:14px;font-weight:700;color:var(--mds-navy);">
                                    {{ $order->user->name ?? 'Pelanggan Umum' }}
                                </span>
                                <span class="mds-id-chip">Order #{{ $req->order_id }}</span>
                                <span class="mds-id-chip">Req {{ $req->id }}</span>

                                @if($status === 'pending')
                                    <span class="badge-mds badge-pending"><i class="fa-solid fa-hourglass-half"></i> Menunggu</span>
                                @elseif($status === 'approved')
                                    <span class="badge-mds badge-approved"><i class="fa-solid fa-circle-check"></i> Disetujui</span>
                                @else
                                    <span class="badge-mds badge-rejected"><i class="fa-solid fa-circle-xmark"></i> Ditolak</span>
                                @endif
                            </div>
                            <div style="font-size:11.5px;color:var(--mds-muted);margin-top:4px;">
                                Diajukan oleh <strong style="color:var(--mds-text);">{{ $req->requester->name ?? '-' }}</strong> &bull;
                                <span class="num">{{ optional($req->created_at)->format('d/m/Y H:i') }} WIB</span>
                                @if($order)
                                    &bull; Metode: <strong style="text-transform:uppercase;color:var(--mds-text);">{{ $order->payment_method }}</strong>
                                @endif
                            </div>
                        </div>

                        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                            <div style="text-align:right;">
                                <div class="num" style="font-size:16px;font-weight:800;color:var(--mds-blue);">
                                    {{ $orderFormattedTotal }}
                                </div>
                                <div style="font-size:10px;color:var(--mds-muted);">Nilai Order</div>
                            </div>

                            @if($status === 'pending')
                                <div class="mds-actions">
                                    <button type="button" class="btn-approve"
                                        onclick="openApproveModal('{{ $req->id }}', '{{ $req->order_id }}', '{{ e($req->requester->name ?? '-') }}', '{{ $orderFormattedTotal }}', this)">
                                        <i class="fa-solid fa-check-double"></i> Setujui
                                    </button>
                                    <button type="button" class="btn-reject" onclick="openRejectModal('{{ $req->id }}', this)">
                                        <i class="fa-solid fa-circle-xmark"></i> Tolak
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mds-reason-box">
                        <strong>Alasan Kasir:</strong> {{ $req->reason }}
                    </div>

                    @if($order && $order->orderItems && $order->orderItems->count())
                        <div class="mds-items-box">
                            @foreach($order->orderItems as $item)
                                <div class="mds-item-row">
                                    <span>{{ $item->product->name ?? 'Produk Dihapus' }} <small style="color:var(--mds-muted);">&times; {{ $item->quantity }}</small></span>
                                    <strong class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($status !== 'pending')
                        <div style="font-size:11.5px;color:var(--mds-muted);">
                            Diproses oleh <strong style="color:var(--mds-text);">{{ $req->reviewer->name ?? '-' }}</strong>
                            ({{ optional($req->reviewed_at)->format('d/m/Y H:i') }} WIB)
                            @if(!empty($req->review_note))
                                &mdash; Catatan: <strong style="color:var(--mds-text);">{{ $req->review_note }}</strong>
                            @endif
                        </div>
                    @endif
                </article>

                @if($status === 'pending')
                    <div id="rejectModal-{{ $req->id }}" class="mds-modal-backdrop">
                        <div class="mds-modal-card">
                            <form action="{{ route('admin.void-requests.reject', $req->id) }}" method="POST">
                                @csrf
                                <div class="mds-modal-head">
                                    <h5><i class="fa-solid fa-circle-xmark"></i> Tolak Pengajuan Void</h5>
                                    <button type="button" class="mds-modal-close" onclick="closeRejectModal('{{ $req->id }}')">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <div class="mds-modal-body">
                                    <p style="margin:0 0 12px;color:var(--mds-text);">
                                        Tolak pengajuan void untuk order <strong class="mds-id-chip">#{{ $req->order_id }}</strong> dari kasir <strong>{{ $req->requester->name ?? '-' }}</strong>.
                                    </p>
                                    <label style="font-size:11.5px;font-weight:700;color:var(--mds-navy);display:block;margin-bottom:6px;">
                                        Catatan / Alasan Penolakan:
                                    </label>
                                    <textarea name="review_note" rows="3" required minlength="5" maxlength="500"
                                        placeholder="Contoh: Barang sudah diserahkan ke pelanggan dan pembayaran QRIS masuk..."
                                        class="mds-modal-textarea"></textarea>
                                </div>
                                <div class="mds-modal-foot">
                                    <button type="button" class="mds-btn-secondary" onclick="closeRejectModal('{{ $req->id }}')">Batal</button>
                                    <button type="submit" class="btn-reject" style="background:#dc2626;color:#fff;border:none;">Konfirmasi Tolak</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @empty
                <div style="text-align:center;padding:48px 20px;color:var(--mds-muted);">
                    <i class="fa-solid fa-inbox" style="font-size:32px;margin-bottom:10px;display:block;opacity:0.65;"></i>
                    <strong style="color:var(--mds-navy);display:block;margin-bottom:4px;">Belum ada pengajuan void</strong>
                    Semua permintaan pembatalan transaksi dari kasir akan tampil di sini.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@section('modals')
<div id="approveVoidConfirmModal" class="mds-modal-backdrop"
    data-action-template="{{ route('admin.void-requests.approve', '__ID__') }}">
    <div class="mds-modal-card">
        <form id="approveVoidConfirmForm" method="POST" action="">
            @csrf
            <div class="mds-modal-head is-emerald">
                <h5><i class="fa-solid fa-shield-check"></i> Konfirmasi Persetujuan Void</h5>
                <button type="button" class="mds-modal-close" onclick="closeApproveModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="mds-modal-body">
                <div class="mds-confirm-hero">
                    <div class="mds-confirm-ring">
                        <i class="fa-solid fa-rotate-left"></i>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:800;color:var(--mds-navy);">Setujui Pembatalan Order?</div>
                        <div style="font-size:11.5px;color:var(--mds-muted);margin-top:2px;">Tindakan ini final dan akan memperbarui data transaksi.</div>
                    </div>
                </div>

                <div class="mds-meta-grid">
                    <div>
                        <div class="mds-meta-lbl">ID Order</div>
                        <div class="mds-meta-val mds-id-chip" id="approveOrderId" style="display:inline-block;">-</div>
                    </div>
                    <div>
                        <div class="mds-meta-lbl">Nominal</div>
                        <div class="mds-meta-val num" id="approveOrderAmount" style="color:#10b981;">Rp 0</div>
                    </div>
                    <div style="grid-column: span 2;">
                        <div class="mds-meta-lbl">Diajukan Oleh Kasir</div>
                        <div class="mds-meta-val" id="approveRequesterName">-</div>
                    </div>
                </div>

                <ul class="mds-impact-list">
                    <li><i class="fa-solid fa-circle-check"></i> Stok produk terkait akan dikembalikan otomatis.</li>
                    <li><i class="fa-solid fa-circle-check"></i> Saldo utang / bon pelanggan akan disesuaikan otomatis.</li>
                    <li><i class="fa-solid fa-circle-check"></i> Keputusan tercatat di Activity Logs admin.</li>
                </ul>
            </div>
            <div class="mds-modal-foot">
                <button type="button" class="mds-btn-secondary" onclick="closeApproveModal()">Batal</button>
                <button type="submit" class="btn-approve-confirm" id="approveVoidSubmitBtn">
                    <i class="fa-solid fa-check-double"></i> Ya, Setujui Void
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const rejectTriggerMap = new Map();
    let approveTriggerEl = null;

    function filterVoidRequests() {
        const q = (document.getElementById('voidSearchInput')?.value || '').toLowerCase().trim();
        const st = (document.getElementById('voidStatusFilter')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#voidRequestsList .void-req-card').forEach(card => {
            const hay = card.getAttribute('data-search') || '';
            const status = card.getAttribute('data-status') || '';
            card.style.display = ((!q || hay.includes(q)) && (!st || status === st)) ? '' : 'none';
        });
    }

    function setGenieOrigin(modal, triggerEl) {
        const card = modal.querySelector('.mds-modal-card');
        if (!card || !triggerEl) return;
        const b = triggerEl.getBoundingClientRect();
        const c = card.getBoundingClientRect();
        const tx = (b.left + b.width / 2) - (c.left + c.width / 2);
        const ty = (b.top + b.height / 2) - (c.top + c.height / 2);
        card.style.setProperty('--genie-tx', `${tx.toFixed(1)}px`);
        card.style.setProperty('--genie-ty', `${ty.toFixed(1)}px`);
        card.style.setProperty('--genie-sx', Math.max(0.15, Math.min(0.5, b.width / Math.max(c.width, 1))).toFixed(3));
        card.style.setProperty('--genie-sy', Math.max(0.1, Math.min(0.3, b.height / Math.max(c.height, 1))).toFixed(3));
        card.style.setProperty('--genie-skew', tx > 0 ? '-9deg' : '9deg');
    }

    function openGenieModal(modalId, triggerEl = null) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.remove('is-closing');
        modal.style.display = 'flex';
        requestAnimationFrame(() => {
            setGenieOrigin(modal, triggerEl);
            modal.classList.remove('is-open');
            void modal.offsetWidth;
            modal.classList.add('is-open');
        });
    }

    function closeGenieModal(modalId, triggerEl = null) {
        const modal = document.getElementById(modalId);
        if (!modal || modal.style.display === 'none') return;
        setGenieOrigin(modal, triggerEl);
        modal.classList.remove('is-open');
        modal.classList.add('is-closing');
        setTimeout(() => {
            modal.classList.remove('is-closing');
            modal.style.display = 'none';
        }, 340);
    }

    function openApproveModal(reqId, orderId, requesterName, amountText, triggerEl = null) {
        const modal = document.getElementById('approveVoidConfirmModal');
        const form = document.getElementById('approveVoidConfirmForm');
        const submitBtn = document.getElementById('approveVoidSubmitBtn');
        if (!modal || !form) return;

        const template = modal.getAttribute('data-action-template') || '';
        form.action = template.replace('__ID__', reqId);

        document.getElementById('approveOrderId').innerText = '#' + orderId;
        document.getElementById('approveOrderAmount').innerText = amountText;
        document.getElementById('approveRequesterName').innerText = requesterName;

        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-check-double"></i> Ya, Setujui Void';
        }

        if (triggerEl) approveTriggerEl = triggerEl;
        openGenieModal('approveVoidConfirmModal', approveTriggerEl);
    }

    function closeApproveModal() {
        closeGenieModal('approveVoidConfirmModal', approveTriggerEl);
    }

    document.getElementById('approveVoidConfirmForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('approveVoidSubmitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
        }
    });

    function openRejectModal(id, triggerEl = null) {
        const modalId = 'rejectModal-' + id;
        if (triggerEl) rejectTriggerMap.set(modalId, triggerEl);
        openGenieModal(modalId, triggerEl || rejectTriggerMap.get(modalId) || null);
    }

    function closeRejectModal(id) {
        const modalId = 'rejectModal-' + id;
        closeGenieModal(modalId, rejectTriggerMap.get(modalId) || null);
    }

    document.addEventListener('click', e => {
        if (!e.target.classList.contains('mds-modal-backdrop') || !e.target.id) return;
        if (e.target.id === 'approveVoidConfirmModal') {
            closeApproveModal();
        } else if (e.target.id.startsWith('rejectModal-')) {
            closeRejectModal(e.target.id.replace('rejectModal-', ''));
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.mds-modal-backdrop.is-open').forEach(m => {
            if (m.id === 'approveVoidConfirmModal') {
                closeApproveModal();
            } else if (m.id.startsWith('rejectModal-')) {
                closeRejectModal(m.id.replace('rejectModal-', ''));
            }
        });
    });
</script>
@endsection