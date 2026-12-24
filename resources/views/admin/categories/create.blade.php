@extends('layouts.app')
@section('title', 'Kelola Kategori')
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

    .adm-dash-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 20px;
        background: transparent;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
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
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.22);
        flex-shrink: 0;
    }
    .adm-title {
        font-size: 19px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .adm-subtitle {
        font-size: 11.5px;
        color: var(--mds-muted);
        margin: 3px 0 0;
    }

    .adm-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .adm-kpi-toggle-btn,
    .adm-kpi-collapsed-bar,
    .adm-mobile-add-cat-btn { display: none; }

    .adm-btn-primary {
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #ffffff;
        text-decoration: none;
        border: none;
        padding: 9.5px 16px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .adm-btn-primary:hover {
        transform: translateY(-1.5px);
        box-shadow: 0 10px 22px rgba(2, 132, 199, 0.3);
    }

    .adm-btn-secondary {
        background: var(--mds-surface);
        color: var(--mds-navy);
        text-decoration: none;
        border: 1px solid var(--mds-border);
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        transition: background 0.16s ease, border-color 0.16s ease;
    }
    .adm-btn-secondary:hover {
        background: var(--mds-surface-2);
        border-color: rgba(148, 163, 184, 0.55);
    }

    /* KPI Strip selaras Ringkasan Shift */
    .adm-kpi-wrapper { display: block; flex-shrink: 0; }
    .kpi-showcase-grid { display: grid; grid-template-columns: 1.3fr 1fr 1fr 1fr; gap: 12px; }
    @media (max-width: 1100px) {
        .kpi-showcase-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 600px) {
        .kpi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
    }

    .kpi-gradient-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 15px;
        padding: 14px 16px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 94px;
        animation: mdsFadeUp 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.24s ease, box-shadow 0.24s ease;
    }
    .kpi-gradient-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08); }

    .kpi-gradient-card.is-hero {
        background: linear-gradient(135deg, #1c2a3a 0%, #0f4c75 58%, #0284c7 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 12px 26px rgba(2, 132, 199, 0.22);
    }
    .kpi-grad-emerald { border-top: 3px solid #10b981; }
    .kpi-grad-cyan    { border-top: 3px solid var(--mds-blue); }
    .kpi-grad-amber   { border-top: 3px solid #f59e0b; }

    .kpi-card-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .kpi-card-label { font-size: 11.5px; font-weight: 600; color: var(--mds-muted); }
    .kpi-gradient-card.is-hero .kpi-card-label { color: rgba(255, 255, 255, 0.85); }

    .kpi-mini-icon {
        width: 28px; height: 28px; border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .kpi-gradient-card.is-hero .kpi-mini-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-cyan    { background: rgba(2, 132, 199, 0.16); color: var(--mds-blue); }
    .icon-amber   { background: rgba(245, 158, 11, 0.16); color: #d97706; }

    .kpi-card-value {
        font-size: 20px; font-weight: 800; line-height: 1.2;
        margin: 8px 0 3px; color: var(--mds-navy); letter-spacing: -0.02em;
    }
    .kpi-gradient-card.is-hero .kpi-card-value { font-size: 22px; color: #ffffff; }
    .kpi-card-sub { font-size: 10.5px; color: var(--mds-muted); }
    .kpi-gradient-card.is-hero .kpi-card-sub { color: rgba(255, 255, 255, 0.82); }

    /* Workspace 2 Kolom */
    .adm-cat-workspace {
        flex: 1;
        min-height: 0;
        min-width: 0;
        display: grid;
        grid-template-columns: minmax(300px, 370px) minmax(0, 1fr);
        gap: 14px;
        overflow: hidden;
        animation: mdsFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
    }

    .adm-form-card {
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        padding: 18px;
        box-shadow: var(--mds-panel-shadow);
        display: flex;
        flex-direction: column;
        gap: 14px;
        overflow-y: auto;
        min-height: 0;
        box-sizing: border-box;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    .adm-form-card::-webkit-scrollbar { width: 6px; }
    .adm-form-card::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }

    .adm-card-title {
        font-size: 14px;
        font-weight: 800;
        color: var(--mds-navy);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .adm-card-title i { color: var(--mds-blue); }
    .adm-card-sub { font-size: 11.5px; color: var(--mds-muted); margin: 4px 0 0; line-height: 1.45; }

    .adm-field-group { display: flex; flex-direction: column; gap: 5px; }
    .adm-field-label {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 11.5px; font-weight: 700; color: var(--mds-navy);
    }
    .adm-optional-pill {
        font-size: 10px; font-weight: 600; color: var(--mds-muted);
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        padding: 2px 8px; border-radius: 999px;
    }

    .adm-input {
        width: 100%;
        padding: 9.5px 12px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface-2);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
    }
    .adm-input:focus {
        border-color: var(--mds-blue);
        background: var(--mds-surface);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.16);
    }

    .adm-field-hint { font-size: 10.5px; color: var(--mds-muted); line-height: 1.4; }
    .adm-field-hint code {
        background: var(--mds-blue-soft);
        color: var(--mds-blue-dark);
        padding: 1px 6px;
        border-radius: 6px;
        font-size: 10.5px;
    }
    .adm-field-error { font-size: 11px; font-weight: 600; color: #dc2626; }

    .adm-cat-right {
        flex: 1; min-height: 0; min-width: 0;
        display: flex; flex-direction: column; gap: 12px; overflow: hidden;
    }

    .adm-filter-card {
        background: var(--mds-surface);
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-card-shadow);
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 8px; flex-shrink: 0;
    }
    .adm-filter-controls {
        display: flex; align-items: center; flex-wrap: wrap;
        gap: 8px; flex: 1 1 240px; min-width: 0;
    }

    .adm-btn-reset {
        padding: 8.5px 12px; border-radius: 10px;
        border: 1px solid var(--mds-border); background: var(--mds-surface-2);
        color: var(--mds-muted); font-size: 11.5px; font-weight: 600; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 5px; white-space: nowrap;
    }
    .adm-btn-reset:hover { color: var(--mds-navy); }

    .adm-table-card {
        flex: 1; min-height: 0; min-width: 0; width: 100%;
        background: var(--mds-surface); border-radius: 16px;
        border: 1px solid var(--mds-border); padding: 14px 16px;
        box-shadow: var(--mds-panel-shadow);
        display: flex; flex-direction: column; overflow: hidden; box-sizing: border-box;
    }

    /* Scrollbar abu polos */
    .adm-table-scroll {
        flex: 1; min-height: 0; overflow: auto;
        border: 1px solid var(--mds-border); border-radius: 12px;
        background: var(--mds-surface); -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
    }
    html[data-theme="dark"] .adm-table-scroll,
    html.dark .adm-table-scroll,
    body.dark .adm-table-scroll,
    body.dark-mode .adm-table-scroll {
        scrollbar-color: rgba(148, 163, 184, 0.36) transparent;
    }
    .adm-table-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
    .adm-table-scroll::-webkit-scrollbar-track { background: transparent; }
    .adm-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    .adm-table-scroll::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.75); }
    html[data-theme="dark"] .adm-table-scroll::-webkit-scrollbar-thumb,
    html.dark .adm-table-scroll::-webkit-scrollbar-thumb,
    body.dark .adm-table-scroll::-webkit-scrollbar-thumb,
    body.dark-mode .adm-table-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.36); }

    .adm-table { width: 100%; min-width: 620px; border-collapse: collapse; font-size: 12px; }
    .adm-table thead th {
        position: sticky; top: 0; z-index: 5;
        background: var(--mds-surface-2); text-align: left;
        color: var(--mds-muted); padding: 11px 14px; font-weight: 700;
        font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.35px;
        white-space: nowrap; border-bottom: 1px solid var(--mds-border);
    }
    .adm-table td { padding: 11px 14px; vertical-align: middle; color: var(--mds-text); }
    .adm-table tbody tr.category-row { border-bottom: 1px solid var(--mds-border); transition: background 0.14s ease; }
    .adm-table tbody tr.category-row:hover { background: var(--mds-surface-2); }

    .slug-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10.5px; font-weight: 600; padding: 3px 9px; border-radius: 8px;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        color: var(--mds-text); display: inline-block; white-space: nowrap;
    }
    .count-pill {
        font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: var(--mds-blue-soft); color: var(--mds-blue-dark);
        display: inline-block; white-space: nowrap;
    }

    .adm-action-group { display: inline-flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: nowrap; }
    .btn-action-edit {
        background: var(--mds-surface-2); color: var(--mds-navy); border: 1px solid var(--mds-border);
        padding: 6px 11px; border-radius: 8px; font-weight: 600; font-size: 11px; cursor: pointer;
        display: inline-flex; align-items: center; gap: 5px; transition: all 0.16s ease; white-space: nowrap;
    }
    .btn-action-edit:hover { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
    .btn-action-delete {
        background: rgba(239, 68, 68, 0.12); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.28);
        padding: 6px 10px; border-radius: 8px; font-weight: 600; font-size: 11px; cursor: pointer;
        display: inline-flex; align-items: center; gap: 5px; transition: all 0.16s ease; white-space: nowrap;
    }
    .btn-action-delete:hover { background: #dc2626; color: #ffffff; border-color: #dc2626; }
    html[data-theme="dark"] .btn-action-delete, html.dark .btn-action-delete, body.dark .btn-action-delete, body.dark-mode .btn-action-delete { color: #fecaca; }

    /* Mobile Card List */
    .adm-mobile-list { display: none; }
    .adm-mobile-card {
        width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box;
        background: var(--mds-surface); border: 1px solid var(--mds-border);
        border-left: 4px solid var(--mds-blue); border-radius: 12px; padding: 10px 12px;
        display: flex; flex-direction: column; gap: 8px; flex-shrink: 0;
    }
    .adm-mobile-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; min-width: 0; }
    .adm-mobile-detail-box {
        background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 9px; padding: 8px 10px; display: flex; flex-direction: column; gap: 5px;
    }
    .adm-mobile-detail-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 10.5px; }
    .adm-mobile-detail-label { color: var(--mds-muted); font-weight: 600; flex-shrink: 0; }
    .adm-mobile-detail-val { color: var(--mds-navy); font-weight: 700; text-align: right; overflow-wrap: anywhere; }
    .adm-mobile-actions { display: flex; gap: 6px; min-width: 0; }
    .adm-mobile-actions .btn-action-edit,
    .adm-mobile-actions .btn-action-delete { flex: 1; min-width: 0; justify-content: center; padding: 6px 8px; font-size: 10.5px; }

    /* Modal */
    .adm-modal-backdrop {
        display: none; position: fixed; inset: 0;
        background: rgba(10, 18, 28, 0.62); backdrop-filter: blur(4px);
        z-index: 99999; align-items: center; justify-content: center; padding: 16px;
        opacity: 0; transition: opacity 0.28s ease;
    }
    .adm-modal-backdrop.is-open { display: flex; opacity: 1; }
    .adm-modal-box {
        width: 100%; max-width: 420px; background: var(--mds-surface); border-radius: 16px;
        border: 1px solid var(--mds-border); box-shadow: 0 24px 50px rgba(7, 13, 21, 0.45);
        overflow: hidden; display: flex; flex-direction: column;
        transform: translateY(16px) scale(0.94); transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .adm-modal-backdrop.is-open .adm-modal-box { transform: translateY(0) scale(1); }
    .adm-modal-header {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        color: #ffffff; padding: 14px 18px;
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
    }
    .adm-modal-header .adm-card-title,
    .adm-modal-header .adm-card-title i { color: #ffffff; }
    .adm-modal-body { padding: 18px 20px 20px; display: flex; flex-direction: column; gap: 12px; }
    .adm-modal-close {
        background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.24);
        width: 30px; height: 30px; border-radius: 8px; color: #ffffff; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .adm-modal-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 4px; }

    @media (max-width: 960px) {
        .adm-dash-wrap { height: auto; min-height: 100%; overflow-y: auto; }
        .adm-cat-workspace { grid-template-columns: 1fr; overflow: visible; }
        .adm-form-card, .adm-cat-right, .adm-table-card { overflow: visible; }
    }

    @media (max-width: 768px) {
        .adm-dash-wrap { padding: 10px 10px 16px; gap: 8px; }
        .adm-kpi-toggle-btn {
            background: var(--mds-surface); color: var(--mds-navy); border: 1px solid var(--mds-border);
            padding: 8px 12px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;
        }
        .adm-kpi-toggle-btn.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
        .adm-kpi-collapsed-bar {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 6px;
            background: var(--mds-surface); border: 1px dashed var(--mds-border);
            border-radius: 12px; padding: 7px 10px; flex-shrink: 0;
        }
        .adm-kpi-collapsed-bar.is-hidden { display: none; }
        .adm-quick-stats { display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .adm-quick-chip {
            font-size: 10px; font-weight: 600; color: var(--mds-muted);
            background: var(--mds-surface-2); border: 1px solid var(--mds-border);
            padding: 2px 7px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .adm-quick-chip strong { color: var(--mds-navy); font-weight: 700; }
        .adm-kpi-wrapper {
            display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -8px; pointer-events: none;
            transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease;
        }
        .adm-kpi-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .adm-kpi-inner { overflow: hidden; }
        .adm-filter-card { padding: 10px 12px; gap: 6px; }
        .adm-table-card { padding: 10px 12px; border-radius: 14px; }
    }

    @media (max-width: 640px) {
        .adm-desktop-form-card, .adm-desktop-add-product-btn { display: none; }
        .adm-mobile-add-cat-btn { display: inline-flex; }
        .adm-header-left, .adm-header-actions { width: 100%; }
        .adm-kpi-toggle-btn, .adm-header-actions .adm-btn-secondary, .adm-mobile-add-cat-btn { flex: 1 1 130px; }
        .adm-table-scroll { display: none; }
        .adm-table-card { max-height: 58dvh; overflow: hidden; }
        .adm-mobile-list {
            display: flex; flex-direction: column; gap: 8px; flex: 1; min-height: 0; max-height: 52dvh;
            overflow-y: auto; overflow-x: hidden; padding-right: 4px; width: 100%;
            scrollbar-width: thin; scrollbar-color: rgba(148, 163, 184, 0.55) transparent;
            -webkit-overflow-scrolling: touch;
        }
        .adm-mobile-list::-webkit-scrollbar { width: 5px; }
        .adm-mobile-list::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.55); border-radius: 999px; }
    }
</style>
@endsection

@section('content')
@php
    $catCollection = collect($categories ?? []);
    $totalCategoriesCount = $catCollection->count();
    $totalLinkedProducts = $catCollection->sum(fn($c) => (int) ($c->products_count ?? $c->products->count()));
    $emptyCategoriesCount = $catCollection->filter(fn($c) => (int) ($c->products_count ?? $c->products->count()) === 0)->count();
    $activeSlugCount = $catCollection->filter(fn($c) => !empty($c->slug))->count();
@endphp

@if(auth()->check() && auth()->user()->role === 'admin')
<div class="adm-dash-wrap" data-update-url-template="{{ route('admin.categories.update', ['id' => '__ID__']) }}">
    <div class="adm-dash-header">
        <div class="adm-header-left">
            <div class="adm-header-icon"><i class="fa-solid fa-tags"></i></div>
            <div>
                <h2 class="adm-title">Kelola Kategori Produk</h2>
                <p class="adm-subtitle">
                    Tambah, ubah, dan hapus kategori untuk mengelompokkan stok serta katalog barang warung
                </p>
            </div>
        </div>
        <div class="adm-header-actions">
            <button type="button" class="adm-kpi-toggle-btn" id="toggleCatKpiBtn" onclick="toggleCatKpiPanel()" aria-expanded="false" aria-controls="catKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleCatKpiIcon"></i>
                <span id="toggleCatKpiLabel">Tampilkan KPI</span>
            </button>

            <a href="{{ route('admin.dashboard') }}" class="adm-btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Dashboard
            </a>

            <button type="button" class="adm-btn-primary adm-mobile-add-cat-btn" onclick="openMobileCreateCategoryModal()">
                <i class="fa-solid fa-folder-plus"></i> Tambah Kategori
            </button>

            <a href="{{ route('admin.products.create') }}" class="adm-btn-primary adm-desktop-add-product-btn">
                <i class="fa-solid fa-plus"></i> Tambah Produk
            </a>
        </div>
    </div>

    <div class="adm-kpi-collapsed-bar" id="catKpiCollapsedBar">
        <div class="adm-quick-stats">
            <span class="adm-quick-chip">
                <i class="fa-solid fa-tags"></i>
                Kategori: <strong class="num">{{ $totalCategoriesCount }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-boxes-stacked" style="color: #10b981;"></i>
                Produk: <strong class="num">{{ $totalLinkedProducts }}</strong>
            </span>
            <span class="adm-quick-chip">
                <i class="fa-solid fa-folder-open" style="color: #f59e0b;"></i>
                Kosong: <strong class="num">{{ $emptyCategoriesCount }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: var(--mds-muted);">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <div class="adm-kpi-wrapper" id="catKpiWrapper">
        <div class="adm-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card is-hero">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Total Kategori</span>
                        <span class="kpi-mini-icon"><i class="fa-solid fa-tags"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalCategoriesCount }} Kategori</div>
                    <div class="kpi-card-sub">Terdaftar di sistem</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Produk Terkelompok</span>
                        <span class="kpi-mini-icon icon-emerald"><i class="fa-solid fa-boxes-stacked"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $totalLinkedProducts }} Produk</div>
                    <div class="kpi-card-sub">Terkait kategori aktif</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Slug Tersedia</span>
                        <span class="kpi-mini-icon icon-cyan"><i class="fa-solid fa-link"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $activeSlugCount }} Slug</div>
                    <div class="kpi-card-sub">Siap dipakai filter katalog</div>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-card-label">Kategori Kosong</span>
                        <span class="kpi-mini-icon icon-amber"><i class="fa-solid fa-folder-open"></i></span>
                    </div>
                    <div class="kpi-card-value num">{{ $emptyCategoriesCount }} Kategori</div>
                    <div class="kpi-card-sub">Belum memiliki produk</div>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-cat-workspace">
        <div class="adm-form-card adm-desktop-form-card">
            <div>
                <h3 class="adm-card-title">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Tambah Kategori Baru</span>
                </h3>
                <p class="adm-card-sub">
                    Masukkan nama kategori baru. Jika slug dikosongkan, sistem akan membuatnya otomatis.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.categories.store') }}" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf

                <div class="adm-field-group">
                    <label for="categoryName" class="adm-field-label"><span>Nama Kategori</span></label>
                    <input type="text" id="categoryName" name="name" class="adm-input"
                           value="{{ old('name') }}" placeholder="Contoh: Galon & Air Mineral" maxlength="100" required>
                    @error('name') <span class="adm-field-error">{{ $message }}</span> @enderror
                </div>

                <div class="adm-field-group">
                    <label for="categorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text" id="categorySlug" name="slug" class="adm-input"
                           value="{{ old('slug') }}" placeholder="contoh: galon-air-mineral" maxlength="120">
                    <span class="adm-field-hint">Pratinjau slug: <code id="slugPreview">{{ old('slug') ?: '-' }}</code></span>
                    @error('slug') <span class="adm-field-error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="adm-btn-primary" style="width: 100%; margin-top: 4px;">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Kategori
                </button>
            </form>
        </div>

        <div class="adm-cat-right">
            <div class="adm-filter-card">
                <div class="adm-filter-controls">
                    <div style="position: relative; min-width: 180px; flex: 1; max-width: 300px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--mds-muted); font-size: 12px;"></i>
                        <input type="text" id="adminCategorySearch" oninput="filterAdminCategories()"
                               placeholder="Cari nama kategori atau slug..." class="adm-input" style="padding-left: 33px;">
                    </div>
                    <button type="button" onclick="resetCategorySearch()" class="adm-btn-reset">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </button>
                </div>
                <span style="font-size: 11.5px; color: var(--mds-muted);" id="categoryCountInfo">
                    Menampilkan <strong style="color: var(--mds-navy);">{{ $totalCategoriesCount }}</strong> kategori
                </span>
            </div>

            <div class="adm-table-card">
                <div class="adm-table-scroll">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th style="width: 52px;">No</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Produk</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoryTableBody">
                            @forelse($catCollection as $idx => $cat)
                                @php $prodTotal = (int) ($cat->products_count ?? $cat->products->count()); @endphp
                                <tr class="category-row" data-name="{{ strtolower($cat->name) }}" data-slug="{{ strtolower($cat->slug ?? '') }}">
                                    <td class="num" style="color: var(--mds-muted); font-weight: 600;">{{ $idx + 1 }}</td>
                                    <td style="font-weight: 700; color: var(--mds-navy);">{{ $cat->name }}</td>
                                    <td><span class="slug-pill">{{ $cat->slug ?? '-' }}</span></td>
                                    <td><span class="count-pill num">{{ $prodTotal }} Produk</span></td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <div class="adm-action-group">
                                            <button type="button" class="btn-action-edit"
                                                    data-id="{{ $cat->id }}" data-name="{{ $cat->name }}" data-slug="{{ $cat->slug }}"
                                                    onclick="openEditCategoryModal(this)">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                                                  style="display: inline; margin: 0;"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ addslashes($cat->name) }}\'?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Hapus Kategori">
                                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 32px; color: var(--mds-muted);">
                                        <i class="fa-solid fa-tags" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        Belum ada kategori terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="adm-mobile-list" id="categoryMobileList">
                    @forelse($catCollection as $idx => $cat)
                        @php $prodTotal = (int) ($cat->products_count ?? $cat->products->count()); @endphp
                        <div class="adm-mobile-card category-mobile-item" data-name="{{ strtolower($cat->name) }}" data-slug="{{ strtolower($cat->slug ?? '') }}">
                            <div class="adm-mobile-top">
                                <div style="font-size: 13px; font-weight: 800; color: var(--mds-navy); overflow-wrap: anywhere;">
                                    <span class="num" style="color: var(--mds-muted); font-weight: 700; margin-right: 4px;">#{{ $idx + 1 }}</span>
                                    {{ $cat->name }}
                                </div>
                                <span class="count-pill num">{{ $prodTotal }} Produk</span>
                            </div>

                            <div class="adm-mobile-detail-box">
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">ID Kategori</span>
                                    <span class="adm-mobile-detail-val">{{ $cat->id }}</span>
                                </div>
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">Slug URL</span>
                                    <span class="adm-mobile-detail-val">{{ $cat->slug ?: '-' }}</span>
                                </div>
                                <div class="adm-mobile-detail-row">
                                    <span class="adm-mobile-detail-label">Keterkaitan Produk</span>
                                    <span class="adm-mobile-detail-val" style="color: {{ $prodTotal > 0 ? '#10b981' : '#f59e0b' }};">
                                        {{ $prodTotal > 0 ? 'Dipakai ' . $prodTotal . ' produk' : 'Belum ada produk' }}
                                    </span>
                                </div>
                            </div>

                            <div class="adm-mobile-actions">
                                <button type="button" class="btn-action-edit"
                                        data-id="{{ $cat->id }}" data-name="{{ $cat->name }}" data-slug="{{ $cat->slug }}"
                                        onclick="openEditCategoryModal(this)">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                                      style="flex: 1; display: flex; min-width: 0; margin: 0;"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori \'{{ addslashes($cat->name) }}\'?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete" style="width: 100%;" title="Hapus Kategori">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 24px; color: var(--mds-muted); font-size: 12px;">
                            <i class="fa-solid fa-tags" style="font-size: 22px; display: block; margin-bottom: 6px;"></i>
                            Belum ada kategori terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<div class="adm-modal-backdrop" id="mobileCreateCategoryModal" role="dialog" aria-modal="true" aria-labelledby="mobileCreateCategoryTitle">
    <div class="adm-modal-box">
        <div class="adm-modal-header">
            <h3 class="adm-card-title" id="mobileCreateCategoryTitle">
                <i class="fa-solid fa-folder-plus"></i>
                <span>Tambah Kategori Baru</span>
            </h3>
            <button type="button" class="adm-modal-close" onclick="closeMobileCreateCategoryModal()" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="adm-modal-body">
            <form method="POST" action="{{ route('admin.categories.store') }}" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                <div class="adm-field-group">
                    <label for="mobileCategoryName" class="adm-field-label"><span>Nama Kategori</span></label>
                    <input type="text" id="mobileCategoryName" name="name" class="adm-input"
                           value="{{ old('name') }}" placeholder="Contoh: Galon & Air Mineral" maxlength="100" required>
                </div>
                <div class="adm-field-group">
                    <label for="mobileCategorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text" id="mobileCategorySlug" name="slug" class="adm-input"
                           value="{{ old('slug') }}" placeholder="contoh: galon-air-mineral" maxlength="120">
                    <span class="adm-field-hint">Pratinjau slug: <code id="mobileSlugPreview">-</code></span>
                </div>
                <div class="adm-modal-footer">
                    <button type="button" class="adm-btn-secondary" onclick="closeMobileCreateCategoryModal()">Batal</button>
                    <button type="submit" class="adm-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="adm-modal-backdrop" id="editCategoryModal" role="dialog" aria-modal="true" aria-labelledby="editCategoryModalTitle">
    <div class="adm-modal-box">
        <div class="adm-modal-header">
            <h3 class="adm-card-title" id="editCategoryModalTitle">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Kategori</span>
            </h3>
            <button type="button" class="adm-modal-close" onclick="closeEditCategoryModal()" aria-label="Tutup modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="adm-modal-body">
            <form method="POST" id="editCategoryForm" action="" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                @method('PUT')
                <div class="adm-field-group">
                    <label for="editCategoryName" class="adm-field-label"><span>Nama Kategori</span></label>
                    <input type="text" id="editCategoryName" name="name" class="adm-input" maxlength="100" required>
                </div>
                <div class="adm-field-group">
                    <label for="editCategorySlug" class="adm-field-label">
                        <span>Slug Kategori</span>
                        <span class="adm-optional-pill">Opsional</span>
                    </label>
                    <input type="text" id="editCategorySlug" name="slug" class="adm-input" maxlength="120">
                    <span class="adm-field-hint">Pratinjau slug: <code id="editSlugPreview">-</code></span>
                </div>
                <div class="adm-modal-footer">
                    <button type="button" class="adm-btn-secondary" onclick="closeEditCategoryModal()">Batal</button>
                    <button type="submit" class="adm-btn-primary"><i class="fa-solid fa-check"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@else
