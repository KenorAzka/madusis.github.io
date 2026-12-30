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
        --mds-scroll-thumb: rgba(100, 116, 139, 0.42);
        --mds-scroll-thumb-hover: rgba(71, 85, 105, 0.65);
        --mds-scroll-track: transparent;
    }

    html[data-theme="dark"],
    html.dark,
    body.dark {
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
        --mds-scroll-thumb: rgba(148, 163, 184, 0.34);
        --mds-scroll-thumb-hover: rgba(203, 213, 225, 0.56);
        --mds-scroll-track: rgba(15, 23, 42, 0.28);
    }

    @keyframes mdsFadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .num { font-variant-numeric: tabular-nums; }

    .dbt-index-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 20px 26px 26px;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 16px;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .dbt-index-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .dbt-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .dbt-header-icon {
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
    .dbt-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .dbt-subtitle {
        font-size: 12px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }
    .dbt-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dbt-kpi-toggle-btn {
        display: none;
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        padding: 9px 14px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .dbt-kpi-toggle-btn.is-active {
        background: #1c2a3a;
        color: #ffffff;
        border-color: #1c2a3a;
    }
    .dbt-kpi-collapsed-bar { display: none; }

    .dbt-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr 1fr;
        gap: 14px;
    }
    .mds-kpi-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 16px 18px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        min-height: 110px;
        animation: mdsFadeUp 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.24s ease;
        will-change: transform;
    }
    .mds-kpi-card:nth-child(1) { animation-delay: 0.04s; }
    .mds-kpi-card:nth-child(2) { animation-delay: 0.09s; }
    .mds-kpi-card:nth-child(3) { animation-delay: 0.14s; }
    .mds-kpi-card:nth-child(4) { animation-delay: 0.19s; }
    .mds-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        border-color: rgba(2, 132, 199, 0.35);
    }
    .mds-kpi-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.25);
    }
    .mds-kpi-card.is-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 34px rgba(2, 132, 199, 0.34);
    }
    .mds-kpi-card.accent-amber   { border-top: 3px solid #f59e0b; }
    .mds-kpi-card.accent-blue    { border-top: 3px solid var(--mds-blue); }
    .mds-kpi-card.accent-emerald { border-top: 3px solid #10b981; }

    .mds-kpi-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
    }
    .mds-kpi-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--mds-muted);
    }
    .mds-kpi-card.is-hero .mds-kpi-label { color: rgba(255, 255, 255, 0.85); }
    .mds-kpi-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }
    .mds-kpi-card.is-hero .mds-kpi-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }
    .icon-blue    { background: rgba(2, 132, 199, 0.16); color: var(--mds-blue); }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }

    .mds-kpi-value {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.2;
        margin: 10px 0 4px;
        color: var(--mds-navy);
        position: relative;
        z-index: 2;
    }
    .mds-kpi-card.is-hero .mds-kpi-value { font-size: 25px; color: #ffffff; }
    .mds-kpi-foot {
        font-size: 11px;
        color: var(--mds-muted);
        position: relative;
        z-index: 2;
    }
    .mds-kpi-card.is-hero .mds-kpi-foot { color: rgba(255, 255, 255, 0.82); }

    .dbt-panel {
        flex: 1;
        min-height: 0;
        min-width: 0;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both;
    }

    .dbt-toolbar {
        padding: 14px 20px;
        border-bottom: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }
    .dbt-toolbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex: 1 1 280px;
        min-width: 0;
    }
    .dbt-search-box {
        position: relative;
        flex: 1 1 220px;
        max-width: 320px;
        min-width: 170px;
    }
    .dbt-search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mds-muted);
        font-size: 12px;
        pointer-events: none;
    }
    .dbt-input,
    .dbt-select {
        height: 37px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
    }
    .dbt-input { padding: 0 12px 0 34px; width: 100%; }
    .dbt-select { padding: 0 12px; cursor: pointer; }
    .dbt-input:focus,
    .dbt-select:focus {
        border-color: var(--mds-blue);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
    }

    .dbt-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        padding: 0 20px 18px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: var(--mds-scroll-thumb) var(--mds-scroll-track);
    }
    .dbt-table-scroll::-webkit-scrollbar { width: 9px; height: 9px; }
    .dbt-table-scroll::-webkit-scrollbar-track {
        background: var(--mds-scroll-track);
        margin: 6px 0;
    }
    .dbt-table-scroll::-webkit-scrollbar-thumb {
        background: var(--mds-scroll-thumb);
        border: 2px solid transparent;
        background-clip: content-box;
        border-radius: 999px;
    }
    .dbt-table-scroll::-webkit-scrollbar-thumb:hover {
        background: var(--mds-scroll-thumb-hover);
        background-clip: content-box;
    }

    .dbt-table {
        width: 100%;
        min-width: 680px;
        border-collapse: separate;
        border-spacing: 0 8px;
        font-size: 12px;
    }
    .dbt-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: var(--mds-surface);
        color: var(--mds-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 12px 14px;
        border-bottom: 1px solid var(--mds-border);
        white-space: nowrap;
    }
    .dbt-table tbody tr.debt-row {
        background: var(--mds-surface);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease;
    }
    .dbt-table tbody tr.debt-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.09);
    }
    .dbt-table tbody tr.debt-row td {
        padding: 13px 14px;
        border-top: 1px solid var(--mds-border);
        border-bottom: 1px solid var(--mds-border);
        vertical-align: middle;
    }
    .dbt-table tbody tr.debt-row td:first-child {
        border-left: 3px solid var(--mds-blue);
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    .dbt-table tbody tr.debt-row td:last-child {
        border-right: 1px solid var(--mds-border);
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .badge-status-paid {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.16);
        color: #15803d;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .badge-status-partial {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: rgba(245, 158, 11, 0.18);
        color: #b45309;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .badge-status-unpaid {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: rgba(239, 68, 68, 0.16);
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    html[data-theme="dark"] .badge-status-paid,
    html.dark .badge-status-paid,
    body.dark .badge-status-paid { color: #6ee7b7; }
    html[data-theme="dark"] .badge-status-partial,
    html.dark .badge-status-partial,
    body.dark .badge-status-partial { color: #fcd34d; }
    html[data-theme="dark"] .badge-status-unpaid,
    html.dark .badge-status-unpaid,
    body.dark .badge-status-unpaid { color: #fca5a5; }

    .btn-dbt-manage {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        padding: 7px 14px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.2);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease;
    }
    .btn-dbt-manage:hover {
        transform: translateY(-1.5px);
        box-shadow: 0 10px 20px rgba(2, 132, 199, 0.32);
    }
    .btn-dbt-manage:active { transform: scale(0.96); }

.btn-dbt-delete-paid {
        background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
        color: #ffffff;
        border: none;
        padding: 10px 16px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
        font-family: inherit;
        box-shadow: 0 8px 18px rgba(220, 38, 38, 0.25);
        transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-dbt-delete-paid:hover {
        transform: translateY(-1.5px);
        filter: brightness(1.06);
        box-shadow: 0 12px 22px rgba(220, 38, 38, 0.34);
    }
    .btn-dbt-delete-paid:active { transform: scale(0.97); }
    html[data-theme="dark"] .btn-dbt-delete-paid,
    html.dark .btn-dbt-delete-paid,
    body.dark .btn-dbt-delete-paid {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #ffffff;
        border: none;
    }

    .debt-amount-due { color: #dc2626; }
    .debt-amount-settled { color: #16a34a; }
    html[data-theme="dark"] .debt-amount-due,
    html.dark .debt-amount-due,
    body.dark .debt-amount-due { color: #fca5a5; }
    html[data-theme="dark"] .debt-amount-settled,
    html.dark .debt-amount-settled,
    body.dark .debt-amount-settled { color: #6ee7b7; }

    .dbt-mobile-list { display: none; }
    .dbt-mobile-card {
        width: 100%;
        box-sizing: border-box;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-left: 4px solid var(--mds-blue);
        border-radius: 13px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .dbt-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
    }
    .dbt-mobile-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 9px;
        padding: 8px 10px;
    }
    .dbt-mobile-actions .btn-dbt-manage { width: 100%; }

    /* Modal konfirmasi selaras dengan layouts/app.blade.php */
    .mds-confirm-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 18, 28, 0.62);
        backdrop-filter: blur(5px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        z-index: 1000000;
        opacity: 0;
        transition: opacity 0.22s ease;
    }
    .mds-confirm-backdrop.is-open {
        display: flex;
        opacity: 1;
    }
    .mds-confirm-dialog {
        width: 100%;
        max-width: 390px;
        background: var(--mds-surface);
        color: var(--mds-text);
        border: 1px solid var(--mds-border);
        border-radius: 18px;
        box-shadow: 0 24px 54px rgba(2, 6, 23, 0.42);
        overflow: hidden;
        transform: translateY(14px) scale(0.96);
        opacity: 0;
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
    }
    .mds-confirm-backdrop.is-open .mds-confirm-dialog {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
    .mds-confirm-body {
        padding: 22px 22px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
    }
    .mds-confirm-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.28);
        color: #ef4444;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }
    .mds-confirm-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--mds-navy);
    }
    .mds-confirm-desc {
        font-size: 12px;
        line-height: 1.55;
        color: var(--mds-muted);
    }
    .mds-confirm-foot {
        padding: 12px 18px 18px;
        display: flex;
        gap: 10px;
    }
    .mds-confirm-btn {
        flex: 1;
        height: 40px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
    }
    .mds-confirm-btn:active { transform: scale(0.97); }
    .mds-confirm-cancel {
        background: var(--mds-surface-2);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
    }
    .mds-confirm-cancel:hover { border-color: var(--mds-blue); }
    .mds-confirm-danger {
        background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 8px 18px rgba(239, 68, 68, 0.28);
    }
    .mds-confirm-danger:hover { filter: brightness(1.06); }

    @media (max-width: 1120px) {
        .kpi-showcase-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .dbt-index-wrap { height: auto; min-height: 100dvh; overflow: visible; padding: 12px 10px 24px; gap: 10px; }
        .dbt-kpi-toggle-btn { display: inline-flex; }
        .dbt-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            background: var(--mds-surface);
            border: 1px dashed var(--mds-border);
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 11px;
            color: var(--mds-muted);
        }
        .dbt-kpi-collapsed-bar.is-hidden { display: none; }
        .dbt-quick-stats { display: flex; flex-wrap: wrap; gap: 6px; }
        .dbt-quick-chip {
            font-size: 10px;
            font-weight: 600;
            color: var(--mds-text);
            background: var(--mds-surface-2);
            border: 1px solid var(--mds-border);
            padding: 3px 8px;
            border-radius: 999px;
        }
        .dbt-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -10px;
            pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .dbt-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .dbt-kpi-inner { overflow: hidden; }
        .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); }
        .dbt-header-actions { width: 100%; }
        .dbt-kpi-toggle-btn,
        .dbt-header-actions > form { flex: 1 1 130px; margin: 0; }
        .dbt-header-actions > form > .btn-dbt-delete-paid { width: 100%; }
        .dbt-search-box, .dbt-select { flex: 1 1 100%; max-width: 100%; }
    }
    @media (max-width: 640px) {
        .dbt-table-scroll { display: none; }
        .dbt-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px;
            max-height: 64dvh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--mds-scroll-thumb) var(--mds-scroll-track);
        }
        .dbt-mobile-list::-webkit-scrollbar { width: 7px; }
        .dbt-mobile-list::-webkit-scrollbar-track { background: var(--mds-scroll-track); }
        .dbt-mobile-list::-webkit-scrollbar-thumb {
            background: var(--mds-scroll-thumb);
            border-radius: 999px;
        }
        .dbt-mobile-list::-webkit-scrollbar-thumb:hover {
            background: var(--mds-scroll-thumb-hover);
        }
    }
