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
    @keyframes mdsGenieIn {
        0%   { opacity: 0; transform: translateY(22px) scale(0.93); filter: blur(4px); }
        65%  { opacity: 1; transform: translateY(-3px) scale(1.01); filter: blur(0); }
        100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }
    @keyframes mdsPulseRing {
        0%   { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.42); }
        70%  { box-shadow: 0 0 0 10px rgba(56, 189, 248, 0); }
        100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
    }

    .num { font-variant-numeric: tabular-nums; }

    .owner-reports-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .owner-reports-wrap,
    html.dark .owner-reports-wrap,
    body.dark .owner-reports-wrap,
    body.dark-mode .owner-reports-wrap {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .owner-reports-wrap::-webkit-scrollbar,
    .rep-table-scroll::-webkit-scrollbar,
    .custom-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .owner-reports-wrap::-webkit-scrollbar-track,
    .rep-table-scroll::-webkit-scrollbar-track,
    .custom-scroll::-webkit-scrollbar-track { background: transparent; }
    .owner-reports-wrap::-webkit-scrollbar-thumb,
    .rep-table-scroll::-webkit-scrollbar-thumb,
    .custom-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .owner-reports-wrap::-webkit-scrollbar-thumb:hover,
    .rep-table-scroll::-webkit-scrollbar-thumb:hover,
    .custom-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .owner-reports-wrap::-webkit-scrollbar-thumb,
    html[data-theme="dark"] .rep-table-scroll::-webkit-scrollbar-thumb,
    html[data-theme="dark"] .custom-scroll::-webkit-scrollbar-thumb,
    html.dark .owner-reports-wrap::-webkit-scrollbar-thumb,
    body.dark .owner-reports-wrap::-webkit-scrollbar-thumb,
    body.dark-mode .owner-reports-wrap::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    /* Header */
    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .reports-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .reports-header-icon {
        width: 44px; height: 44px; border-radius: 13px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; display: inline-flex; align-items: center; justify-content: center;
        font-size: 18px; box-shadow: 0 8px 20px rgba(2, 132, 199, 0.25); flex-shrink: 0;
    }
    .reports-title { font-size: 20px; font-weight: 800; color: var(--mds-navy); margin: 0; letter-spacing: -0.02em; line-height: 1.2; }
    .reports-subtitle { font-size: 11.5px; color: var(--mds-muted); margin: 3px 0 0; }
    .reports-header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }

    .rep-kpi-toggle-btn,
    .rep-kpi-collapsed-bar { display: none; }

    .reports-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff; border: none; padding: 10px 16px; border-radius: 11px;
        font-size: 11.5px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        white-space: nowrap; font-family: inherit;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .reports-btn-primary:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(2, 132, 199, 0.32); }

    .reports-btn-excel {
        background: linear-gradient(135deg, #065f46 0%, #10b981 100%);
        color: #ffffff; border: none; padding: 10px 16px; border-radius: 11px;
        font-size: 11.5px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        white-space: nowrap; font-family: inherit;
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .reports-btn-excel:hover { transform: translateY(-1.5px); box-shadow: 0 12px 24px rgba(16, 185, 129, 0.32); }

    .reports-card {
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        padding: 16px 18px;
        box-shadow: var(--mds-panel-shadow);
        min-width: 0;
        box-sizing: border-box;
        flex-shrink: 0;
        animation: mdsFadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .reports-card:hover { transform: translateY(-1px); }

    /* KPI Strip selaras desain Madusis */
    .rep-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr; gap: 14px; }
    @media (max-width: 960px) { .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; } }

    .kpi-gradient-card {
        position: relative; overflow: hidden;
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-radius: 16px; padding: 15px 18px;
        box-shadow: var(--mds-card-shadow);
        display: flex; flex-direction: column; justify-content: space-between; min-height: 104px;
        animation: mdsFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .kpi-gradient-card:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(15, 23, 42, 0.08); }
    .kpi-gradient-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none; color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.24);
    }
    .kpi-grad-emerald { border-top: 3px solid #10b981; }
    .kpi-grad-amber   { border-top: 3px solid #f59e0b; }

    .kpi-card-top { display: flex; justify-content: space-between; align-items: center; gap: 9px; position: relative; z-index: 2; }
    .kpi-card-label { font-size: 12px; font-weight: 600; color: var(--mds-muted); }
    .kpi-gradient-card.is-hero .kpi-card-label { color: rgba(255, 255, 255, 0.88); }

    .kpi-mini-icon {
        width: 28px; height: 28px; border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0;
    }
    .kpi-gradient-card.is-hero .kpi-mini-icon { background: rgba(255, 255, 255, 0.18); color: #ffffff; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }

    .kpi-card-value {
        font-size: 22px; font-weight: 800; line-height: 1.2; margin: 8px 0 4px;
        position: relative; z-index: 2; color: var(--mds-navy); letter-spacing: -0.02em; word-break: break-word;
    }
    .kpi-gradient-card.is-hero .kpi-card-value { color: #ffffff; }
    .kpi-card-sub { font-size: 11px; color: var(--mds-muted); position: relative; z-index: 2; }
    .kpi-gradient-card.is-hero .kpi-card-sub { color: rgba(255, 255, 255, 0.84); }

    /* Breakdown Grid */
    .reports-breakdown-grid {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; flex-shrink: 0;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
    }
    @media (max-width: 960px) { .reports-breakdown-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 540px) { .reports-breakdown-grid { grid-template-columns: minmax(0, 1fr); } }

    .breakdown-pill {
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-radius: 14px; padding: 12px 14px; display: flex; flex-direction: column; gap: 3px;
        min-width: 0; box-shadow: var(--mds-card-shadow);
        transition: transform 0.18s ease, border-color 0.18s ease;
    }
    .breakdown-pill:hover { transform: translateY(-1.5px); border-color: rgba(56, 189, 248, 0.45); }

    /* Filter Controls */
    .rep-filter-controls,
    .rep-desktop-filters { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
    .rep-mobile-dropdown-wrap { display: none; }
    .rep-label { display: block; font-size: 11px; font-weight: 700; color: var(--mds-muted); margin-bottom: 4px; }
    .rep-input,
    .rep-select {
        padding: 8px 12px; border: 1px solid var(--mds-border); border-radius: 10px;
        font-size: 12px; color: var(--mds-text); outline: none; background: var(--mds-surface-2);
        box-sizing: border-box; font-family: inherit; transition: all 0.18s ease;
    }
    .rep-input:focus,
    .rep-select:focus {
        border-color: var(--mds-blue); background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
    }

    .rep-btn-filter {
        background: linear-gradient(135deg, #0369a1 0%, var(--mds-blue) 100%);
        color: #ffffff; border: none; padding: 8px 16px; border-radius: 10px;
        font-size: 12px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px; font-family: inherit;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .rep-btn-filter:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(2, 132, 199, 0.25); }
    .rep-btn-reset {
        background: var(--mds-surface-2); color: var(--mds-muted); border: 1px solid var(--mds-border);
        text-decoration: none; padding: 8px 14px; border-radius: 10px; font-size: 12px; font-weight: 600;
        display: inline-flex; align-items: center; transition: all 0.16s ease;
    }
    .rep-btn-reset:hover { color: var(--mds-navy); border-color: rgba(148, 163, 184, 0.6); }

    .print-report-kop,
    .print-report-signoff { display: none; }

    /* Badges & Buttons */
    .badge-status-paid { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(16, 185, 129, 0.16); color: #15803d; display: inline-block; white-space: nowrap; }
    .badge-status-unpaid { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(239, 68, 68, 0.16); color: #dc2626; display: inline-block; white-space: nowrap; }
    .badge-status-void { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.28); display: inline-block; white-space: nowrap; }
    .badge-payment-cicilan { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: var(--mds-blue-soft); color: var(--mds-blue-dark); display: inline-block; white-space: nowrap; }
    .badge-method { text-transform: uppercase; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 6px; background: var(--mds-surface-2); border: 1px solid var(--mds-border); color: var(--mds-navy); display: inline-block; white-space: nowrap; }
    .badge-cashier-cell {
        font-size: 11px; font-weight: 600; color: var(--mds-navy);
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        padding: 3px 8px; border-radius: 7px; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
    }

    html[data-theme="dark"] .badge-status-paid, html.dark .badge-status-paid, body.dark .badge-status-paid, body.dark-mode .badge-status-paid { color: #6ee7b7; }
    html[data-theme="dark"] .badge-status-unpaid, html.dark .badge-status-unpaid, body.dark .badge-status-unpaid, body.dark-mode .badge-status-unpaid,
    html[data-theme="dark"] .badge-status-void, html.dark .badge-status-void, body.dark .badge-status-void, body.dark-mode .badge-status-void { color: #fca5a5; }

    .btn-receipt-sm {
        background: var(--mds-surface-2); color: var(--mds-navy); border: 1px solid var(--mds-border);
        font-size: 11px; font-weight: 600; padding: 5px 10px; border-radius: 8px; cursor: pointer;
        display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; font-family: inherit;
        transition: all 0.16s ease;
    }
    .btn-receipt-sm:hover { border-color: var(--mds-blue); color: var(--mds-blue); transform: translateY(-1px); }

    /* Tables */
    .rep-table-scroll,
    .custom-scroll {
        overflow-x: auto; overflow-y: auto; max-height: 380px;
        border: 1px solid var(--mds-border); border-radius: 12px; -webkit-overflow-scrolling: touch;
    }
    .rep-table { width: 100%; min-width: 780px; border-collapse: collapse; font-size: 12px; }
    .rep-table-sm { width: 100%; min-width: 560px; border-collapse: collapse; font-size: 12px; }
    .rep-table thead tr,
    .rep-table-sm thead tr { background: var(--mds-surface-2); text-align: left; color: var(--mds-muted); position: sticky; top: 0; z-index: 5; }
    .rep-table th, .rep-table td,
    .rep-table-sm th, .rep-table-sm td { padding: 10px; border-bottom: 1px solid var(--mds-border); }
    .rep-table tbody tr,
    .rep-table-sm tbody tr { transition: background 0.15s ease; }
    .rep-table tbody tr:hover,
    .rep-table-sm tbody tr:hover { background: var(--mds-surface-2); }
    .row-order-void { opacity: 0.72; }

    /* Mobile Cards */
    .rep-mobile-list { display: none; }
    .rep-mobile-card {
        width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 12px; padding: 10px 12px; display: flex; flex-direction: column; gap: 7px; flex-shrink: 0;
    }
    .rep-mobile-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; min-width: 0; }
    .rep-mobile-meta {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px;
        background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 8px; padding: 7px 8px;
    }
    .rep-mobile-meta-item { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
    .rep-mobile-meta-label { font-size: 9px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase; }
    .rep-mobile-meta-val { font-size: 11px; font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere; }
    .rep-mobile-items { font-size: 11px; color: var(--mds-text); background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 8px; padding: 7px 10px; }

    /* Modal Struk dengan animasi genie + pulse ring */
    .report-receipt-backdrop {
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px);
        display: none; align-items: center; justify-content: center; z-index: 99999; padding: 16px;
        opacity: 0; transition: opacity 0.22s ease;
    }
    .report-receipt-backdrop.is-open { display: flex; opacity: 1; }
    .report-receipt-card {
        width: 100%; max-width: 400px; background: var(--mds-surface); color: var(--mds-text);
        border-radius: 18px; border: 1px solid var(--mds-border);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.34); overflow: hidden;
        display: flex; flex-direction: column; max-height: 90vh;
    }
    .report-receipt-backdrop.is-open .report-receipt-card {
        animation: mdsGenieIn 0.36s cubic-bezier(0.2, 0.95, 0.25, 1) both, mdsPulseRing 1.3s ease-out 0.14s 1;
    }
    .report-receipt-body { padding: 18px 20px; overflow-y: auto; }
    .report-receipt-divider { border-top: 1px dashed var(--mds-border); margin: 12px 0; }

    /* Pagination */
    .rep-page-link {
        padding: 5px 11px; background: var(--mds-surface); border: 1px solid var(--mds-border);
        color: var(--mds-navy); text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.15s ease;
    }
    .rep-page-link:hover { border-color: var(--mds-blue); color: var(--mds-blue); }
    .rep-page-disabled { padding: 5px 11px; background: var(--mds-surface-2); color: var(--mds-muted); border-radius: 8px; cursor: not-allowed; }

    @media (max-width: 768px) {
        .owner-reports-wrap { padding: 10px 10px 16px; gap: 8px; }
        .rep-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .rep-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .rep-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 8px 10px; flex-shrink: 0;
        }
        .rep-kpi-collapsed-bar.is-hidden { display: none; }
        .rep-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .rep-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 3px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .rep-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .rep-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .rep-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .rep-kpi-inner { overflow: hidden; }
        .reports-card { padding: 12px 14px; border-radius: 14px; }
    }

    @media (max-width: 640px) {
        .reports-header-left, .reports-header-actions { width: 100%; }
        .rep-kpi-toggle-btn, .reports-header-actions button { flex: 1 1 130px; }
        .rep-desktop-filters { display: none; }
        .rep-mobile-dropdown-wrap { position: relative; display: block; width: 100%; min-width: 0; }
        .rep-mobile-dd-trigger {
            width: 100%; padding: 8px 12px; border-radius: 10px;
            border: 1px solid var(--mds-border); background: var(--mds-surface-2);
            color: var(--mds-navy); font-size: 11.5px; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between; gap: 8px; cursor: pointer;
        }
        .rep-mobile-dd-menu {
            display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90;
            background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.22); max-height: 240px; overflow-y: auto; padding: 4px 0;
        }
        .rep-mobile-dd-menu.is-open { display: block; }
        .rep-mobile-dd-group {
            padding: 5px 10px 3px; font-size: 9.5px; font-weight: 700; text-transform: uppercase;
            color: var(--mds-muted); background: var(--mds-surface-2); border-top: 1px solid var(--mds-border);
        }
        .rep-mobile-dd-group:first-child { border-top: none; }
        .rep-mobile-dd-item {
            width: 100%; border: none; background: transparent; text-align: left;
            padding: 7px 12px; font-size: 11.5px; color: var(--mds-text); cursor: pointer;
        }
        .rep-mobile-dd-item:hover, .rep-mobile-dd-item.is-selected {
            background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700;
        }
        .rep-mobile-dd-dates {
            padding: 8px 10px 10px; border-top: 1px solid var(--mds-border);
            background: var(--mds-surface-2); display: flex; flex-direction: column; gap: 6px;
        }
        .rep-table-scroll, .custom-scroll { display: none; }
        .rep-mobile-list {
            display: flex; flex-direction: column; gap: 8px; max-height: 360px;
            overflow-y: auto; overflow-x: hidden; padding-right: 2px; width: 100%;
        }
    }

    @media print {
        @page { size: A4 portrait; margin: 14mm 12mm; }
        body { background: #ffffff !important; color: #0f172a !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body * { visibility: hidden !important; }
        body.printing-receipt #reportReceiptPrintArea,
        body.printing-receipt #reportReceiptPrintArea * { visibility: visible !important; }
        body.printing-receipt #reportReceiptPrintArea { position: fixed !important; left: 0 !important; top: 0 !important; width: 100% !important; padding: 12px !important; background: #ffffff !important; }
        body:not(.printing-receipt) .owner-reports-wrap,
        body:not(.printing-receipt) .owner-reports-wrap * { visibility: visible !important; }
        body:not(.printing-receipt) .owner-reports-wrap { position: static !important; width: 100% !important; height: auto !important; overflow: visible !important; padding: 0 !important; background: #ffffff !important; }
        body:not(.printing-receipt) .reports-header,
        body:not(.printing-receipt) .rep-kpi-collapsed-bar,
        body:not(.printing-receipt) .rep-mobile-list,
        .no-print { display: none !important; }
        body:not(.printing-receipt) .rep-kpi-wrapper { display: block !important; opacity: 1 !important; margin-top: 0 !important; pointer-events: auto !important; }
        body:not(.printing-receipt) .rep-table-scroll,
        body:not(.printing-receipt) .custom-scroll { display: block !important; max-height: none !important; overflow: visible !important; border: none !important; }
        body:not(.printing-receipt) .print-report-kop { display: block !important; border-bottom: 2px solid #1c2a3a; padding-bottom: 12px; margin-bottom: 16px; }
        body:not(.printing-receipt) .print-report-signoff { display: flex !important; justify-content: flex-end; margin-top: 26px; page-break-inside: avoid; }
        .kpi-showcase-grid { grid-template-columns: repeat(3, 1fr) !important; gap: 10px !important; margin-bottom: 12px !important; }
        .reports-breakdown-grid { grid-template-columns: repeat(4, 1fr) !important; gap: 8px !important; margin-bottom: 14px !important; }
        .reports-card, .breakdown-pill { box-shadow: none !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; padding: 12px 14px !important; margin-bottom: 14px !important; }
        table { width: 100% !important; border-collapse: collapse !important; }
        thead { display: table-header-group !important; }
        tr { page-break-inside: avoid !important; }
        th, td { border-bottom: 1px solid #e2e8f0 !important; padding: 7px 8px !important; font-size: 11px !important; }
    }
</style>
@endsection

@section('content')
@php
    $selectedMethod = (string) request('payment_method', '');
    $selectedStatus = (string) request('status', '');
    $ordersCollection = collect(is_object($allOrders ?? null) && method_exists($allOrders, 'items') ? $allOrders->items() : ($allOrders ?? []));

    $filteredOrders = $ordersCollection->filter(function ($o) use ($selectedMethod, $selectedStatus) {
        if (!is_object($o) && !is_array($o)) return false;
        $matchMethod = $selectedMethod === '' || strtolower((string) data_get($o, 'payment_method', '')) === strtolower($selectedMethod);
        $matchStatus = $selectedStatus === '' || strtolower((string) data_get($o, 'status', '')) === strtolower($selectedStatus);
        return $matchMethod && $matchStatus;
    })->values();

    $activeFilteredOrders = $filteredOrders->filter(fn($o) => (data_get($o, 'status') ?? '') !== 'cancelled');
    $sumCash = $activeFilteredOrders->where('payment_method', 'cash')->sum('total_amount');
    $sumQris = $activeFilteredOrders->where('payment_method', 'qris')->sum('total_amount');
    $sumDebt = $activeFilteredOrders->where('payment_method', 'debt')->sum('total_amount');
    $paymentsCollection = collect($recentPayments ?? [])->filter(fn($p) => is_object($p) || is_array($p))->values();
    $sumCicilan = $paymentsCollection->sum(fn($p) => (float) data_get($p, 'amount_paid', 0));

    $methodLabels = ['' => 'Semua Metode', 'cash' => 'CASH', 'qris' => 'QRIS', 'debt' => 'DEBT (BON)'];
    $statusLabels = ['' => 'Semua Status', 'paid' => 'PAID (LUNAS)', 'unpaid' => 'UNPAID', 'cancelled' => 'CANCELLED (VOID)'];

    $receiptPayload = $filteredOrders->mapWithKeys(function ($ord) {
        $ordId = data_get($ord, 'id');
        $createdAt = data_get($ord, 'created_at');
        $timeStr = '-';
        if ($createdAt instanceof \DateTimeInterface) $timeStr = $createdAt->format('d/m/Y H:i:s') . ' WIB';
        elseif (!empty($createdAt)) {
            try { $timeStr = \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i:s') . ' WIB'; }
            catch (\Throwable $e) { $timeStr = (string) $createdAt; }
        }
        return [
            $ordId => [
                'id' => $ordId,
                'time' => $timeStr,
                'cashier' => data_get($ord, 'cashier.name') ?? 'Kasir',
                'customer' => data_get($ord, 'user.name') ?? 'Umum',
                'payment_method' => data_get($ord, 'payment_method'),
                'status' => data_get($ord, 'status'),
                'total_amount' => (float) data_get($ord, 'total_amount', 0),
                'paid_amount' => (float) data_get($ord, 'paid_amount', 0),
                'change_amount' => (float) data_get($ord, 'change_amount', 0),
                'items' => collect(data_get($ord, 'orderItems', []))->map(function ($it) {
                    $qty = (int) data_get($it, 'quantity', 0);
                    $sub = (float) data_get($it, 'subtotal', 0);
                    $price = (float) (data_get($it, 'price') ?? ($qty > 0 ? ($sub / $qty) : 0));
                    return ['name' => data_get($it, 'product.name') ?? 'Produk', 'quantity' => $qty, 'price' => $price, 'subtotal' => $sub > 0 ? $sub : ($price * $qty)];
                })->values()->all(),
            ],
        ];
    })->all();

    $excelPayload = [
        'meta' => [
            'period_start' => ($startDate ?? '') ?: 'Semua Tanggal Awal',
            'period_end' => ($endDate ?? '') ?: 'Tanggal Terkini',
            'method' => $selectedMethod !== '' ? strtoupper($selectedMethod) : 'SEMUA',
            'status' => $selectedStatus !== '' ? strtoupper($selectedStatus) : 'SEMUA',
            'printed_at' => now()->format('d/m/Y H:i') . ' WIB',
            'printed_by' => auth()->user()->name ?? 'Owner',
        ],
        'kpi' => [
            'total_transactions' => (int) ($totalReportTransactions ?? 0),
            'total_omzet' => (float) ($totalReportOmzet ?? 0),
            'total_debt' => (float) ($totalReportDebt ?? 0),
            'sum_cash' => (float) $sumCash,
            'sum_qris' => (float) $sumQris,
            'sum_debt' => (float) $sumDebt,
            'sum_cicilan' => (float) $sumCicilan,
        ],
        'orders' => $filteredOrders->map(function ($ord) {
            $ordCreatedAt = data_get($ord, 'created_at');
            $ordTimeShort = '-';
            if ($ordCreatedAt instanceof \DateTimeInterface) $ordTimeShort = $ordCreatedAt->format('d/m/Y H:i');
            elseif (!empty($ordCreatedAt)) {
                try { $ordTimeShort = \Illuminate\Support\Carbon::parse($ordCreatedAt)->format('d/m/Y H:i'); }
                catch (\Throwable $e) { $ordTimeShort = (string) $ordCreatedAt; }
            }
            $itemsText = collect(data_get($ord, 'orderItems', []))->map(function ($it) {
                $name = data_get($it, 'product.name') ?? 'Produk';
                $qty = data_get($it, 'quantity', 0);
                $sub = data_get($it, 'subtotal');
                return $name . ' (x' . $qty . ')' . (!is_null($sub) ? ' - Rp ' . number_format((float) $sub, 0, ',', '.') : '');
            })->implode('; ');

            return [
                'id' => data_get($ord, 'id'),
                'time' => $ordTimeShort,
                'customer' => data_get($ord, 'user.name') ?? 'Umum',
                'cashier' => data_get($ord, 'cashier.name') ?? 'Kasir',
                'items' => $itemsText,
                'method' => strtoupper((string) (data_get($ord, 'payment_method') ?? 'cash')),
                'paid_amount' => (float) data_get($ord, 'paid_amount', 0),
                'change_amount' => (float) data_get($ord, 'change_amount', 0),
                'status' => strtoupper((string) (data_get($ord, 'status') ?? 'unpaid')),
                'total_amount' => (float) data_get($ord, 'total_amount', 0),
            ];
        })->values()->all(),
        'payments' => $paymentsCollection->map(function ($payment) {
            $pDate = data_get($payment, 'created_at');
            $pDateStr = '-';
            if ($pDate instanceof \DateTimeInterface) $pDateStr = $pDate->format('d/m/Y H:i');
            elseif (!empty($pDate)) {
                try { $pDateStr = \Illuminate\Support\Carbon::parse($pDate)->format('d/m/Y H:i'); }
                catch (\Throwable $e) { $pDateStr = (string) $pDate; }
            }
            $remDebt = (float) data_get($payment, 'debt.remaining_debt', 0);
            return [
                'time' => $pDateStr,
                'customer' => data_get($payment, 'debt.customer.name') ?? 'Pelanggan',
                'amount_paid' => (float) data_get($payment, 'amount_paid', 0),
                'remaining_debt' => $remDebt,
                'status' => $remDebt <= 0 ? 'LUNAS' : 'DICICIL',
            ];
        })->values()->all(),
    ];
@endphp

<div class="owner-reports-wrap">
    <div class="print-report-kop">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;">
            <div>
                <div style="font-size: 18px; font-weight: 800; color: #1c2a3a; letter-spacing: 0.4px;">MADUSIS — LAPORAN KEUANGAN &amp; AUDIT UTANG</div>
                <div style="font-size: 11px; color: #475569; margin-top: 3px;">
                    Periode: <strong>{{ ($startDate ?? '') ?: 'Semua Tanggal Awal' }}</strong> s/d <strong>{{ ($endDate ?? '') ?: 'Tanggal Terkini' }}</strong>
                    &bull; Metode: <strong>{{ $selectedMethod !== '' ? strtoupper($selectedMethod) : 'SEMUA' }}</strong>
                    &bull; Status: <strong>{{ $selectedStatus !== '' ? strtoupper($selectedStatus) : 'SEMUA' }}</strong>
                </div>
            </div>
            <div style="text-align: right; font-size: 10px; color: #475569;">
                <div>Dicetak: <strong>{{ now()->format('d/m/Y H:i') }} WIB</strong></div>
                <div>Oleh: <strong>{{ auth()->user()->name ?? 'Owner' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="reports-header">
        <div class="reports-header-left">
            <div class="reports-header-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div>
                <h2 class="reports-title">Laporan Keuangan &amp; Audit Utang</h2>
                <p class="reports-subtitle">
                    Audit riwayat transaksi penjualan, kasir bertugas, metode pembayaran, dan aktivitas pelunasan bon
                    @if(!empty($startDate) || !empty($endDate))
                        &bull; Periode: <strong>{{ ($startDate ?? '') ?: 'Awal' }}</strong> s/d <strong>{{ ($endDate ?? '') ?: 'Sekarang' }}</strong>
                    @endif
                </p>
            </div>
        </div>
        <div class="reports-header-actions no-print">
            <button type="button" class="rep-kpi-toggle-btn" id="toggleRepKpiBtn" onclick="toggleRepKpiPanel()" aria-expanded="false" aria-controls="repKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleRepKpiIcon"></i>
                <span id="toggleRepKpiLabel">Tampilkan KPI</span>
            </button>
            <button type="button" onclick="exportReportExcel()" class="reports-btn-excel">
                <i class="fa-solid fa-file-excel"></i> Cetak Excel
            </button>
            <button type="button" onclick="printFullReport()" class="reports-btn-primary">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="rep-kpi-collapsed-bar no-print" id="repKpiCollapsedBar">
        <div class="rep-quick-stats">
            <span class="rep-quick-chip"><i class="fa-solid fa-receipt" style="color: var(--mds-blue);"></i> Trx: <strong class="num">{{ (int) ($totalReportTransactions ?? 0) }}</strong></span>
            <span class="rep-quick-chip"><i class="fa-solid fa-coins" style="color: #10b981;"></i> Omzet: <strong class="num">Rp {{ number_format((float) ($totalReportOmzet ?? 0), 0, ',', '.') }}</strong></span>
            <span class="rep-quick-chip"><i class="fa-solid fa-wallet" style="color: #f59e0b;"></i> Bon: <strong class="num">Rp {{ number_format((float) ($totalReportDebt ?? 0), 0, ',', '.') }}</strong></span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong></span>
    </div>

    <div class="rep-kpi-wrapper" id="repKpiWrapper">
        <div class="rep-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card is-hero">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Transaksi</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-receipt"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ (int) ($totalReportTransactions ?? 0) }} Aktivitas</div>
                    <div class="kpi-card-sub">Akumulasi catatan periode ini</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Omzet Masuk</span>
                        <span class="kpi-mini-icon icon-emerald"><i class="fa-solid fa-coins"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format((float) ($totalReportOmzet ?? 0), 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Pendapatan bersih tercatat</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Sisa Utang Aktif</span>
                        <span class="kpi-mini-icon icon-amber"><i class="fa-solid fa-wallet"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format((float) ($totalReportDebt ?? 0), 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Piutang pelanggan berjalan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="reports-card no-print">
        <form method="GET" action="{{ route('owner.reports') }}" id="repFilterForm" class="rep-filter-controls">
            <div style="flex: 1; min-width: 190px;">
                <label class="rep-label">Cari ID / Pelanggan / Kasir / Metode</label>
                <input type="text" name="search" id="repSearchInput" value="{{ $search ?? '' }}" placeholder="Ketik kata kunci..." class="rep-input" style="width: 100%;">
            </div>

            <div class="rep-desktop-filters">
                <div>
                    <label class="rep-label">Dari Tanggal</label>
                    <input type="date" name="start_date" id="repStartDesktop" value="{{ $startDate ?? '' }}" class="rep-select">
                </div>
                <div>
                    <label class="rep-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="repEndDesktop" value="{{ $endDate ?? '' }}" class="rep-select">
                </div>
                <div>
                    <label class="rep-label">Metode Bayar</label>
                    <select name="payment_method" id="repMethodSelect" class="rep-select">
                        @foreach($methodLabels as $mKey => $mLabel)
                            <option value="{{ $mKey }}" {{ $selectedMethod === $mKey ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="rep-label">Status Order</label>
                    <select name="status" id="repStatusSelect" class="rep-select">
                        @foreach($statusLabels as $sKey => $sLabel)
                            <option value="{{ $sKey }}" {{ $selectedStatus === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="rep-mobile-dropdown-wrap" id="repMobileDropdownWrap">
                <label class="rep-label">Filter Metode, Status &amp; Tanggal</label>
                <button type="button" class="rep-mobile-dd-trigger" id="repMobileDdTrigger" onclick="toggleRepMobileDropdown(event)" aria-expanded="false">
                    <span id="repMobileDdLabel">{{ $methodLabels[$selectedMethod] ?? 'Semua Metode' }} &bull; {{ $statusLabels[$selectedStatus] ?? 'Semua Status' }}</span>
                    <i class="fa-solid fa-chevron-down" id="repMobileDdChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
                </button>
                <div class="rep-mobile-dd-menu" id="repMobileDdMenu" role="listbox">
                    <div class="rep-mobile-dd-group">Metode Pembayaran</div>
                    @foreach($methodLabels as $mKey => $mLabel)
                        <button type="button" class="rep-mobile-dd-item rep-dd-method {{ $selectedMethod === $mKey ? 'is-selected' : '' }}" data-method="{{ $mKey }}" onclick="selectRepMobileMethod(this)">
                            <span>{{ $mLabel }}</span>
                        </button>
                    @endforeach

                    <div class="rep-mobile-dd-group">Status Order</div>
                    @foreach($statusLabels as $sKey => $sLabel)
                        <button type="button" class="rep-mobile-dd-item rep-dd-status {{ $selectedStatus === $sKey ? 'is-selected' : '' }}" data-status="{{ $sKey }}" onclick="selectRepMobileStatus(this)">
                            <span>{{ $sLabel }}</span>
                        </button>
                    @endforeach

                    <div class="rep-mobile-dd-dates">
                        <div>
                            <label for="repStartMobile" class="rep-label" style="font-size: 10px; text-transform: uppercase;">Dari Tanggal</label>
                            <input type="date" id="repStartMobile" value="{{ $startDate ?? '' }}" class="rep-input" style="width: 100%; padding: 6px 10px; font-size: 11.5px;" onchange="syncRepDatesFromMobile()">
                        </div>
                        <div>
                            <label for="repEndMobile" class="rep-label" style="font-size: 10px; text-transform: uppercase;">Sampai Tanggal</label>
                            <input type="date" id="repEndMobile" value="{{ $endDate ?? '' }}" class="rep-input" style="width: 100%; padding: 6px 10px; font-size: 11.5px;" onchange="syncRepDatesFromMobile()">
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="submit" class="rep-btn-filter"><i class="fa-solid fa-filter"></i> Filter</button>
                <a href="{{ route('owner.reports') }}" class="rep-btn-reset">Reset</a>
            </div>
        </form>
    </div>

    <div class="reports-breakdown-grid">
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #10b981;">PENJUALAN CASH (HALAMAN INI)</span>
            <strong class="num" style="font-size: 14px; color: var(--mds-navy);">Rp {{ number_format($sumCash, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: var(--mds-blue);">PENJUALAN QRIS (HALAMAN INI)</span>
            <strong class="num" style="font-size: 14px; color: var(--mds-navy);">Rp {{ number_format($sumQris, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #ef4444;">TRANSAKSI BON / DEBT (HALAMAN INI)</span>
            <strong class="num" style="font-size: 14px; color: var(--mds-navy);">Rp {{ number_format($sumDebt, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: var(--mds-blue-dark);">PEMBAYARAN CICILAN UTANG</span>
            <strong class="num" style="font-size: 14px; color: #10b981;">+ Rp {{ number_format($sumCicilan, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="reports-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
            <h4 style="font-size: 14px; font-weight: 800; color: var(--mds-navy); margin: 0;">1. Riwayat Penjualan POS</h4>
            <span class="num" style="font-size: 11px; color: var(--mds-muted);">{{ $filteredOrders->count() }} data ditampilkan</span>
        </div>

        <div class="rep-table-scroll">
            <table class="rep-table">
                <thead>
                    <tr>
                        <th>ID / Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kasir Bertugas</th>
                        <th>Item Dibeli</th>
                        <th>Metode &amp; Pembayaran</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total Transaksi</th>
                        <th style="text-align: center;" class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filteredOrders as $ord)
                    @php
                        $ordId = data_get($ord, 'id');
                        $ordStatus = (string) (data_get($ord, 'status') ?? 'unpaid');
                        $ordMethod = (string) (data_get($ord, 'payment_method') ?? 'cash');
                        $ordCreatedAt = data_get($ord, 'created_at');
                        $ordTimeShort = '-';
                        if ($ordCreatedAt instanceof \DateTimeInterface) $ordTimeShort = $ordCreatedAt->format('d/m/Y H:i');
                        elseif (!empty($ordCreatedAt)) {
                            try { $ordTimeShort = \Illuminate\Support\Carbon::parse($ordCreatedAt)->format('d/m/Y H:i'); }
                            catch (\Throwable $e) { $ordTimeShort = (string) $ordCreatedAt; }
                        }
                        $paidAmt = (float) data_get($ord, 'paid_amount', 0);
                        $changeAmt = (float) data_get($ord, 'change_amount', 0);
                        $totalAmt = (float) data_get($ord, 'total_amount', 0);
                    @endphp
                    <tr @class(['row-order-void' => $ordStatus === 'cancelled'])>
                        <td class="num" style="white-space: nowrap;">
                            <strong style="color: var(--mds-navy);">#{{ $ordId }}</strong><br>
                            <span style="font-size: 10px; color: var(--mds-muted);">{{ $ordTimeShort }}</span>
                        </td>
                        <td style="font-weight: 600; color: var(--mds-navy); white-space: nowrap;">{{ data_get($ord, 'user.name') ?? 'Umum' }}</td>
                        <td style="white-space: nowrap;">
                            <span class="badge-cashier-cell">
                                <i class="fa-solid fa-user-tie" style="color: var(--mds-blue);"></i>
                                {{ data_get($ord, 'cashier.name') ?? 'Kasir' }}
                            </span>
                        </td>
                        <td>
                            <ul style="padding-left: 15px; margin: 0; font-size: 11px; color: var(--mds-muted);">
                                @foreach(data_get($ord, 'orderItems', []) as $item)
                                    <li>
                                        {{ data_get($item, 'product.name') ?? 'Produk' }} (x{{ data_get($item, 'quantity', 0) }})
                                        @if(!is_null(data_get($item, 'subtotal')))
                                            &mdash; <strong class="num" style="color: var(--mds-text);">Rp {{ number_format((float) data_get($item, 'subtotal', 0), 0, ',', '.') }}</strong>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <span class="badge-method">{{ $ordMethod }}</span>
                            @if($ordMethod === 'cash')
                                <div class="num" style="font-size: 10px; color: var(--mds-muted); margin-top: 4px;">
                                    Diterima: <strong style="color: var(--mds-text);">Rp {{ number_format($paidAmt, 0, ',', '.') }}</strong>
                                    @if($changeAmt > 0)<br>Kembalian: <span style="color: #10b981;">Rp {{ number_format($changeAmt, 0, ',', '.') }}</span>@endif
                                </div>
                            @elseif($ordMethod === 'debt' && $paidAmt > 0)
                                <div class="num" style="font-size: 10px; color: var(--mds-blue); margin-top: 4px;">
                                    DP/Awal: <strong>Rp {{ number_format($paidAmt, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                        </td>
                        <td style="white-space: nowrap;">
                            @if($ordStatus === 'cancelled') <span class="badge-status-void">CANCELLED (VOID)</span>
                            @elseif($ordStatus === 'paid') <span class="badge-status-paid">PAID</span>
                            @else <span class="badge-status-unpaid">{{ strtoupper($ordStatus) }}</span>
                            @endif
                        </td>
                        <td class="num" style="text-align: right; font-weight: 800; color: var(--mds-navy); white-space: nowrap;">
                            Rp {{ number_format($totalAmt, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center; white-space: nowrap;" class="no-print">
                            <button type="button" onclick="openReportReceipt('{{ $ordId }}')" class="btn-receipt-sm">
                                <i class="fa-solid fa-print"></i> Struk
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--mds-muted);">Tidak ada data transaksi sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rep-mobile-list">
            @forelse($filteredOrders as $ord)
            @php
                $ordId = data_get($ord, 'id');
                $ordStatus = (string) (data_get($ord, 'status') ?? 'unpaid');
                $ordMethod = (string) (data_get($ord, 'payment_method') ?? 'cash');
                $ordCreatedAt = data_get($ord, 'created_at');
                $ordTimeShort = '-';
                if ($ordCreatedAt instanceof \DateTimeInterface) $ordTimeShort = $ordCreatedAt->format('d/m/Y H:i');
                elseif (!empty($ordCreatedAt)) {
                    try { $ordTimeShort = \Illuminate\Support\Carbon::parse($ordCreatedAt)->format('d/m/Y H:i'); }
                    catch (\Throwable $e) { $ordTimeShort = (string) $ordCreatedAt; }
                }
                $totalAmt = (float) data_get($ord, 'total_amount', 0);
            @endphp
            <div class="rep-mobile-card {{ $ordStatus === 'cancelled' ? 'row-order-void' : '' }}">
                <div class="rep-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12px; font-weight: 800; color: var(--mds-navy);">#{{ $ordId }} &bull; {{ data_get($ord, 'user.name') ?? 'Umum' }}</div>
                        <div style="font-size: 10px; color: var(--mds-muted);">{{ $ordTimeShort }} &bull; Kasir: <strong>{{ data_get($ord, 'cashier.name') ?? 'Kasir' }}</strong></div>
                    </div>
                    @if($ordStatus === 'cancelled') <span class="badge-status-void">VOID</span>
                    @elseif($ordStatus === 'paid') <span class="badge-status-paid">PAID</span>
                    @else <span class="badge-status-unpaid">{{ strtoupper($ordStatus) }}</span>
                    @endif
                </div>
                <div class="rep-mobile-meta">
                    <div class="rep-mobile-meta-item"><span class="rep-mobile-meta-label">Metode</span><span class="rep-mobile-meta-val" style="text-transform: uppercase;">{{ $ordMethod }}</span></div>
                    <div class="rep-mobile-meta-item"><span class="rep-mobile-meta-label">Total</span><span class="rep-mobile-meta-val num">Rp {{ number_format($totalAmt, 0, ',', '.') }}</span></div>
                </div>
                <div class="rep-mobile-items">
                    @foreach(data_get($ord, 'orderItems', []) as $item)
                        <div>&bull; {{ data_get($item, 'product.name') ?? 'Produk' }} (x{{ data_get($item, 'quantity', 0) }})</div>
                    @endforeach
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="button" onclick="openReportReceipt('{{ $ordId }}')" class="btn-receipt-sm"><i class="fa-solid fa-print"></i> Lihat Struk</button>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 20px; color: var(--mds-muted); font-size: 12px;">Tidak ada data transaksi sesuai filter.</div>
            @endforelse
        </div>

        @if(is_object($allOrders ?? null) && method_exists($allOrders, 'total'))
        <div class="no-print num" style="margin-top: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 12px; color: var(--mds-muted);">
            <div>Menampilkan <strong>{{ $allOrders->firstItem() ?? 0 }}</strong> - <strong>{{ $allOrders->lastItem() ?? 0 }}</strong> dari <strong>{{ $allOrders->total() }}</strong> transaksi</div>
            <div style="display: flex; gap: 6px;">
                @if ($allOrders->onFirstPage()) <span class="rep-page-disabled">&laquo; Prev</span>
                @else <a href="{{ $allOrders->withQueryString()->previousPageUrl() }}" class="rep-page-link">&laquo; Prev</a>
                @endif
                @if ($allOrders->hasMorePages()) <a href="{{ $allOrders->withQueryString()->nextPageUrl() }}" class="rep-page-link">Next &raquo;</a>
                @else <span class="rep-page-disabled">Next &raquo;</span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <div class="reports-card" style="margin-bottom: 0; display: flex; flex-direction: column;">
        <h4 style="font-size: 14px; font-weight: 800; color: var(--mds-navy); margin: 0 0 12px; padding-bottom: 8px; border-bottom: 1px solid var(--mds-border);">
            2. Log Pelunasan &amp; Pembayaran Cicilan Utang
        </h4>
        <div class="custom-scroll">
            <table class="rep-table-sm">
                <thead>
                    <tr>
                        <th>Waktu Pembayaran</th>
                        <th>Nama Pelanggan</th>
                        <th>Nominal Dibayar</th>
                        <th>Sisa Utang Terakhir</th>
                        <th>Status Bon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentsCollection as $payment)
                    @php
                        $pDate = data_get($payment, 'created_at');
                        $pDateStr = '-';
                        if ($pDate instanceof \DateTimeInterface) $pDateStr = $pDate->format('d/m/Y H:i');
                        elseif (!empty($pDate)) {
                            try { $pDateStr = \Illuminate\Support\Carbon::parse($pDate)->format('d/m/Y H:i'); }
                            catch (\Throwable $e) { $pDateStr = (string) $pDate; }
                        }
                        $remDebt = (float) data_get($payment, 'debt.remaining_debt', 0);
                    @endphp
                    <tr>
                        <td class="num" style="font-weight: 600; color: var(--mds-muted); white-space: nowrap;">{{ $pDateStr }}</td>
                        <td style="font-weight: 700; color: var(--mds-navy);">{{ data_get($payment, 'debt.customer.name') ?? 'Pelanggan' }}</td>
                        <td class="num" style="font-weight: 700; color: #10b981; white-space: nowrap;">+ Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}</td>
                        <td class="num" style="font-weight: 600; color: #ef4444; white-space: nowrap;">Rp {{ number_format($remDebt, 0, ',', '.') }}</td>
                        <td style="white-space: nowrap;"><span class="{{ $remDebt <= 0 ? 'badge-status-paid' : 'badge-payment-cicilan' }}">{{ $remDebt <= 0 ? 'LUNAS' : 'DICICIL' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align: center; padding: 20px; color: var(--mds-muted);">Belum ada riwayat pembayaran cicilan utang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rep-mobile-list">
            @forelse($paymentsCollection as $payment)
            @php
                $pDate = data_get($payment, 'created_at');
                $pDateStr = '-';
                if ($pDate instanceof \DateTimeInterface) $pDateStr = $pDate->format('d/m/Y H:i');
                elseif (!empty($pDate)) {
                    try { $pDateStr = \Illuminate\Support\Carbon::parse($pDate)->format('d/m/Y H:i'); }
                    catch (\Throwable $e) { $pDateStr = (string) $pDate; }
                }
                $remDebt = (float) data_get($payment, 'debt.remaining_debt', 0);
            @endphp
            <div class="rep-mobile-card">
                <div class="rep-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">{{ data_get($payment, 'debt.customer.name') ?? 'Pelanggan' }}</div>
                        <div style="font-size: 10px; color: var(--mds-muted);">{{ $pDateStr }}</div>
                    </div>
                    <span class="{{ $remDebt <= 0 ? 'badge-status-paid' : 'badge-payment-cicilan' }}">{{ $remDebt <= 0 ? 'LUNAS' : 'DICICIL' }}</span>
                </div>
                <div class="rep-mobile-meta">
                    <div class="rep-mobile-meta-item"><span class="rep-mobile-meta-label">Dibayar</span><span class="rep-mobile-meta-val num" style="color: #10b981;">+ Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}</span></div>
                    <div class="rep-mobile-meta-item"><span class="rep-mobile-meta-label">Sisa Bon</span><span class="rep-mobile-meta-val num" style="color: #ef4444;">Rp {{ number_format($remDebt, 0, ',', '.') }}</span></div>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 20px; color: var(--mds-muted); font-size: 12px;">Belum ada riwayat pembayaran cicilan utang.</div>
            @endforelse
        </div>
    </div>

    <div class="print-report-signoff">
        <div style="width: 210px; text-align: center; font-size: 11px; color: #1e293b;">
            <div>Mengetahui,</div>
            <div style="font-weight: 700; margin-top: 2px;">Owner Madusis</div>
            <div style="height: 52px;"></div>
            <div style="border-top: 1px solid #475569; padding-top: 4px; font-weight: 700;">{{ auth()->user()->name ?? '________________________' }}</div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="reportReceiptModal" class="report-receipt-backdrop" data-orders="{{ json_encode($receiptPayload) }}" data-excel="{{ json_encode($excelPayload) }}">
    <div class="report-receipt-card">
        <div class="no-print" style="background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-file-invoice"></i><span style="font-size: 13px; font-weight: 700;">Invoice &amp; Struk Digital</span></div>
            <button type="button" onclick="closeReportReceipt()" style="background: none; border: none; color: #e2e8f0; font-size: 16px; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div id="reportReceiptPrintArea" class="report-receipt-body">
            <div style="text-align: center; margin-bottom: 10px;">
                <div style="font-size: 16px; font-weight: 800; color: var(--mds-navy); letter-spacing: 0.5px;">MADUSIS</div>
                <div style="font-size: 11px; color: var(--mds-muted);">Salinan Struk Audit Transaksi</div>
                <div class="num" style="font-size: 10px; color: var(--mds-muted); margin-top: 2px;">No. Order: <strong id="repRcptOrderId">-</strong></div>
                <div class="num" style="font-size: 10px; color: var(--mds-muted);" id="repRcptOrderTime">-</div>
                <div id="repRcptVoidBadge" style="display: none; margin-top: 6px;"><span class="badge-status-void">CANCELLED (VOID)</span></div>
            </div>
            <div class="report-receipt-divider"></div>
            <div style="font-size: 11px; display: flex; flex-direction: column; gap: 4px;">
                <div style="display: flex; justify-content: space-between;"><span style="color: var(--mds-muted);">Kasir</span><strong id="repRcptCashierName">-</strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: var(--mds-muted);">Pelanggan</span><strong id="repRcptCustomerName">-</strong></div>
                <div style="display: flex; justify-content: space-between;"><span style="color: var(--mds-muted);">Metode Bayar</span><strong style="color: var(--mds-blue); text-transform: uppercase;" id="repRcptPaymentMethod">-</strong></div>
            </div>
            <div class="report-receipt-divider"></div>
            <div id="repRcptItemsList" style="display: flex; flex-direction: column; gap: 8px;"></div>
            <div class="report-receipt-divider"></div>
            <div id="repRcptTotalsBox" class="num" style="font-size: 11px; display: flex; flex-direction: column; gap: 5px;"></div>
            <div class="report-receipt-divider"></div>
            <div style="text-align: center; font-size: 10px; color: var(--mds-muted);">Dokumen audit internal <strong>Madusis</strong>.</div>
        </div>

        <div class="no-print" style="padding: 12px 20px; background: var(--mds-surface-2); border-top: 1px solid var(--mds-border); display: flex; gap: 10px;">
            <button type="button" onclick="closeReportReceipt()" style="flex: 1; padding: 9px 12px; border-radius: 10px; border: 1px solid var(--mds-border); background: var(--mds-surface); color: var(--mds-navy); font-size: 12px; font-weight: 600; cursor: pointer;">Tutup</button>
            <button type="button" onclick="printSingleReceipt()" style="flex: 1.5; padding: 9px 12px; border-radius: 10px; border: none; background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"><i class="fa-solid fa-print"></i> Cetak Struk</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileRepKpiOpen = false;
    function isMobileRepViewport() { return window.innerWidth <= 768; }

    function applyRepKpiViewportState() {
        const wrapper = document.getElementById('repKpiWrapper');
        const btn = document.getElementById('toggleRepKpiBtn');
        const label = document.getElementById('toggleRepKpiLabel');
        const icon = document.getElementById('toggleRepKpiIcon');
        const collapsedBar = document.getElementById('repKpiCollapsedBar');
        if (!isMobileRepViewport()) {
            wrapper?.classList.remove('is-open'); collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active'); btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI'; if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileRepKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileRepKpiOpen);
        btn?.classList.toggle('is-active', isMobileRepKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileRepKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileRepKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileRepKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }
    function toggleRepKpiPanel() { if (isMobileRepViewport()) { isMobileRepKpiOpen = !isMobileRepKpiOpen; applyRepKpiViewportState(); } }

    function updateRepMobileTriggerLabel() {
        const m = document.getElementById('repMethodSelect');
        const s = document.getElementById('repStatusSelect');
        const lbl = document.getElementById('repMobileDdLabel');
        if (m && s && lbl) lbl.textContent = `${m.options[m.selectedIndex]?.text || 'Semua Metode'} • ${s.options[s.selectedIndex]?.text || 'Semua Status'}`;
    }
    function toggleRepMobileDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('repMobileDdMenu');
        const trigger = document.getElementById('repMobileDdTrigger');
        const chevron = document.getElementById('repMobileDdChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }
    function closeRepMobileDropdown() {
        document.getElementById('repMobileDdMenu')?.classList.remove('is-open');
        document.getElementById('repMobileDdTrigger')?.setAttribute('aria-expanded', 'false');
        const chevron = document.getElementById('repMobileDdChevron');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }
    function selectRepMobileMethod(btn) {
        const m = document.getElementById('repMethodSelect');
        if (m) m.value = btn?.getAttribute('data-method') ?? '';
        document.querySelectorAll('#repMobileDdMenu .rep-dd-method').forEach(item => item.classList.toggle('is-selected', item === btn));
        updateRepMobileTriggerLabel();
    }
    function selectRepMobileStatus(btn) {
        const s = document.getElementById('repStatusSelect');
        if (s) s.value = btn?.getAttribute('data-status') ?? '';
        document.querySelectorAll('#repMobileDdMenu .rep-dd-status').forEach(item => item.classList.toggle('is-selected', item === btn));
        updateRepMobileTriggerLabel();
    }
    function syncRepDatesFromMobile() {
        const sm = document.getElementById('repStartMobile'), em = document.getElementById('repEndMobile');
        const sd = document.getElementById('repStartDesktop'), ed = document.getElementById('repEndDesktop');
        if (sm && sd) sd.value = sm.value || '';
        if (em && ed) ed.value = em.value || '';
    }

    document.addEventListener('click', e => { if (!document.getElementById('repMobileDropdownWrap')?.contains(e.target)) closeRepMobileDropdown(); });
    window.addEventListener('resize', applyRepKpiViewportState);

    const repReceiptModalEl = document.getElementById('reportReceiptModal');
    const reportOrdersMap = repReceiptModalEl ? JSON.parse(repReceiptModalEl.getAttribute('data-orders') || '{}') : {};
    const reportExcelData = repReceiptModalEl ? JSON.parse(repReceiptModalEl.getAttribute('data-excel') || '{}') : {};
    const formatRp = num => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function exportReportExcel() {
    const form = document.getElementById('repFilterForm');
    const baseUrl = "{{ route('owner.reports.export-excel') }}";
    if (!form) {
        window.location.href = baseUrl;
        return;
    }
    const params = new URLSearchParams(new FormData(form));
    const query = params.toString();
    window.location.href = query ? `${baseUrl}?${query}` : baseUrl;
}

    function openReportReceipt(orderId) {
        const ord = reportOrdersMap[orderId];
        if (!ord || !repReceiptModalEl) return;
        document.getElementById('repRcptOrderId').innerText = ord.id;
        document.getElementById('repRcptOrderTime').innerText = ord.time;
        document.getElementById('repRcptCashierName').innerText = ord.cashier || '-';
        document.getElementById('repRcptCustomerName').innerText = ord.customer;
        document.getElementById('repRcptPaymentMethod').innerText = ord.payment_method || '-';
        document.getElementById('repRcptVoidBadge').style.display = ord.status === 'cancelled' ? 'block' : 'none';

        const itemsContainer = document.getElementById('repRcptItemsList');
        itemsContainer.innerHTML = '';
        if (ord.items?.length) {
            ord.items.forEach(item => {
                const row = document.createElement('div');
                row.style.cssText = 'display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; font-size: 11px;';
                row.innerHTML = `<div style="min-width: 0;"><div style="font-weight: 600;">${item.name}</div><div class="num" style="font-size: 10px; color: var(--mds-muted);">${item.quantity} &times; ${formatRp(item.price)}</div></div><div class="num" style="font-weight: 700; white-space: nowrap;">${formatRp(item.subtotal)}</div>`;
                itemsContainer.appendChild(row);
            });
        } else {
            itemsContainer.innerHTML = '<div style="font-size: 11px; color: var(--mds-muted); font-style: italic;">Rincian item tidak tersedia</div>';
        }

        let html = `<div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800;"><span>Total</span><span>${formatRp(ord.total_amount)}</span></div>`;
        if (ord.payment_method === 'cash') {
            html += `<div style="display: flex; justify-content: space-between; color: var(--mds-muted);"><span>Dibayar</span><span>${formatRp(ord.paid_amount)}</span></div><div style="display: flex; justify-content: space-between; color: #10b981; font-weight: 700;"><span>Kembalian</span><span>${formatRp(ord.change_amount)}</span></div>`;
        } else if (ord.payment_method === 'debt') {
            const sisa = Math.max(0, Number(ord.total_amount || 0) - Number(ord.paid_amount || 0));
            html += `<div style="display: flex; justify-content: space-between; color: var(--mds-muted);"><span>DP / Awal</span><span>${formatRp(ord.paid_amount)}</span></div><div style="display: flex; justify-content: space-between; color: #ef4444; font-weight: 700;"><span>Sisa Bon</span><span>${formatRp(sisa)}</span></div>`;
        }
        document.getElementById('repRcptTotalsBox').innerHTML = html;
        repReceiptModalEl.classList.add('is-open');
    }

    function closeReportReceipt() {
        repReceiptModalEl?.classList.remove('is-open');
        document.body.classList.remove('printing-receipt');
    }
    function printSingleReceipt() {
        document.body.classList.add('printing-receipt');
        window.print();
        setTimeout(() => document.body.classList.remove('printing-receipt'), 500);
    }
    function printFullReport() {
        document.body.classList.remove('printing-receipt');
        window.print();
    }

    document.addEventListener('click', e => { if (e.target === repReceiptModalEl) closeReportReceipt(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeReportReceipt(); });
    document.addEventListener('DOMContentLoaded', () => { applyRepKpiViewportState(); updateRepMobileTriggerLabel(); });
</script>
@endsection