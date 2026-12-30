@extends('layouts.app')
@section('title', 'Madusis')
@section('styles')
<style>
    :root {
        --pos-bg: #f1f5f9;
        --pos-surface: #ffffff;
        --pos-surface-2: #f8fafc;
        --pos-surface-3: #f1f5f9;
        --pos-border: #e2e8f0;
        --pos-border-strong: #cbd5e1;
        --pos-text: #0f172a;
        --pos-text-strong: #1c2a3a;
        --pos-muted: #64748b;
        --pos-accent: #02c77f;
        --pos-accent-blue: #0284c7;
        --pos-scroll-thumb: rgba(148, 163, 184, 0.52);
        --pos-scroll-thumb-hover: rgba(100, 116, 139, 0.78);
        --pos-shadow: 0 10px 25px rgba(15, 23, 42, 0.1);
        --pos-card-hover-shadow: 0 10px 22px rgba(28, 42, 58, 0.12);
        --pos-drawer-shadow: -12px 0 32px rgba(15, 23, 42, 0.2);
    }

    html[data-theme="dark"],
    html.dark,
    body.dark-mode,
    [data-bs-theme="dark"] {
        --pos-bg: #0f172a;
        --pos-surface: #172433;
        --pos-surface-2: #1e2f42;
        --pos-surface-3: #24384f;
        --pos-border: rgba(148, 163, 184, 0.2);
        --pos-border-strong: rgba(148, 163, 184, 0.34);
        --pos-text: #e2e8f0;
        --pos-text-strong: #f8fafc;
        --pos-muted: #94a3b8;
        --pos-accent: #34d399;
        --pos-accent-blue: #38bdf8;
        --pos-scroll-thumb: rgba(148, 163, 184, 0.32);
        --pos-scroll-thumb-hover: rgba(148, 163, 184, 0.55);
        --pos-shadow: 0 12px 28px rgba(2, 6, 23, 0.55);
        --pos-card-hover-shadow: 0 12px 24px rgba(2, 6, 23, 0.5);
        --pos-drawer-shadow: -14px 0 36px rgba(2, 6, 23, 0.65);
    }

    .text-stock-habis { font-size: 11px; color: #f87171; font-weight: 700; }
    .text-stock-normal { font-size: 11px; color: var(--pos-muted); font-weight: normal; }

    .toast-notification {
        position: fixed; top: 20px; right: 20px; background: var(--pos-surface); color: var(--pos-text);
        border: 1px solid var(--pos-border); padding: 14px 20px; border-radius: 12px;
        box-shadow: var(--pos-shadow); display: flex; align-items: center; gap: 12px;
        z-index: 99999; animation: slideInRight 0.3s ease forwards; max-width: 350px;
    }
    .toast-notification.hiding { animation: slideOutRight 0.3s ease forwards; }
    @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideOutRight { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }

    .pos-layout { display: flex; flex: 1; width: 100%; min-width: 0; min-height: 0; overflow: hidden; background: var(--pos-bg); color: var(--pos-text); }
    .pos-main-content { flex: 1; min-width: 0; min-height: 0; overflow: hidden; padding: 18px 20px 0 20px; display: flex; flex-direction: column; gap: 14px; box-sizing: border-box; }
    .category-search-bar { position: sticky; top: 0; z-index: 15; flex-shrink: 0; display: flex; align-items: center; justify-content: space-between; gap: 12px; background: var(--pos-surface); padding: 10px 15px; border-radius: 12px; border: 1px solid var(--pos-border); }
    .category-search-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .category-pill { background: transparent; color: var(--pos-muted); border: 1px solid transparent; border-radius: 999px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.16s ease; }
    .category-pill:hover { background: var(--pos-surface-2); color: var(--pos-text-strong); }
    .category-pill.active { background: #1c2a3a; color: #ffffff; }
    html[data-theme="dark"] .category-pill.active, html.dark .category-pill.active, body.dark-mode .category-pill.active { background: #0284c7; color: #ffffff; }

    .pos-search-input { padding: 7px 12px 7px 32px; border-radius: 20px; border: 1px solid var(--pos-border-strong); background: var(--pos-surface-2); color: var(--pos-text); font-size: 12px; outline: none; width: 190px; }
    .pos-search-input::placeholder { color: var(--pos-muted); }

    .categories-scroll { display: flex; gap: 8px; overflow-x: auto; white-space: nowrap; scrollbar-width: none; -ms-overflow-style: none; min-width: 0; flex: 1; }
    .categories-scroll::-webkit-scrollbar { display: none; width: 0; height: 0; }
    .pos-products-scroll { flex: 1; min-height: 0; overflow-y: auto; overflow-x: hidden; padding-bottom: 20px; scrollbar-width: none; -ms-overflow-style: none; }
    .pos-products-scroll::-webkit-scrollbar { display: none; width: 0; height: 0; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(168px, 1fr)); gap: 15px; }

    .product-card { border: 1px solid var(--pos-border); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; }
    .product-card-thumb { width: 100%; height: 120px; background: var(--pos-surface-3); position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .product-card-title { font-size: 13px; font-weight: 600; color: var(--pos-text); line-height: 1.3; }
    .product-card-price { font-size: 12px; font-weight: 700; color: var(--pos-accent); }
    .product-card-units-hint { font-size: 10px; color: var(--pos-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .product-card-available { background: var(--pos-surface); cursor: pointer; transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease, background 0.22s ease; }
    .product-card-available:hover { background: var(--pos-surface-2); border-color: var(--pos-accent-blue) !important; transform: translateY(-3px); box-shadow: var(--pos-card-hover-shadow); }
    .product-card-disabled { background: var(--pos-surface-3); opacity: 0.48; filter: grayscale(100%); cursor: not-allowed; }

    .order-summary-panel { width: 400px; min-width: 400px; max-width: 100%; background: var(--pos-surface); border-left: 1px solid var(--pos-border); display: flex; flex-direction: column; padding: 16px 18px; box-sizing: border-box; height: 100%; overflow: hidden; transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1); }
    .pos-panel-label { font-size: 12px; font-weight: 700; color: var(--pos-text-strong); margin: 0; }
    .pos-cashier-chip { font-size: 10px; font-weight: 600; background: var(--pos-surface-3); color: var(--pos-muted); padding: 2px 8px; border-radius: 6px; }
    .pos-customer-wrap { position: relative; flex: 1; display: flex; align-items: center; background: var(--pos-surface-2); border: 1px solid var(--pos-border-strong); border-radius: 10px; padding: 0 10px; }
    .pos-customer-input { width: 100%; border: none; outline: none; background: transparent; padding: 7px 0; font-size: 12px; font-weight: 500; color: var(--pos-text); }
    .pos-suggestions-box { display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 4px; background: var(--pos-surface); border: 1px solid var(--pos-border-strong); border-radius: 10px; max-height: 150px; overflow-y: auto; z-index: 99; box-shadow: var(--pos-shadow); scrollbar-width: thin; scrollbar-color: var(--pos-scroll-thumb) transparent; }
    .pos-suggestions-box::-webkit-scrollbar { width: 4px; }
    .pos-suggestions-box::-webkit-scrollbar-thumb { background: var(--pos-scroll-thumb); border-radius: 999px; }
    .pos-summary-footer { border-top: 1px solid var(--pos-border); padding-top: 8px; background: var(--pos-surface); flex-shrink: 0; display: flex; flex-direction: column; gap: 5px; }
    .pos-payment-select { width: 100%; padding: 5px 10px; border-radius: 10px; border: 1.5px solid var(--pos-border-strong); background: var(--pos-surface-2); color: var(--pos-text-strong); font-size: 11.5px; font-weight: 600; outline: none; cursor: pointer; }
    .pos-payment-select option { background: var(--pos-surface); color: var(--pos-text); }

    .pos-debt-box { display: flex; flex-direction: column; gap: 3px; }
    .pos-debt-meta { display: flex; justify-content: space-between; align-items: center; gap: 8px; font-size: 10px; color: var(--pos-muted); padding-top: 1px; }
    .pos-debt-meta strong { color: var(--pos-text-strong); font-variant-numeric: tabular-nums; }

    .summary-items-list {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding-right: 4px;
        min-height: 0;
        scrollbar-width: thin;
        scrollbar-color: var(--pos-scroll-thumb) transparent;
    }
    .summary-items-list::-webkit-scrollbar { width: 4px; }
    .summary-items-list::-webkit-scrollbar-track { background: transparent; border-radius: 999px; }
    .summary-items-list::-webkit-scrollbar-thumb { background: var(--pos-scroll-thumb); border-radius: 999px; }
    .summary-items-list::-webkit-scrollbar-thumb:hover { background: var(--pos-scroll-thumb-hover); }

    .quick-cash-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 5px; }

    .pos-backdrop, .summary-toggle-btn, .summary-close-btn, .mobile-back-to-top, .mobile-summary-float { display: none; }

    .fly-to-summary-clone {
        position: fixed; z-index: 99998; pointer-events: none; border-radius: 12px; overflow: hidden;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.28); border: 2px solid var(--pos-surface); background: var(--pos-surface);
        transform-origin: center center; transition: transform 0.52s cubic-bezier(0.22, 1.18, 0.36, 1), opacity 0.52s ease, border-radius 0.52s ease;
    }

    @keyframes slimePushDown {
        0% { transform: translateY(0) scaleX(1) scaleY(1); }
        28% { transform: translateY(7px) scaleX(1.18) scaleY(0.74); }
        55% { transform: translateY(-3px) scaleX(0.92) scaleY(1.12); }
        78% { transform: translateY(2px) scaleX(1.05) scaleY(0.95); }
        100% { transform: translateY(0) scaleX(1) scaleY(1); }
    }
    @keyframes slimeBadgePop {
        0% { transform: scale(1); }
        35% { transform: translateY(2px) scale(1.32, 0.78); }
        70% { transform: translateY(-1px) scale(0.92, 1.14); }
        100% { transform: scale(1); }
    }
    .summary-toggle-btn.is-slime-hit, .mobile-summary-float.is-slime-hit { animation: slimePushDown 0.46s cubic-bezier(0.22, 1.2, 0.36, 1); }
    .summary-toggle-btn.is-slime-hit .summary-badge-count, .mobile-summary-float.is-slime-hit .summary-badge-count { animation: slimeBadgePop 0.46s cubic-bezier(0.22, 1.2, 0.36, 1); }

    .btn-confirm-payment {
        position: relative; overflow: hidden; user-select: none; -webkit-user-select: none; touch-action: manipulation;
        --hold-progress: 0; isolation: isolate; width: 100%; padding: 8px 14px; background: #1c2a3a; border: none;
        border-radius: 10px; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, color 0.16s ease;
        display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.15);
    }
    html[data-theme="dark"] .btn-confirm-payment, html.dark .btn-confirm-payment, body.dark-mode .btn-confirm-payment { background: #0284c7; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3); }
    .btn-confirm-payment.is-insufficient { background: var(--pos-surface-3) !important; color: var(--pos-muted) !important; box-shadow: none !important; }
    .btn-confirm-payment::before { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, #00e599 0%, #02c77f 65%, #34f5b5 100%); transform-origin: left center; transform: scaleX(var(--hold-progress)); will-change: transform; pointer-events: none; z-index: 0; opacity: 0.92; }
    .btn-confirm-payment::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: #38bdf8; transform-origin: left center; transform: scaleX(var(--hold-progress)); will-change: transform; pointer-events: none; z-index: 2; box-shadow: 0 0 10px rgba(56, 189, 248, 0.95); }
    .btn-confirm-payment.is-holding { transform: scale(0.985); box-shadow: 0 0 0 3px rgba(0, 229, 153, 0.45), 0 10px 24px rgba(2, 199, 127, 0.35) !important; }
    .btn-confirm-payment.is-holding, .btn-confirm-payment.is-confirmed { color: #ffffff !important; }
    .btn-confirm-payment.is-confirmed { --hold-progress: 1; transform: scale(1); box-shadow: 0 0 0 3px rgba(0, 229, 153, 0.55), 0 10px 26px rgba(2, 199, 127, 0.4) !important; }
    .btn-confirm-payment > * { position: relative; z-index: 1; }
    .confirm-check-svg { width: 19px; height: 19px; display: none; flex-shrink: 0; }
    .btn-confirm-payment.is-confirmed .confirm-check-svg { display: inline-block; }
    .btn-confirm-payment.is-confirmed .confirm-default-icon { display: none; }
    .confirm-check-path { fill: none; stroke: #ffffff; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 28; stroke-dashoffset: 28; }
    .btn-confirm-payment.is-confirmed .confirm-check-path { animation: checkmarkDraw 0.36s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
    @keyframes checkmarkDraw { to { stroke-dashoffset: 0; } }

    @media (max-width: 960px) {
        .pos-layout { overflow: visible; }
        .pos-main-content { padding: 12px 12px 96px 12px; gap: 12px; overflow: visible; }
        .pos-products-scroll { overflow: visible; padding-bottom: 16px; }
        .category-search-bar { position: static; flex-direction: column; align-items: stretch; gap: 10px; padding: 12px; border-radius: 16px; background: var(--pos-surface); border: 1px solid var(--pos-border); box-shadow: var(--pos-shadow); }
        .categories-scroll { gap: 8px; padding: 2px 18px 2px 2px; }
        .categories-scroll .category-pill { padding: 7px 13px; border-radius: 999px; font-size: 11.5px; font-weight: 600; border: 1px solid var(--pos-border); background: var(--pos-surface-2); color: var(--pos-muted); }
        .category-search-actions { width: 100%; gap: 8px; }
        .category-search-bar .search-box { flex: 1; min-width: 0; }
        .category-search-bar .pos-search-input { width: 100% !important; height: 38px; padding: 8px 14px 8px 36px !important; border-radius: 12px !important; }
        .mobile-summary-float { position: fixed; left: 14px; bottom: calc(18px + env(safe-area-inset-bottom, 0px)); z-index: 96; width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid var(--pos-border); background: #1c2a3a; color: #ffffff; font-size: 18px; cursor: pointer; }
        .mobile-summary-float > span:not(.summary-badge-count), .mobile-summary-float .summary-mini-total { display: none !important; }
        .mobile-summary-float .summary-badge-count { position: absolute; top: -4px; right: -4px; min-width: 20px; height: 20px; padding: 0 5px; display: inline-flex; align-items: center; justify-content: center; background: var(--pos-surface) !important; color: var(--pos-text-strong) !important; border: 1.5px solid var(--pos-accent-blue); border-radius: 999px; font-size: 10.5px; font-weight: 800; }
        .pos-backdrop { display: none; position: fixed; inset: 0; background: rgba(2, 6, 23, 0.62); z-index: 105; }
        .pos-backdrop.is-open { display: block; }
        .order-summary-panel { position: fixed; top: 0; right: 0; bottom: 0; width: min(460px, 96vw); min-width: 0; height: 100dvh; z-index: 120; border-radius: 20px 0 0 0; transform: translateX(100%); overflow-y: auto; padding: 12px 14px calc(16px + env(safe-area-inset-bottom, 0px)) 14px; pointer-events: none; scrollbar-width: thin; scrollbar-color: var(--pos-scroll-thumb) transparent; }
        .order-summary-panel.is-open { transform: translateX(0); pointer-events: auto; }
        .summary-close-btn { display: inline-flex; width: 30px; height: 30px; border-radius: 8px; border: 1px solid var(--pos-border-strong); background: var(--pos-surface-2); color: var(--pos-text-strong); align-items: center; justify-content: center; cursor: pointer; }
        .mobile-back-to-top { position: fixed; right: 14px; bottom: calc(18px + env(safe-area-inset-bottom, 0px)); z-index: 96; width: 44px; height: 44px; border: none; border-radius: 999px; background: #1c2a3a; color: #ffffff; display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transform: translateY(14px); }
        .mobile-back-to-top.show { opacity: 1; visibility: visible; transform: translateY(0); }
    }

    @media (max-width: 600px) {
        .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .quick-cash-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px; }
        .quick-cash-btn { padding: 5px 2px; font-size: 9.5px; }
    }

    .summary-item-row { display: flex; flex-direction: column; gap: 4px; padding: 7px 9px; background: var(--pos-surface-2); border: 1px solid var(--pos-border); border-radius: 10px; width: 100%; box-sizing: border-box; }
    .summary-item-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; min-width: 0; flex: 1; }
    .summary-item-bottom { display: flex; align-items: center; justify-content: space-between; gap: 6px; padding-top: 4px; border-top: 1px dashed var(--pos-border); }
    .summary-item-thumb { width: 34px; height: 34px; border-radius: 8px; background: var(--pos-surface-3); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .summary-item-name { font-size: 11.5px; font-weight: 700; color: var(--pos-text); line-height: 1.2; word-break: break-word; }
    .summary-item-unit { font-size: 10px; color: var(--pos-muted); }
    .summary-item-subtotal { font-size: 11.5px; font-weight: 800; color: var(--pos-text-strong); white-space: nowrap; }
    .summary-unit-select { background: var(--pos-surface); color: var(--pos-text); border: 1px solid var(--pos-border-strong); border-radius: 7px; padding: 3px 7px; font-size: 10.5px; font-weight: 600; }
    .summary-qty-group { display: flex; align-items: center; background: var(--pos-surface); border: 1px solid var(--pos-border-strong); border-radius: 7px; overflow: hidden; }
    .summary-qty-btn { width: 24px; height: 24px; border: none; background: var(--pos-surface-2); color: var(--pos-text-strong); font-weight: 700; font-size: 12px; cursor: pointer; }
    .summary-qty-input { width: 30px; height: 24px; text-align: center; border: none; outline: none; background: var(--pos-surface); font-size: 11px; font-weight: 700; color: var(--pos-text-strong); }
    .summary-del-btn { width: 24px; height: 24px; border-radius: 7px; border: 1px solid var(--pos-border); background: var(--pos-surface); color: var(--pos-muted); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .summary-del-btn:hover { color: #f87171; border-color: rgba(248, 113, 113, 0.5); }

    .quick-cash-btn { flex: 1; padding: 5px 4px; font-size: 10.5px; font-weight: 600; color: var(--pos-text-strong); background: var(--pos-surface-2); border: 1px solid var(--pos-border-strong); border-radius: 8px; cursor: pointer; }
    .quick-cash-btn:hover { background: #1c2a3a; color: #ffffff; border-color: #1c2a3a; }
    .rp-input-wrap { display: flex; align-items: center; background: var(--pos-surface-2); border: 1px solid var(--pos-border-strong); border-radius: 10px; padding: 0 12px; }
    .rp-input-wrap span { font-size: 12px; font-weight: 600; color: var(--pos-muted); margin-right: 6px; }
    .rp-input-wrap input { width: 100%; border: none; outline: none; background: transparent; padding: 6px 0; font-size: 12px; font-weight: 600; color: var(--pos-text); }

    .receipt-modal-backdrop { position: fixed; inset: 0; background: rgba(2, 6, 23, 0.72); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 99999; padding: 16px; }
    .receipt-modal-card { width: 100%; max-width: 420px; background: var(--pos-surface); border-radius: 16px; border: 1px solid var(--pos-border); overflow: visible; display: flex; flex-direction: column; max-height: none; box-shadow: var(--pos-shadow); }
    .receipt-modal-header { background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #ffffff; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; border-radius: 16px 16px 0 0; }
    .receipt-modal-title-group { display: flex; align-items: center; gap: 8px; text-align: left; }
    .receipt-body-scroll { padding: 14px 18px; overflow: visible; max-height: none; color: var(--pos-text); }
    .receipt-divider { border-top: 1px dashed var(--pos-border-strong); margin: 9px 0; }
    .receipt-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; font-size: 11px; margin-bottom: 5px; }
    .receipt-actions { padding: 11px 18px; border-top: 1px solid var(--pos-border); display: flex; gap: 8px; background: var(--pos-surface-2); border-radius: 0 0 16px 16px; }

    @page {
        size: auto;
        margin: 6mm;
    }

    @media print {
        html, body {
            width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            overflow: visible !important;
        }
        #posLayout,
        .mobile-summary-float,
        #mobileBackToTopBtn,
        .toast-notification,
        .receipt-actions,
        .receipt-close-btn {
            display: none !important;
        }
        #receiptModalBackdrop {
            position: static !important;
            display: block !important;
            inset: auto !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
            backdrop-filter: none !important;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
        }
        .receipt-modal-card {
            position: static !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            background: #ffffff !important;
            color: #0f172a !important;
            max-height: none !important;
            overflow: visible !important;
        }
        .receipt-modal-header {
            background: #ffffff !important;
            color: #0f172a !important;
            border-bottom: 1.5px solid #0f172a !important;
            border-radius: 0 !important;
            padding: 4px 0 6px 0 !important;
            justify-content: flex-start !important;
            text-align: left !important;
            break-after: avoid;
            page-break-after: avoid;
        }
        .receipt-modal-title-group {
            width: 100% !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        .receipt-body-scroll {
            padding: 8px 0 0 0 !important;
            background: #ffffff !important;
            color: #0f172a !important;
            overflow: visible !important;
            max-height: none !important;
        }
        .receipt-divider {
            border-top: 1px dashed #334155 !important;
            margin: 6px 0 !important;
        }
        .receipt-row {
            display: flex !important;
            justify-content: space-between !important;
            align-items: flex-start !important;
            gap: 10px !important;
            color: #0f172a !important;
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>
@endsection

@php
    $receiptOrder = session('receipt_order') ?? session('last_order') ?? session('order') ?? ($receiptOrder ?? null);
@endphp

@section('content')
<div class="pos-layout" id="posLayout">
    <div class="pos-main-content">
        <div class="category-search-bar">
            <div class="categories-scroll" id="category-pills-container">
                <button type="button" class="category-pill active" data-category="all" onclick="filterProducts('all', this)">Semua Kategori</button>
                @foreach($categories as $cat)
                    <button type="button" class="category-pill" data-category="{{ $cat->id }}" onclick="filterProducts('{{ $cat->id }}', this)">{{ $cat->name }}</button>
                @endforeach
            </div>

            <div class="category-search-actions">
                <div class="search-box" style="width: auto; flex-shrink: 0; position: relative;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--pos-muted); font-size: 12px;"></i>
                    <input type="text" id="productSearchInput" class="pos-search-input" oninput="filterProducts()" placeholder="Cari menu atau kategori...">
                </div>
                <button type="button" class="summary-toggle-btn" id="openSummaryBtn" onclick="openOrderSummary()" title="Buka Ringkasan Pesanan">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span>Ringkasan</span>
                    <span class="summary-badge-count" id="summaryBadgeCount">0</span>
                    <span class="summary-mini-total" id="summaryMiniTotal">Rp 0</span>
                </button>
            </div>
        </div>

        <div class="pos-products-scroll">
            <div class="product-grid">
                @foreach($products as $prod)
                @php
                    $packSizeVal = max(1, (int) ($prod->pack_size ?? 1));
                    $looseStockVal = max(0, (int) ($prod->loose_stock ?? 0));
                    $isHabis = ((int) $prod->stock <= 0) && ($looseStockVal <= 0);
                    $isNonAktif = !$prod->is_available;
                    $tidakTersedia = $isHabis || $isNonAktif;
                    $categoryName = optional($categories->firstWhere('id', $prod->category_id))->name ?? '';
                    $baseUnitName = $prod->unit ?: 'pcs';
                    $baseKey = strtolower(trim($baseUnitName));

                    $unitOptions = collect([
                        [
                            'id' => null,
                            'key' => 'base',
                            'name' => $baseUnitName,
                            'conversion_qty' => 1,
                            'selling_price' => (float) $prod->selling_price,
                            'is_default' => true,
                        ]
                    ]);

                    if ($prod->relationLoaded('units') && $prod->units->isNotEmpty()) {
                        $extraUnits = $prod->units->map(fn($u) => [
                            'id' => $u->id,
                            'key' => 'unit_' . $u->id,
                            'name' => $u->unit_name,
                            'conversion_qty' => max(1, (int) $u->conversion_qty),
                            'selling_price' => (float) $u->selling_price,
                            'is_default' => (bool) $u->is_default,
                        ]);
                        $unitOptions = $unitOptions->merge($extraUnits);
                    }

                    $unitOptions = $unitOptions->unique(function ($u) use ($baseKey) {
                        $nameKey = strtolower(trim((string) ($u['name'] ?? '')));
                        $conv = (int) ($u['conversion_qty'] ?? 1);
                        return ($nameKey === $baseKey && $conv === 1) ? 'base_default' : $nameKey . '#' . $conv;
                    })->values();

                    $unitLabels = $unitOptions->pluck('name')->unique()->implode(', ');
                @endphp
                <div class="product-card {{ $tidakTersedia ? 'product-card-disabled' : 'product-card-available' }}"
                    data-id="{{ $prod->id }}"
                    data-name="{{ $prod->name }}"
                    data-price="{{ $prod->selling_price }}"
                    data-stock="{{ (int) $prod->stock }}"
                    data-loose-stock="{{ $looseStockVal }}"
                    data-pack-size="{{ $packSizeVal }}"
                    data-base-unit="{{ $baseUnitName }}"
                    data-units='@json($unitOptions->values())'
                    data-category-id="{{ $prod->category_id }}"
                    data-category-name="{{ $categoryName }}"
                    @if(!$tidakTersedia) onclick="handleCardClick(this)" @endif>
                    <div class="product-card-thumb">
                        @if($prod->image)
                            <img src="{{ asset($prod->image) }}" alt="{{ $prod->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fa-solid fa-image" style="font-size: 28px; color: var(--pos-muted);"></i>
                        @endif
                        @if($isHabis)
                            <span style="position: absolute; top: 10px; right: 10px; background: rgba(220, 38, 38, 0.16); color: #f87171; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">Stok Habis</span>
                        @elseif($isNonAktif)
                            <span style="position: absolute; top: 10px; right: 10px; background: var(--pos-surface-2); color: var(--pos-muted); font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px; border: 1px solid var(--pos-border);">Non-Aktif</span>
                        @else
                            <span style="position: absolute; top: 10px; right: 10px; background: rgba(22, 163, 74, 0.16); color: #34d399; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">Tersedia</span>
                        @endif
                    </div>
                    <div class="product-card-body" style="padding: 12px; display: flex; flex-direction: column; gap: 4px;">
                        <span class="product-card-title">{{ $prod->name }}</span>
                        <span class="product-card-price">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                        <span class="product-card-units-hint" title="Satuan: {{ $unitLabels }}">Satuan: {{ $unitLabels }}</span>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2px;">
                            <span class="{{ $isHabis ? 'text-stock-habis' : 'text-stock-normal' }}">
                                Stok: {{ $prod->stock }} {{ $baseUnitName }}@if($packSizeVal > 1) · Eceran: {{ $looseStockVal }}@endif
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="pos-backdrop" id="posSummaryBackdrop" onclick="closeOrderSummary()"></div>

    <div class="order-summary-panel" id="orderSummaryPanel">
        <form action="{{ route('cashier.order.store') }}" method="POST" id="checkout-form" onsubmit="prepareCheckout(event)" style="display: flex; flex-direction: column; height: 100%; justify-content: space-between; gap: 6px;">
            @csrf
            <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
            <input type="hidden" name="due_date" id="debtDueDateInput" value="">

            <div style="display: flex; flex-direction: column; flex: 1; min-height: 0; gap: 6px;">
                <div style="position: relative; flex-shrink: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; gap: 8px;">
                        <label for="customer_search" class="pos-panel-label">Pelanggan</label>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span class="pos-cashier-chip">Kasir: {{ auth()->user()->name ?? 'Kasir' }}</span>
                            <button type="button" class="summary-close-btn" id="closeSummaryBtn" onclick="closeOrderSummary()" title="Tutup Ringkasan" aria-label="Tutup Ringkasan">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                    <div class="pos-customer-wrap">
                        <i class="fa-regular fa-user" style="color: var(--pos-muted); font-size: 13px; margin-right: 8px;"></i>
                        <input type="text" id="customer_search" class="pos-customer-input"
                            data-customers="{{ json_encode($customers) }}"
                            placeholder="Cari atau ketik nama pelanggan..." autocomplete="off" required>
                        <input type="hidden" name="customer_id" id="customer_id">
                    </div>
                    <div id="customer_suggestions" class="pos-suggestions-box"></div>
                </div>

                <div class="summary-items-list" id="cart-items-container">
                    <div id="cart-empty-state" style="text-align: center; color: var(--pos-muted); font-size: 12px; padding: 24px 0;">
                        <i class="fa-solid fa-basket-shopping" style="font-size: 22px; margin-bottom: 6px; display: block;"></i>
                        Belum ada produk dipilih
                    </div>
                </div>
            </div>

            <div class="pos-summary-footer">
                <div>
                    <label for="paymentMethodSelect" class="pos-panel-label" style="display: block; margin-bottom: 3px; font-size: 11px;">Metode Pembayaran</label>
                    <select name="payment_method" id="paymentMethodSelect" class="pos-payment-select" onchange="toggleCashInput(); updateCheckoutButtonState();">
                        <option value="cash">Tunai / Cash</option>
                        <option value="qris">QRIS</option>
                        <option value="debt">Utang / Bon (Khusus Level 2)</option>
                    </select>
                </div>

                <div id="debtTenorSection" class="pos-debt-box" style="display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                        <label for="debtTenorSelect" class="pos-panel-label" style="font-size: 11px;">Opsi Cicilan / Tempo</label>
                        <span id="debtTierHint" style="font-size: 10px; color: var(--pos-muted); font-weight: 600;">Maks. 1 bln</span>
                    </div>
                    <select name="tenor_months" id="debtTenorSelect" class="pos-payment-select" onchange="updateDebtSchedulePreview()">
                        <option value="1">1 Bulan</option>
                    </select>
                    <div class="pos-debt-meta">
                        <span>Jatuh Tempo: <strong id="debtDueDateText">-</strong></span>
                        <span>Est. / bln: <strong id="debtMonthlyText">Rp 0</strong></span>
                    </div>
                </div>

                <div id="cashPaymentSection" style="display: flex; flex-direction: column; gap: 4px;">
                    <div>
                        <span style="font-size: 10.5px; font-weight: 600; color: var(--pos-muted); display: block; margin-bottom: 3px;">Nominal Cepat</span>
                        <div class="quick-cash-grid">
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(10000)">Rp 10.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(20000)">Rp 20.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(50000)">Rp 50.000</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(100000)">Rp 100.000</button>
                        </div>
                    </div>
                    <div>
                        <label for="paidAmountInput" class="pos-panel-label" style="display: block; margin-bottom: 2px; font-size: 11px;">Jumlah Bayar (Rp)</label>
                        <div class="rp-input-wrap">
                            <span>Rp</span>
                            <input type="number" name="paid_amount" id="paidAmountInput" min="0" step="any"
                                placeholder="0" oninput="calculateChange(); updateDebtTenorOptions(); updateCheckoutButtonState();">
                        </div>
                        @error('paid_amount')
                            <div style="background: rgba(239, 68, 68, 0.16); color: #f87171; padding: 4px 8px; border-radius: 6px; font-size: 10px; margin-top: 4px;">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 2px; padding-top: 2px;">
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--pos-muted);">
                        <span>Subtotal</span>
                        <span id="cart-subtotal" style="font-weight: 600; color: var(--pos-text);">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--pos-muted);">
                        <span>Kembalian / Sisa</span>
                        <span id="changeTextDisplay" style="font-weight: 600; color: var(--pos-accent);">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px dashed var(--pos-border-strong); padding-top: 4px; margin-top: 1px;">
                        <span style="font-size: 12.5px; font-weight: 700; color: var(--pos-text-strong);">Total</span>
                        <span id="cart-total" style="font-size: 16px; font-weight: 800; color: var(--pos-text-strong);">Rp 0</span>
                    </div>
                </div>

                <button type="button" id="confirmPaymentBtn" class="btn-confirm-payment">
                    <i class="fa-solid fa-receipt confirm-default-icon"></i>
                    <svg class="confirm-check-svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path class="confirm-check-path" d="M5 12.5l4.5 4.5L19 7.5"></path>
                    </svg>
                    <span id="confirmPaymentText">Tahan Confirm Payment</span>
                </button>
            </div>
        </form>
    </div>
</div>

<button type="button" class="mobile-summary-float" id="mobileSummaryFloatBtn" onclick="openOrderSummary()" title="Buka Ringkasan Pesanan" aria-label="Buka Ringkasan Pesanan">
    <i class="fa-solid fa-basket-shopping"></i>
    <span>Ringkasan</span>
    <span class="summary-badge-count" id="mobileSummaryBadgeCount">0</span>
    <span class="summary-mini-total" id="mobileSummaryMiniTotal">Rp 0</span>
</button>

<button type="button" id="mobileBackToTopBtn" class="mobile-back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
    <i class="fa-solid fa-arrow-up"></i>
</button>

@if($receiptOrder)
    @php
        $rcptCode = data_get($receiptOrder, 'invoice_number')
            ?? data_get($receiptOrder, 'order_code')
            ?? data_get($receiptOrder, 'code')
            ?? ('#' . data_get($receiptOrder, 'id'));

        $rcptItems = data_get($receiptOrder, 'orderItems')
            ?? data_get($receiptOrder, 'order_items')
            ?? data_get($receiptOrder, 'items')
            ?? data_get($receiptOrder, 'details')
            ?? collect();

        $rcptMethod = strtolower((string) data_get($receiptOrder, 'payment_method', 'cash'));
        $rcptTotal = (float) (data_get($receiptOrder, 'total_amount') ?? data_get($receiptOrder, 'total') ?? 0);
        $rcptPaid = (float) (data_get($receiptOrder, 'paid_amount') ?? 0);
        $rcptChange = (float) (data_get($receiptOrder, 'change_amount') ?? max(0, $rcptPaid - $rcptTotal));
        $rcptCustomer = data_get($receiptOrder, 'user.name')
            ?? data_get($receiptOrder, 'customer.name')
            ?? data_get($receiptOrder, 'customer_name')
            ?? 'Umum';
        $rcptCashier = data_get($receiptOrder, 'cashier.name')
            ?? data_get($receiptOrder, 'user_cashier.name')
            ?? (auth()->user()->name ?? 'Kasir');
        $rcptTime = data_get($receiptOrder, 'created_at');
    @endphp
    <div id="receiptModalBackdrop" class="receipt-modal-backdrop" onclick="if(event.target === this) closeReceiptModal()">
        <div class="receipt-modal-card" role="dialog" aria-modal="true" aria-label="Struk Transaksi">
            <div class="receipt-modal-header">
                <div class="receipt-modal-title-group">
                    <i class="fa-solid fa-receipt"></i>
                    <strong style="font-size: 13px;">Struk Transaksi {{ $rcptCode }}</strong>
                </div>
                <button type="button" class="receipt-close-btn" onclick="closeReceiptModal()" style="background: none; border: none; color: #ffffff; font-size: 16px; cursor: pointer;" aria-label="Tutup Struk">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="receipt-body-scroll">
                <div style="text-align: center; margin-bottom: 8px;">
                    <div style="font-size: 14px; font-weight: 800; color: var(--pos-text-strong);">MADUSIS POS</div>
                    <div style="font-size: 10px; color: var(--pos-muted);">
                        {{ $rcptTime ? \Carbon\Carbon::parse($rcptTime)->format('d/m/Y H:i') . ' WIB' : now()->format('d/m/Y H:i') . ' WIB' }}
                    </div>
                </div>

                <div class="receipt-row" style="color: var(--pos-muted); margin-bottom: 4px;">
                    <span>Pelanggan</span>
                    <strong style="color: var(--pos-text);">{{ $rcptCustomer }}</strong>
                </div>
                <div class="receipt-row" style="color: var(--pos-muted); margin-bottom: 4px;">
                    <span>Kasir</span>
                    <strong style="color: var(--pos-text);">{{ $rcptCashier }}</strong>
                </div>
                <div class="receipt-row" style="color: var(--pos-muted); margin-bottom: 4px;">
                    <span>Metode</span>
                    <strong style="color: var(--pos-text); text-transform: uppercase;">{{ $rcptMethod }}</strong>
                </div>

                <div class="receipt-divider"></div>

                @forelse($rcptItems as $it)
                    @php
                        $itName = data_get($it, 'product.name')
                            ?? data_get($it, 'product_name')
                            ?? data_get($it, 'name')
                            ?? 'Produk';
                        $itUnit = data_get($it, 'unit_name')
                            ?? data_get($it, 'productUnit.unit_name')
                            ?? data_get($it, 'unit')
                            ?? '';
                        $itQty = (float) (data_get($it, 'quantity') ?? data_get($it, 'qty') ?? 1);
                        $itPrice = (float) (data_get($it, 'price') ?? data_get($it, 'unit_price') ?? 0);
                        $itSubtotal = (float) (data_get($it, 'subtotal') ?? ($itQty * $itPrice));
                    @endphp
                    <div class="receipt-row">
                        <div style="min-width: 0; flex: 1;">
                            <div style="font-weight: 600; color: var(--pos-text); line-height: 1.25;">{{ $itName }}</div>
                            <div style="font-size: 10px; color: var(--pos-muted);">{{ $itQty }} {{ $itUnit }} &times; Rp {{ number_format($itPrice, 0, ',', '.') }}</div>
                        </div>
                        <strong style="white-space: nowrap;">Rp {{ number_format($itSubtotal, 0, ',', '.') }}</strong>
                    </div>
                @empty
                    <div style="text-align: center; font-size: 11px; color: var(--pos-muted); padding: 8px 0;">
                        Detail item tidak tersedia pada data struk.
                    </div>
                @endforelse

                <div class="receipt-divider"></div>

                <div class="receipt-row" style="font-size: 13.5px; font-weight: 800; color: var(--pos-text-strong); margin-bottom: 4px;">
                    <span>Total</span>
                    <span>Rp {{ number_format($rcptTotal, 0, ',', '.') }}</span>
                </div>

                @if($rcptMethod === 'cash')
                    <div class="receipt-row" style="color: var(--pos-muted); margin-bottom: 3px;">
                        <span>Dibayar</span>
                        <span>Rp {{ number_format($rcptPaid, 0, ',', '.') }}</span>
                    </div>
                    <div class="receipt-row" style="color: var(--pos-accent); font-weight: 700; margin-bottom: 0;">
                        <span>Kembalian</span>
                        <span>Rp {{ number_format($rcptChange, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <div class="receipt-actions">
                <button type="button" onclick="closeReceiptModal()" style="flex: 1; padding: 8px; border-radius: 10px; border: 1px solid var(--pos-border-strong); background: var(--pos-surface); color: var(--pos-text-strong); font-size: 12px; font-weight: 600; cursor: pointer;">
                    Tutup
                </button>
                <button type="button" onclick="printReceiptModal()" style="flex: 1.4; padding: 8px; border-radius: 10px; border: none; background: #0284c7; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-print"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    let cart = [];
    let currentGrandTotal = 0;
    let activeCategory = 'all';

    const HOLD_CONFIRM_MS = 1100;
    let holdRafId = null, holdStartTime = null, holdAccumulatedMs = 0, currentHoldProgress = 0, isHoldConfirmed = false, isHoldingPayment = false, isSubmittingOrder = false;

    function isMobileSummaryViewport() { return window.innerWidth <= 960; }
    function openOrderSummary() {
        if (!isMobileSummaryViewport()) return;
        document.getElementById('orderSummaryPanel')?.classList.add('is-open');
        document.getElementById('posSummaryBackdrop')?.classList.add('is-open');
    }
    function closeOrderSummary() {
        document.getElementById('orderSummaryPanel')?.classList.remove('is-open');
        document.getElementById('posSummaryBackdrop')?.classList.remove('is-open');
    }

    function getProductImageSrc(productId) {
        const card = document.querySelector(`.product-card[data-id="${productId}"] img`);
        return card ? card.getAttribute('src') : '';
    }

    function triggerSlimeSummaryHit() {
        const targets = [document.getElementById('openSummaryBtn'), document.getElementById('mobileSummaryFloatBtn')].filter(Boolean);
        targets.forEach(btn => {
            btn.classList.remove('is-slime-hit');
            void btn.offsetWidth;
            btn.classList.add('is-slime-hit');
            setTimeout(() => btn.classList.remove('is-slime-hit'), 500);
        });
    }

    function animateFlyToSummary(sourceCard) {
        if (!sourceCard || !isMobileSummaryViewport()) return;
        const targetBtn = document.getElementById('mobileSummaryFloatBtn');
        const thumb = sourceCard.querySelector('.product-card-thumb');
        if (!targetBtn || !thumb) return;
        const startRect = thumb.getBoundingClientRect();
        const endRect = targetBtn.getBoundingClientRect();
        const clone = document.createElement('div');
        clone.className = 'fly-to-summary-clone';
        clone.style.left = startRect.left + 'px';
        clone.style.top = startRect.top + 'px';
        clone.style.width = startRect.width + 'px';
        clone.style.height = startRect.height + 'px';
        clone.innerHTML = thumb.innerHTML;
        document.body.appendChild(clone);
        const dx = (endRect.left + endRect.width / 2) - (startRect.left + startRect.width / 2);
        const dy = (endRect.top + endRect.height / 2) - (startRect.top + startRect.height / 2);
        requestAnimationFrame(() => {
            clone.style.transform = `translate(${dx}px, ${dy}px) scale(0.22)`;
            clone.style.opacity = '0.35';
            clone.style.borderRadius = '999px';
        });
        setTimeout(() => { clone.remove(); triggerSlimeSummaryHit(); }, 540);
    }

    function showToastNotification(message, type = 'success') {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}" style="color:${type === 'success' ? 'var(--pos-accent)' : '#f87171'};font-size:16px;"></i><span style="font-size:12px;font-weight:600;">${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => { toast.classList.add('hiding'); setTimeout(() => toast.remove(), 320); }, 2800);
    }

    function updateSummaryBadge(totalQty, totalAmount) {
        const formatted = 'Rp ' + Number(totalAmount || 0).toLocaleString('id-ID');
        ['summaryBadgeCount', 'mobileSummaryBadgeCount'].forEach(id => { const el = document.getElementById(id); if (el) el.innerText = totalQty; });
        ['summaryMiniTotal', 'mobileSummaryMiniTotal'].forEach(id => { const el = document.getElementById(id); if (el) el.innerText = formatted; });
    }

    function getAllowedTenorsForAmount(amount) {
        if (amount < 50000) return [1];
        if (amount <= 100000) return [1, 2];
        return [1, 2, 3];
    }

    function addMonthsISO(months) {
        const now = new Date();
        const target = new Date(now.getFullYear(), now.getMonth() + months, now.getDate());
        return {
            iso: `${target.getFullYear()}-${String(target.getMonth() + 1).padStart(2, '0')}-${String(target.getDate()).padStart(2, '0')}`,
            display: target.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
        };
    }

    function getRemainingDebtAmount() {
        const method = document.getElementById('paymentMethodSelect')?.value;
        const paid = Math.max(0, parseFloat(document.getElementById('paidAmountInput')?.value || 0));
        return method === 'debt' ? Math.max(0, currentGrandTotal - paid) : 0;
    }

    function updateDebtTenorOptions() {
        const method = document.getElementById('paymentMethodSelect')?.value;
        const select = document.getElementById('debtTenorSelect');
        const hint = document.getElementById('debtTierHint');
        if (!select) return;
        const debtAmt = getRemainingDebtAmount();
        const allowed = getAllowedTenorsForAmount(debtAmt);
        const prevVal = parseInt(select.value || '1', 10);
        select.innerHTML = allowed.map(m => `<option value="${m}">${m} Bulan</option>`).join('');
        select.value = String(allowed.includes(prevVal) ? prevVal : allowed[allowed.length - 1]);
        if (hint && method === 'debt') hint.innerText = `Maks. ${Math.max(...allowed)} bln`;
        updateDebtSchedulePreview();
    }

    function updateDebtSchedulePreview() {
        const select = document.getElementById('debtTenorSelect');
        const dueText = document.getElementById('debtDueDateText');
        const monthlyText = document.getElementById('debtMonthlyText');
        const dueInput = document.getElementById('debtDueDateInput');
        if (!select) return;
        const months = Math.max(1, parseInt(select.value || '1', 10));
        const debtAmt = getRemainingDebtAmount();
        const schedule = addMonthsISO(months);
        if (dueInput) dueInput.value = schedule.iso;
        if (dueText) dueText.innerText = debtAmt > 0 ? schedule.display : '-';
        if (monthlyText) monthlyText.innerText = 'Rp ' + (debtAmt > 0 ? Math.ceil(debtAmt / months) : 0).toLocaleString('id-ID');
    }

    function toggleCashInput() {
        const paymentMethod = document.getElementById('paymentMethodSelect');
        const cashSection = document.getElementById('cashPaymentSection');
        const debtSection = document.getElementById('debtTenorSection');
        if (!paymentMethod) return;
        const isDebt = paymentMethod.value === 'debt';
        if (cashSection) cashSection.style.display = (paymentMethod.value === 'cash' || isDebt) ? 'flex' : 'none';
        if (debtSection) debtSection.style.display = isDebt ? 'flex' : 'none';
        if (isDebt) updateDebtTenorOptions();
        else { const dueInput = document.getElementById('debtDueDateInput'); if (dueInput) dueInput.value = ''; }
    }

    const customerSearch = document.getElementById('customer_search');
    const customersData = customerSearch ? JSON.parse(customerSearch.getAttribute('data-customers') || '[]') : [];
    const customerIdInput = document.getElementById('customer_id');
    const suggestionsBox = document.getElementById('customer_suggestions');

    if (customerSearch) {
        customerSearch.addEventListener('input', function() {
            const keyword = this.value.trim();
            const keywordLower = keyword.toLowerCase();
            suggestionsBox.innerHTML = '';
            customerIdInput.value = '';
            if (!keyword.length) { suggestionsBox.style.display = 'none'; checkCustomerLevelUI(1); return; }
            customersData.filter(c => c.name.toLowerCase().includes(keywordLower)).forEach(cust => {
                const div = document.createElement('div');
                div.style.cssText = 'padding: 8px 12px; font-size: 11px; cursor: pointer; border-bottom: 1px solid var(--pos-border);';
                const level = cust.buyer_level || 1;
                div.innerHTML = `<strong>${cust.name}</strong> <span style="font-size: 9px; background: ${level >= 2 ? 'rgba(22,163,74,0.16)' : 'var(--pos-surface-3)'}; color: ${level >= 2 ? '#34d399' : 'var(--pos-muted)'}; padding: 2px 6px; border-radius: 4px; float: right;">Level ${level}</span>`;
                div.onclick = () => { customerSearch.value = cust.name; customerIdInput.value = cust.id; suggestionsBox.style.display = 'none'; checkCustomerLevelUI(level); };
                suggestionsBox.appendChild(div);
            });
            const createDiv = document.createElement('div');
            createDiv.style.cssText = 'padding: 8px 12px; font-size: 11px; cursor: pointer; background: rgba(22,163,74,0.12); color: #34d399; font-weight: 600;';
            createDiv.innerHTML = `<i class="fa-solid fa-plus"></i> Tambah "${keyword}" sebagai Pelanggan Baru`;
            createDiv.onclick = () => { customerSearch.value = keyword; customerIdInput.value = 'NEW:' + keyword; suggestionsBox.style.display = 'none'; checkCustomerLevelUI(1); };
            suggestionsBox.appendChild(createDiv);
            suggestionsBox.style.display = 'block';
        });
        document.addEventListener('click', e => { if (!customerSearch.contains(e.target) && !suggestionsBox.contains(e.target)) suggestionsBox.style.display = 'none'; });
    }

    function filterProducts(categoryId = null, element = null) {
        if (categoryId !== null) {
            activeCategory = categoryId;
            document.querySelectorAll('.category-pill').forEach(btn => btn.classList.remove('active'));
            if (element) element.classList.add('active');
        }
        const keyword = (document.getElementById('productSearchInput')?.value || '').toLowerCase().trim();
        document.querySelectorAll('.product-card').forEach(card => {
            const productName = (card.getAttribute('data-name') || '').toLowerCase();
            const productCatId = String(card.getAttribute('data-category-id') || '');
            const categoryText = (card.getAttribute('data-category-name') || '').toLowerCase();
            card.style.display = ((activeCategory === 'all' || productCatId === String(activeCategory)) && (!keyword || productName.includes(keyword) || categoryText.includes(keyword))) ? 'flex' : 'none';
        });
    }

    function handleCardClick(element) {
        const id = element.getAttribute('data-id');
        const name = element.getAttribute('data-name');
        const baseUnit = element.getAttribute('data-base-unit') || 'pcs';
        const units = JSON.parse(element.getAttribute('data-units') || '[]');
        const defaultUnit = units.find(u => u.is_default && u.key !== 'base') || units[0] || { id: null, key: 'base', name: baseUnit, conversion_qty: 1, selling_price: parseFloat(element.getAttribute('data-price') || 0) };
        const uid = `${id}__${defaultUnit.key}`;
        const existing = cart.find(i => i.uid === uid);
        if (existing) existing.qty++;
        else cart.push({ uid, id, name, baseUnit, units, unitKey: defaultUnit.key, product_unit_id: defaultUnit.id, unitName: defaultUnit.name, conversion_qty: defaultUnit.conversion_qty, price: defaultUnit.selling_price, qty: 1 });
        animateFlyToSummary(element);
        renderCart();
    }

    function updateUnit(uid, newKey) {
        const item = cart.find(i => i.uid === uid);
        if (!item) return;
        const unit = (item.units || []).find(u => u.key === newKey);
        if (!unit) return;
        item.unitKey = unit.key;
        item.product_unit_id = unit.id;
        item.unitName = unit.name;
        item.conversion_qty = unit.conversion_qty;
        item.price = unit.selling_price;
        renderCart();
    }

    function removeCartItem(uid) {
        cart = cart.filter(i => i.uid !== uid);
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');
        const totalInput = document.getElementById('totalAmountInput');
        if (!container) return;

        if (cart.length === 0) {
            container.innerHTML = `<div id="cart-empty-state" style="text-align: center; color: var(--pos-muted); font-size: 12px; padding: 24px 0;"><i class="fa-solid fa-basket-shopping" style="font-size: 22px; margin-bottom: 6px; display: block;"></i>Belum ada produk dipilih</div>`;
            subtotalEl.innerText = totalEl.innerText = 'Rp 0';
            currentGrandTotal = 0;
            if (totalInput) totalInput.value = 0;
            updateSummaryBadge(0, 0);
            calculateChange();
            updateDebtTenorOptions();
            updateCheckoutButtonState();
            return;
        }

        let subtotal = 0, totalQty = 0;
        container.innerHTML = '';
        cart.forEach(item => {
            const itemTotal = item.price * item.qty;
            subtotal += itemTotal;
            totalQty += item.qty;
            const imgSrc = getProductImageSrc(item.id);
            const unitSelectHtml = (item.units && item.units.length > 1)
                ? `<select class="summary-unit-select" onchange="updateUnit('${item.uid}', this.value)">${item.units.map(u => `<option value="${u.key}" ${u.key === item.unitKey ? 'selected' : ''}>${u.name}</option>`).join('')}</select>`
                : `<span class="summary-item-unit">${item.unitName}</span>`;

            const row = document.createElement('div');
            row.className = 'summary-item-row';
            row.innerHTML = `
                <div class="summary-item-top">
                    <div class="summary-item-thumb">
                        ${imgSrc
                            ? `<img src="${imgSrc}" alt="${item.name}" style="width:100%;height:100%;object-fit:cover;">`
                            : `<i class="fa-solid fa-box" style="color:var(--pos-muted);font-size:12px;"></i>`
                        }
                    </div>
                    <div style="min-width:0;flex:1;">
                        <span class="summary-item-name">${item.name}</span><br>
                        <span class="summary-item-unit">Rp ${Number(item.price).toLocaleString('id-ID')} / ${item.unitName} &times; ${item.qty}</span>
                    </div>
                    <span class="summary-item-subtotal">Rp ${itemTotal.toLocaleString('id-ID')}</span>
                </div>
                <div class="summary-item-bottom">
                    ${unitSelectHtml}
                    <div style="display:flex;align-items:center;gap:5px;">
                        <div class="summary-qty-group">
                            <button type="button" class="summary-qty-btn" onclick="updateQty('${item.uid}', -1)">-</button>
                            <input type="number" class="summary-qty-input" value="${item.qty}" onchange="setQtyManual('${item.uid}', this.value)">
                            <button type="button" class="summary-qty-btn" onclick="updateQty('${item.uid}', 1)">+</button>
                        </div>
                        <button type="button" class="summary-del-btn" onclick="removeCartItem('${item.uid}')" title="Hapus item" aria-label="Hapus item">
                            <i class="fa-solid fa-trash-can" style="font-size:10.5px;"></i>
                        </button>
                    </div>
                </div>`;
            container.appendChild(row);
        });

        const formatted = 'Rp ' + subtotal.toLocaleString('id-ID');
        subtotalEl.innerText = totalEl.innerText = formatted;
        currentGrandTotal = subtotal;
        if (totalInput) totalInput.value = subtotal;
        updateSummaryBadge(totalQty, subtotal);
        calculateChange();
        updateDebtTenorOptions();
        updateCheckoutButtonState();
    }

    function updateQty(uid, delta) { const item = cart.find(i => i.uid === uid); if (!item) return; item.qty += delta; if (item.qty <= 0) cart = cart.filter(i => i.uid !== uid); renderCart(); }
    function setQtyManual(uid, raw) { const val = parseInt(raw, 10); if (isNaN(val) || val <= 0) cart = cart.filter(i => i.uid !== uid); else { const item = cart.find(i => i.uid === uid); if (item) item.qty = val; } renderCart(); }

    function buildCartInputs() {
        document.querySelectorAll('input[name^="cart["]').forEach(el => el.remove());
        const form = document.getElementById('checkout-form');
        if (!form) return;
        cart.forEach((item, idx) => {
            [['product_id', item.id], ['product_unit_id', item.product_unit_id ?? ''], ['quantity', item.qty], ['price', item.price]].forEach(([k, v]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `cart[${idx}][${k}]`;
                input.value = v;
                form.appendChild(input);
            });
        });
    }

    function setQuickCash(amount) { const paidInput = document.getElementById('paidAmountInput'); if (!paidInput) return; paidInput.value = amount; calculateChange(); updateDebtTenorOptions(); updateCheckoutButtonState(); }

    function calculateChange() {
        const paidInput = document.getElementById('paidAmountInput');
        const changeText = document.getElementById('changeTextDisplay');
        if (!paidInput || !changeText) return;
        const paidAmount = parseFloat(paidInput.value || 0);
        const change = paidAmount - currentGrandTotal;
        if (paidInput.value === '' || paidAmount === 0) { changeText.style.color = 'var(--pos-accent)'; changeText.innerText = 'Rp 0'; }
        else if (change >= 0) { changeText.style.color = 'var(--pos-accent)'; changeText.innerText = 'Rp ' + change.toLocaleString('id-ID'); }
        else { changeText.style.color = '#f87171'; changeText.innerText = 'Kurang Rp ' + Math.abs(change).toLocaleString('id-ID'); }
    }

    function updateCheckoutButtonState() {
        if (isHoldConfirmed || isHoldingPayment) return;
        const btn = document.getElementById('confirmPaymentBtn');
        const btnText = document.getElementById('confirmPaymentText');
        const method = document.getElementById('paymentMethodSelect')?.value;
        const paidAmount = parseFloat(document.getElementById('paidAmountInput')?.value || 0);
        if (!btn || !btnText) return;
        if (method === 'cash' && currentGrandTotal > 0 && paidAmount < currentGrandTotal) { btn.classList.add('is-insufficient'); btnText.innerText = 'Kurang Rp ' + (currentGrandTotal - paidAmount).toLocaleString('id-ID'); }
        else { btn.classList.remove('is-insufficient'); btnText.innerText = 'Tahan Confirm Payment'; }
    }

    function checkCustomerLevelUI(level) {
        const paymentSelect = document.querySelector('select[name="payment_method"]');
        if (!paymentSelect) return;
        const debtOption = paymentSelect.querySelector('option[value="debt"]');
        if (level < 2) { if (debtOption) { debtOption.disabled = true; debtOption.text = 'Utang / Bon (Khusus Level 2)'; } if (paymentSelect.value === 'debt') { paymentSelect.value = 'cash'; toggleCashInput(); } }
        else if (debtOption) { debtOption.disabled = false; debtOption.text = 'Utang / Bon'; }
        updateCheckoutButtonState();
    }

    function canStartHoldPayment() {
        const method = document.getElementById('paymentMethodSelect')?.value;
        const paidAmount = parseFloat(document.getElementById('paidAmountInput')?.value || 0);
        return cart.length > 0 && !(method === 'cash' && currentGrandTotal > 0 && paidAmount < currentGrandTotal);
    }

    function setHoldProgress(btn, v) { currentHoldProgress = Math.max(0, Math.min(1, v)); if (btn) btn.style.setProperty('--hold-progress', currentHoldProgress.toFixed(4)); }
    function stopHoldRaf() { if (holdRafId !== null) { cancelAnimationFrame(holdRafId); holdRafId = null; } }
    function cancelHoldPayment(e) {
        if (isHoldConfirmed || !isHoldingPayment) return;
        if (e && e.type === 'pointerleave' && e.pointerType !== 'mouse') return;
        isHoldingPayment = false; stopHoldRaf();
        const btn = document.getElementById('confirmPaymentBtn');
        holdAccumulatedMs = 0; holdStartTime = null; setHoldProgress(btn, 0);
        btn?.classList.remove('is-holding'); updateCheckoutButtonState();
    }
    function updateHoldFrame(now) {
        if (!isHoldingPayment || isHoldConfirmed) return;
        const form = document.getElementById('checkout-form');
        const btn = document.getElementById('confirmPaymentBtn');
        const btnText = document.getElementById('confirmPaymentText');
        const progress = Math.min(1, (holdAccumulatedMs + (now - holdStartTime)) / HOLD_CONFIRM_MS);
        setHoldProgress(btn, progress);
        btnText.innerText = `Tahan... ${Math.round(progress * 100)}%`;
        if (progress < 1) { holdRafId = requestAnimationFrame(updateHoldFrame); return; }
        isHoldingPayment = false; isHoldConfirmed = true; setHoldProgress(btn, 1);
        btn.classList.remove('is-holding'); btn.classList.add('is-confirmed'); btnText.innerText = 'Terkonfirmasi';
        buildCartInputs();
        if (!isSubmittingOrder) {
            isSubmittingOrder = true;
            setTimeout(() => form.submit(), 260);
        }
    }
    function startHoldPayment(e) {
        if (isHoldConfirmed || isHoldingPayment || isSubmittingOrder) return;
        const form = document.getElementById('checkout-form');
        if (!cart.length) { showToastNotification('Belum ada produk yang dipilih dalam keranjang!', 'error'); return; }
        if (!form.reportValidity() || !canStartHoldPayment()) return;
        if (e) e.preventDefault();
        isHoldingPayment = true; holdStartTime = performance.now();
        document.getElementById('confirmPaymentBtn')?.classList.add('is-holding');
        holdRafId = requestAnimationFrame(updateHoldFrame);
    }
    function prepareCheckout(event) {
        if (isHoldConfirmed) { buildCartInputs(); return; }
        event.preventDefault();
    }

    function closeReceiptModal() { document.getElementById('receiptModalBackdrop')?.remove(); }
    function printReceiptModal() {
        requestAnimationFrame(() => {
            window.print();
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleCashInput();
        calculateChange();
        updateCheckoutButtonState();
        const confirmBtn = document.getElementById('confirmPaymentBtn');
        if (confirmBtn) {
            confirmBtn.addEventListener('pointerdown', e => { if (confirmBtn.setPointerCapture && e.pointerId !== undefined) try { confirmBtn.setPointerCapture(e.pointerId); } catch (_) {} startHoldPayment(e); });
            confirmBtn.addEventListener('pointerup', cancelHoldPayment);
            confirmBtn.addEventListener('pointerleave', cancelHoldPayment);
            confirmBtn.addEventListener('pointercancel', cancelHoldPayment);
        }
        const backTopBtn = document.getElementById('mobileBackToTopBtn');
        if (backTopBtn) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 240 && isMobileSummaryViewport()) backTopBtn.classList.add('show');
                else backTopBtn.classList.remove('show');
            }, { passive: true });
            backTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && document.getElementById('receiptModalBackdrop')) closeReceiptModal();
        });
    });
</script>
@endsection