</style>
@endsection

@section('content')
@php
    $debtList = collect($debts ?? []);
    $totalRemainingAll = $debtList->sum(fn($d) => max(0, (float) ($d->remaining_debt ?? 0)));
    $unpaidCount = $debtList->where('status', 'unpaid')->count();
    $partialCount = $debtList->where('status', 'partial')->count();
    $paidCount = $debtList->where('status', 'paid')->count();
@endphp

<div class="dbt-index-wrap">
    <header class="dbt-index-header">
        <div class="dbt-header-left">
            <div class="dbt-header-icon"><i class="fa-solid fa-book-open-reader"></i></div>
            <div>
                <h1 class="dbt-title">Buku Utang &amp; Bon Pelanggan</h1>
                <p class="dbt-subtitle">Pantau sisa piutang, cicilan berjalan, dan pelunasan bon pelanggan warung</p>
            </div>
        </div>

        <div class="dbt-header-actions">
            <button type="button" class="dbt-kpi-toggle-btn" id="toggleDbtKpiBtn" onclick="toggleDbtKpiPanel()" aria-expanded="false" aria-controls="dbtKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleDbtKpiIcon"></i>
                <span id="toggleDbtKpiLabel">Tampilkan KPI</span>
            </button>

            <form id="deletePaidDebtsForm" action="{{ route('debts.archivePaid') }}" method="POST" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="button" class="btn-dbt-delete-paid" onclick="openDeletePaidModal()">
                    <i class="fa-solid fa-trash-can"></i> Hapus yang Sudah Lunas
                </button>
            </form>
        </div>
    </header>

    <div class="dbt-kpi-collapsed-bar" id="dbtKpiCollapsedBar">
        <div class="dbt-quick-stats">
            <span class="dbt-quick-chip num">Utang: <strong>Rp {{ number_format($totalRemainingAll, 0, ',', '.') }}</strong></span>
            <span class="dbt-quick-chip num">Belum: <strong>{{ $unpaidCount }}</strong></span>
            <span class="dbt-quick-chip num">Lunas: <strong>{{ $paidCount }}</strong></span>
        </div>
        <span>Klik <strong>Tampilkan KPI</strong></span>
    </div>

    <div class="dbt-kpi-wrapper" id="dbtKpiWrapper">
        <div class="dbt-kpi-inner">
            <section class="kpi-showcase-grid">
                <div class="mds-kpi-card is-hero">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Total Sisa Utang</span>
                        <span class="mds-kpi-icon"><i class="fa-solid fa-wallet"></i></span>
                    </div>
                    <div class="mds-kpi-value num">Rp {{ number_format($totalRemainingAll, 0, ',', '.') }}</div>
                    <div class="mds-kpi-foot">Akumulasi piutang aktif</div>
                </div>

                <div class="mds-kpi-card accent-amber">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Belum Lunas</span>
                        <span class="mds-kpi-icon icon-amber"><i class="fa-solid fa-clock"></i></span>
                    </div>
                    <div class="mds-kpi-value num">{{ $unpaidCount }} Bon</div>
                    <div class="mds-kpi-foot">Belum ada cicilan masuk</div>
                </div>

                <div class="mds-kpi-card accent-blue">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Sedang Dicicil</span>
                        <span class="mds-kpi-icon icon-blue"><i class="fa-solid fa-coins"></i></span>
                    </div>
                    <div class="mds-kpi-value num">{{ $partialCount }} Bon</div>
                    <div class="mds-kpi-foot">Pembayaran bertahap</div>
                </div>

                <div class="mds-kpi-card accent-emerald">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Sudah Lunas</span>
                        <span class="mds-kpi-icon icon-emerald"><i class="fa-solid fa-circle-check"></i></span>
                    </div>
                    <div class="mds-kpi-value num">{{ $paidCount }} Bon</div>
                    <div class="mds-kpi-foot">&#8599; Siap dihapus</div>
                </div>
            </section>
        </div>
    </div>

    <section class="dbt-panel">
        <div class="dbt-toolbar">
            <div class="dbt-toolbar-left">
                <div class="dbt-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="debtSearchInput" oninput="filterDebtsTable()"
                        placeholder="Cari nama pelanggan atau ID order..." class="dbt-input">
                </div>

                <select id="debtStatusFilter" onchange="filterDebtsTable()" class="dbt-select">
                    <option value="">Semua Status</option>
                    <option value="unpaid">Belum Lunas</option>
                    <option value="partial">Dicicil</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>

            <span style="font-size: 12px; color: var(--mds-muted);" id="debtCountInfo">
                Menampilkan <strong class="num" style="color:var(--mds-navy);">{{ $debtList->count() }}</strong> data utang
            </span>
        </div>

        <div class="dbt-table-scroll">
            <table class="dbt-table" id="debtsIndexTable">
                <thead>
                    <tr style="text-align: left;">
                        <th>ID Order / Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Sisa Utang</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="debtTableBody">
                    @forelse($debtList as $debt)
                    <tr class="debt-row"
                        data-customer="{{ strtolower($debt->customer->name ?? 'umum') }}"
                        data-order="{{ strtolower((string) $debt->order_id) }}"
                        data-status="{{ strtolower((string) $debt->status) }}">
                        <td style="white-space: nowrap;">
                            <strong style="color:var(--mds-navy);">#{{ $debt->order_id }}</strong><br>
                            <span class="num" style="font-size: 10.5px; color: var(--mds-muted);">{{ optional($debt->created_at)->format('d/m/Y H:i') }}</span>
                        </td>
                        <td style="font-weight: 700; color: var(--mds-navy); white-space: nowrap;">
                            {{ $debt->customer->name ?? 'Umum' }}
                        </td>
                        <td @class([
                                'debt-amount-due' => (float) $debt->remaining_debt > 0,
                                'debt-amount-settled' => (float) $debt->remaining_debt <= 0,
                            ])
                            class="num"
                            style="font-weight: 800; white-space: nowrap;">
                            Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}
                        </td>
                        <td style="white-space: nowrap;">
                            @if($debt->status === 'paid')
                                <span class="badge-status-paid">LUNAS</span>
                            @elseif($debt->status === 'partial')
                                <span class="badge-status-partial">DICICIL</span>
                            @else
                                <span class="badge-status-unpaid">BELUM LUNAS</span>
                            @endif
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ route('debts.show', $debt->id) }}" class="btn-dbt-manage">
                                <i class="fa-solid fa-eye"></i> Kelola / Bayar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyDebtRow">
                        <td colspan="5" style="text-align: center; padding: 34px; color: var(--mds-muted);">
                            <i class="fa-solid fa-folder-open" style="font-size: 26px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                            Tidak ada data utang atau bon saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dbt-mobile-list" id="debtMobileList">
            @forelse($debtList as $debt)
            <div class="dbt-mobile-card debt-mobile-item"
                data-customer="{{ strtolower($debt->customer->name ?? 'umum') }}"
                data-order="{{ strtolower((string) $debt->order_id) }}"
                data-status="{{ strtolower((string) $debt->status) }}">
                <div class="dbt-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">
                            {{ $debt->customer->name ?? 'Umum' }}
                        </div>
                        <div class="num" style="font-size: 10px; color: var(--mds-muted); overflow-wrap: anywhere;">
                            Order #{{ $debt->order_id }} &bull; {{ optional($debt->created_at)->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    @if($debt->status === 'paid')
                        <span class="badge-status-paid">LUNAS</span>
                    @elseif($debt->status === 'partial')
                        <span class="badge-status-partial">DICICIL</span>
                    @else
                        <span class="badge-status-unpaid">BELUM LUNAS</span>
                    @endif
                </div>

                <div class="dbt-mobile-meta">
                    <span style="font-size: 10px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase;">Sisa Utang</span>
                    <span @class([
                            'debt-amount-due' => (float) $debt->remaining_debt > 0,
                            'debt-amount-settled' => (float) $debt->remaining_debt <= 0,
                        ])
                        class="num"
                        style="font-size: 12px; font-weight: 800; overflow-wrap: anywhere;">
                        Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}
                    </span>
                </div>

                <div class="dbt-mobile-actions">
                    <a href="{{ route('debts.show', $debt->id) }}" class="btn-dbt-manage">
                        <i class="fa-solid fa-eye"></i> Kelola / Bayar
                    </a>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                <i class="fa-solid fa-folder-open" style="font-size: 22px; margin-bottom: 6px; display: block; opacity: 0.5;"></i>
                Tidak ada data utang atau bon saat ini.
            </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@section('modals')
