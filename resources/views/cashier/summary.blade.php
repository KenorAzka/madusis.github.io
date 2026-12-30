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
    }

    @keyframes mdsFadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes mdsTickSmooth {
        0%   { opacity: 0.72; transform: translateY(1.5px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes mdsPulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.4; transform: scale(0.82); }
    }

    .mds-shift-wrap {
        flex: 1;
        height: 100%;
        width: 100%;
        min-width: 0;
        padding: 20px 26px 26px;
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 16px;
        box-sizing: border-box;
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .num { font-variant-numeric: tabular-nums; }

    .mds-shift-timer {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.25s ease;
    }
    .mds-shift-timer.is-ticking {
        animation: mdsTickSmooth 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .mds-shift-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #94a3b8;
        flex-shrink: 0;
        transition: background-color 0.25s ease;
    }
    .mds-shift-dot.is-active {
        background: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18);
        animation: mdsPulseDot 1.8s ease-in-out infinite;
    }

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
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .mds-pill-cashier {
        background: var(--mds-blue-soft);
        color: var(--mds-blue-dark);
        font-weight: 700;
        font-size: 11px;
        padding: 2px 9px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .mds-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .mds-btn-primary {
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
        gap: 8px;
        box-shadow: 0 8px 18px rgba(2, 132, 199, 0.24);
        transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .mds-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 26px rgba(2, 132, 199, 0.38); }
    .mds-btn-primary:active { transform: scale(0.97); }
    .mds-btn-excel {
        background: linear-gradient(135deg, #065f46 0%, #059669 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 8px 18px rgba(5, 150, 105, 0.22);
    }
    .mds-btn-excel:hover { box-shadow: 0 14px 24px rgba(5, 150, 105, 0.34); }
    .mds-btn-toggle-kpi {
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
    .mds-btn-toggle-kpi.is-active { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }

    .kpi-collapsible-wrapper { display: block; flex-shrink: 0; }
    .kpi-collapsed-bar { display: none; }
    .mds-kpi-grid { display: grid; grid-template-columns: 1.35fr 1fr 1fr 1fr; gap: 14px; }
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
                    border-color 0.24s ease,
                    background-color 0.28s ease;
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
    .mds-kpi-card.is-clickable { cursor: pointer; text-align: left; width: 100%; font-family: inherit; }
    .mds-kpi-card.is-clickable:active { transform: scale(0.985); }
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
    .mds-kpi-card.accent-emerald { border-top: 3px solid #10b981; }
    .mds-kpi-card.accent-blue    { border-top: 3px solid var(--mds-blue); }
    .mds-kpi-card.accent-slate   { border-top: 3px solid #38bdf8; }
    .mds-kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; position: relative; z-index: 2; width: 100%; }
    .mds-kpi-label { font-size: 11.5px; font-weight: 600; color: var(--mds-muted); }
    .mds-kpi-card.is-hero .mds-kpi-label { color: rgba(255, 255, 255, 0.85); }
    .mds-kpi-icon { width: 32px; height: 32px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
    .mds-kpi-card.is-hero .mds-kpi-icon { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
    .icon-emerald { background: rgba(16, 185, 129, 0.16); color: #10b981; }
    .icon-blue    { background: rgba(2, 132, 199, 0.16); color: var(--mds-blue); }
    .icon-slate   { background: rgba(148, 163, 184, 0.18); color: var(--mds-navy); }
    .mds-kpi-value { font-size: 22px; font-weight: 800; letter-spacing: -0.025em; line-height: 1.2; margin: 10px 0 4px; color: var(--mds-navy); position: relative; z-index: 2; }
    .mds-kpi-card.is-hero .mds-kpi-value { font-size: 25px; color: #ffffff; }
    .mds-kpi-foot { font-size: 11px; color: var(--mds-muted); position: relative; z-index: 2; display: flex; align-items: center; gap: 5px; }
    .mds-kpi-card.is-hero .mds-kpi-foot { color: rgba(255, 255, 255, 0.8); }

    .mds-history-panel {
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
    .mds-history-head {
        padding: 15px 20px;
        border-bottom: 1px solid var(--mds-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
        background: var(--mds-surface-2);
    }
    .mds-history-title { display: flex; align-items: center; gap: 10px; }
    .mds-section-badge {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--mds-blue-soft);
        color: var(--mds-blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .mds-history-title h3 { font-size: 14.5px; font-weight: 700; color: var(--mds-navy); margin: 0; }
    .mds-history-title span { font-size: 11px; color: var(--mds-muted); }

    .mds-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .mds-search-wrap { position: relative; display: flex; align-items: center; }
    .mds-search-wrap i { position: absolute; left: 12px; font-size: 12px; color: var(--mds-muted); pointer-events: none; }
    .mds-input, .mds-select {
        height: 37px;
        border-radius: 10px;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface);
        font-size: 12px;
        color: var(--mds-text);
        font-family: inherit;
        outline: none;
    }
    .mds-input { padding: 0 12px 0 34px; width: 220px; }
    .mds-select { padding: 0 12px; cursor: pointer; }
    .mds-input:focus, .mds-select:focus { border-color: var(--mds-blue); box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18); }

    .mds-orders-list {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        scrollbar-width: thin;
        scrollbar-color: rgba(2, 132, 199, 0.35) transparent;
    }
    html[data-theme="dark"] .mds-orders-list,
    html.dark .mds-orders-list,
    body.dark .mds-orders-list {
        scrollbar-color: rgba(56, 189, 248, 0.38) rgba(15, 23, 42, 0.35);
    }
    .mds-orders-list::-webkit-scrollbar { width: 9px; }
    .mds-orders-list::-webkit-scrollbar-track { background: transparent; margin: 6px 0; }
    .mds-orders-list::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, rgba(2, 132, 199, 0.36), rgba(28, 42, 58, 0.42));
        border: 2px solid transparent;
        background-clip: content-box;
        border-radius: 999px;
    }
    .mds-orders-list::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, rgba(2, 132, 199, 0.65), rgba(3, 105, 161, 0.72));
        background-clip: content-box;
    }
    html[data-theme="dark"] .mds-orders-list::-webkit-scrollbar-thumb,
    html.dark .mds-orders-list::-webkit-scrollbar-thumb,
    body.dark .mds-orders-list::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, rgba(56, 189, 248, 0.42), rgba(125, 211, 252, 0.25));
        background-clip: content-box;
    }
    html[data-theme="dark"] .mds-orders-list::-webkit-scrollbar-thumb:hover,
    html.dark .mds-orders-list::-webkit-scrollbar-thumb:hover,
    body.dark .mds-orders-list::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, rgba(56, 189, 248, 0.75), rgba(125, 211, 252, 0.52));
        background-clip: content-box;
    }

    .mds-order-card {
        position: relative;
        overflow: visible;
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-left-width: 4px;
        border-radius: 14px;
        padding: 15px 18px;
        display: flex;
        flex-direction: column;
        gap: 11px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        animation: mdsFadeUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.22s ease;
        will-change: transform;
    }
    .mds-order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.1);
    }
    .mds-order-card.border-cash    { border-left-color: #10b981; }
    .mds-order-card.border-qris    { border-left-color: var(--mds-blue); }
    .mds-order-card.border-debt    { border-left-color: #f59e0b; }
    .mds-order-card.border-pending { border-left-color: #f97316; background: var(--mds-surface-2); }
    .mds-order-card.border-void    { border-left-color: #ef4444; background: var(--mds-surface-2); opacity: 0.94; }

    .mds-order-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
    .mds-order-info { display: flex; flex-direction: column; gap: 5px; flex: 1 1 280px; min-width: 0; }
    .mds-order-name-row { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
    .mds-customer-name { font-size: 14px; font-weight: 700; color: var(--mds-navy); }
    .mds-order-submeta { font-size: 11px; color: var(--mds-muted); display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
    .mds-id-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10.5px;
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        color: var(--mds-text);
        padding: 2px 7px;
        border-radius: 6px;
        font-weight: 600;
    }

    .badge-mds { font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px; }
    .badge-cash     { background: rgba(16, 185, 129, 0.16); color: #15803d; }
    .badge-qris     { background: rgba(56, 189, 248, 0.16); color: #0369a1; }
    .badge-debt     { background: rgba(245, 158, 11, 0.18); color: #b45309; }
    .badge-void     { background: rgba(239, 68, 68, 0.18); color: #dc2626; }
    .badge-pending  { background: rgba(249, 115, 22, 0.18); color: #c2410c; border: 1px solid rgba(251, 146, 60, 0.35); }
    .badge-rejected { background: rgba(148, 163, 184, 0.16); color: var(--mds-muted); border: 1px solid var(--mds-border); }

    .mds-unit-seg {
        display: inline-flex;
        align-items: center;
        border-radius: 7px;
        overflow: hidden;
        border: 1px solid var(--mds-border);
        background: var(--mds-surface);
        font-size: 10px;
        line-height: 1;
        vertical-align: middle;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .mds-unit-seg__mode {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 7px;
        font-weight: 700;
        letter-spacing: 0.01em;
    }
    .mds-unit-seg__unit {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 4px 7px;
        font-weight: 600;
        color: var(--mds-muted);
        background: var(--mds-surface-2);
        border-left: 1px solid var(--mds-border);
    }
    .mds-unit-seg.is-loose { border-color: rgba(217, 119, 6, 0.28); }
    .mds-unit-seg.is-loose .mds-unit-seg__mode { background: rgba(245, 158, 11, 0.14); color: #b45309; }
    .mds-unit-seg.is-pack { border-color: rgba(2, 132, 199, 0.24); }
    .mds-unit-seg.is-pack .mds-unit-seg__mode { background: rgba(2, 132, 199, 0.1); color: var(--mds-blue-dark); }
    .mds-unit-seg.is-plain .mds-unit-seg__mode { background: rgba(100, 116, 139, 0.1); color: var(--mds-navy); }
    html[data-theme="dark"] .mds-unit-seg.is-loose .mds-unit-seg__mode,
    html.dark .mds-unit-seg.is-loose .mds-unit-seg__mode,
    body.dark .mds-unit-seg.is-loose .mds-unit-seg__mode { color: #fbbf24; }
    html[data-theme="dark"] .mds-unit-seg.is-pack .mds-unit-seg__mode,
    html.dark .mds-unit-seg.is-pack .mds-unit-seg__mode,
    body.dark .mds-unit-seg.is-pack .mds-unit-seg__mode { color: #7dd3fc; }

    .mds-order-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; flex-shrink: 0; }
    .mds-total-box { text-align: right; }
    .mds-total-val { font-size: 16px; font-weight: 800; color: var(--mds-blue); line-height: 1.2; }
    .mds-total-val.is-void { text-decoration: line-through; color: var(--mds-muted); }
    .mds-total-lbl { font-size: 10px; color: var(--mds-muted); }
    .mds-actions-group { display: flex; align-items: center; gap: 7px; flex-shrink: 0; }
    .btn-action {
        height: 33px;
        padding: 0 12px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        font-family: inherit;
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.2s ease,
                    background-color 0.2s ease;
    }
    .btn-action:hover:not(:disabled) {
        transform: translateY(-1.5px);
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
    }
    .btn-action:active:not(:disabled) { transform: scale(0.96); }
    .btn-struk { background: var(--mds-surface-2); color: var(--mds-navy); border: 1px solid var(--mds-border); }
    .btn-void-req { background: rgba(239, 68, 68, 0.14); color: #dc2626; border: 1px solid rgba(239, 68, 68, 0.32); }
    html[data-theme="dark"] .btn-void-req,
    html.dark .btn-void-req,
    body.dark .btn-void-req {
        background: rgba(248, 113, 113, 0.16);
        color: #fecaca;
        border-color: rgba(248, 113, 113, 0.45);
    }
    html[data-theme="dark"] .btn-void-req:hover:not(:disabled),
    html.dark .btn-void-req:hover:not(:disabled),
    body.dark .btn-void-req:hover:not(:disabled) {
        background: rgba(239, 68, 68, 0.28);
        color: #ffffff;
        border-color: rgba(252, 165, 165, 0.7);
    }
    .btn-void-wait { background: rgba(249, 115, 22, 0.14); color: #fb923c; border: 1px solid rgba(249, 115, 22, 0.3); cursor: not-allowed; }

    .mds-items-box {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .mds-item-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; font-size: 12px; padding: 2px 0; }
    .mds-item-row + .mds-item-row { border-top: 1px dashed rgba(148, 163, 184, 0.22); padding-top: 7px; }
    .mds-item-main { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; min-width: 0; }
    .mds-item-row .item-name { color: var(--mds-text); font-weight: 600; }
    .mds-item-row .item-qty { color: var(--mds-muted); font-size: 11px; font-weight: 500; }
    .mds-item-row .item-sub { font-weight: 700; color: var(--mds-navy); white-space: nowrap; }

    .mds-cash-bar { display: flex; flex-wrap: wrap; gap: 14px; font-size: 11.5px; color: var(--mds-muted); padding-top: 2px; }
    .mds-cash-bar strong { color: var(--mds-navy); }
    .mds-cash-bar .is-change { color: #22c55e; }

    .mds-void-banner { font-size: 11.5px; padding: 9px 12px; border-radius: 10px; display: flex; align-items: flex-start; gap: 8px; line-height: 1.45; }
    .mds-void-banner.pending  { background: rgba(249, 115, 22, 0.14); border: 1px solid rgba(251, 146, 60, 0.35); color: #9a3412; }
    .mds-void-banner.rejected { background: var(--mds-surface-2); border: 1px solid var(--mds-border); color: var(--mds-text); }
    .mds-void-banner.approved { background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(248, 113, 113, 0.35); color: #991b1b; }
    html[data-theme="dark"] .mds-void-banner.pending,
    html.dark .mds-void-banner.pending,
    body.dark .mds-void-banner.pending {
        background: rgba(249, 115, 22, 0.18);
        border-color: rgba(251, 146, 60, 0.45);
        color: #fdba74;
    }
    html[data-theme="dark"] .mds-void-banner.rejected,
    html.dark .mds-void-banner.rejected,
    body.dark .mds-void-banner.rejected {
        background: rgba(148, 163, 184, 0.14);
        border-color: rgba(148, 163, 184, 0.32);
        color: #e2e8f0;
    }
    html[data-theme="dark"] .mds-void-banner.approved,
    html.dark .mds-void-banner.approved,
    body.dark .mds-void-banner.approved {
        background: rgba(239, 68, 68, 0.2);
        border-color: rgba(248, 113, 113, 0.48);
        color: #fca5a5;
    }
    html[data-theme="dark"] .mds-void-banner strong,
    html.dark .mds-void-banner strong,
    body.dark .mds-void-banner strong { color: #ffffff; }

    .mds-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(10, 18, 28, 0.62);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .mds-modal-backdrop.is-open { display: flex; opacity: 1; }
    .mds-modal-backdrop.is-closing { display: flex; opacity: 0; pointer-events: none; }
    .mds-modal-card {
        width: 100%;
        max-width: 440px;
        background: var(--mds-surface);
        border-radius: 16px;
        border: 1px solid var(--mds-border);
        box-shadow: 0 24px 50px rgba(7, 13, 21, 0.45);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
        transform: translateY(28px) scale(0.72);
        transform-origin: var(--genie-origin-x, 50%) var(--genie-origin-y, 92%);
        opacity: 0;
        transition: transform 0.36s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.24s ease;
        will-change: transform, opacity;
    }
    .mds-modal-backdrop.is-open .mds-modal-card { transform: translateY(0) scale(1); opacity: 1; }
    .mds-modal-backdrop.is-closing .mds-modal-card { transform: translateY(24px) scale(0.75); opacity: 0; }

    /* Struk digital adaptif untuk item banyak: header & footer tetap, daftar item scroll rapi */
    .mds-modal-card.is-receipt-adaptive {
        max-height: 92dvh;
        overflow: hidden;
    }
    .mds-modal-card.is-receipt-adaptive .mds-modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 14px 18px;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, 0.45) transparent;
    }
    .mds-modal-card.is-receipt-adaptive .mds-modal-body::-webkit-scrollbar { width: 6px; }
    .mds-modal-card.is-receipt-adaptive .mds-modal-body::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.45);
        border-radius: 999px;
    }
    .mds-rcpt-items-scroll {
        display: flex;
        flex-direction: column;
        gap: 7px;
        max-height: min(36dvh, 270px);
        overflow-y: auto;
        padding-right: 4px;
        scrollbar-width: thin;
        scrollbar-color: rgba(2, 132, 199, 0.38) transparent;
    }
    .mds-rcpt-items-scroll::-webkit-scrollbar { width: 6px; }
    .mds-rcpt-items-scroll::-webkit-scrollbar-thumb {
        background: rgba(2, 132, 199, 0.42);
        border-radius: 999px;
    }
    .mds-rcpt-item-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        font-size: 11px;
        padding: 4px 0;
    }
    .mds-rcpt-item-row + .mds-rcpt-item-row {
        border-top: 1px dashed rgba(148, 163, 184, 0.25);
        padding-top: 7px;
    }

    .mds-modal-head { padding: 14px 18px; background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; }
    .mds-modal-head.is-danger { background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%); }
    .mds-modal-head h5 { font-size: 14px; font-weight: 700; margin: 0; display: inline-flex; align-items: center; gap: 7px; }
    .mds-modal-close { background: none; border: none; color: rgba(255, 255, 255, 0.85); font-size: 16px; cursor: pointer; }
    .mds-modal-body { padding: 18px 20px; overflow-y: auto; font-size: 12.5px; color: var(--mds-text); }
    .mds-modal-foot { padding: 12px 20px; background: var(--mds-surface-2); border-top: 1px solid var(--mds-border); display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; flex-shrink: 0; }
    .summary-receipt-divider { border-top: 1px dashed var(--mds-border); margin: 10px 0; }
    .mds-modal-label { font-size: 11.5px; font-weight: 700; color: var(--mds-navy); display: block; margin-bottom: 6px; }
    .mds-modal-input {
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
    .mds-duty-item { border: 1px solid var(--mds-border); border-radius: 12px; padding: 12px 14px; background: var(--mds-surface-2); display: flex; flex-direction: column; gap: 6px; }
    .mds-duty-top, .mds-duty-meta { display: flex; justify-content: space-between; align-items: center; gap: 8px; }

    @media (max-width: 1120px) { .mds-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 768px) {
        .mds-shift-wrap { height: auto; min-height: 100dvh; overflow: visible; padding: 12px 10px 28px; gap: 12px; }
        .mds-btn-toggle-kpi { display: inline-flex; }
        .kpi-collapsed-bar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; background: var(--mds-surface); border: 1px dashed var(--mds-border); border-radius: 12px; padding: 10px 12px; font-size: 11px; color: var(--mds-muted); }
        .kpi-collapsed-bar.is-hidden { display: none; }
        .kpi-collapsible-wrapper { display: grid; grid-template-rows: 0fr; opacity: 0; margin-top: -12px; pointer-events: none; transition: grid-template-rows 0.28s ease, opacity 0.22s ease, margin-top 0.28s ease; }
        .kpi-collapsible-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; margin-top: 0; pointer-events: auto; }
        .kpi-collapsible-inner { overflow: hidden; }
        .mds-kpi-grid { grid-template-columns: minmax(0, 1fr); }
        .mds-history-panel { flex: none; }
        .mds-orders-list { max-height: 64dvh; padding: 12px; }
        .mds-input, .mds-toolbar, .mds-search-wrap, .mds-select { width: 100%; }
        .mds-order-right { width: 100%; justify-content: space-between; padding-top: 10px; border-top: 1px dashed var(--mds-border); }
        .mds-total-box { text-align: left; }
    }

    @media print {
        html, body, #app, .app-wrapper, .main-content, .page-content, .mds-shift-wrap {
            overflow: visible !important;
            height: auto !important;
            position: static !important;
            background: #ffffff !important;
        }
        body * { visibility: hidden !important; }
        #summaryReceiptModal {
            display: block !important;
            opacity: 1 !important;
            position: fixed !important;
            inset: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
            backdrop-filter: none !important;
            z-index: 2147483647 !important;
            visibility: visible !important;
        }
        #summaryReceiptModal .mds-modal-card {
            transform: none !important;
            opacity: 1 !important;
            max-width: 100% !important;
            max-height: none !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            background: #ffffff !important;
            overflow: visible !important;
            visibility: visible !important;
        }
        #summaryReceiptPrintArea, #summaryReceiptPrintArea * {
            visibility: visible !important;
            color: #0f172a !important;
        }
        #summaryReceiptPrintArea {
            position: relative !important;
            left: auto !important;
            top: auto !important;
            width: 100% !important;
            padding: 8px 12px !important;
            background: #ffffff !important;
            overflow: visible !important;
            max-height: none !important;
        }
        .mds-rcpt-items-scroll {
            max-height: none !important;
            overflow: visible !important;
            padding-right: 0 !important;
        }
        .no-print { display: none !important; }
    }
</style>
@endsection

@section('content')
@php
    $activitiesCol = collect($recentActivities ?? []);
    $validOrdersCol = $activitiesCol->filter(fn($o) => ($o->status ?? '') !== 'cancelled');
    $txCountToday = $validOrdersCol->count();
    $pendingVoidCount = $activitiesCol->filter(fn($o) => ($o->void_status ?? 'none') === 'pending')->count();
    $avgOrderToday = $txCountToday > 0
        ? ($validOrdersCol->sum(fn($o) => (float) ($o->total_amount ?? 0)) / $txCountToday)
        : 0;
    $activeUserName = \Illuminate\Support\Facades\Auth::user()->name ?? 'Kasir';
    $currentRole = strtolower((string) ($userRole ?? optional(auth()->user())->role ?? ''));
    $isAdminView = (bool) ($isAdmin ?? ($currentRole === 'admin'));
    $currentMonth = $selectedMonth ?? now()->format('Y-m');
    $currentMonthLabel = \Carbon\Carbon::createFromFormat('Y-m', $currentMonth)->translatedFormat('F Y');
    $todayLabel = now()->translatedFormat('d M Y');
    $scopeLabel = $isAdminView ? 'Semua Kasir' : $activeUserName;

    $dutyCashiersCol = collect($dutyCashiers ?? []);
    $dutyCashierCount = $dutyCashiersCol->count();
    $shiftStartIso = $shiftStartedAtIso ?? null;
    $shiftStartLabel = $shiftStartLabel ?? 'Belum tercatat';
    $isShiftActiveFlag = (bool) ($isShiftActive ?? false);
    $initialShiftSecs = max(0, (int) ($shiftDurationSeconds ?? 0));

    $resolveItemUnitMeta = function ($item) {
        $product = $item->product ?? null;
        $packSize = max(1, (int) ($product->pack_size ?? 1));
        $baseUnit = trim((string) ($product->unit ?? 'pcs'));
        $snapshotUnit = trim((string) ($item->unit_name_snapshot ?? ''));
        $conversionQty = max(1, (int) ($item->conversion_qty ?? 1));

        $unitLabel = $snapshotUnit !== '' ? $snapshotUnit : ($baseUnit !== '' ? $baseUnit : 'pcs');
        $lowerUnit = strtolower($unitLabel);

        $isLoose = $packSize > 1 && (
            $conversionQty < $packSize ||
            in_array($lowerUnit, ['eceran', 'batang', 'biji', 'sachet'], true)
        );
        $isPack = !$isLoose && $packSize > 1 && $conversionQty >= $packSize;

        $modeLabel = $isLoose ? 'Eceran' : ($isPack ? 'Kemasan' : 'Satuan');
        $modeIcon = $isLoose ? 'fa-tag' : ($isPack ? 'fa-boxes-stacked' : 'fa-cube');
        $variantClass = $isLoose ? 'is-loose' : ($isPack ? 'is-pack' : 'is-plain');
        $unitDetail = $unitLabel . ($conversionQty > 1 ? ' · ' . $conversionQty . 'x' : '');

        return [
            'unit_label'    => $unitLabel,
            'conversion_qty'=> $conversionQty,
            'pack_size'     => $packSize,
            'is_loose'      => $isLoose,
            'mode_label'    => $modeLabel,
            'mode_icon'     => $modeIcon,
            'unit_detail'   => $unitDetail,
            'variant_class' => $variantClass,
        ];
    };
@endphp

<div class="mds-shift-wrap">
    <header class="mds-header">
        <div class="mds-header-left">
            <div class="mds-header-icon"><i class="fa-solid fa-chart-line"></i></div>
            <div>
                <h1 class="mds-title">Ringkasan Shift Kasir</h1>
                <p class="mds-subtitle">
                    <span>{{ $isAdminView ? 'Periode ' . $currentMonthLabel : now()->translatedFormat('l, d M Y') }}</span>
                    <span>&bull;</span>
                    <span class="mds-pill-cashier">
                        <i class="fa-solid fa-user-check"></i>
                        {{ $isAdminView ? 'Mode Admin: ' . $scopeLabel : $activeUserName }}
                    </span>
                </p>
            </div>
        </div>

        <div class="mds-header-actions">
            <button type="button" class="mds-btn-toggle-kpi" id="toggleKpiBtn" onclick="toggleKpiPanel()" aria-expanded="false">
                <i class="fa-solid fa-chart-pie" id="toggleKpiIcon"></i>
                <span id="toggleKpiLabel">Tampilkan KPI</span>
            </button>

            <button type="button" onclick="exportSummaryToExcel()" class="mds-btn-primary mds-btn-excel">
                <i class="fa-solid fa-file-excel"></i> Cetak Excel
            </button>

            @if($currentRole === 'cashier' && \Illuminate\Support\Facades\Route::has('cashier.index'))
                <a href="{{ route('cashier.index') }}" class="mds-btn-primary">
                    <i class="fa-solid fa-cash-register"></i> Kembali ke Kasir
                </a>
            @endif

            @if($isAdminView && \Illuminate\Support\Facades\Route::has('admin.void-requests.index'))
                <a href="{{ route('admin.void-requests.index') }}" class="mds-btn-primary">
                    <i class="fa-solid fa-file-shield"></i> Antrean Void
                    @if($pendingVoidCount > 0)
                        <span style="background:#ef4444;color:#fff;padding:1px 7px;border-radius:99px;font-size:10px;">{{ $pendingVoidCount }}</span>
                    @endif
                </a>
            @endif
        </div>
    </header>

    <div class="kpi-collapsed-bar" id="kpiCollapsedBar">
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <span>Omzet: <strong class="num" style="color:var(--mds-navy);">Rp {{ number_format($totalHarian ?? 0, 0, ',', '.') }}</strong></span>
            @if($isAdminView)
                <span>Kasir: <strong class="num" style="color:#10b981;">{{ $dutyCashierCount }}</strong></span>
            @else
                <span class="mds-shift-timer">
                    <span class="mds-shift-dot {{ $isShiftActiveFlag ? 'is-active' : '' }}"></span>
                    Shift: <strong class="num" id="liveShiftDurationMobile" style="color:#10b981;">0j 0m 0d</strong>
                </span>
            @endif
            <span>Valid: <strong class="num">{{ $txCountToday }}</strong></span>
        </div>
        <span>Klik <strong>Tampilkan KPI</strong></span>
    </div>

    <div class="kpi-collapsible-wrapper" id="kpiCollapsiblePanel">
        <div class="kpi-collapsible-inner">
            <section class="mds-kpi-grid">
                <div class="mds-kpi-card is-hero">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Pendapatan Hari Ini</span>
                        <span class="mds-kpi-icon"><i class="fa-solid fa-wallet"></i></span>
                    </div>
                    <div class="mds-kpi-value num">Rp {{ number_format($totalHarian ?? 0, 0, ',', '.') }}</div>
                    <div class="mds-kpi-foot">Kas &amp; QRIS &bull; {{ $isAdminView ? $todayLabel : $scopeLabel }}</div>
                </div>

                @if($isAdminView)
                    <button type="button" class="mds-kpi-card accent-emerald is-clickable" onclick="openDutyCashiersModal(this)">
                        <div class="mds-kpi-top">
                            <span class="mds-kpi-label">Kasir Bertugas Hari Ini</span>
                            <span class="mds-kpi-icon icon-emerald"><i class="fa-solid fa-user-clock"></i></span>
                        </div>
                        <div class="mds-kpi-value num">{{ $dutyCashierCount }} Kasir</div>
                        <div class="mds-kpi-foot">
                            <span>Klik untuk lihat jam login &amp; omzet</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;"></i>
                        </div>
                    </button>
                @else
                    <div class="mds-kpi-card accent-emerald">
                        <div class="mds-kpi-top">
                            <span class="mds-kpi-label">Waktu Bertugas (Shift)</span>
                            <span class="mds-kpi-icon icon-emerald"><i class="fa-solid fa-hourglass-half"></i></span>
                        </div>
                        <div class="mds-kpi-value num mds-shift-timer" id="shiftTimerWrap">
                            <span class="mds-shift-dot {{ $isShiftActiveFlag ? 'is-active' : '' }}"></span>
                            <span id="liveShiftDuration">0j 0m 0d</span>
                        </div>
                        <div class="mds-kpi-foot">
                            @if($isShiftActiveFlag)
                                Mulai shift: <strong class="num" style="color:var(--mds-navy);">{{ $shiftStartLabel }}</strong>
                            @else
                                Shift berhenti (logout) &bull; <strong class="num" style="color:var(--mds-navy);">{{ $shiftStartLabel }}</strong>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="mds-kpi-card accent-blue">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Transaksi Valid</span>
                        <span class="mds-kpi-icon icon-blue"><i class="fa-solid fa-receipt"></i></span>
                    </div>
                    <div class="mds-kpi-value num">{{ $txCountToday }} Order</div>
                    <div class="mds-kpi-foot">
                        {{ $pendingVoidCount > 0 ? $pendingVoidCount . ' menunggu persetujuan void' : 'Di luar transaksi void' }}
                    </div>
                </div>

                <div class="mds-kpi-card accent-slate">
                    <div class="mds-kpi-top">
                        <span class="mds-kpi-label">Rata-rata Order</span>
                        <span class="mds-kpi-icon icon-slate"><i class="fa-solid fa-chart-column"></i></span>
                    </div>
                    <div class="mds-kpi-value num">Rp {{ number_format($avgOrderToday, 0, ',', '.') }}</div>
                    <div class="mds-kpi-foot">{{ $isAdminView ? 'Periode ' . $currentMonthLabel : 'Per transaksi valid' }}</div>
                </div>
            </section>
        </div>
    </div>

    <section class="mds-history-panel">
        <div class="mds-history-head">
            <div class="mds-history-title">
                <span class="mds-section-badge"><i class="fa-solid fa-clock-rotate-left"></i></span>
                <div>
                    <h3>{{ $isAdminView ? 'Riwayat Transaksi ' . $currentMonthLabel : 'Riwayat Transaksi Hari Ini' }}</h3>
                    <span>{{ $activitiesCol->count() }} catatan untuk {{ $scopeLabel }}</span>
                </div>
            </div>

            <div class="mds-toolbar">
                @if($isAdminView)
                    <input type="month" id="shiftMonthFilter" name="month" value="{{ $currentMonth }}" onchange="submitAdminSummaryFilter()" class="mds-select">
                    <select id="shiftCashierFilter" name="cashier_id" onchange="submitAdminSummaryFilter()" class="mds-select">
                        <option value="">Semua Kasir</option>
                        @foreach($cashierOptions ?? [] as $cashier)
                            <option value="{{ $cashier->id }}" {{ (string) ($selectedCashierId ?? '') === (string) $cashier->id ? 'selected' : '' }}>
                                {{ $cashier->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <div class="mds-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="shiftSearchInput" oninput="filterShiftOrders()" placeholder="Cari pelanggan atau ID order..." class="mds-input">
                </div>

                <select id="shiftMethodFilter" onchange="filterShiftOrders()" class="mds-select">
                    <option value="">Semua Status &amp; Metode</option>
                    <option value="cash">CASH</option>
                    <option value="qris">QRIS</option>
                    <option value="debt">DEBT</option>
                    <option value="void_pending">Menunggu Void</option>
                    <option value="cancelled">VOID / Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="mds-orders-list" id="shiftOrdersList">
            @forelse($activitiesCol as $order)
                @php
                    $isCancelled = $order->status === 'cancelled';
                    $voidStatus = $order->void_status ?? 'none';
                    $latestVoid = $order->latestVoidRequest ?? null;
                    $orderFilterTag = $isCancelled
                        ? 'cancelled'
                        : ($voidStatus === 'pending' ? 'void_pending' : strtolower((string) $order->payment_method));
                    $cardBorderClass = $isCancelled
                        ? 'border-void'
                        : ($voidStatus === 'pending' ? 'border-pending' : 'border-' . strtolower((string) $order->payment_method));
                    $servedByCashier = $order->cashier->name ?? $activeUserName;
                @endphp

                <article class="mds-order-card shift-order-card {{ $cardBorderClass }}"
                    data-order-id="{{ $order->id }}"
                    data-search="{{ strtolower(($order->user->name ?? 'pelanggan umum') . ' ' . $order->id . ' ' . $servedByCashier) }}"
                    data-tag="{{ $orderFilterTag }}">

                    <div class="mds-order-top">
                        <div class="mds-order-info">
                            <div class="mds-order-name-row">
                                <span class="mds-customer-name">{{ $order->user->name ?? 'Pelanggan Umum' }}</span>
                                @if($isCancelled)
                                    <span class="badge-mds badge-void"><i class="fa-solid fa-ban"></i> VOID</span>
                                @elseif($order->payment_method === 'cash')
                                    <span class="badge-mds badge-cash">CASH</span>
                                @elseif($order->payment_method === 'debt')
                                    <span class="badge-mds badge-debt">DEBT</span>
                                @else
                                    <span class="badge-mds badge-qris">QRIS</span>
                                @endif
                                @if(!$isCancelled && $voidStatus === 'pending')
                                    <span class="badge-mds badge-pending"><i class="fa-regular fa-clock"></i> Menunggu Void</span>
                                @elseif(!$isCancelled && $voidStatus === 'rejected')
                                    <span class="badge-mds badge-rejected">Void Ditolak</span>
                                @endif
                            </div>

                            <div class="mds-order-submeta">
                                <span class="mds-id-chip">#{{ $order->id }}</span>
                                <span>&bull;</span>
                                <span><i class="fa-solid fa-user-tie"></i> {{ $servedByCashier }}</span>
                                <span>&bull;</span>
                                <span class="num">{{ optional($order->created_at)->format($isAdminView ? 'd/m H:i:s' : 'H:i:s') }} WIB</span>
                            </div>
                        </div>

                        <div class="mds-order-right">
                            <div class="mds-total-box">
                                <div class="mds-total-val num {{ $isCancelled ? 'is-void' : '' }}">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <div class="mds-total-lbl">Total Belanja</div>
                            </div>

                            <div class="mds-actions-group">
                                <button type="button" onclick="openOrderReceipt('{{ $order->id }}', this)" class="btn-action btn-struk">
                                    <i class="fa-solid fa-print"></i> Struk
                                </button>
                                @if(!$isCancelled)
                                    @if($isAdminView)
                                        <button type="button" onclick="openVoidModal('{{ $order->id }}', this)" class="btn-action btn-void-req">
                                            <i class="fa-solid fa-ban"></i> Void
                                        </button>
                                    @elseif($voidStatus === 'pending')
                                        <button type="button" class="btn-action btn-void-wait" disabled>
                                            <i class="fa-regular fa-clock"></i> Menunggu
                                        </button>
                                    @else
                                        <button type="button" onclick="openRequestVoidModal('{{ $order->id }}', this)" class="btn-action btn-void-req">
                                            <i class="fa-solid fa-rotate-left"></i> Ajukan Void
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mds-items-box">
                        @forelse($order->orderItems as $item)
                            @php $unitMeta = $resolveItemUnitMeta($item); @endphp
                            <div class="mds-item-row">
                                <div class="mds-item-main">
                                    <span class="item-name">{{ $item->product->name ?? 'Produk Dihapus' }}</span>
                                    <span class="item-qty num">&times; {{ $item->quantity }}</span>
                                    <span class="mds-unit-seg {{ $unitMeta['variant_class'] }}">
                                        <span class="mds-unit-seg__mode">
                                            <i class="fa-solid {{ $unitMeta['mode_icon'] }}"></i>
                                            {{ $unitMeta['mode_label'] }}
                                        </span>
                                        <span class="mds-unit-seg__unit">{{ $unitMeta['unit_detail'] }}</span>
                                    </span>
                                </div>
                                <span class="item-sub num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <span style="font-size: 11px; color: var(--mds-muted); font-style: italic;">Rincian item tidak ditemukan.</span>
                        @endforelse
                    </div>

                    @if($order->payment_method === 'cash' && !$isCancelled)
                        <div class="mds-cash-bar num">
                            <span>Bayar: <strong>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</strong></span>
                            <span>Kembalian: <strong class="is-change">Rp {{ number_format($order->change_amount, 0, ',', '.') }}</strong></span>
                        </div>
                    @endif

                    @if(!$isCancelled && $voidStatus === 'pending')
                        <div class="mds-void-banner pending">
                            <i class="fa-regular fa-clock" style="margin-top:2px;"></i>
                            <div><strong>Menunggu persetujuan admin.</strong> Alasan: {{ $order->void_reason ?? ($latestVoid->reason ?? '-') }}</div>
                        </div>
                    @elseif(!$isCancelled && $voidStatus === 'rejected')
                        <div class="mds-void-banner rejected">
                            <i class="fa-solid fa-circle-info" style="margin-top:2px;"></i>
                            <div><strong>Pengajuan void ditolak.</strong> @if(!empty($latestVoid?->review_note)) Catatan: {{ $latestVoid->review_note }} @endif</div>
                        </div>
                    @elseif($isCancelled && !empty($order->void_reason))
                        <div class="mds-void-banner approved">
                            <i class="fa-solid fa-ban" style="margin-top:2px;"></i>
                            <div><strong>Transaksi di-void.</strong> Alasan: {{ $order->void_reason }}</div>
                        </div>
                    @endif
                </article>
            @empty
                <div style="text-align:center;padding:48px 20px;color:var(--mds-muted);">
                    <i class="fa-solid fa-receipt" style="font-size:32px;margin-bottom:10px;display:block;opacity:0.5;"></i>
                    <strong style="color:var(--mds-navy);display:block;margin-bottom:4px;">Belum ada transaksi pada periode ini</strong>
                    Riwayat transaksi {{ $isAdminView ? 'untuk ' . $currentMonthLabel : 'oleh ' . $activeUserName }} akan muncul di sini.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@section('modals')
@foreach($activitiesCol as $order)
    @php
        $isCancelled = $order->status === 'cancelled';
        $voidStatus = $order->void_status ?? 'none';
    @endphp
    @if(!$isCancelled && !$isAdminView && $voidStatus !== 'pending' && \Illuminate\Support\Facades\Route::has('cashier.orders.request-void'))
        <div id="requestVoidModal-{{ $order->id }}" class="mds-modal-backdrop">
            <div class="mds-modal-card">
                <form action="{{ route('cashier.orders.request-void', $order->id) }}" method="POST">
                    @csrf
                    <div class="mds-modal-head is-danger">
                        <h5><i class="fa-solid fa-rotate-left"></i> Ajukan Void Transaksi</h5>
                        <button type="button" class="mds-modal-close" onclick="closeRequestVoidModal('{{ $order->id }}')"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="mds-modal-body">
                        <p style="margin:0 0 12px;line-height:1.5;">
                            Order <strong class="mds-id-chip">#{{ $order->id }}</strong> senilai
                            <strong class="num" style="color:var(--mds-navy);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            akan masuk ke antrean persetujuan admin.
                        </p>
                        <label class="mds-modal-label">Alasan Pengajuan Void:</label>
                        <textarea name="reason" rows="3" required minlength="10" maxlength="500" class="mds-modal-input"></textarea>
                    </div>
                    <div class="mds-modal-foot">
                        <button type="button" class="btn-action btn-struk" onclick="closeRequestVoidModal('{{ $order->id }}')">Batal</button>
                        <button type="submit" class="btn-action" style="background:#dc2626;color:#fff;border:none;">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if(!$isCancelled && $isAdminView)
        <div id="voidModal-{{ $order->id }}" class="mds-modal-backdrop">
            <div class="mds-modal-card">
                <form action="{{ route('cashier.orders.void', $order->id) }}" method="POST">
                    @csrf
                    <div class="mds-modal-head is-danger">
                        <h5><i class="fa-solid fa-ban"></i> Konfirmasi Void (Admin)</h5>
                        <button type="button" class="mds-modal-close" onclick="closeVoidModal('{{ $order->id }}')"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="mds-modal-body">
                        <p style="margin:0 0 12px;">Transaksi <strong>#{{ $order->id }}</strong> akan dibatalkan dan stok dikembalikan otomatis.</p>
                        <label class="mds-modal-label">Password Otorisasi Owner / Admin:</label>
                        <input type="password" name="owner_password" required class="mds-modal-input">
                    </div>
                    <div class="mds-modal-foot">
                        <button type="button" class="btn-action btn-struk" onclick="closeVoidModal('{{ $order->id }}')">Tutup</button>
                        <button type="submit" class="btn-action" style="background:#dc2626;color:#fff;border:none;">Setujui &amp; Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach

@if($isAdminView)
<div id="dutyCashiersModal" class="mds-modal-backdrop">
    <div class="mds-modal-card">
        <div class="mds-modal-head">
            <h5><i class="fa-solid fa-user-clock"></i> Kasir Bertugas Hari Ini</h5>
            <button type="button" class="mds-modal-close" onclick="closeDutyCashiersModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="mds-modal-body" style="display:flex;flex-direction:column;gap:10px;">
            @forelse($dutyCashiersCol as $dc)
                @php
                    $loginAt = $dc['login_at'] ?? null;
                    $logoutAt = $dc['logout_at'] ?? null;
                    $isActiveShift = !empty($dc['is_active']) || ($loginAt && !$logoutAt);
                    $shiftRange = ($loginAt ?: '-') . ' - ' . ($logoutAt ?: ($isActiveShift ? 'Masih Aktif' : '-'));
                @endphp
                <div class="mds-duty-item">
                    <div class="mds-duty-top">
                        <strong style="font-size:13px;color:var(--mds-navy);">{{ $dc['name'] ?? 'Kasir' }}</strong>
                        <span class="badge-mds {{ $isActiveShift ? 'badge-cash' : 'badge-rejected' }}">{{ $isActiveShift ? 'Aktif' : 'Selesai' }}</span>
                    </div>
                    <div class="mds-duty-meta">
                        <span>Shift: <strong class="num">{{ $shiftRange }}</strong></span>
                        <span class="num">{{ $dc['order_count'] ?? 0 }} order</span>
                    </div>
                    <div class="mds-duty-meta">
                        <span>Pendapatan hari ini</span>
                        <strong class="num" style="color:var(--mds-blue);">Rp {{ number_format($dc['revenue'] ?? 0, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @empty
                <div style="text-align:center;padding:24px 12px;color:var(--mds-muted);">Belum ada kasir tercatat hari ini.</div>
            @endforelse
        </div>
        <div class="mds-modal-foot">
            <button type="button" class="btn-action btn-struk" onclick="closeDutyCashiersModal()">Tutup</button>
        </div>
    </div>
</div>
@endif

@php
    $receiptPayload = $activitiesCol->mapWithKeys(function ($ord) use ($resolveItemUnitMeta) {
        return [
            $ord->id => [
                'id' => $ord->id,
                'time' => optional($ord->created_at)->format('d/m/Y H:i:s') . ' WIB',
                'cashier' => $ord->cashier->name ?? (auth()->user()->name ?? 'Kasir'),
                'customer' => $ord->user->name ?? 'Pelanggan Umum',
                'payment_method' => $ord->payment_method,
                'status' => $ord->status,
                'total_amount' => (float) $ord->total_amount,
                'paid_amount' => (float) $ord->paid_amount,
                'change_amount' => (float) $ord->change_amount,
                'items' => collect($ord->orderItems ?? [])->map(function ($it) use ($resolveItemUnitMeta) {
                    $meta = $resolveItemUnitMeta($it);
                    return [
                        'name' => $it->product->name ?? 'Produk Dihapus',
                        'quantity' => (int) $it->quantity,
                        'price' => (float) $it->price,
                        'subtotal' => (float) $it->subtotal,
                        'unit_label' => $meta['unit_label'],
                        'mode_label' => $meta['mode_label'],
                        'mode_icon' => $meta['mode_icon'],
                        'unit_detail' => $meta['unit_detail'],
                        'variant_class' => $meta['variant_class'],
                    ];
                })->values()->all(),
            ],
        ];
    })->all();
@endphp

<div id="summaryReceiptModal" class="mds-modal-backdrop" data-orders="{{ json_encode($receiptPayload) }}">
    <div class="mds-modal-card is-receipt-adaptive" style="max-width: 410px;">
        <div class="mds-modal-head no-print">
            <h5><i class="fa-solid fa-file-invoice"></i> Invoice &amp; Struk Digital</h5>
            <button type="button" class="mds-modal-close" onclick="closeOrderReceipt()"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div id="summaryReceiptPrintArea" class="mds-modal-body">
            <div style="text-align:center;margin-bottom:8px;">
                <div style="font-size:16px;font-weight:800;color:var(--mds-navy);">MADUSIS</div>
                <div style="font-size:10.5px;color:var(--mds-muted);">Struk Pembayaran &amp; Invoice Digital</div>
                <div style="font-size:10px;color:var(--mds-muted);margin-top:2px;">No. Order: <strong id="rcptOrderId" class="num">-</strong></div>
                <div style="font-size:10px;color:var(--mds-muted);" id="rcptOrderTime">-</div>
                <div id="rcptVoidBadge" style="display:none;margin-top:5px;"><span class="badge-mds badge-void">CANCELLED (VOID)</span></div>
            </div>
            <div class="summary-receipt-divider"></div>
            <div style="font-size:11px;display:flex;flex-direction:column;gap:3px;">
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--mds-muted);">Kasir</span><strong id="rcptCashierName">-</strong></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--mds-muted);">Pelanggan</span><strong id="rcptCustomerName">-</strong></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:var(--mds-muted);">Metode</span><strong id="rcptPaymentMethod" style="color:var(--mds-blue);text-transform:uppercase;">-</strong></div>
            </div>
            <div class="summary-receipt-divider"></div>
            <div style="display:flex;justify-content:space-between;align-items:center;font-size:10px;color:var(--mds-muted);margin-bottom:6px;">
                <span>Rincian Item</span>
                <span id="rcptItemSummaryCount" class="num" style="font-weight:700;color:var(--mds-navy);">0 item</span>
            </div>
            <div id="rcptItemsList" class="mds-rcpt-items-scroll"></div>
            <div class="summary-receipt-divider"></div>
            <div id="rcptTotalsBox" class="num" style="font-size:11px;display:flex;flex-direction:column;gap:4px;"></div>
            <div class="summary-receipt-divider"></div>
            <div style="text-align:center;font-size:10px;color:var(--mds-muted);">Terima kasih telah berbelanja di <strong style="color:var(--mds-navy);">Madusis</strong>.</div>
        </div>

        <div class="mds-modal-foot no-print">
            <button type="button" class="btn-action btn-struk" onclick="closeOrderReceipt()">Tutup</button>
            <button type="button" class="mds-btn-primary" style="padding:8px 14px;" onclick="printSummaryReceipt()"><i class="fa-solid fa-print"></i> Cetak Struk</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const receiptModalEl = document.getElementById('summaryReceiptModal');
    const summaryOrdersMap = receiptModalEl ? JSON.parse(receiptModalEl.getAttribute('data-orders') || '{}') : {};
    const modalSourceMap = new Map();
    const modalAnimMap = new Map();
    const modalTimerMap = new Map();
    let activeReceiptOrderId = null;

    const shiftStartIso = @json($shiftStartIso);
    const isShiftActive = @json($isShiftActiveFlag);
    const initialShiftSeconds = Number(@json($initialShiftSecs));

    function formatDuration(totalSeconds) {
        const safe = Math.max(0, Math.floor(totalSeconds));
        const h = Math.floor(safe / 3600);
        const m = Math.floor((safe % 3600) / 60);
        const s = safe % 60;
        return `${h}j ${m}m ${s}d`;
    }

    function renderShiftDuration(seconds, animateTick = false) {
        const text = formatDuration(seconds);
        const el = document.getElementById('liveShiftDuration');
        const elMob = document.getElementById('liveShiftDurationMobile');
        const wrap = document.getElementById('shiftTimerWrap');
        if (el) el.innerText = text;
        if (elMob) elMob.innerText = text;
        if (animateTick && wrap) {
            wrap.classList.remove('is-ticking');
            void wrap.offsetWidth;
            wrap.classList.add('is-ticking');
        }
    }

    renderShiftDuration(initialShiftSeconds, false);

    if (isShiftActive && shiftStartIso) {
        const startMs = Date.parse(shiftStartIso);
        if (!Number.isNaN(startMs)) {
            let lastRenderedSec = Math.floor(initialShiftSeconds);
            setInterval(() => {
                const elapsedSec = Math.max(0, Math.floor((Date.now() - startMs) / 1000));
                if (elapsedSec !== lastRenderedSec) {
                    lastRenderedSec = elapsedSec;
                    renderShiftDuration(elapsedSec, true);
                }
            }, 250);
        }
    }

    let isMobileKpiOpen = false;
    function isMobileKpiViewport() { return window.innerWidth <= 768; }
    function applyKpiViewportState() {
        const panel = document.getElementById('kpiCollapsiblePanel');
        const btn = document.getElementById('toggleKpiBtn');
        const label = document.getElementById('toggleKpiLabel');
        const icon = document.getElementById('toggleKpiIcon');
        const collapsedBar = document.getElementById('kpiCollapsedBar');
        if (!isMobileKpiViewport()) {
            panel?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            return;
        }
        panel?.classList.toggle('is-open', isMobileKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileKpiOpen);
        btn?.classList.toggle('is-active', isMobileKpiOpen);
        if (label) label.innerText = isMobileKpiOpen ? 'Sembunyikan KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }
    function toggleKpiPanel() { if (isMobileKpiViewport()) { isMobileKpiOpen = !isMobileKpiOpen; applyKpiViewportState(); } }
    window.addEventListener('resize', applyKpiViewportState);
    document.addEventListener('DOMContentLoaded', applyKpiViewportState);

    function formatRp(num) { return 'Rp ' + Number(num || 0).toLocaleString('id-ID'); }

    function escapeXml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');
    }

    function downloadExcelWorkbook(sheets, filename) {
        const xmlSheets = sheets.map((sheet) => {
            const rowsXml = sheet.rows.map((row) => {
                const cellsXml = row.map((val) => {
                    const isNum = typeof val === 'number' && Number.isFinite(val);
                    const typeAttr = isNum ? 'Number' : 'String';
                    return `<Cell><Data ss:Type="${typeAttr}">${escapeXml(val)}</Data></Cell>`;
                }).join('');
                return `<Row>${cellsXml}</Row>`;
            }).join('');
            return `<Worksheet ss:Name="${escapeXml(sheet.name.slice(0, 31))}"><Table>${rowsXml}</Table></Worksheet>`;
        }).join('');

        const workbookXml =
            `<?xml version="1.0" encoding="UTF-8"?>` +
            `<?mso-application progid="Excel.Sheet"?>` +
            `<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"` +
            ` xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">` +
            `${xmlSheets}</Workbook>`;

        const blob = new Blob(['\ufeff' + workbookXml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function getVisibleOrders() {
        const cards = Array.from(document.querySelectorAll('#shiftOrdersList .shift-order-card'));
        return cards
            .filter(card => card.style.display !== 'none')
            .map(card => summaryOrdersMap[card.getAttribute('data-order-id')])
            .filter(Boolean);
    }

    function exportSummaryToExcel() {
        const orders = getVisibleOrders();
        const summaryRows = [
            ['Order ID', 'Waktu', 'Kasir', 'Pelanggan', 'Metode', 'Status', 'Jumlah Item', 'Total Belanja', 'Bayar', 'Kembalian'],
        ];
        const detailRows = [
            ['Order ID', 'Waktu', 'Kasir', 'Pelanggan', 'Produk', 'Mode', 'Satuan', 'Qty', 'Harga Satuan', 'Subtotal'],
        ];

        orders.forEach((ord) => {
            const items = Array.isArray(ord.items) ? ord.items : [];
            const totalQty = items.reduce((acc, it) => acc + Number(it.quantity || 0), 0);
            summaryRows.push([
                String(ord.id),
                ord.time || '-',
                ord.cashier || '-',
                ord.customer || '-',
                String(ord.payment_method || '-').toUpperCase(),
                String(ord.status || '-').toUpperCase(),
                totalQty,
                Number(ord.total_amount || 0),
                Number(ord.paid_amount || 0),
                Number(ord.change_amount || 0),
            ]);

            items.forEach((it) => {
                detailRows.push([
                    String(ord.id),
                    ord.time || '-',
                    ord.cashier || '-',
                    ord.customer || '-',
                    it.name || '-',
                    it.mode_label || 'Satuan',
                    it.unit_label || 'pcs',
                    Number(it.quantity || 0),
                    Number(it.price || 0),
                    Number(it.subtotal || 0),
                ]);
            });
        });

        const stamp = new Date().toISOString().slice(0, 10);
        downloadExcelWorkbook(
            [
                { name: 'Ringkasan Shift', rows: summaryRows },
                { name: 'Detail Item', rows: detailRows },
            ],
            `ringkasan-shift-madusis-${stamp}.xls`
        );
    }

    function exportReceiptToExcel() {
        if (!activeReceiptOrderId || !summaryOrdersMap[activeReceiptOrderId]) return;
        const ord = summaryOrdersMap[activeReceiptOrderId];
        const rows = [
            ['No. Order', String(ord.id)],
            ['Waktu', ord.time || '-'],
            ['Kasir', ord.cashier || '-'],
            ['Pelanggan', ord.customer || '-'],
            ['Metode', String(ord.payment_method || '-').toUpperCase()],
            ['Status', String(ord.status || '-').toUpperCase()],
            [],
            ['Produk', 'Mode', 'Satuan', 'Qty', 'Harga', 'Subtotal'],
        ];

        (ord.items || []).forEach((it) => {
            rows.push([
                it.name || '-',
                it.mode_label || 'Satuan',
                it.unit_label || 'pcs',
                Number(it.quantity || 0),
                Number(it.price || 0),
                Number(it.subtotal || 0),
            ]);
        });

        rows.push([]);
        rows.push(['Total Belanja', Number(ord.total_amount || 0)]);
        if (ord.payment_method === 'cash') {
            rows.push(['Dibayar', Number(ord.paid_amount || 0)]);
            rows.push(['Kembalian', Number(ord.change_amount || 0)]);
        } else if (ord.payment_method === 'debt') {
            const sisa = Math.max(0, Number(ord.total_amount || 0) - Number(ord.paid_amount || 0));
            rows.push(['Bayar Awal', Number(ord.paid_amount || 0)]);
            rows.push(['Tercatat Utang', sisa]);
        }

        downloadExcelWorkbook(
            [{ name: `Struk #${String(ord.id)}`, rows }],
            `struk-order-${ord.id}.xls`
        );
    }

    function filterShiftOrders() {
        const keyword = (document.getElementById('shiftSearchInput')?.value || '').toLowerCase().trim();
        const tagFilter = (document.getElementById('shiftMethodFilter')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#shiftOrdersList .shift-order-card').forEach(card => {
            const haystack = card.getAttribute('data-search') || '';
            const tag = card.getAttribute('data-tag') || '';
            card.style.display = ((!keyword || haystack.includes(keyword)) && (!tagFilter || tag === tagFilter)) ? '' : 'none';
        });
    }

    function setGenieOrigin(modal, triggerEl) {
        const card = modal.querySelector('.mds-modal-card');
        if (!card) return;
        if (!triggerEl || !triggerEl.getBoundingClientRect) {
            card.style.setProperty('--genie-origin-x', '50%');
            card.style.setProperty('--genie-origin-y', '92%');
            return;
        }
        const rect = triggerEl.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        card.style.setProperty('--genie-origin-x', `${cx}px`);
        card.style.setProperty('--genie-origin-y', `${cy}px`);
    }

    function openGenieModal(modalId, triggerEl = null) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        if (modalTimerMap.has(modalId)) {
            clearTimeout(modalTimerMap.get(modalId));
            modalTimerMap.delete(modalId);
        }
        if (triggerEl) modalSourceMap.set(modalId, triggerEl);
        const sourceEl = triggerEl || modalSourceMap.get(modalId) || null;
        setGenieOrigin(modal, sourceEl);

        modal.classList.remove('is-closing');
        modal.style.display = 'flex';
        modalAnimMap.set(modalId, true);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add('is-open');
            });
        });
    }

    function closeGenieModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        const sourceEl = modalSourceMap.get(modalId) || null;
        setGenieOrigin(modal, sourceEl);

        modal.classList.remove('is-open');
        modal.classList.add('is-closing');

        const timer = setTimeout(() => {
            modal.classList.remove('is-closing');
            modal.style.display = 'none';
            modalAnimMap.delete(modalId);
            modalTimerMap.delete(modalId);
        }, 280);

        modalTimerMap.set(modalId, timer);
    }

    function openDutyCashiersModal(triggerEl = null) { openGenieModal('dutyCashiersModal', triggerEl); }
    function closeDutyCashiersModal() { closeGenieModal('dutyCashiersModal'); }

    function openOrderReceipt(orderId, triggerEl = null) {
        const ord = summaryOrdersMap[orderId];
        if (!ord) return;
        activeReceiptOrderId = orderId;

        document.getElementById('rcptOrderId').innerText = ord.id;
        document.getElementById('rcptOrderTime').innerText = ord.time;
        document.getElementById('rcptCashierName').innerText = ord.cashier || '-';
        document.getElementById('rcptCustomerName').innerText = ord.customer;
        document.getElementById('rcptPaymentMethod').innerText = ord.payment_method || '-';
        document.getElementById('rcptVoidBadge').style.display = (ord.status === 'cancelled') ? 'block' : 'none';

        const itemsContainer = document.getElementById('rcptItemsList');
        const itemSummaryEl = document.getElementById('rcptItemSummaryCount');
        itemsContainer.innerHTML = '';
        const items = Array.isArray(ord.items) ? ord.items : [];
        const totalQty = items.reduce((acc, it) => acc + Number(it.quantity || 0), 0);
        if (itemSummaryEl) {
            itemSummaryEl.innerText = `${items.length} jenis · ${totalQty} pcs`;
        }

        if (items.length > 0) {
            items.forEach(item => {
                const row = document.createElement('div');
                row.className = 'mds-rcpt-item-row';
                const variantCls = item.variant_class || 'is-plain';
                row.innerHTML = `
                    <div style="min-width:0;flex:1;">
                        <div style="font-weight:600;color:var(--mds-navy);line-height:1.3;">${item.name}</div>
                        <div style="font-size:10px;color:var(--mds-muted);">${item.quantity} &times; ${formatRp(item.price)}</div>
                        <div style="margin-top:3px;">
                            <span class="mds-unit-seg ${variantCls}">
                                <span class="mds-unit-seg__mode"><i class="fa-solid ${item.mode_icon || 'fa-cube'}"></i> ${item.mode_label || 'Satuan'}</span>
                                <span class="mds-unit-seg__unit">${item.unit_detail || item.unit_label || 'pcs'}</span>
                            </span>
                        </div>
                    </div>
                    <div style="font-weight:700;color:var(--mds-navy);white-space:nowrap;">${formatRp(item.subtotal)}</div>
                `;
                itemsContainer.appendChild(row);
            });
        } else {
            itemsContainer.innerHTML = '<div style="font-size:11px;color:var(--mds-muted);font-style:italic;">Rincian item tidak tersedia</div>';
        }

        const totalsBox = document.getElementById('rcptTotalsBox');
        let html = `<div style="display:flex;justify-content:space-between;font-size:13px;font-weight:800;color:var(--mds-navy);"><span>Total</span><span>${formatRp(ord.total_amount)}</span></div>`;
        if (ord.payment_method === 'cash') {
            html += `<div style="display:flex;justify-content:space-between;color:var(--mds-muted);"><span>Dibayar</span><span>${formatRp(ord.paid_amount)}</span></div>
                     <div style="display:flex;justify-content:space-between;color:#22c55e;font-weight:700;"><span>Kembalian</span><span>${formatRp(ord.change_amount)}</span></div>`;
        } else if (ord.payment_method === 'debt') {
            const sisa = Math.max(0, Number(ord.total_amount || 0) - Number(ord.paid_amount || 0));
            html += `<div style="display:flex;justify-content:space-between;color:var(--mds-muted);"><span>Bayar Awal</span><span>${formatRp(ord.paid_amount)}</span></div>
                     <div style="display:flex;justify-content:space-between;color:#f87171;font-weight:700;"><span>Tercatat Utang</span><span>${formatRp(sisa)}</span></div>`;
        }
        totalsBox.innerHTML = html;
        openGenieModal('summaryReceiptModal', triggerEl);
    }

    function printSummaryReceipt() {
        const modal = document.getElementById('summaryReceiptModal');
        const area = document.getElementById('summaryReceiptPrintArea');
        if (!modal || !area) {
            window.print();
            return;
        }
        const prevDisplay = modal.style.display;
        modal.style.display = 'flex';
        modal.classList.add('is-open');

        requestAnimationFrame(() => {
            window.print();
            if (prevDisplay === 'none') {
                modal.classList.remove('is-open');
                modal.style.display = 'none';
            }
        });
    }

    function closeOrderReceipt() { closeGenieModal('summaryReceiptModal'); }
    function openVoidModal(id, triggerEl = null) { openGenieModal('voidModal-' + id, triggerEl); }
    function closeVoidModal(id) { closeGenieModal('voidModal-' + id); }
    function openRequestVoidModal(id, triggerEl = null) { openGenieModal('requestVoidModal-' + id, triggerEl); }
    function closeRequestVoidModal(id) { closeGenieModal('requestVoidModal-' + id); }

    document.addEventListener('click', e => {
        if (e.target.classList.contains('mds-modal-backdrop') && e.target.id) closeGenieModal(e.target.id);
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.mds-modal-backdrop.is-open').forEach(m => { if (m.id) closeGenieModal(m.id); });
        }
    });

    function submitAdminSummaryFilter() {
        const month = document.getElementById('shiftMonthFilter')?.value || '';
        const cashierId = document.getElementById('shiftCashierFilter')?.value || '';
        const params = new URLSearchParams(window.location.search);
        if (month) params.set('month', month); else params.delete('month');
        if (cashierId) params.set('cashier_id', cashierId); else params.delete('cashier_id');
        const qs = params.toString();
        window.location.href = `${window.location.pathname}${qs ? '?' + qs : ''}`;
    }
</script>
@endsection