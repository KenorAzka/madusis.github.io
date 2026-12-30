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

    .num { font-variant-numeric: tabular-nums; }

    .cust-page-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 20px 26px 24px;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 15px;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    /* Header */
    .cust-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .cust-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .cust-header-icon {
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
    .cust-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .cust-subtitle {
        font-size: 12px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }
    .cust-header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }

    .cust-kpi-toggle-btn,
    .cust-kpi-collapsed-bar { display: none; }

    .cust-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .cust-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(2, 132, 199, 0.34); }
    .cust-btn-primary:active { transform: scale(0.97); }

    /* KPI Grid */
    .cust-kpi-wrapper { display: block; flex-shrink: 0; }
    .cust-kpi-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr 1fr; gap: 14px; }
    @media (max-width: 1180px) {
        .cust-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 600px) {
        .cust-kpi-grid { grid-template-columns: minmax(0, 1fr); gap: 10px; }
    }

    .cust-kpi-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 16px 18px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 108px;
        animation: mdsFadeUp 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease;
    }
    .cust-kpi-card:nth-child(1) { animation-delay: 0.04s; }
    .cust-kpi-card:nth-child(2) { animation-delay: 0.09s; }
    .cust-kpi-card:nth-child(3) { animation-delay: 0.14s; }
    .cust-kpi-card:nth-child(4) { animation-delay: 0.19s; }
    .cust-kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.1); }

    .cust-kpi-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .cust-kpi-card.accent-emerald { border-top: 3px solid #10b981; }
    .cust-kpi-card.accent-amber   { border-top: 3px solid #f59e0b; }
    .cust-kpi-card.accent-blue    { border-top: 3px solid var(--mds-blue); }

    .cust-kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .cust-kpi-label { font-size: 11.5px; font-weight: 600; color: var(--mds-muted); }
    .cust-kpi-card.is-hero .cust-kpi-label { color: rgba(255, 255, 255, 0.85); }

    .cust-kpi-icon {
        width: 32px; height: 32px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 13px; flex-shrink: 0;
    }
    .cust-kpi-card.is-hero .cust-kpi-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }
    .icon-blue    { background: rgba(2, 132, 199, 0.16); color: var(--mds-blue); }

    .cust-kpi-val {
        font-size: 22px; font-weight: 800; letter-spacing: -0.025em;
        line-height: 1.2; margin: 10px 0 4px; color: var(--mds-navy); word-break: break-word;
    }
    .cust-kpi-card.is-hero .cust-kpi-val { font-size: 24px; color: #ffffff; }
    .cust-kpi-sub { font-size: 11px; color: var(--mds-muted); }
    .cust-kpi-card.is-hero .cust-kpi-sub { color: rgba(255, 255, 255, 0.82); }

    /* Panel Utama */
    .cust-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        background: var(--mds-surface);
        border-radius: 18px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
    }
    .cust-filter-bar {
        padding: 15px 20px;
        border-bottom: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .cust-filter-inputs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        flex: 1 1 340px;
        min-width: 0;
    }
    .cust-filter-buttons { display: flex; gap: 8px; flex-wrap: wrap; }

    .cust-input, .cust-select {
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--mds-border);
        border-radius: 10px;
        font-size: 12px;
        background: var(--mds-surface);
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .cust-search-input { flex: 1 1 240px; min-width: 190px; }
    .cust-grouped-select { min-width: 215px; font-weight: 600; color: var(--mds-navy); cursor: pointer; }
    .cust-input:focus, .cust-select:focus {
        border-color: var(--mds-blue);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
    }

    .cust-btn-filter {
        height: 38px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border: none;
        padding: 0 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .cust-btn-reset {
        height: 38px;
        background: var(--mds-surface);
        color: var(--mds-muted);
        border: 1px solid var(--mds-border);
        text-decoration: none;
        padding: 0 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .cust-btn-reset:hover { color: var(--mds-navy); }

    /* Tabel (PC & Tablet) — Scrollbar abu polos */
    .cust-table-scroll {
        flex: 1;
        min-height: 0;
        overflow: auto;
        background: var(--mds-surface);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .cust-table-scroll,
    html.dark .cust-table-scroll,
    body.dark .cust-table-scroll,
    body.dark-mode .cust-table-scroll {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .cust-table-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .cust-table-scroll::-webkit-scrollbar-track { background: transparent; }
    .cust-table-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.55);
        border-radius: 999px;
    }
    .cust-table-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(100, 116, 139, 0.75);
    }
    html[data-theme="dark"] .cust-table-scroll::-webkit-scrollbar-thumb,
    html.dark .cust-table-scroll::-webkit-scrollbar-thumb,
    body.dark .cust-table-scroll::-webkit-scrollbar-thumb,
    body.dark-mode .cust-table-scroll::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.36);
    }
    html[data-theme="dark"] .cust-table-scroll::-webkit-scrollbar-thumb:hover,
    html.dark .cust-table-scroll::-webkit-scrollbar-thumb:hover,
    body.dark .cust-table-scroll::-webkit-scrollbar-thumb:hover,
    body.dark-mode .cust-table-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(148, 163, 184, 0.58);
    }

    .cust-table { width: 100%; min-width: 860px; border-collapse: collapse; font-size: 12px; }
    .cust-table thead th {
        position: sticky; top: 0; z-index: 5;
        background: var(--mds-surface-2);
        color: var(--mds-muted);
        font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.35px;
        padding: 12px 16px; white-space: nowrap; border-bottom: 1px solid var(--mds-border);
    }
    .cust-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--mds-border);
        vertical-align: middle;
        color: var(--mds-text);
    }
    .cust-table tbody tr { transition: background 0.14s ease; }
    .cust-table tbody tr:hover { background: var(--mds-surface-2); }

    .cust-id-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10.5px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        color: var(--mds-muted);
        padding: 1px 6px;
        border-radius: 6px;
        font-weight: 600;
    }

    /* Mobile Cards */
    .cust-mobile-list { display: none; }
    .cust-mobile-card {
        width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box;
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-left: 4px solid var(--mds-blue);
        border-radius: 14px; padding: 12px;
        display: flex; flex-direction: column; gap: 8px; flex-shrink: 0;
    }
    .cust-mobile-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; min-width: 0; }
    .cust-mobile-contact {
        font-size: 10.5px; color: var(--mds-muted);
        display: flex; flex-wrap: wrap; align-items: center; gap: 4px 10px;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 10px; padding: 7px 9px; min-width: 0; overflow-wrap: anywhere;
    }
    .cust-mobile-stats {
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 10px; padding: 8px 9px; min-width: 0;
    }
    .cust-mobile-stat-item { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
    .cust-mobile-stat-label { font-size: 9px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase; }
    .cust-mobile-stat-val { font-size: 11px; font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere; }
    .cust-mobile-actions { display: flex; gap: 6px; min-width: 0; }
    .cust-mobile-actions .btn-edit-cust,
    .cust-mobile-actions .btn-delete-cust { flex: 1; min-width: 0; justify-content: center; padding: 7px 8px; font-size: 11px; }

    /* Badges Solid (tanpa stroke/border, nyaman dilihat) */
    .badge-lvl-2 {
        font-size: 10px; font-weight: 700;
        background: #0d9488; color: #ffffff;
        padding: 3.5px 10px; border-radius: 999px;
        display: inline-block; white-space: nowrap;
        box-shadow: 0 2px 6px rgba(13, 148, 136, 0.22);
    }
    .badge-lvl-1 {
        font-size: 10px; font-weight: 700;
        background: #475569; color: #ffffff;
        padding: 3.5px 10px; border-radius: 999px;
        display: inline-block; white-space: nowrap;
        box-shadow: 0 2px 6px rgba(71, 85, 105, 0.18);
    }
    .badge-debt-active {
        font-size: 10px; font-weight: 700;
        background: #e11d48; color: #ffffff;
        padding: 3.5px 9px; border-radius: 999px;
        display: inline-block; white-space: nowrap; max-width: fit-content;
        box-shadow: 0 2px 6px rgba(225, 29, 72, 0.22);
    }
    .badge-debt-clear {
        font-size: 10px; font-weight: 700;
        background: #0284c7; color: #ffffff;
        padding: 3.5px 9px; border-radius: 999px;
        display: inline-block; white-space: nowrap; max-width: fit-content;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.22);
    }

    html[data-theme="dark"] .badge-lvl-2,
    html.dark .badge-lvl-2,
    body.dark .badge-lvl-2,
    body.dark-mode .badge-lvl-2 { background: #14b8a6; color: #06221f; }

    html[data-theme="dark"] .badge-lvl-1,
    html.dark .badge-lvl-1,
    body.dark .badge-lvl-1,
    body.dark-mode .badge-lvl-1 { background: #64748b; color: #ffffff; }

    html[data-theme="dark"] .badge-debt-active,
    html.dark .badge-debt-active,
    body.dark .badge-debt-active,
    body.dark-mode .badge-debt-active { background: #f43f5e; color: #ffffff; }

    html[data-theme="dark"] .badge-debt-clear,
    html.dark .badge-debt-clear,
    body.dark .badge-debt-clear,
    body.dark-mode .badge-debt-clear { background: #0ea5e9; color: #ffffff; }

    /* Tombol Aksi Solid (tanpa stroke/border) */
    .cust-action-group { display: inline-flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: nowrap; }
    .btn-edit-cust {
        height: 32px; padding: 0 11px; border-radius: 9px; font-size: 11px; font-weight: 700; cursor: pointer;
        background: #1c2a3a; color: #ffffff; border: none;
        display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; transition: all 0.16s ease;
        box-shadow: 0 4px 10px rgba(28, 42, 58, 0.18);
    }
    .btn-edit-cust:hover { background: #0284c7; color: #ffffff; }
    html[data-theme="dark"] .btn-edit-cust,
    html.dark .btn-edit-cust,
    body.dark .btn-edit-cust,
    body.dark-mode .btn-edit-cust {
        background: #0284c7; color: #ffffff;
    }
    html[data-theme="dark"] .btn-edit-cust:hover,
    html.dark .btn-edit-cust:hover,
    body.dark .btn-edit-cust:hover,
    body.dark-mode .btn-edit-cust:hover {
        background: #38bdf8; color: #0f172a;
    }

    .btn-delete-cust {
        height: 32px; padding: 0 10px; border-radius: 9px; font-size: 11px; font-weight: 700; cursor: pointer;
        background: #dc2626; color: #ffffff; border: none;
        display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; transition: all 0.16s ease;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.22);
    }
    .btn-delete-cust:hover { background: #b91c1c; color: #ffffff; }
    html[data-theme="dark"] .btn-delete-cust,
    html.dark .btn-delete-cust,
    body.dark .btn-delete-cust,
    body.dark-mode .btn-delete-cust {
        background: #ef4444; color: #ffffff;
    }
    html[data-theme="dark"] .btn-delete-cust:hover,
    html.dark .btn-delete-cust:hover,
    body.dark .btn-delete-cust:hover,
    body.dark-mode .btn-delete-cust:hover {
        background: #dc2626; color: #ffffff;
    }

    /* Modal */
    .cust-modal-backdrop {
        position: fixed; inset: 0; background: rgba(10, 18, 28, 0.62); backdrop-filter: blur(4px);
        display: none; align-items: center; justify-content: center; z-index: 99999; padding: 16px;
        opacity: 0; transition: opacity 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .cust-modal-backdrop.is-open { display: flex; opacity: 1; }
    .cust-modal-backdrop.is-closing { display: flex; opacity: 0; pointer-events: none; }
    .cust-modal-card {
        width: 100%; max-width: 440px; background: var(--mds-surface); border-radius: 16px;
        overflow: hidden; box-shadow: 0 24px 50px rgba(7, 13, 21, 0.45); border: 1px solid var(--mds-border);
        transform: translateY(22px) scale(0.86); opacity: 0;
        transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease;
    }
    .cust-modal-backdrop.is-open .cust-modal-card { transform: translateY(0) scale(1); opacity: 1; }
    .cust-modal-backdrop.is-closing .cust-modal-card { transform: translateY(18px) scale(0.88); opacity: 0; }
    .cust-modal-head {
        padding: 14px 18px; background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff; display: flex; justify-content: space-between; align-items: center;
    }
    .cust-modal-label { display: block; font-size: 11px; font-weight: 700; color: var(--mds-muted); margin-bottom: 4px; }
    .cust-modal-hint { font-size: 10.5px; color: var(--mds-muted); margin-top: 4px; line-height: 1.4; }
    .cust-modal-footer {
        padding: 12px 20px; background: var(--mds-surface-2); border-top: 1px solid var(--mds-border);
        display: flex; justify-content: flex-end; gap: 8px;
    }
    .cust-modal-cancel {
        padding: 8px 14px; border-radius: 9px; border: 1px solid var(--mds-border);
        background: var(--mds-surface); color: var(--mds-navy); font-size: 12px; font-weight: 600; cursor: pointer;
    }

    @media (max-width: 768px) {
        .cust-page-wrap { height: 100%; min-height: 0; overflow: hidden; padding: 12px 10px 14px; gap: 10px; }
        .cust-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 9px 13px; border-radius: 11px; font-size: 11.5px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .cust-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .cust-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 9px 12px; flex-shrink: 0;
        }
        .cust-kpi-collapsed-bar.is-hidden { display: none; }
        .cust-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
        .cust-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 3px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .cust-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .cust-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -10px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .cust-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .cust-kpi-inner { overflow: hidden; }
        .cust-card { flex: 1; min-height: 0; overflow: hidden; border-radius: 16px; }
        .cust-filter-bar { padding: 12px; }
    }

    @media (max-width: 640px) {
        .cust-table-scroll { display: none; }
        .cust-mobile-list {
            display: flex; flex-direction: column; gap: 8px; flex: 1; min-height: 0;
            overflow-y: auto; overflow-x: hidden; padding: 10px; width: 100%; box-sizing: border-box;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
        }
        .cust-mobile-list::-webkit-scrollbar { width: 6px; }
        .cust-mobile-list::-webkit-scrollbar-track { background: transparent; }
        .cust-mobile-list::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    }

    @media (max-width: 600px) {
        .cust-header-left { width: 100%; }
        .cust-header-actions { width: 100%; }
        .cust-kpi-toggle-btn, .cust-header-actions .cust-btn-primary { flex: 1 1 130px; }
        .cust-search-input, .cust-grouped-select { flex: 1 1 100%; min-width: 0; }
        .cust-filter-buttons { width: 100%; }
        .cust-filter-buttons button[type="submit"] { flex: 1; }
    }
</style>
@endsection

@section('content')
@php
    $currentLevelVal = (string) ($levelFilter ?? '');
    $currentDebtVal = (string) ($debtFilter ?? '');
    $selectedGroupedFilter = '';
    if ($currentLevelVal === '2') {
        $selectedGroupedFilter = 'level:2';
    } elseif ($currentLevelVal === '1') {
        $selectedGroupedFilter = 'level:1';
    } elseif ($currentDebtVal === 'has_debt') {
        $selectedGroupedFilter = 'debt:has_debt';
    } elseif ($currentDebtVal === 'no_debt') {
        $selectedGroupedFilter = 'debt:no_debt';
    }
@endphp

<div class="cust-page-wrap">
    <div class="cust-header">
        <div class="cust-header-left">
            <div class="cust-header-icon"><i class="fa-solid fa-users"></i></div>
            <div>
                <h2 class="cust-title">Kelola Customer</h2>
                <p class="cust-subtitle">
                    Tambah dan perbarui profil pelanggan, pantau kelayakan bon (Level 2: &ge; 5 transaksi atau belanja &ge; Rp 200.000), serta sisa utang aktif
                </p>
            </div>
        </div>
        <div class="cust-header-actions">
            <button type="button" class="cust-kpi-toggle-btn" id="toggleCustKpiBtn" onclick="toggleCustKpiPanel()" aria-expanded="false" aria-controls="custKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleCustKpiIcon"></i>
                <span id="toggleCustKpiLabel">Tampilkan KPI</span>
            </button>
            <button type="button" onclick="openAddCustomerModal(this)" class="cust-btn-primary">
                <i class="fa-solid fa-user-plus"></i> Tambah Customer
            </button>
        </div>
    </div>

    <div class="cust-kpi-collapsed-bar" id="custKpiCollapsedBar">
        <div class="cust-quick-stats">
            <span class="cust-quick-chip">
                <i class="fa-solid fa-users"></i>
                Total: <strong class="num">{{ number_format($totalCustomers ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="cust-quick-chip">
                <i class="fa-solid fa-award" style="color: #10b981;"></i>
                Lvl 2: <strong class="num">{{ number_format($levelTwoCount ?? 0, 0, ',', '.') }}</strong>
            </span>
            <span class="cust-quick-chip">
                <i class="fa-solid fa-file-invoice-dollar" style="color: #f59e0b;"></i>
                Utang: <strong class="num">Rp {{ number_format($totalActiveCustomerDebt ?? 0, 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10.5px; color: var(--mds-muted);">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <div class="cust-kpi-wrapper" id="custKpiWrapper">
        <div class="cust-kpi-inner">
            <div class="cust-kpi-grid">
                <div class="cust-kpi-card is-hero">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-label">Total Customer Terdaftar</span>
                        <span class="cust-kpi-icon"><i class="fa-solid fa-users"></i></span>
                    </div>
                    <div class="cust-kpi-val num">{{ number_format($totalCustomers ?? 0, 0, ',', '.') }} Akun</div>
                    <div class="cust-kpi-sub">Basis data pelanggan aktif</div>
                </div>
                <div class="cust-kpi-card accent-emerald">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-label">Customer Level 2 (Bon)</span>
                        <span class="cust-kpi-icon icon-emerald"><i class="fa-solid fa-award"></i></span>
                    </div>
                    <div class="cust-kpi-val num">{{ number_format($levelTwoCount ?? 0, 0, ',', '.') }} ({{ $levelTwoShare ?? 0 }}%)</div>
                    <div class="cust-kpi-sub">Memenuhi syarat metode utang</div>
                </div>
                <div class="cust-kpi-card accent-amber">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-label">Sisa Utang Customer</span>
                        <span class="cust-kpi-icon icon-amber"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                    </div>
                    <div class="cust-kpi-val num">Rp {{ number_format($totalActiveCustomerDebt ?? 0, 0, ',', '.') }}</div>
                    <div class="cust-kpi-sub">{{ $activeDebtCustomersCount ?? 0 }} pelanggan punya bon aktif</div>
                </div>
                <div class="cust-kpi-card accent-blue">
                    <div class="cust-kpi-top">
                        <span class="cust-kpi-label">Belanja Masuk Customer</span>
                        <span class="cust-kpi-icon icon-blue"><i class="fa-solid fa-coins"></i></span>
                    </div>
                    <div class="cust-kpi-val num">Rp {{ number_format($totalCustomerRevenue ?? 0, 0, ',', '.') }}</div>
                    <div class="cust-kpi-sub">Akumulasi pembayaran lunas &amp; DP</div>
                </div>
            </div>
        </div>
    </div>

    <div class="cust-card">
        <form method="GET" action="{{ route('customer-management.index') }}" class="cust-filter-bar" onsubmit="syncGroupedFilterInputs()">
            <input type="hidden" name="level" id="hiddenLevelFilter" value="{{ $currentLevelVal }}">
            <input type="hidden" name="debt_status" id="hiddenDebtFilter" value="{{ $currentDebtVal }}">

            <div class="cust-filter-inputs">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, no. HP, atau ID..."
                    class="cust-input cust-search-input">

                <select id="groupedCustomerFilter" onchange="syncGroupedFilterInputs()" class="cust-select cust-grouped-select" aria-label="Filter Customer">
                    <option value="" {{ $selectedGroupedFilter === '' ? 'selected' : '' }}>Semua Filter (Level &amp; Bon)</option>
                    <optgroup label="Berdasarkan Level">
                        <option value="level:2" {{ $selectedGroupedFilter === 'level:2' ? 'selected' : '' }}>Level 2 (Bisa Bon)</option>
                        <option value="level:1" {{ $selectedGroupedFilter === 'level:1' ? 'selected' : '' }}>Level 1 (Reguler)</option>
                    </optgroup>
                    <optgroup label="Berdasarkan Status Bon">
                        <option value="debt:has_debt" {{ $selectedGroupedFilter === 'debt:has_debt' ? 'selected' : '' }}>Punya Utang Aktif</option>
                        <option value="debt:no_debt" {{ $selectedGroupedFilter === 'debt:no_debt' ? 'selected' : '' }}>Tidak Ada Utang</option>
                    </optgroup>
                </select>
            </div>

            <div class="cust-filter-buttons">
                <button type="submit" class="cust-btn-filter">
                    <i class="fa-solid fa-magnifying-glass"></i> Terapkan
                </button>
                <a href="{{ route('customer-management.index') }}" class="cust-btn-reset">
                    Reset
                </a>
            </div>
        </form>

        <div class="cust-table-scroll">
            <table class="cust-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Pelanggan</th>
                        <th style="text-align: left;">Kontak</th>
                        <th style="text-align: center;">Order</th>
                        <th style="text-align: right;">Belanja Masuk</th>
                        <th style="text-align: right;">Sisa Utang</th>
                        <th style="text-align: center;">Level &amp; Bon</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $cust)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: var(--mds-navy); white-space: nowrap;">{{ $cust->name }}</div>
                            <div style="margin-top: 2px;"><span class="cust-id-chip">#{{ $cust->id }}</span></div>
                        </td>
                        <td style="color: var(--mds-muted);">
                            <div style="color: var(--mds-text); white-space: nowrap;">{{ $cust->email ?: '-' }}</div>
                            <div style="font-size: 11px; white-space: nowrap;">{{ $cust->phone ?: 'No. HP belum diisi' }}</div>
                        </td>
                        <td class="num" style="text-align: center; font-weight: 700; color: var(--mds-navy); white-space: nowrap;">
                            {{ $cust->computed_orders_count }}x
                        </td>
                        <td class="num" style="text-align: right; font-weight: 700; color: #15803d; white-space: nowrap;">
                            Rp {{ number_format($cust->computed_paid_spent, 0, ',', '.') }}
                        </td>
                        <td class="num" style="text-align: right; white-space: nowrap;">
                            @if($cust->computed_active_debt > 0)
                                <span class="badge-debt-active">Rp {{ number_format($cust->computed_active_debt, 0, ',', '.') }}</span>
                            @else
                                <span class="badge-debt-clear">Rp 0 (Aman)</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            @if($cust->computed_level >= 2)
                                <span class="badge-lvl-2">Level 2 &bull; Bisa Bon</span>
                            @else
                                <span class="badge-lvl-1">Level 1 &bull; Tunai/QRIS</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <div class="cust-action-group">
                                <button type="button"
                                    class="btn-edit-cust"
                                    data-id="{{ $cust->id }}"
                                    data-name="{{ $cust->name }}"
                                    data-email="{{ $cust->email }}"
                                    data-phone="{{ $cust->phone }}"
                                    data-level="{{ $cust->computed_level }}"
                                    onclick="openEditCustomerModal(this)">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form id="deleteCustomerForm-{{ $cust->id }}" action="{{ route('customer-management.destroy', $cust->id) }}" method="POST"
                                    style="display: inline; margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete-cust" title="Hapus Customer"
                                        data-name="{{ $cust->name }}"
                                        data-form-id="deleteCustomerForm-{{ $cust->id }}"
                                        onclick="openDeleteCustomerModal(this)">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--mds-muted);">
                            Belum ada data customer yang cocok dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="cust-mobile-list">
            @forelse($customers as $cust)
            <div class="cust-mobile-card">
                <div class="cust-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 13px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">{{ $cust->name }}</div>
                        <div style="margin-top: 2px;"><span class="cust-id-chip">#{{ $cust->id }}</span></div>
                    </div>
                    @if($cust->computed_level >= 2)
                        <span class="badge-lvl-2">Level 2</span>
                    @else
                        <span class="badge-lvl-1">Level 1</span>
                    @endif
                </div>

                <div class="cust-mobile-contact">
                    <span><i class="fa-regular fa-envelope"></i> {{ $cust->email ?: '-' }}</span>
                    <span>&bull;</span>
                    <span><i class="fa-solid fa-phone"></i> {{ $cust->phone ?: '-' }}</span>
                </div>

                <div class="cust-mobile-stats">
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Order</span>
                        <span class="cust-mobile-stat-val num">{{ $cust->computed_orders_count }}x</span>
                    </div>
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Belanja</span>
                        <span class="cust-mobile-stat-val num" style="color: #15803d;">Rp {{ number_format($cust->computed_paid_spent, 0, ',', '.') }}</span>
                    </div>
                    <div class="cust-mobile-stat-item">
                        <span class="cust-mobile-stat-label">Utang</span>
                        @if($cust->computed_active_debt > 0)
                            <span class="badge-debt-active num">Rp {{ number_format($cust->computed_active_debt, 0, ',', '.') }}</span>
                        @else
                            <span class="badge-debt-clear num">Rp 0</span>
                        @endif
                    </div>
                </div>

                <div class="cust-mobile-actions">
                    <button type="button"
                        class="btn-edit-cust"
                        data-id="{{ $cust->id }}"
                        data-name="{{ $cust->name }}"
                        data-email="{{ $cust->email }}"
                        data-phone="{{ $cust->phone }}"
                        data-level="{{ $cust->computed_level }}"
                        onclick="openEditCustomerModal(this)">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <form id="deleteCustomerMobileForm-{{ $cust->id }}" action="{{ route('customer-management.destroy', $cust->id) }}" method="POST"
                        style="flex: 1; display: flex; min-width: 0; margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn-delete-cust" style="width: 100%;" title="Hapus Customer"
                            data-name="{{ $cust->name }}"
                            data-form-id="deleteCustomerMobileForm-{{ $cust->id }}"
                            onclick="openDeleteCustomerModal(this)">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                Belum ada data customer yang cocok dengan filter.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="addCustomerModal" class="cust-modal-backdrop">
    <div class="cust-modal-card">
        <form action="{{ route('customer-management.store') }}" method="POST">
            @csrf
            <div class="cust-modal-head">
                <span style="font-size: 13.5px; font-weight: 700;"><i class="fa-solid fa-user-plus"></i> Tambah Customer Baru</span>
                <button type="button" onclick="closeAddCustomerModal()" style="background: none; border: none; color: rgba(255,255,255,0.85); font-size: 16px; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label class="cust-modal-label">Nama Lengkap *</label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="Kosongkan untuk generate otomatis" class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">No. HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone" placeholder="Contoh: 081234567890" class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">Password Akun (Opsional)</label>
                    <input type="password" name="password" placeholder="Min. 6 karakter (kosongkan jika otomatis)" class="cust-input" style="width: 100%;">
                </div>
            </div>
            <div class="cust-modal-footer">
                <button type="button" onclick="closeAddCustomerModal()" class="cust-modal-cancel">Batal</button>
                <button type="submit" class="cust-btn-primary" style="padding: 8px 16px;">Simpan Customer</button>
            </div>
        </form>
    </div>
</div>

<div id="editCustomerModal" class="cust-modal-backdrop">
    <div class="cust-modal-card">
        <form id="editCustomerForm" method="POST">
            @csrf
            @method('PUT')
            <div class="cust-modal-head">
                <span style="font-size: 13.5px; font-weight: 700;"><i class="fa-solid fa-pen-to-square"></i> Edit Data Customer</span>
                <button type="button" onclick="closeEditCustomerModal()" style="background: none; border: none; color: rgba(255,255,255,0.85); font-size: 16px; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
                <div>
                    <label class="cust-modal-label">Nama Lengkap *</label>
                    <input type="text" name="name" id="editCustName" required class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">Email *</label>
                    <input type="email" name="email" id="editCustEmail" required class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">No. HP / WhatsApp</label>
                    <input type="text" name="phone" id="editCustPhone" class="cust-input" style="width: 100%;">
                </div>
                <div>
                    <label class="cust-modal-label">Level Customer &amp; Kelayakan Bon</label>
                    <select name="level" id="editCustLevel" class="cust-select" style="width: 100%; font-weight: 600;">
                        <option value="1">Level 1 — Reguler (Tunai / QRIS)</option>
                        <option value="2">Level 2 — Bisa Bon (Utang)</option>
                        <option value="auto">Otomatis sesuai syarat (&ge; 5 order / &ge; Rp 200.000)</option>
                    </select>
                    <div class="cust-modal-hint">Pilih manual untuk menaikkan/menurunkan akses bon, atau pilih <strong>Otomatis</strong> jika controller menghitung ulang.</div>
                </div>
                <div>
                    <label class="cust-modal-label">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password" class="cust-input" style="width: 100%;">
                </div>
            </div>
            <div class="cust-modal-footer">
                <button type="button" onclick="closeEditCustomerModal()" class="cust-modal-cancel">Batal</button>
                <button type="submit" class="cust-btn-primary" style="padding: 8px 16px;">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteCustomerModal" class="cust-modal-backdrop" onclick="if (event.target === this) closeDeleteCustomerModal();">
    <div class="cust-modal-card" style="max-width: 390px;">
        <div style="padding: 22px 22px 16px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px;">
            <div style="width: 52px; height: 52px; border-radius: 16px; background: rgba(239, 68, 68, 0.14); color: #ef4444; display: inline-flex; align-items: center; justify-content: center; font-size: 21px;">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <div style="font-size: 16px; font-weight: 800; color: var(--mds-navy);">Hapus Customer?</div>
            <p style="font-size: 12px; line-height: 1.55; color: var(--mds-muted); margin: 0;">
                Yakin ingin menghapus customer <strong id="deleteCustomerName" style="color: var(--mds-text);"></strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
        <div class="cust-modal-footer" style="gap: 10px;">
            <button type="button" onclick="closeDeleteCustomerModal()" class="cust-modal-cancel" style="flex: 1;">Batal</button>
            <button type="button" onclick="submitDeleteCustomerForm()" class="btn-delete-cust" style="flex: 1; height: 38px; justify-content: center;">
                <i class="fa-solid fa-trash-can"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const addCustModal = document.getElementById('addCustomerModal');
    const editCustModal = document.getElementById('editCustomerModal');
    const deleteCustModal = document.getElementById('deleteCustomerModal');
    const editCustForm = document.getElementById('editCustomerForm');
    const updateUrlTemplate = "{{ route('customer-management.update', ['id' => '__ID__']) }}";
    const modalTimers = new Map();
    let pendingDeleteFormId = null;

    let isMobileCustKpiOpen = false;

    function syncGroupedFilterInputs() {
        const groupedSelect = document.getElementById('groupedCustomerFilter');
        const levelInput = document.getElementById('hiddenLevelFilter');
        const debtInput = document.getElementById('hiddenDebtFilter');
        if (!groupedSelect || !levelInput || !debtInput) return;

        const val = groupedSelect.value || '';
        levelInput.value = '';
        debtInput.value = '';

        if (val.startsWith('level:')) {
            levelInput.value = val.replace('level:', '');
        } else if (val.startsWith('debt:')) {
            debtInput.value = val.replace('debt:', '');
        }
    }

    function isMobileCustViewport() { return window.innerWidth <= 768; }

    function applyCustKpiViewportState() {
        const wrapper = document.getElementById('custKpiWrapper');
        const btn = document.getElementById('toggleCustKpiBtn');
        const label = document.getElementById('toggleCustKpiLabel');
        const icon = document.getElementById('toggleCustKpiIcon');
        const collapsedBar = document.getElementById('custKpiCollapsedBar');

        if (!isMobileCustViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Sembunyikan KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileCustKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileCustKpiOpen);
        btn?.classList.toggle('is-active', isMobileCustKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileCustKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileCustKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileCustKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleCustKpiPanel() {
        if (!isMobileCustViewport()) return;
        isMobileCustKpiOpen = !isMobileCustKpiOpen;
        applyCustKpiViewportState();
    }

    window.addEventListener('resize', applyCustKpiViewportState);
    document.addEventListener('DOMContentLoaded', function () {
        applyCustKpiViewportState();
        syncGroupedFilterInputs();
    });

    function openCustModal(modal, triggerEl = null) {
        if (!modal) return;
        if (modalTimers.has(modal.id)) {
            clearTimeout(modalTimers.get(modal.id));
            modalTimers.delete(modal.id);
        }
        const card = modal.querySelector('.cust-modal-card');
        if (card && triggerEl?.getBoundingClientRect) {
            const r = triggerEl.getBoundingClientRect();
            card.style.transformOrigin = `${r.left + r.width / 2}px ${r.top + r.height / 2}px`;
        }
        modal.classList.remove('is-closing');
        modal.style.display = 'flex';
        requestAnimationFrame(() => requestAnimationFrame(() => modal.classList.add('is-open')));
    }

    function closeCustModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.classList.add('is-closing');
        const t = setTimeout(() => {
            modal.classList.remove('is-closing');
            modal.style.display = 'none';
            modalTimers.delete(modal.id);
        }, 240);
        modalTimers.set(modal.id, t);
    }

    function openAddCustomerModal(btn = null) { openCustModal(addCustModal, btn); }
    function closeAddCustomerModal() { closeCustModal(addCustModal); }

    function openEditCustomerModal(btn) {
        if (!btn || !editCustModal || !editCustForm) return;
        const id = btn.getAttribute('data-id');
        editCustForm.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(id));
        document.getElementById('editCustName').value = btn.getAttribute('data-name') || '';
        document.getElementById('editCustEmail').value = btn.getAttribute('data-email') || '';
        document.getElementById('editCustPhone').value = btn.getAttribute('data-phone') || '';
        const lvl = btn.getAttribute('data-level');
        const levelSelect = document.getElementById('editCustLevel');
        if (levelSelect) {
            levelSelect.value = (lvl === '2' || lvl === '1') ? lvl : 'auto';
        }
        openCustModal(editCustModal, btn);
    }
    function closeEditCustomerModal() { closeCustModal(editCustModal); }

    function openDeleteCustomerModal(btn) {
        if (!btn || !deleteCustModal) return;
        pendingDeleteFormId = btn.getAttribute('data-form-id');
        const nameEl = document.getElementById('deleteCustomerName');
        if (nameEl) nameEl.textContent = btn.getAttribute('data-name') || '';
        openCustModal(deleteCustModal, btn);
    }

    function closeDeleteCustomerModal() {
        pendingDeleteFormId = null;
        closeCustModal(deleteCustModal);
    }

    function submitDeleteCustomerForm() {
        if (!pendingDeleteFormId) return;
        const form = document.getElementById(pendingDeleteFormId);
        if (form) form.submit();
    }

    document.addEventListener('click', function (e) {
        if (e.target === addCustModal) closeAddCustomerModal();
        if (e.target === editCustModal) closeEditCustomerModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAddCustomerModal();
            closeEditCustomerModal();
            closeDeleteCustomerModal();
        }
    });
</script>
@endsection