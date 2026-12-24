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

    html[data-theme="dark"] {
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

    .adm-dash-wrap {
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

    .adm-dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .adm-header-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .adm-header-icon {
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
    .adm-title { font-size: 20px; font-weight: 800; color: var(--mds-navy); margin: 0; letter-spacing: -0.02em; line-height: 1.2; }
    .adm-subtitle { font-size: 12px; color: var(--mds-muted); margin: 3px 0 0; }
    .adm-header-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    .adm-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .adm-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(2, 132, 199, 0.38); }
    .adm-btn-primary:active { transform: scale(0.97); }

    .adm-kpi-toggle-btn { display: none; }
    .adm-kpi-collapsed-bar { display: none; }

    .adm-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid { display: grid; grid-template-columns: 1.25fr 1fr 1fr 1fr; gap: 14px; }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 16px;
        padding: 16px 18px;
        color: var(--mds-text);
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 108px;
        animation: mdsFadeUp 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.24s ease;
        will-change: transform;
        --hover-glow: rgba(2, 132, 199, 0.16);
        --hover-sheen: rgba(2, 132, 199, 0.06);
    }
    html[data-theme="dark"] .kpi-gradient-card { --hover-glow: rgba(56, 189, 248, 0.24); --hover-sheen: rgba(125, 211, 252, 0.08); }
    .kpi-gradient-card:nth-child(1) { animation-delay: 0.04s; }
    .kpi-gradient-card:nth-child(2) { animation-delay: 0.09s; }
    .kpi-gradient-card:nth-child(3) { animation-delay: 0.14s; }
    .kpi-gradient-card:nth-child(4) { animation-delay: 0.19s; }
    .kpi-gradient-card::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        background: linear-gradient(125deg, transparent 18%, var(--hover-sheen) 48%, transparent 78%);
        opacity: 0;
        transition: opacity 0.28s ease;
        pointer-events: none;
        z-index: 1;
    }
    .kpi-gradient-card:hover::before { opacity: 1; }
    .kpi-gradient-card:hover { transform: translateY(-4px) scale(1.012); border-color: rgba(56, 189, 248, 0.55); box-shadow: 0 18px 34px rgba(7, 13, 21, 0.22), 0 0 28px -6px var(--hover-glow); }
    .kpi-grad-indigo { background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%); border: none; color: #ffffff; box-shadow: 0 14px 28px rgba(2, 132, 199, 0.25); }
    .kpi-grad-indigo:hover { box-shadow: 0 20px 38px rgba(2, 132, 199, 0.4), 0 0 32px -4px rgba(56, 189, 248, 0.42); }
    .kpi-grad-emerald { border-top: 3px solid #10b981; }
    .kpi-grad-cyan    { border-top: 3px solid var(--mds-blue); }
    .kpi-grad-amber   { border-top: 3px solid #f59e0b; }
    .kpi-card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; position: relative; z-index: 2; }
    .kpi-mini-icon { width: 30px; height: 30px; border-radius: 10px; background: var(--mds-blue-soft); color: var(--mds-blue); display: inline-flex; align-items: center; justify-content: center; font-size: 12.5px; flex-shrink: 0; transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1); }
    .kpi-gradient-card:hover .kpi-mini-icon { transform: scale(1.1); }
    .kpi-grad-indigo .kpi-mini-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .kpi-grad-emerald .kpi-mini-icon { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .kpi-grad-amber .kpi-mini-icon { background: rgba(245, 158, 11, 0.18); color: #f59e0b; }
    .kpi-card-label { font-size: 11.5px; font-weight: 600; color: var(--mds-muted); position: relative; z-index: 2; }
    .kpi-grad-indigo .kpi-card-label { color: rgba(255, 255, 255, 0.86); }
    .kpi-card-value { font-size: 21px; font-weight: 800; line-height: 1.2; margin: 8px 0 3px; position: relative; z-index: 2; letter-spacing: -0.025em; color: var(--mds-navy); word-break: break-word; }
    .kpi-grad-indigo .kpi-card-value { font-size: 24px; color: #ffffff; }
    .kpi-card-sub { font-size: 11px; color: var(--mds-muted); position: relative; z-index: 2; }
    .kpi-grad-indigo .kpi-card-sub { color: rgba(255, 255, 255, 0.82); }
    .kpi-watermark-icon { position: absolute; right: -10px; bottom: -14px; font-size: 68px; color: rgba(148, 163, 184, 0.12); pointer-events: none; z-index: 0; }
    .kpi-grad-indigo .kpi-watermark-icon { color: rgba(255, 255, 255, 0.1); }

    .adm-filter-card {
        background: var(--mds-surface);
        padding: 12px 16px;
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-card-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        flex-shrink: 0;
        animation: mdsFadeUp 0.46s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
    }
    .adm-filter-controls { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; flex: 1 1 320px; min-width: 0; }
    .adm-desktop-filters { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .adm-mobile-dropdown-wrap { display: none; }
    .adm-input, .adm-select {
        height: 37px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }
    .adm-input::placeholder { color: var(--mds-muted); }
    .adm-input:focus, .adm-select:focus { border-color: var(--mds-blue); background: var(--mds-surface); box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18); }
    .adm-btn-reset {
        height: 37px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        color: var(--mds-navy);
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .adm-btn-reset:hover { background: var(--mds-blue-soft); border-color: var(--mds-blue); color: var(--mds-blue-dark); }

    .adm-table-card {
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
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both;
    }

    .adm-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .adm-table-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .adm-table-scroll::-webkit-scrollbar-track { background: var(--mds-surface-2); }
    .adm-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.45); border-radius: 999px; }

    .adm-table {
        width: 100%;
        min-width: 920px;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }
    .adm-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: var(--mds-surface-2);
        padding: 12px 14px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--mds-muted);
        border-bottom: 1px solid var(--mds-border);
        white-space: nowrap;
        vertical-align: middle;
    }
    .adm-table td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid var(--mds-border);
        color: var(--mds-text);
        overflow: hidden;
    }
    .adm-table tbody tr.product-row { transition: background-color 0.16s ease; }
    .adm-table tbody tr.product-row:last-child td { border-bottom: none; }
    .adm-table tbody tr.product-row:hover { background: var(--mds-surface-2); }

    .th-left, .td-left { text-align: left; }
    .th-center, .td-center { text-align: center; }
    .th-right, .td-right { text-align: right; }

    .prod-cell { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .prod-thumb {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--mds-border);
        flex-shrink: 0;
        background: var(--mds-surface-2);
    }
    .prod-thumb-fallback {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--mds-muted);
        flex-shrink: 0;
    }
    .prod-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--mds-navy);
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .prod-sku {
        font-size: 10.5px;
        color: var(--mds-muted);
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cat-text {
        display: inline-block;
        max-width: 100%;
        padding: 4px 10px;
        border-radius: 8px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        color: var(--mds-muted);
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .price-main { font-size: 13px; font-weight: 800; color: var(--mds-navy); line-height: 1.25; }
    .price-sub { font-size: 10.5px; font-weight: 600; color: var(--mds-muted); margin-top: 2px; }
    .price-sub.is-pos { color: var(--mds-blue); }
    .price-sub.is-neg { color: #dc2626; }
    html[data-theme="dark"] .price-sub.is-neg { color: #f87171; }

    .stock-box { width: 100%; max-width: 158px; margin: 0 auto; }
    .stock-top { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 4px; }
    .stock-label { font-size: 10.5px; font-weight: 700; color: var(--mds-muted); }
    .stock-label.is-low { color: #dc2626; }
    html[data-theme="dark"] .stock-label.is-low { color: #f87171; }
    .stock-qty { font-size: 12px; font-weight: 700; color: var(--mds-navy); }
    .stock-meter {
        width: 100%;
        height: 4px;
        border-radius: 999px;
        background: var(--mds-border);
        overflow: hidden;
    }
    .stock-meter-fill {
        width: var(--stock-pct, 0%);
        height: 100%;
        border-radius: 999px;
        background: var(--mds-blue);
        transition: width 0.35s ease;
    }
    .stock-meter-fill.is-low { background: #ef4444; }

    .status-badge {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        border: 1px solid transparent;
    }
    .status-badge::before { content: ""; width: 6px; height: 6px; border-radius: 999px; background: currentColor; }
    .status-active { background: var(--mds-surface-2); border-color: var(--mds-border); color: var(--mds-navy); }
    .status-inactive { background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.25); color: #dc2626; }
    html[data-theme="dark"] .status-inactive { color: #f87171; }

    .adm-action-group { display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap; }
    .btn-action-edit {
        background: var(--mds-surface-2);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        text-decoration: none;
        padding: 6px 10px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s ease;
    }
    .btn-action-edit:hover {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        border-color: transparent;
        transform: translateY(-1px);
    }
    .btn-action-delete {
        background: var(--mds-surface-2);
        color: var(--mds-muted);
        border: 1px solid var(--mds-border);
        padding: 6px 10px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        font-family: inherit;
        transition: all 0.2s ease;
    }
    .btn-action-delete:hover {
        background: rgba(239, 68, 68, 0.14);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.35);
        transform: translateY(-1px);
    }
    html[data-theme="dark"] .btn-action-delete:hover { color: #f87171; }

    .adm-mobile-list { display: none; }
    .adm-mobile-card {
        width: 100%;
        box-sizing: border-box;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 12px;
        padding: 11px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .adm-mobile-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
    .adm-mobile-prod-info { display: flex; align-items: center; gap: 9px; min-width: 0; flex: 1; }
    .adm-mobile-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 9px;
        padding: 7px 9px;
    }
    .adm-mobile-stat-item { display: flex; flex-direction: column; gap: 1px; }
    .adm-mobile-stat-label { font-size: 9px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase; }
    .adm-mobile-stat-val { font-size: 11px; font-weight: 700; color: var(--mds-navy); overflow-wrap: anywhere; }
    .adm-mobile-stat-val.is-pos { color: var(--mds-blue); }
    .adm-mobile-stat-val.is-neg { color: #dc2626; }
    html[data-theme="dark"] .adm-mobile-stat-val.is-neg { color: #f87171; }
    .adm-mobile-actions { display: flex; gap: 6px; }
    .adm-mobile-actions .btn-action-edit,
    .adm-mobile-actions .btn-action-delete { flex: 1; justify-content: center; padding: 7px 8px; font-size: 10.5px; }

    @media (max-width: 1120px) { .kpi-showcase-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 768px) {
        .adm-dash-wrap { height: auto; min-height: 100dvh; overflow: visible; padding: 12px 10px 24px; gap: 10px; }
        .adm-kpi-toggle-btn { background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border); padding: 9px 14px; border-radius: 11px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .adm-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .adm-kpi-collapsed-bar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px; background: var(--mds-surface); border: 1px dashed var(--mds-border); border-radius: 12px; padding: 8px 12px; }
        .adm-kpi-collapsed-bar.is-hidden { display: none; }
        .adm-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .adm-quick-chip { font-size: 10px; font-weight: 600; color: var(--mds-text); background: var(--mds-surface-2); border: 1px solid var(--mds-border); padding: 2px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px; }
        .adm-kpi-wrapper { display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -10px; pointer-events: none; transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease; }
        .adm-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .adm-kpi-inner { overflow: hidden; }
        .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
        .adm-table-card { flex: none; border-radius: 14px; }
    }
    @media (max-width: 640px) {
        .adm-desktop-filters { display: none; }
        .adm-mobile-dropdown-wrap { position: relative; display: block; width: 100%; }
        .adm-mobile-dd-trigger { width: 100%; height: 37px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--mds-border); background: var(--mds-surface-2); color: var(--mds-text); font-size: 11.5px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
        .adm-mobile-dd-menu { display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 90; background: var(--mds-surface); border: 1px solid var(--mds-border); border-radius: 12px; box-shadow: 0 12px 24px rgba(7, 13, 21, 0.28); max-height: 220px; overflow-y: auto; padding: 4px 0; }
        .adm-mobile-dd-menu.is-open { display: block; }
        .adm-mobile-dd-group { padding: 5px 10px 3px; font-size: 9.5px; font-weight: 700; text-transform: uppercase; color: var(--mds-muted); background: var(--mds-surface-2); border-top: 1px solid var(--mds-border); border-bottom: 1px solid var(--mds-border); }
        .adm-mobile-dd-group:first-child { border-top: none; }
        .adm-mobile-dd-item { width: 100%; border: none; background: transparent; text-align: left; padding: 8px 12px; font-size: 11.5px; color: var(--mds-text); cursor: pointer; }
        .adm-mobile-dd-item:hover, .adm-mobile-dd-item.is-selected { background: var(--mds-blue-soft); color: var(--mds-blue-dark); font-weight: 700; }
        .adm-table-scroll { display: none; }
        .adm-mobile-list { display: flex; flex-direction: column; gap: 8px; padding: 12px; max-height: 64dvh; overflow-y: auto; }
    }
    @media (max-width: 600px) {
        .adm-dash-header > .adm-header-left { width: 100%; }
        .adm-header-actions { width: 100%; }
        .adm-kpi-toggle-btn, .adm-header-actions .adm-btn-primary { flex: 1 1 130px; }
        .adm-btn-reset { flex: 1 1 100%; }
    }
</style>
@endsection

@section('content')
@php
    $prodCollection = collect($products ?? []);
    $totalProductsCount = $prodCollection->count();
    $lowStockCount = $prodCollection->filter(fn($p) => (int) ($p->stock ?? 0) <= 6)->count();
    $inactiveCount = $prodCollection->filter(fn($p) => empty($p->is_available))->count();
    $totalStockCapital = $prodCollection->sum(function($p) {
        return max(0, (int) ($p->stock ?? 0)) * max(0, (float) ($p->purchase_price ?? 0));
    });
    $maxStockVal = max(1, (int) ($prodCollection->max('stock') ?? 1));
    $categoryOptions = $prodCollection
        ->map(fn($p) => data_get($p, 'category.name'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="adm-dash-wrap">
    <div class="adm-dash-header">
        <div class="adm-header-left">
            <div class="adm-header-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div>
                <h2 class="adm-title">Manajemen Stok</h2>
                <p class="adm-subtitle">Kelola harga modal, harga jual, margin, stok gudang, eceran, dan ketersediaan barang warung</p>
            </div>
        </div>
        <div class="adm-header-actions">
            <button type="button" class="adm-kpi-toggle-btn" id="toggleAdmKpiBtn" onclick="toggleAdmKpiPanel()" aria-expanded="false" aria-controls="admKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleAdmKpiIcon"></i>
                <span id="toggleAdmKpiLabel">Tampilkan KPI</span>
            </button>
            <a href="{{ route('admin.products.create') }}" class="adm-btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <div class="adm-kpi-collapsed-bar" id="admKpiCollapsedBar">
        <div class="adm-quick-stats">
            <span class="adm-quick-chip"><i class="fa-solid fa-boxes-stacked" style="color: var(--mds-blue);"></i> Produk: <strong class="num">{{ $totalProductsCount }}</strong></span>
            <span class="adm-quick-chip"><i class="fa-solid fa-eye-slash" style="color: var(--mds-blue-dark);"></i> Non-Aktif: <strong class="num">{{ $inactiveCount }}</strong></span>
            <span class="adm-quick-chip"><i class="fa-solid fa-triangle-exclamation" style="color: #d97706;"></i> Stok Kritis: <strong class="num">{{ $lowStockCount }}</strong></span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong></span>
    </div>

    <div class="adm-kpi-wrapper" id="admKpiWrapper">
        <div class="adm-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Produk</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalProductsCount }} Item</div>
                    <div class="kpi-card-sub">Akumulasi katalog warung</div>
                    <i class="fa-solid fa-boxes-stacked kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Estimasi Nilai Modal</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-coins"></i></span>
                    </div>
                    <div class="kpi-card-value num">Rp {{ number_format($totalStockCapital, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Stok &times; harga beli</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Produk Non-Aktif</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-eye-slash"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $inactiveCount }} Item</div>
                    <div class="kpi-card-sub">Status tidak tersedia</div>
                    <i class="fa-solid fa-receipt kpi-watermark-icon"></i>
                </div>
                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Stok Kritis (&le; 6)</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $lowStockCount }} Item</div>
                    <div class="kpi-card-sub">Perlu restock segera</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-filter-card">
        <div class="adm-filter-controls">
            <div style="position: relative; min-width: 190px; flex: 1; max-width: 300px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--mds-muted); font-size: 12px;"></i>
                <input type="text" id="adminProductSearch" oninput="applyAdminFilters()" placeholder="Cari nama produk atau kategori..." class="adm-input" style="width: 100%; padding-left: 34px;">
            </div>

            <div class="adm-desktop-filters">
                <select id="adminCategoryFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categoryOptions as $catName)
                        <option value="{{ strtolower($catName) }}">{{ $catName }}</option>
                    @endforeach
                </select>
                <select id="adminStatusFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Non-Aktif</option>
                </select>
                <select id="adminStockFilter" onchange="applyAdminFilters()" class="adm-select">
                    <option value="">Semua Stok</option>
                    <option value="low">Stok Kritis (&le; 6)</option>
                    <option value="empty">Habis (0)</option>
                </select>
                <select id="adminSortSelect" onchange="applyAdminFilters()" class="adm-select">
                    <option value="default">Urutan Default</option>
                    <option value="stock_asc">Stok: Terendah &rarr; Tertinggi</option>
                    <option value="stock_desc">Stok: Tertinggi &rarr; Terendah</option>
                    <option value="price_asc">Harga Jual: Termurah</option>
                    <option value="price_desc">Harga Jual: Termahal</option>
                </select>
            </div>

            <div class="adm-mobile-dropdown-wrap" id="admMobileDropdownWrap">
                <input type="hidden" id="admMobileFilterValue" value="">
                <button type="button" class="adm-mobile-dd-trigger" id="admMobileDdTrigger" onclick="toggleMobileFilterDropdown(event)" aria-expanded="false">
                    <span id="admMobileDdLabel">Semua Filter &amp; Urutan</span>
                    <i class="fa-solid fa-chevron-down" id="admMobileDdChevron" style="font-size: 10px; color: var(--mds-muted);"></i>
                </button>
                <div class="adm-mobile-dd-menu" id="admMobileDdMenu" role="listbox">
                    <div class="adm-mobile-dd-group">Umum</div>
                    <button type="button" class="adm-mobile-dd-item is-selected" data-value="" data-label="Semua Filter & Urutan" onclick="selectMobileFilterOption(this)"><span>Semua Produk</span></button>
                    @if($categoryOptions->isNotEmpty())
                        <div class="adm-mobile-dd-group">Kategori</div>
                        @foreach($categoryOptions as $catName)
                            <button type="button" class="adm-mobile-dd-item" data-value="cat:{{ strtolower($catName) }}" data-label="Kategori: {{ $catName }}" onclick="selectMobileFilterOption(this)"><span>{{ $catName }}</span></button>
                        @endforeach
                    @endif
                    <div class="adm-mobile-dd-group">Status &amp; Stok</div>
                    <button type="button" class="adm-mobile-dd-item" data-value="status:active" data-label="Status: Aktif" onclick="selectMobileFilterOption(this)"><span>Status: Aktif</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="status:inactive" data-label="Status: Non-Aktif" onclick="selectMobileFilterOption(this)"><span>Status: Non-Aktif</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="stock:low" data-label="Stok Kritis (&le; 6)" onclick="selectMobileFilterOption(this)"><span>Stok Kritis (&le; 6)</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="stock:empty" data-label="Stok Habis (0)" onclick="selectMobileFilterOption(this)"><span>Stok Habis (0)</span></button>
                    <div class="adm-mobile-dd-group">Urutan</div>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:stock_asc" data-label="Stok: Terendah &rarr; Tertinggi" onclick="selectMobileFilterOption(this)"><span>Stok: Terendah &rarr; Tertinggi</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:stock_desc" data-label="Stok: Tertinggi &rarr; Terendah" onclick="selectMobileFilterOption(this)"><span>Stok: Tertinggi &rarr; Terendah</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:price_asc" data-label="Harga Jual: Termurah" onclick="selectMobileFilterOption(this)"><span>Harga Jual: Termurah</span></button>
                    <button type="button" class="adm-mobile-dd-item" data-value="sort:price_desc" data-label="Harga Jual: Termahal" onclick="selectMobileFilterOption(this)"><span>Harga Jual: Termahal</span></button>
                </div>
            </div>

            <button type="button" onclick="resetAdminFilters()" class="adm-btn-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>
        </div>
        <span style="font-size: 11.5px; color: var(--mds-muted);" id="productCountInfo">
            Menampilkan <strong class="num">{{ $totalProductsCount }}</strong> produk
        </span>
    </div>

    <div class="adm-table-card">
        <div class="adm-table-scroll">
            <table class="adm-table" id="adminProductsTable">
                <colgroup>
                    <col style="width: 28%;">
                    <col style="width: 15%;">
                    <col style="width: 15%;">
                    <col style="width: 15%;">
                    <col style="width: 10%;">
                    <col style="width: 17%;">
                </colgroup>
                <thead>
                    <tr>
                        <th class="th-left">Produk</th>
                        <th class="th-center">Kategori</th>
                        <th class="th-right">Harga &amp; Margin</th>
                        <th class="th-center">Level Stok</th>
                        <th class="th-center">Status</th>
                        <th class="th-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    @forelse($prodCollection as $prod)
                    @php
                        $stokAngka = (int) ($prod->stock ?? 0);
                        $packSizeVal = max(1, (int) ($prod->pack_size ?? 1));
                        $looseStockVal = max(0, (int) ($prod->loose_stock ?? 0));
                        $unitName = $prod->unit ?: 'pcs';
                        $hargaBeliAngka = (float) ($prod->purchase_price ?? 0);
                        $hargaJualAngka = (float) ($prod->selling_price ?? 0);
                        $marginRupiah = $hargaJualAngka - $hargaBeliAngka;
                        $marginPct = $hargaBeliAngka > 0 ? round(($marginRupiah / $hargaBeliAngka) * 100, 1) : 0;
                        $statusKey = $prod->is_available ? 'active' : 'inactive';
                        $isLow = $stokAngka <= 6;
                        $stockPct = min(100, max(0, ($stokAngka / $maxStockVal) * 100));
                    @endphp
                    <tr class="product-row"
                        data-name="{{ strtolower($prod->name) }}"
                        data-category="{{ strtolower($prod->category->name ?? '') }}"
                        data-status="{{ $statusKey }}"
                        data-stock="{{ $stokAngka }}"
                        data-price="{{ $hargaJualAngka }}">
                        <td class="td-left">
                            <div class="prod-cell">
                                @if($prod->image)
                                    <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" class="prod-thumb">
                                @else
                                    <div class="prod-thumb-fallback"><i class="fa-solid fa-box"></i></div>
                                @endif
                                <div style="min-width: 0;">
                                    <div class="prod-name">{{ $prod->name }}</div>
                                    <div class="prod-sku num">ID #{{ $prod->id }} &bull; Modal Rp {{ number_format($hargaBeliAngka, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="td-center">
                            <span class="cat-text">{{ $prod->category->name ?? 'Tanpa Kategori' }}</span>
                        </td>
                        <td class="td-right">
                            <div class="price-main num">Rp {{ number_format($hargaJualAngka, 0, ',', '.') }}</div>
                            <div class="price-sub num {{ $marginRupiah < 0 ? 'is-neg' : 'is-pos' }}">
                                {{ $marginRupiah >= 0 ? '+' : '' }}Rp {{ number_format($marginRupiah, 0, ',', '.') }} ({{ $marginPct }}%)
                            </div>
                        </td>
                        <td class="td-center">
                            <div class="stock-box">
                                <div class="stock-top">
                                    <span class="stock-label {{ $isLow ? 'is-low' : '' }}">
                                        {{ ($stokAngka <= 0 && $looseStockVal <= 0) ? 'Habis' : ($isLow ? 'Kritis' : 'Aman') }}
                                    </span>
                                    <span class="stock-qty num">{{ $stokAngka }} {{ $unitName }}</span>
                                </div>
                                @if($packSizeVal > 1 || $looseStockVal > 0)
                                    <div class="prod-sku num" style="margin-bottom: 4px;">
                                        Eceran: {{ $looseStockVal }} (isi {{ $packSizeVal }})
                                    </div>
                                @endif
                                <div class="stock-meter">
                                    <div class="stock-meter-fill {{ $isLow ? 'is-low' : '' }}"
                                        style="--stock-pct: {{ $stockPct }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="td-center">
                            <span class="status-badge {{ $prod->is_available ? 'status-active' : 'status-inactive' }}">
                                {{ $prod->is_available ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                        </td>
                        <td class="td-center">
                            <div class="adm-action-group">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="btn-action-edit">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST"
                                    style="display: inline; margin: 0;"
                                    onsubmit="return confirm('Yakin ingin menghapus produk \'{{ addslashes($prod->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete" title="Hapus Produk">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="6" class="td-center" style="padding: 36px; color: var(--mds-muted);">
                            <i class="fa-solid fa-box-open" style="font-size: 28px; display: block; margin-bottom: 8px; opacity: 0.55;"></i>
                            Belum ada produk terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="adm-mobile-list" id="productMobileList">
            @forelse($prodCollection as $prod)
            @php
                $stokAngka = (int) ($prod->stock ?? 0);
                $packSizeVal = max(1, (int) ($prod->pack_size ?? 1));
                $looseStockVal = max(0, (int) ($prod->loose_stock ?? 0));
                $unitName = $prod->unit ?: 'pcs';
                $hargaBeliAngka = (float) ($prod->purchase_price ?? 0);
                $hargaJualAngka = (float) ($prod->selling_price ?? 0);
                $marginRupiah = $hargaJualAngka - $hargaBeliAngka;
                $statusKey = $prod->is_available ? 'active' : 'inactive';
                $isLow = $stokAngka <= 6;
            @endphp
            <div class="adm-mobile-card product-mobile-item"
                data-name="{{ strtolower($prod->name) }}"
                data-category="{{ strtolower($prod->category->name ?? '') }}"
                data-status="{{ $statusKey }}"
                data-stock="{{ $stokAngka }}"
                data-price="{{ $hargaJualAngka }}">
                <div class="adm-mobile-top">
                    <div class="adm-mobile-prod-info">
                        @if($prod->image)
                            <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" class="prod-thumb">
                        @else
                            <div class="prod-thumb-fallback"><i class="fa-solid fa-box"></i></div>
                        @endif
                        <div style="min-width: 0;">
                            <div class="prod-name">{{ $prod->name }}</div>
                            <div class="prod-sku">{{ $prod->category->name ?? 'Tanpa Kategori' }}</div>
                        </div>
                    </div>
                    <span class="status-badge {{ $prod->is_available ? 'status-active' : 'status-inactive' }}">
                        {{ $prod->is_available ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </div>

                <div class="adm-mobile-stats">
                    <div class="adm-mobile-stat-item">
                        <span class="adm-mobile-stat-label">Harga Jual</span>
                        <span class="adm-mobile-stat-val num">Rp {{ number_format($hargaJualAngka, 0, ',', '.') }}</span>
                    </div>
                    <div class="adm-mobile-stat-item">
                        <span class="adm-mobile-stat-label">Margin / Modal</span>
                        <span class="adm-mobile-stat-val num {{ $marginRupiah >= 0 ? 'is-pos' : 'is-neg' }}">
                            {{ $marginRupiah >= 0 ? '+' : '' }}Rp {{ number_format($marginRupiah, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <span style="font-size: 10px; font-weight: 600; color: var(--mds-muted); text-transform: uppercase;">Stok</span>
                    <span class="stock-label num {{ $isLow ? 'is-low' : '' }}">
                        {{ ($stokAngka <= 0 && $looseStockVal <= 0) ? 'Habis (0)' : ($isLow ? 'Kritis (' . $stokAngka . ' ' . $unitName . ')' : $stokAngka . ' ' . $unitName . ($packSizeVal > 1 ? ' · Eceran ' . $looseStockVal : '')) }}
                    </span>
                </div>

                <div class="adm-mobile-actions">
                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="btn-action-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST"
                        style="flex: 1; display: flex; margin: 0;"
                        onsubmit="return confirm('Yakin ingin menghapus produk \'{{ addslashes($prod->name) }}\'?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action-delete" style="width: 100%;" title="Hapus Produk">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                <i class="fa-solid fa-box-open" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
                Belum ada produk terdaftar.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileAdmKpiOpen = false;

    function isMobileAdmViewport() { return window.innerWidth <= 768; }
    function isMobileFilterViewport() { return window.innerWidth <= 640; }

    function applyAdmKpiViewportState() {
        const wrapper = document.getElementById('admKpiWrapper');
        const btn = document.getElementById('toggleAdmKpiBtn');
        const label = document.getElementById('toggleAdmKpiLabel');
        const icon = document.getElementById('toggleAdmKpiIcon');
        const collapsedBar = document.getElementById('admKpiCollapsedBar');

        if (!isMobileAdmViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Sembunyikan KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileAdmKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileAdmKpiOpen);
        btn?.classList.toggle('is-active', isMobileAdmKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileAdmKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileAdmKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileAdmKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleAdmKpiPanel() {
        if (!isMobileAdmViewport()) return;
        isMobileAdmKpiOpen = !isMobileAdmKpiOpen;
        applyAdmKpiViewportState();
    }

    function toggleMobileFilterDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('admMobileDdMenu');
        const trigger = document.getElementById('admMobileDdTrigger');
        const chevron = document.getElementById('admMobileDdChevron');
        if (!menu) return;
        const willOpen = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', willOpen);
        trigger?.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (chevron) chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
    }

    function closeMobileFilterDropdown() {
        const menu = document.getElementById('admMobileDdMenu');
        const trigger = document.getElementById('admMobileDdTrigger');
        const chevron = document.getElementById('admMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectMobileFilterOption(btn) {
        if (!btn) return;
        const val = btn.getAttribute('data-value') || '';
        const lbl = btn.getAttribute('data-label') || 'Semua Filter & Urutan';
        const hiddenVal = document.getElementById('admMobileFilterValue');
        const labelEl = document.getElementById('admMobileDdLabel');

        if (hiddenVal) hiddenVal.value = val;
        if (labelEl) labelEl.innerHTML = lbl;
        document.querySelectorAll('#admMobileDdMenu .adm-mobile-dd-item').forEach(item => item.classList.toggle('is-selected', item === btn));
        closeMobileFilterDropdown();
        applyAdminFilters();
    }

    function applyAdminFilters() {
        const keyword = (document.getElementById('adminProductSearch')?.value || '').toLowerCase().trim();
        const tbody = document.getElementById('productTableBody');
        const mobileList = document.getElementById('productMobileList');
        if (!tbody) return;

        let catFilter = '', statusFilter = '', stockFilter = '', sortBy = 'default';
        if (isMobileFilterViewport()) {
            const mobVal = (document.getElementById('admMobileFilterValue')?.value || '').toLowerCase().trim();
            if (mobVal.startsWith('cat:')) catFilter = mobVal.replace('cat:', '');
            else if (mobVal.startsWith('status:')) statusFilter = mobVal.replace('status:', '');
            else if (mobVal.startsWith('stock:')) stockFilter = mobVal.replace('stock:', '');
            else if (mobVal.startsWith('sort:')) sortBy = mobVal.replace('sort:', '');
        } else {
            catFilter = (document.getElementById('adminCategoryFilter')?.value || '').toLowerCase().trim();
            statusFilter = (document.getElementById('adminStatusFilter')?.value || '').toLowerCase().trim();
            stockFilter = (document.getElementById('adminStockFilter')?.value || '').toLowerCase().trim();
            sortBy = document.getElementById('adminSortSelect')?.value || 'default';
        }

        const rows = Array.from(tbody.querySelectorAll('tr.product-row'));
        const mobileCards = mobileList ? Array.from(mobileList.querySelectorAll('.product-mobile-item')) : [];

        const compareItems = (a, b) => {
            const stockA = Number(a.getAttribute('data-stock') || 0);
            const stockB = Number(b.getAttribute('data-stock') || 0);
            const priceA = Number(a.getAttribute('data-price') || 0);
            const priceB = Number(b.getAttribute('data-price') || 0);
            if (sortBy === 'stock_asc') return stockA - stockB;
            if (sortBy === 'stock_desc') return stockB - stockA;
            if (sortBy === 'price_asc') return priceA - priceB;
            if (sortBy === 'price_desc') return priceB - priceA;
            return 0;
        };

        rows.sort(compareItems);
        mobileCards.sort(compareItems);

        let visibleCount = 0;
        rows.forEach((row, idx) => {
            tbody.appendChild(row);
            const name = row.getAttribute('data-name') || '';
            const category = row.getAttribute('data-category') || '';
            const status = row.getAttribute('data-status') || '';
            const stock = Number(row.getAttribute('data-stock') || 0);
            const isMatch = (!keyword || name.includes(keyword) || category.includes(keyword))
                && (!catFilter || category === catFilter)
                && (!statusFilter || status === statusFilter)
                && (!stockFilter || (stockFilter === 'low' && stock <= 6) || (stockFilter === 'empty' && stock <= 0));

            row.style.display = isMatch ? '' : 'none';
            if (mobileCards[idx]) {
                mobileList.appendChild(mobileCards[idx]);
                mobileCards[idx].style.display = isMatch ? '' : 'none';
            }
            if (isMatch) visibleCount++;
        });

        const countInfo = document.getElementById('productCountInfo');
        if (countInfo) countInfo.innerHTML = `Menampilkan <strong class="num">${visibleCount}</strong> produk`;
    }

    function resetAdminFilters() {
        ['adminProductSearch', 'adminCategoryFilter', 'adminStatusFilter', 'adminStockFilter', 'admMobileFilterValue'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        const sortEl = document.getElementById('adminSortSelect');
        if (sortEl) sortEl.value = 'default';
        const mobLbl = document.getElementById('admMobileDdLabel');
        if (mobLbl) mobLbl.innerText = 'Semua Filter & Urutan';
        document.querySelectorAll('#admMobileDdMenu .adm-mobile-dd-item').forEach((item, i) => item.classList.toggle('is-selected', i === 0));
        closeMobileFilterDropdown();
        applyAdminFilters();
    }

    document.addEventListener('click', e => {
        const ddWrap = document.getElementById('admMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) closeMobileFilterDropdown();
    });
    window.addEventListener('resize', () => { applyAdmKpiViewportState(); applyAdminFilters(); });
    document.addEventListener('DOMContentLoaded', () => { applyAdmKpiViewportState(); applyAdminFilters(); });
</script>
@endsection