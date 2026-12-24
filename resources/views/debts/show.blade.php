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
        --mds-surface: #ffffff;
        --mds-surface-2: #f8fafc;
        --mds-border: #e2e8f0;
        --mds-text: #0f172a;
        --mds-muted: #64748b;
        --mds-card-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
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
        --mds-surface: #172433;
        --mds-surface-2: #1e2f42;
        --mds-border: rgba(125, 211, 252, 0.16);
        --mds-text: #e6f0f8;
        --mds-muted: #9ab0c6;
        --mds-card-shadow: 0 8px 22px rgba(7, 13, 21, 0.35);
        --mds-scroll-thumb: rgba(148, 163, 184, 0.34);
        --mds-scroll-thumb-hover: rgba(203, 213, 225, 0.56);
        --mds-scroll-track: rgba(15, 23, 42, 0.28);
    }

    .num { font-variant-numeric: tabular-nums; }

    .dbt-show-wrap {
        flex: 1;
        min-height: 0;
        height: calc(100dvh - 76px);
        max-height: calc(100dvh - 76px);
        width: 100%;
        padding: 10px 20px 12px;
        overflow: hidden;
        background: transparent;
        display: flex;
        flex-direction: column;
        gap: 9px;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        color: var(--mds-text);
    }

    .dbt-show-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .dbt-header-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .dbt-back-btn {
        background: var(--mds-surface);
        color: var(--mds-navy);
        border: 1px solid var(--mds-border);
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        transition: background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
    }
    .dbt-back-btn:hover { background: #1c2a3a; color: #fff; border-color: #1c2a3a; }
    .dbt-show-title { font-size: 17px; font-weight: 800; color: var(--mds-navy); margin: 0; line-height: 1.15; }
    .dbt-show-sub { font-size: 11px; color: var(--mds-muted); margin: 1px 0 0; }
    .dbt-header-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px;
        border-radius: 999px; font-size: 11px; font-weight: 700;
        background: var(--mds-surface); border: 1px solid var(--mds-border); color: var(--mds-navy);
    }

    .dbt-summary-toggle-btn, .dbt-summary-collapsed-bar { display: none; }
    .dbt-summary-wrapper { display: block; flex-shrink: 0; }

    .dbt-summary-card {
        background: var(--mds-surface);
        border: 1px solid var(--mds-border);
        border-radius: 14px;
        padding: 9px 14px;
        box-shadow: var(--mds-card-shadow);
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .dbt-summary-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .dbt-mini-stat {
        background: var(--mds-surface-2);
        border: 1px solid var(--mds-border);
        border-radius: 11px;
        padding: 7px 12px;
        display: flex;
        flex-direction: column;
        gap: 1px;
    }
    .dbt-mini-stat.is-danger {
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239, 68, 68, 0.25);
    }
    .dbt-mini-stat-label { font-size: 10.5px; font-weight: 600; color: var(--mds-muted); }
    .dbt-mini-stat-value { font-size: 14.5px; font-weight: 800; color: var(--mds-navy); line-height: 1.25; }

    .dbt-progress-wrap { display: flex; flex-direction: column; gap: 4px; }
    .dbt-progress-meta { display: flex; justify-content: space-between; font-size: 10.5px; color: var(--mds-muted); }
    .dbt-progress-track { width: 100%; height: 6px; border-radius: 999px; background: var(--mds-border); overflow: hidden; }
    .dbt-progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0284c7 0%, #10b981 100%); }

    .dbt-show-grid {
        flex: 1;
        min-height: 0;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 12px;
        overflow: hidden;
    }
    .dbt-col-stack {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-height: 0;
        overflow: hidden;
    }
    .dbt-card {
        background: var(--mds-surface);
        padding: 11px 14px;
        border-radius: 14px;
        border: 1px solid var(--mds-border);
        box-shadow: var(--mds-card-shadow);
        box-sizing: border-box;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }
    .dbt-card--grow { flex: 1; min-height: 0; overflow: hidden; }
    .dbt-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--mds-border);
        flex-shrink: 0;
    }
    .dbt-card-title { font-size: 12.5px; font-weight: 700; color: var(--mds-navy); margin: 0; display: inline-flex; align-items: center; gap: 7px; }
    .dbt-card-title i { color: var(--mds-blue); }
    .dbt-count-pill {
        font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
        background: var(--mds-surface-2); border: 1px solid var(--mds-border); color: var(--mds-muted);
    }

    .dbt-info-grid { display: flex; flex-direction: column; gap: 4px; font-size: 11.5px; }
    .dbt-info-row {
        display: flex; justify-content: space-between; align-items: center; gap: 8px;
        padding: 4px 9px; border-radius: 8px; background: var(--mds-surface-2);
    }
    .dbt-info-row.is-highlight {
        background: transparent; border-top: 1px dashed var(--mds-border);
        border-radius: 0; padding: 5px 4px 0; margin-top: 1px;
    }

    .badge-status-paid { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(16,185,129,0.16); color: #15803d; }
    .badge-status-partial { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(245,158,11,0.18); color: #b45309; }
    .badge-status-unpaid { font-size: 10px; padding: 3px 9px; border-radius: 999px; font-weight: 700; background: rgba(239,68,68,0.16); color: #dc2626; }
    html[data-theme="dark"] .badge-status-paid, html.dark .badge-status-paid, body.dark .badge-status-paid { color: #6ee7b7; }
    html[data-theme="dark"] .badge-status-partial, html.dark .badge-status-partial, body.dark .badge-status-partial { color: #fcd34d; }
    html[data-theme="dark"] .badge-status-unpaid, html.dark .badge-status-unpaid, body.dark .badge-status-unpaid { color: #fca5a5; }

    .dbt-field-label { display: block; font-size: 11px; font-weight: 700; color: var(--mds-muted); margin-bottom: 3px; }
    .dbt-num-input {
        width: 100%; padding: 7px 11px; border: 1px solid var(--mds-border); border-radius: 9px;
        background: var(--mds-surface-2); color: var(--mds-text); font-family: inherit; outline: none; box-sizing: border-box;
    }
    .dbt-quick-row { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px; }
    .dbt-quick-btn {
        background: var(--mds-surface-2); color: var(--mds-navy); border: 1px solid var(--mds-border);
        border-radius: 8px; padding: 4px 9px; font-size: 10.5px; font-weight: 700; cursor: pointer;
    }
    .dbt-quick-btn:hover { background: #1c2a3a; color: #fff; border-color: #1c2a3a; }

    .dbt-preview-box {
        background: var(--mds-surface-2); border: 1px solid var(--mds-border); border-radius: 9px;
        padding: 7px 11px; margin-bottom: 7px; font-size: 11px;
        display: flex; justify-content: space-between; align-items: center; gap: 8px;
    }
    .dbt-submit-btn {
        width: 100%; padding: 9px 14px;
        background: linear-gradient(135deg, #1c2a3a 0%, var(--mds-blue) 100%);
        color: #fff; border: none; border-radius: 10px; font-size: 12px; font-weight: 700;
        cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
    }

    .dbt-list-scroll {
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
        overflow-y: auto;
        padding-right: 3px;
        scrollbar-width: thin;
        scrollbar-color: var(--mds-scroll-thumb) var(--mds-scroll-track);
    }
    .dbt-list-scroll::-webkit-scrollbar { width: 5px; }
    .dbt-list-scroll::-webkit-scrollbar-thumb { background: var(--mds-scroll-thumb); border-radius: 999px; }

    .dbt-item-row {
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
        padding: 7px 11px; background: var(--mds-surface-2); border: 1px solid var(--mds-border);
        border-radius: 10px; font-size: 11.5px; flex-shrink: 0;
    }
    .dbt-payment-row {
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
        padding: 7px 11px; background: rgba(16,185,129,0.10); border: 1px solid rgba(16,185,129,0.25);
        border-left: 3px solid #10b981; border-radius: 10px; font-size: 11.5px; flex-shrink: 0;
    }

    @media (max-width: 960px) {
        .dbt-show-wrap { height: auto; max-height: none; overflow: visible; }
        .dbt-show-grid { grid-template-columns: minmax(0, 1fr); overflow: visible; }
        .dbt-col-stack, .dbt-card--grow { overflow: visible; }
        .dbt-list-scroll { max-height: 210px; }
    }
    @media (max-width: 768px) {
        .dbt-header-pill { display: none; }
        .dbt-summary-strip { grid-template-columns: minmax(0, 1fr); }
        .dbt-summary-toggle-btn {
            display: inline-flex; background: var(--mds-surface); color: var(--mds-navy);
            border: 1px solid var(--mds-border); padding: 7px 11px; border-radius: 9px;
            font-size: 11px; font-weight: 700; cursor: pointer; align-items: center; gap: 6px;
        }
        .dbt-summary-collapsed-bar {
            display: flex; justify-content: space-between; font-size: 10.5px; color: var(--mds-muted);
            background: var(--mds-surface); border: 1px dashed var(--mds-border); border-radius: 10px; padding: 7px 10px;
        }
        .dbt-summary-collapsed-bar.is-hidden { display: none; }
        .dbt-summary-wrapper { display: grid; grid-template-rows: 0fr; opacity: 0; transition: all 0.25s ease; }
        .dbt-summary-wrapper.is-open { grid-template-rows: 1fr; opacity: 1; }
        .dbt-summary-inner { overflow: hidden; }
    }
</style>
@endsection

@section('content')
@php
    $initialDebtVal = max(0, (float) (data_get($debt, 'order.total_amount') ?? data_get($debt, 'total_debt') ?? 0));
    $remainingVal   = max(0, (float) data_get($debt, 'remaining_debt', 0));
    $remainingInt   = (int) round($remainingVal);
    $paidTotalVal   = max(0, $initialDebtVal - $remainingVal);
    $progressPct    = $initialDebtVal > 0 ? min(100, max(0, round(($paidTotalVal / $initialDebtVal) * 100))) : 0;
    $statusVal      = (string) data_get($debt, 'status', 'unpaid');
    $customerName   = (string) (data_get($debt, 'customer.name') ?? 'Umum');
    $orderId        = data_get($debt, 'order_id');
    $tenorMonths    = (int) (data_get($debt, 'tenor_months') ?? 1);
    $dueDate        = data_get($debt, 'due_date');
    $orderItems     = collect(data_get($debt, 'order.orderItems', []));
    $payments       = collect(data_get($debt, 'payments', []));
@endphp

<div class="dbt-show-wrap" id="debtShowRoot" data-remaining="{{ $remainingInt }}">
    <header class="dbt-show-header">
        <div class="dbt-header-left">
            <a href="{{ route('debts.index') }}" class="dbt-back-btn" title="Kembali ke Buku Utang"><i class="fa-solid fa-arrow-left"></i></a>
            <div style="min-width:0;">
                <h1 class="dbt-show-title">Detail Bon &amp; Pembayaran Utang</h1>
                <p class="dbt-show-sub">Kelola cicilan, tempo jatuh tempo, dan riwayat transaksi bon pelanggan</p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="dbt-header-pill num"><i class="fa-solid fa-receipt" style="color:var(--mds-blue);"></i> #{{ $orderId }}</span>
            <button type="button" class="dbt-summary-toggle-btn" id="toggleDbtSummaryBtn" onclick="toggleDbtSummaryPanel()" aria-expanded="false">
                <i id="toggleDbtSummaryIcon" class="fa-solid fa-wallet"></i>
                <span id="toggleDbtSummaryLabel">Tampilkan Ringkasan</span>
            </button>
        </div>
    </header>

    <div class="dbt-summary-collapsed-bar" id="dbtSummaryCollapsedBar">
        <span><strong>{{ $customerName }}</strong> &bull; Sisa <strong class="num" style="color:#dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</strong></span>
        <span>{{ $progressPct }}% terbayar</span>
    </div>

    <div class="dbt-summary-wrapper" id="dbtSummaryWrapper">
        <div class="dbt-summary-inner">
            <section class="dbt-summary-card">
                <div class="dbt-summary-strip">
                    <div class="dbt-mini-stat">
                        <span class="dbt-mini-stat-label">Total Utang Awal</span>
                        <span class="dbt-mini-stat-value num">Rp {{ number_format($initialDebtVal, 0, ',', '.') }}</span>
                    </div>
                    <div class="dbt-mini-stat">
                        <span class="dbt-mini-stat-label">Sudah Dibayar</span>
                        <span class="dbt-mini-stat-value num" style="color:#15803d;">Rp {{ number_format($paidTotalVal, 0, ',', '.') }}</span>
                    </div>
                    <div class="dbt-mini-stat is-danger">
                        <span class="dbt-mini-stat-label">Sisa Utang Saat Ini</span>
                        <span class="dbt-mini-stat-value num" style="color:#dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="dbt-progress-wrap">
                    <div class="dbt-progress-meta">
                        <span>Progres pelunasan bon</span>
                        <strong class="num" style="color:var(--mds-navy);">{{ $progressPct }}%</strong>
                    </div>
                    <div class="dbt-progress-track">
                        <div class="dbt-progress-fill" style="width:{{ $progressPct }}%;"></div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="dbt-show-grid">
        <div class="dbt-col-stack">
            <section class="dbt-card">
                <div class="dbt-card-head">
                    <h2 class="dbt-card-title">Informasi Pelanggan &amp; Bon</h2>
                    @if($statusVal === 'paid') <span class="badge-status-paid">LUNAS</span>
                    @elseif($statusVal === 'partial') <span class="badge-status-partial">DICICIL</span>
                    @else <span class="badge-status-unpaid">BELUM LUNAS</span> @endif
                </div>
                <div class="dbt-info-grid">
                    <div class="dbt-info-row"><span style="color:var(--mds-muted);">Nama Pelanggan</span><strong style="color:var(--mds-navy);">{{ $customerName }}</strong></div>
                    <div class="dbt-info-row"><span style="color:var(--mds-muted);">No. Referensi Order</span><strong class="num" style="color:var(--mds-blue);">#{{ $orderId }}</strong></div>
                    <div class="dbt-info-row">
                        <span style="color:var(--mds-muted);">Tempo &amp; Jatuh Tempo</span>
                        <strong class="num" style="color:var(--mds-navy);">{{ $tenorMonths }} Bulan @if($dueDate)&bull; {{ \Carbon\Carbon::parse($dueDate)->format('d/m/Y') }}@endif</strong>
                    </div>
                    <div class="dbt-info-row is-highlight">
                        <span style="font-weight:700;color:var(--mds-navy);">Sisa Utang Saat Ini</span>
                        <strong class="num" style="font-size:14.5px;color:#dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </section>

            @if($remainingInt > 0)
            <section class="dbt-card dbt-card--grow">
                <div class="dbt-card-head">
                    <h2 class="dbt-card-title">Form Pembayaran Cicilan</h2>
                    <span class="dbt-count-pill num">Maks. Rp {{ number_format($remainingInt, 0, ',', '.') }}</span>
                </div>
                <form action="{{ route('debts.pay', data_get($debt, 'id')) }}" method="POST" id="payDebtForm"
                    style="display:flex;flex-direction:column;justify-content:space-between;flex:1;min-height:0;gap:10px;">
                    @csrf
                    <div>
                        <label for="amountPaidInput" class="dbt-field-label">Masukkan Nominal Bayar (Rp)</label>
                        <input type="number" id="amountPaidInput" name="amount_paid"
                            value="{{ old('amount_paid') }}" min="1" max="{{ $remainingInt }}" step="1" required
                            oninput="updateRemainingPreview()" placeholder="Contoh: 50000"
                            class="dbt-num-input num" style="font-size:13px;font-weight:700;">
                        <div class="dbt-quick-row">
                            <button type="button" onclick="setQuickPay(0.25)" class="dbt-quick-btn">25%</button>
                            <button type="button" onclick="setQuickPay(0.5)" class="dbt-quick-btn">50%</button>
                            <button type="button" onclick="setQuickPay(1)" class="dbt-quick-btn num">Lunasi Semua ({{ number_format($remainingInt, 0, ',', '.') }})</button>
                        </div>
                    </div>

                    <div>
                        <div class="dbt-preview-box">
                            <span style="color:var(--mds-muted);font-weight:600;">Perkiraan Sisa Setelah Bayar:</span>
                            <strong id="afterPayRemainingText" class="num" style="color:var(--mds-navy);font-size:12px;">
                                Rp {{ number_format($remainingInt, 0, ',', '.') }}
                            </strong>
                        </div>
                        <button type="submit" class="dbt-submit-btn">
                            Proses Pembayaran Cicilan
                        </button>
                    </div>
                </form>
            </section>
            @else
            <section class="dbt-card dbt-card--grow" style="background:rgba(16,185,129,0.12);border-color:rgba(16,185,129,0.35);text-align:center;justify-content:center;align-items:center;">
                <h2 style="font-size:14px;font-weight:800;color:#15803d;margin:0;">Bon Ini Sudah Lunas!</h2>
            </section>
            @endif
        </div>

        <div class="dbt-col-stack">
            <section class="dbt-card dbt-card--grow">
                <div class="dbt-card-head">
                    <h2 class="dbt-card-title">Rincian Barang</h2>
                    <span class="dbt-count-pill num">{{ $orderItems->count() }} item</span>
                </div>
                <div class="dbt-list-scroll">
                    @forelse($orderItems as $item)
                    <div class="dbt-item-row">
                        <div style="min-width:0;">
                            <strong style="color:var(--mds-navy);">{{ data_get($item, 'product.name') ?? 'Produk' }}</strong><br>
                            <span class="num" style="color:var(--mds-muted);font-size:10.5px;">Qty: {{ data_get($item, 'quantity', 0) }} &times; Rp {{ number_format((float) data_get($item, 'price', 0), 0, ',', '.') }}</span>
                        </div>
                        <strong class="num" style="color:var(--mds-navy);white-space:nowrap;">Rp {{ number_format((float) data_get($item, 'subtotal', 0), 0, ',', '.') }}</strong>
                    </div>
                    @empty
                    <p style="font-size:11.5px;color:var(--mds-muted);text-align:center;padding:12px;margin:0;">Tidak ada rincian item barang.</p>
                    @endforelse
                </div>
            </section>

            <section class="dbt-card dbt-card--grow">
                <div class="dbt-card-head">
                    <h2 class="dbt-card-title">Riwayat Cicilan Pembayaran</h2>
                    <span class="dbt-count-pill num">{{ $payments->count() }}x bayar</span>
                </div>
                <div class="dbt-list-scroll">
                    @forelse($payments as $payment)
                    <div class="dbt-payment-row">
                        <div style="min-width:0;">
                            <span style="font-weight:700;color:#15803d;">Pembayaran Berhasil</span><br>
                            <span class="num" style="color:var(--mds-muted);font-size:10.5px;">{{ optional(data_get($payment, 'created_at'))->format('d/m/Y H:i') }}</span>
                        </div>
                        <strong class="num" style="color:#15803d;font-size:12.5px;white-space:nowrap;">+ Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}</strong>
                    </div>
                    @empty
                    <p style="font-size:11.5px;color:var(--mds-muted);text-align:center;padding:12px;margin:0;">Belum ada riwayat cicilan tercatat.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const dbtShowRoot = document.getElementById('debtShowRoot');
    const maxRemainingDebt = Number(dbtShowRoot?.getAttribute('data-remaining') || 0);
    let isMobileDbtSummaryOpen = false;

    function isMobileDbtViewport() { return window.innerWidth <= 768; }
    function applyDbtSummaryState() {
        const wrapper = document.getElementById('dbtSummaryWrapper');
        const btn = document.getElementById('toggleDbtSummaryBtn');
        const label = document.getElementById('toggleDbtSummaryLabel');
        const icon = document.getElementById('toggleDbtSummaryIcon');
        const collapsedBar = document.getElementById('dbtSummaryCollapsedBar');
        if (!isMobileDbtViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.setAttribute('aria-expanded', 'true');
            return;
        }
        wrapper?.classList.toggle('is-open', isMobileDbtSummaryOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileDbtSummaryOpen);
        btn?.setAttribute('aria-expanded', isMobileDbtSummaryOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileDbtSummaryOpen ? 'Sembunyikan Ringkasan' : 'Tampilkan Ringkasan';
        if (icon) icon.className = isMobileDbtSummaryOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-wallet';
    }
    function toggleDbtSummaryPanel() {
        if (!isMobileDbtViewport()) return;
        isMobileDbtSummaryOpen = !isMobileDbtSummaryOpen;
        applyDbtSummaryState();
    }
    function setQuickPay(ratio) {
        const input = document.getElementById('amountPaidInput');
        if (!input || maxRemainingDebt <= 0) return;
        const val = ratio >= 1 ? maxRemainingDebt : Math.max(1, Math.round(maxRemainingDebt * ratio));
        input.value = Math.min(maxRemainingDebt, val);
        updateRemainingPreview();
    }
    function updateRemainingPreview() {
        const input = document.getElementById('amountPaidInput');
        const previewEl = document.getElementById('afterPayRemainingText');
        if (!input || !previewEl) return;
        const paid = Math.max(0, Number(input.value || 0));
        const sisa = Math.max(0, maxRemainingDebt - paid);
        previewEl.textContent = 'Rp ' + sisa.toLocaleString('id-ID');
        previewEl.style.color = sisa === 0 && paid > 0 ? '#15803d' : '';
    }
    window.addEventListener('resize', applyDbtSummaryState);
    document.addEventListener('DOMContentLoaded', () => {
        applyDbtSummaryState();
        updateRemainingPreview();
    });
</script>
@endsection