<div class="adm-dash-wrap">
    <div class="adm-table-card" style="align-items: center; justify-content: center; text-align: center; padding: 36px 20px;">
        <i class="fa-solid fa-ban" style="font-size: 28px; color: #dc2626; margin-bottom: 8px;"></i>
        <h3 style="font-size: 15px; font-weight: 800; color: var(--mds-navy); margin: 0 0 4px 0;">Akses Ditolak</h3>
        <p style="font-size: 12px; color: var(--mds-muted); margin: 0;">Halaman ini hanya dapat diakses oleh Admin.</p>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    let isMobileCatKpiOpen = false;
    const catWrapEl = document.querySelector('.adm-dash-wrap');
    const updateCategoryUrlTemplate = catWrapEl ? String(catWrapEl.dataset.updateUrlTemplate || '') : '';

    function isMobileCatViewport() { return window.innerWidth <= 768; }

    function applyCatKpiViewportState() {
        const wrapper = document.getElementById('catKpiWrapper');
        const btn = document.getElementById('toggleCatKpiBtn');
        const label = document.getElementById('toggleCatKpiLabel');
        const icon = document.getElementById('toggleCatKpiIcon');
        const collapsedBar = document.getElementById('catKpiCollapsedBar');

        if (!isMobileCatViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileCatKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileCatKpiOpen);
        btn?.classList.toggle('is-active', isMobileCatKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileCatKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileCatKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileCatKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleCatKpiPanel() {
        if (!isMobileCatViewport()) return;
        isMobileCatKpiOpen = !isMobileCatKpiOpen;
        applyCatKpiViewportState();
    }

    function toCategorySlug(text) {
        return String(text || '')
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function filterAdminCategories() {
        const keyword = (document.getElementById('adminCategorySearch')?.value || '').toLowerCase().trim();
        const rows = Array.from(document.querySelectorAll('#categoryTableBody tr.category-row'));
        const mobileCards = Array.from(document.querySelectorAll('#categoryMobileList .category-mobile-item'));

        let visibleCount = 0;
        rows.forEach((row, idx) => {
            const name = row.getAttribute('data-name') || '';
            const slug = row.getAttribute('data-slug') || '';
            const isMatch = !keyword || name.includes(keyword) || slug.includes(keyword);

            row.style.display = isMatch ? '' : 'none';
            if (mobileCards[idx]) mobileCards[idx].style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        const countInfo = document.getElementById('categoryCountInfo');
        if (countInfo) countInfo.innerHTML = `Menampilkan <strong style="color: var(--mds-navy);">${visibleCount}</strong> kategori`;
    }

    function resetCategorySearch() {
        const searchEl = document.getElementById('adminCategorySearch');
        if (searchEl) searchEl.value = '';
        filterAdminCategories();
    }

    function openMobileCreateCategoryModal() {
        const modal = document.getElementById('mobileCreateCategoryModal');
        const nameInput = document.getElementById('mobileCategoryName');
        const preview = document.getElementById('mobileSlugPreview');
        const slugInput = document.getElementById('mobileCategorySlug');
        if (!modal) return;
        if (preview && nameInput && slugInput) {
            preview.textContent = toCategorySlug(slugInput.value || nameInput.value) || '-';
        }
        modal.classList.add('is-open');
        setTimeout(() => nameInput?.focus(), 60);
    }

    function closeMobileCreateCategoryModal() {
        document.getElementById('mobileCreateCategoryModal')?.classList.remove('is-open');
    }

    function openEditCategoryModal(btn) {
        const modal = document.getElementById('editCategoryModal');
        const form = document.getElementById('editCategoryForm');
        const nameInput = document.getElementById('editCategoryName');
        const slugInput = document.getElementById('editCategorySlug');
        const preview = document.getElementById('editSlugPreview');
        if (!btn || !modal || !form || !nameInput || !slugInput) return;

        const id = btn.getAttribute('data-id') || '';
        const name = btn.getAttribute('data-name') || '';
        const slug = btn.getAttribute('data-slug') || '';

        form.action = updateCategoryUrlTemplate.replace('__ID__', encodeURIComponent(id));
        nameInput.value = name;
        slugInput.value = slug;
        if (preview) preview.textContent = toCategorySlug(slug || name) || '-';

        modal.classList.add('is-open');
        setTimeout(() => nameInput.focus(), 60);
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal')?.classList.remove('is-open');
    }

    window.addEventListener('resize', applyCatKpiViewportState);

    document.addEventListener('DOMContentLoaded', function () {
        applyCatKpiViewportState();

        const nameInput = document.getElementById('categoryName');
        const slugInput = document.getElementById('categorySlug');
        const slugPreview = document.getElementById('slugPreview');
        if (nameInput && slugInput && slugPreview) {
            let userEditedSlug = slugInput.value.trim().length > 0;
            const updateSlugPreview = () => {
                const val = slugInput.value.trim() ? toCategorySlug(slugInput.value) : toCategorySlug(nameInput.value);
                slugPreview.textContent = val || '-';
            };
            nameInput.addEventListener('input', function () {
                if (!userEditedSlug) slugInput.value = toCategorySlug(this.value);
                updateSlugPreview();
            });
            slugInput.addEventListener('input', function () {
                userEditedSlug = this.value.trim().length > 0;
                updateSlugPreview();
            });
            updateSlugPreview();
        }

        const mobName = document.getElementById('mobileCategoryName');
        const mobSlug = document.getElementById('mobileCategorySlug');
        const mobPreview = document.getElementById('mobileSlugPreview');
        const mobModal = document.getElementById('mobileCreateCategoryModal');
        if (mobName && mobSlug && mobPreview) {
            let mobUserEdited = mobSlug.value.trim().length > 0;
            const syncMobPreview = () => {
                const val = mobSlug.value.trim() ? toCategorySlug(mobSlug.value) : toCategorySlug(mobName.value);
                mobPreview.textContent = val || '-';
            };
            mobName.addEventListener('input', function () {
                if (!mobUserEdited) mobSlug.value = toCategorySlug(this.value);
                syncMobPreview();
            });
            mobSlug.addEventListener('input', function () {
                mobUserEdited = this.value.trim().length > 0;
                syncMobPreview();
            });
            syncMobPreview();
        }
        mobModal?.addEventListener('click', e => { if (e.target === mobModal) closeMobileCreateCategoryModal(); });

        const editName = document.getElementById('editCategoryName');
        const editSlug = document.getElementById('editCategorySlug');
        const editPreview = document.getElementById('editSlugPreview');
        const editModal = document.getElementById('editCategoryModal');
        if (editName && editSlug && editPreview) {
            const syncEditPreview = () => {
                const val = editSlug.value.trim() ? toCategorySlug(editSlug.value) : toCategorySlug(editName.value);
                editPreview.textContent = val || '-';
            };
            editName.addEventListener('input', syncEditPreview);
            editSlug.addEventListener('input', syncEditPreview);
        }
        editModal?.addEventListener('click', e => { if (e.target === editModal) closeEditCategoryModal(); });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeEditCategoryModal();
                closeMobileCreateCategoryModal();
            }
        });
    });
</script>
@endsection