<div id="mdsDeletePaidModal" class="mds-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="mdsDeletePaidTitle" onclick="if (event.target === this) closeDeletePaidModal();">
    <div class="mds-confirm-dialog">
        <div class="mds-confirm-body">
            <div class="mds-confirm-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <div id="mdsDeletePaidTitle" class="mds-confirm-title">Hapus Utang yang Sudah Lunas?</div>
            <p class="mds-confirm-desc">
                Semua data bon dengan status <strong>LUNAS</strong> ({{ $paidCount }} bon) akan dihapus permanen dari daftar dan tidak dapat dikembalikan.
            </p>
        </div>
        <div class="mds-confirm-foot">
            <button type="button" class="mds-confirm-btn mds-confirm-cancel" onclick="closeDeletePaidModal()">
                Batal
            </button>
            <button type="button" class="mds-confirm-btn mds-confirm-danger" onclick="submitDeletePaidDebts()">
                <i class="fa-solid fa-trash-can"></i> Ya, Hapus
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileDbtKpiOpen = false;

    function openDeletePaidModal() {
        const modal = document.getElementById('mdsDeletePaidModal');
        if (!modal) return;
        modal.style.display = 'flex';
        requestAnimationFrame(() => modal.classList.add('is-open'));
    }

    function closeDeletePaidModal() {
        const modal = document.getElementById('mdsDeletePaidModal');
        if (!modal) return;
        modal.classList.remove('is-open');
        setTimeout(() => {
            if (!modal.classList.contains('is-open')) {
                modal.style.display = 'none';
            }
        }, 220);
    }

    function submitDeletePaidDebts() {
        const form = document.getElementById('deletePaidDebtsForm');
        if (form) form.submit();
    }

    function isMobileDbtViewport() {
        return window.innerWidth <= 768;
    }

    function applyDbtKpiViewportState() {
        const wrapper = document.getElementById('dbtKpiWrapper');
        const btn = document.getElementById('toggleDbtKpiBtn');
        const label = document.getElementById('toggleDbtKpiLabel');
        const icon = document.getElementById('toggleDbtKpiIcon');
        const collapsedBar = document.getElementById('dbtKpiCollapsedBar');

        if (!isMobileDbtViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Sembunyikan KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileDbtKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileDbtKpiOpen);
        btn?.classList.toggle('is-active', isMobileDbtKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileDbtKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileDbtKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileDbtKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleDbtKpiPanel() {
        if (!isMobileDbtViewport()) return;
        isMobileDbtKpiOpen = !isMobileDbtKpiOpen;
        applyDbtKpiViewportState();
    }

    function filterDebtsTable() {
        const keyword = (document.getElementById('debtSearchInput')?.value || '').toLowerCase().trim();
        const statusFilter = (document.getElementById('debtStatusFilter')?.value || '').toLowerCase().trim();
        const rows = Array.from(document.querySelectorAll('#debtTableBody tr.debt-row'));
        const mobileCards = Array.from(document.querySelectorAll('#debtMobileList .debt-mobile-item'));
        let visibleCount = 0;

        rows.forEach((row, idx) => {
            const customerName = row.getAttribute('data-customer') || '';
            const orderId = row.getAttribute('data-order') || '';
            const status = row.getAttribute('data-status') || '';

            const matchSearch = !keyword || customerName.includes(keyword) || orderId.includes(keyword);
            const matchStatus = !statusFilter || status === statusFilter;
            const isMatch = matchSearch && matchStatus;

            row.style.display = isMatch ? '' : 'none';
            if (mobileCards[idx]) {
                mobileCards[idx].style.display = isMatch ? '' : 'none';
            }
            if (isMatch) visibleCount++;
        });

        const countInfo = document.getElementById('debtCountInfo');
        if (countInfo) {
            countInfo.innerHTML = `Menampilkan <strong class="num" style="color:var(--mds-navy);">${visibleCount}</strong> data utang`;
        }
    }

    window.addEventListener('resize', function () {
        applyDbtKpiViewportState();
        filterDebtsTable();
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyDbtKpiViewportState();
        filterDebtsTable();

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDeletePaidModal();
            }
        });
    });
</script>
@endsection