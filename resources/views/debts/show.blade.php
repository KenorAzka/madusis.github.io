@extends('layouts.app')
@section('title', 'Madusis - Detail & Pembayaran Utang')

@section('styles')
<style>
    .dbt-show-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 20px;
        overflow: hidden;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    .dbt-show-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
    }
    .dbt-back-btn {
        background: #e2e8f0;
        color: #475569;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .dbt-back-btn:hover {
        background: #1c2a3a;
        color: #ffffff;
    }

    /* Tombol Toggle & Bar Ringkasan Cepat: Disembunyikan di PC, Aktif di Mobile */
    .dbt-summary-toggle-btn {
        display: none;
    }
    .dbt-summary-collapsed-bar {
        display: none;
    }
    .dbt-summary-wrapper {
        display: block;
        flex-shrink: 0;
    }

    .dbt-summary-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }
    .dbt-mini-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 14px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .dbt-mini-stat-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
    }
    .dbt-mini-stat-value {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .dbt-show-grid {
        flex: 1;
        min-height: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        align-items: stretch;
    }
    .dbt-col-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-height: 0;
        min-width: 0;
    }
    .dbt-card {
        background: #ffffff;
        padding: 16px 18px;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        box-sizing: border-box;
        min-width: 0;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }
    .dbt-card--grow {
        flex: 1;
    }
    .dbt-card-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 12px 0;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 8px;
        flex-shrink: 0;
    }
    .dbt-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .badge-status-paid {
        font-size: 10.5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-status-partial {
        font-size: 10.5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        background: #fef9c3;
        color: #a16207;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-status-unpaid {
        font-size: 10.5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        background: #fee2e2;
        color: #dc2626;
        display: inline-block;
        white-space: nowrap;
    }
    .dbt-quick-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 8px;
    }
    .dbt-quick-btn {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .dbt-quick-btn:hover {
        background: #1c2a3a;
        color: #ffffff;
        border-color: #1c2a3a;
    }
    .dbt-preview-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 12px;
        margin-bottom: 12px;
        font-size: 11.5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Scroll internal khusus daftar di desktop */
    .dbt-list-scroll {
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        overflow-y: auto;
        padding-right: 4px;
        -webkit-overflow-scrolling: touch;
    }
    .dbt-list-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .dbt-list-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .dbt-list-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Toast Error Kanan Atas */
    .dbt-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 390px;
        width: calc(100% - 40px);
        pointer-events: none;
    }
    .dbt-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 12px;
        font-size: 12px;
        background: #ffffff;
        border: 1px solid #fca5a5;
        border-left: 4px solid #dc2626;
        color: #7f1d1d;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        animation: dbtToastSlideIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .dbt-toast.is-hiding {
        opacity: 0;
        transform: translateX(28px);
    }
    @keyframes dbtToastSlideIn {
        from {
            opacity: 0;
            transform: translateX(36px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Mode Tablet & Mobile (<= 900px): Aktifkan scroll halaman agar tidak terpotong */
    @media (max-width: 900px) {
        .dbt-show-wrap {
            overflow-y: auto;
            overflow-x: hidden;
            height: auto;
            min-height: 100%;
            -webkit-overflow-scrolling: touch;
        }
        .dbt-show-grid {
            flex: none;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
        }
        .dbt-list-scroll {
            flex: none;
            max-height: 210px;
        }
    }

    /* Mode Mobile (<= 768px): Ringkasan disembunyikan default & tombol Hide/Show muncul */
    @media (max-width: 768px) {
        .dbt-show-wrap {
            padding: 10px 10px 16px;
            gap: 8px;
        }
        .dbt-summary-strip {
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }
        .dbt-summary-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            transition: all 0.16s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .dbt-summary-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .dbt-summary-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 8px 10px;
            flex-shrink: 0;
        }
        .dbt-summary-collapsed-bar.is-hidden {
            display: none;
        }
        .dbt-quick-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .dbt-quick-chip {
            font-size: 10px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .dbt-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .dbt-summary-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dbt-summary-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .dbt-summary-inner {
            overflow: hidden;
        }

        .dbt-card {
            padding: 14px 14px;
            border-radius: 12px;
        }
    }

    @media (max-width: 640px) {
        .dbt-show-header > div:first-child {
            flex: 1 1 220px;
        }
        .dbt-summary-toggle-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
@php
    $initialDebtVal = max(0, (float) (data_get($debt, 'order.total_amount') ?? data_get($debt, 'total_debt') ?? 0));
    $remainingVal = max(0, (float) data_get($debt, 'remaining_debt', 0));
    $remainingInt = (int) round($remainingVal);
    $paidTotalVal = max(0, $initialDebtVal - $remainingVal);
    $statusVal = (string) data_get($debt, 'status', 'unpaid');
    $customerName = (string) (data_get($debt, 'customer.name') ?? 'Umum');
    $orderId = data_get($debt, 'order_id');
@endphp

@if($errors->any())
<div class="dbt-toast-container" id="dbtShowToastContainer">
    <div class="dbt-toast" role="alert">
        <div style="display: flex; align-items: flex-start; gap: 9px;">
            <i class="fa-solid fa-circle-exclamation" style="color: #dc2626; font-size: 15px; margin-top: 1px;"></i>
            <div>
                <div style="font-weight: 700; color: #991b1b;">Periksa Nominal Pembayaran</div>
                <ul style="margin: 4px 0 0 16px; padding: 0; color: #b91c1c;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" onclick="dismissDbtToast(this.parentElement)"
            style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px; padding: 0;" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>
@endif

<div class="dbt-show-wrap" id="debtShowRoot" data-remaining="{{ $remainingInt }}">
    <!-- Tombol Kembali & Header -->
    <div class="dbt-show-header">
        <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
            <a href="{{ route('debts.index') }}" class="dbt-back-btn" title="Kembali ke Buku Utang">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div style="min-width: 0;">
                <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Detail Bon &amp; Pembayaran Utang</h2>
                <p style="font-size: 11.5px; color: #64748b; margin: 2px 0 0 0;">Kelola cicilan dan lihat riwayat transaksi bon pelanggan</p>
            </div>
        </div>

        <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
        <button type="button" class="dbt-summary-toggle-btn" id="toggleDbtSummaryBtn" onclick="toggleDbtSummaryPanel()" aria-expanded="false" aria-controls="dbtSummaryWrapper">
            <i class="fa-solid fa-wallet" id="toggleDbtSummaryIcon"></i>
            <span id="toggleDbtSummaryLabel">Tampilkan Ringkasan</span>
        </button>
    </div>

    <!-- Bar Ringkasan Cepat Saat Disembunyikan di Mobile -->
    <div class="dbt-summary-collapsed-bar" id="dbtSummaryCollapsedBar">
        <div class="dbt-quick-chips">
            <span class="dbt-quick-chip">
                <i class="fa-solid fa-user" style="color: #0284c7;"></i>
                <strong>{{ $customerName }}</strong>
            </span>
            <span class="dbt-quick-chip">
                Sisa: <strong style="color: #dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            Ringkasan disembunyikan &bull; Klik <strong>Tampilkan Ringkasan</strong>
        </span>
    </div>

    <!-- Ringkasan Cepat Bon: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="dbt-summary-wrapper" id="dbtSummaryWrapper">
        <div class="dbt-summary-inner">
            <div class="dbt-summary-strip">
                <div class="dbt-mini-stat">
                    <span class="dbt-mini-stat-label">Total Utang Awal</span>
                    <span class="dbt-mini-stat-value">Rp {{ number_format($initialDebtVal, 0, ',', '.') }}</span>
                </div>
                <div class="dbt-mini-stat">
                    <span class="dbt-mini-stat-label">Sudah Dibayar</span>
                    <span class="dbt-mini-stat-value" style="color: #15803d;">Rp {{ number_format($paidTotalVal, 0, ',', '.') }}</span>
                </div>
                <div class="dbt-mini-stat">
                    <span class="dbt-mini-stat-label">Sisa Utang Saat Ini</span>
                    <span class="dbt-mini-stat-value" style="color: #dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="dbt-show-grid">
        <!-- Kolom Kiri: Informasi Bon & Form Bayar -->
        <div class="dbt-col-stack">
            <div class="dbt-card">
                <h3 class="dbt-card-title">Informasi Pelanggan &amp; Bon</h3>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px;">
                    <div class="dbt-info-row">
                        <span style="color: #64748b;">Nama Pelanggan:</span>
                        <strong style="color: #1e293b; overflow-wrap: anywhere;">{{ $customerName }}</strong>
                    </div>
                    <div class="dbt-info-row">
                        <span style="color: #64748b;">No. Referensi Order:</span>
                        <strong style="color: #0284c7;">#{{ $orderId }}</strong>
                    </div>
                    <div class="dbt-info-row">
                        <span style="color: #64748b;">Status Utang:</span>
                        <span>
                            @if($statusVal === 'paid')
                                <span class="badge-status-paid">LUNAS</span>
                            @elseif($statusVal === 'partial')
                                <span class="badge-status-partial">DICICIL</span>
                            @else
                                <span class="badge-status-unpaid">BELUM LUNAS</span>
                            @endif
                        </span>
                    </div>
                    <div class="dbt-info-row">
                        <span style="color: #64748b;">Total Utang Awal:</span>
                        <strong style="color: #1e293b;">Rp {{ number_format($initialDebtVal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="dbt-info-row" style="border-top: 1px dashed #e2e8f0; padding-top: 8px; margin-top: 2px;">
                        <span style="font-weight: 700; color: #1e293b;">Sisa Utang Saat Ini:</span>
                        <strong style="font-size: 14.5px; color: #dc2626;">Rp {{ number_format($remainingVal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            @if($remainingInt > 0)
            <div class="dbt-card dbt-card--grow">
                <h3 class="dbt-card-title">Form Pembayaran Cicilan</h3>

                <form action="{{ route('debts.pay', data_get($debt, 'id')) }}" method="POST" id="payDebtForm" style="display: flex; flex-direction: column; justify-content: space-between; flex: 1; gap: 10px;">
                    @csrf
                    <div>
                        <label for="amountPaidInput" style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">
                            Masukkan Nominal Bayar (Rp)
                        </label>
                        <input type="number" id="amountPaidInput" name="amount_paid"
                            value="{{ old('amount_paid') }}"
                            min="1" max="{{ $remainingInt }}" step="1" required
                            oninput="updateRemainingPreview()"
                            placeholder="Contoh: 50000"
                            style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px; font-size: 13.5px; outline: none; background: #f8fafc; font-weight: 700; color: #1e293b; box-sizing: border-box;">

                        <div class="dbt-quick-row">
                            <button type="button" onclick="setQuickPay(0.25)" class="dbt-quick-btn">25%</button>
                            <button type="button" onclick="setQuickPay(0.5)" class="dbt-quick-btn">50%</button>
                            <button type="button" onclick="setQuickPay(1)" class="dbt-quick-btn">Lunasi Semua ({{ number_format($remainingInt, 0, ',', '.') }})</button>
                        </div>

                        <span style="font-size: 11px; color: #64748b; margin-top: 6px; display: block;">
                            Maksimal pembayaran: <strong>Rp {{ number_format($remainingInt, 0, ',', '.') }}</strong>
                        </span>
                    </div>

                    <div>
                        <div class="dbt-preview-box">
                            <span style="color: #64748b; font-weight: 600;">Perkiraan Sisa Setelah Bayar:</span>
                            <strong id="afterPayRemainingText" style="color: #1e293b; font-size: 12px;">
                                Rp {{ number_format($remainingInt, 0, ',', '.') }}
                            </strong>
                        </div>

                        <button type="submit"
                            style="width: 100%; padding: 11px; background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #fff; border: none; border-radius: 10px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.14);">
                            <i class="fa-solid fa-cash-register"></i> Proses Pembayaran Cicilan
                        </button>
                    </div>
                </form>
            </div>
            @else
            <div class="dbt-card dbt-card--grow" style="background: #dcfce7; border-color: #bbf7d0; text-align: center; justify-content: center; align-items: center;">
                <i class="fa-solid fa-circle-check" style="font-size: 32px; color: #15803d; margin-bottom: 8px;"></i>
                <h4 style="font-size: 14px; font-weight: 700; color: #15803d; margin: 0;">Bon Ini Sudah Lunas!</h4>
                <p style="font-size: 12px; color: #166534; margin: 4px 0 0 0;">Seluruh kewajiban pembayaran telah diselesaikan oleh pelanggan.</p>
            </div>
            @endif
        </div>

        <!-- Kolom Kanan: Rincian Produk & Riwayat Pembayaran -->
        <div class="dbt-col-stack">
            <div class="dbt-card dbt-card--grow">
                <h3 class="dbt-card-title">Rincian Barang (Order #{{ $orderId }})</h3>

                <div class="dbt-list-scroll">
                    @forelse(data_get($debt, 'order.orderItems', []) as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 8px 12px; background: #f8fafc; border-radius: 9px; font-size: 12px; flex-shrink: 0;">
                        <div style="min-width: 0;">
                            <strong style="color: #1e293b; overflow-wrap: anywhere;">{{ data_get($item, 'product.name') ?? 'Produk' }}</strong><br>
                            <span style="color: #64748b; font-size: 11px;">Qty: {{ data_get($item, 'quantity', 0) }} &times; Rp {{ number_format((float) data_get($item, 'price', 0), 0, ',', '.') }}</span>
                        </div>
                        <strong style="color: #1e293b; white-space: nowrap;">Rp {{ number_format((float) data_get($item, 'subtotal', 0), 0, ',', '.') }}</strong>
                    </div>
                    @empty
                    <p style="font-size: 12px; color: #64748b; text-align: center; padding: 12px; margin: 0;">Tidak ada rincian item barang.</p>
                    @endforelse
                </div>
            </div>

            <div class="dbt-card dbt-card--grow">
                <h3 class="dbt-card-title">Riwayat Cicilan Pembayaran</h3>

                <div class="dbt-list-scroll">
                    @forelse(data_get($debt, 'payments', []) as $payment)
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 9px 12px; background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 9px; font-size: 12px; flex-shrink: 0;">
                        <div style="min-width: 0;">
                            <span style="font-weight: 700; color: #15803d;">Pembayaran Berhasil</span><br>
                            <span style="color: #64748b; font-size: 11px;">{{ optional(data_get($payment, 'created_at'))->format('d/m/Y H:i') }}</span>
                        </div>
                        <strong style="color: #15803d; font-size: 13px; white-space: nowrap;">+ Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}</strong>
                    </div>
                    @empty
                    <p style="font-size: 12px; color: #64748b; text-align: center; padding: 14px; margin: 0;">Belum ada riwayat cicilan tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const dbtShowRoot = document.getElementById('debtShowRoot');
    const maxRemainingDebt = Number(dbtShowRoot?.getAttribute('data-remaining') || 0);
    let isMobileDbtSummaryOpen = false;

    function isMobileDbtViewport() {
        return window.innerWidth <= 768;
    }

    function applyDbtSummaryState() {
        const wrapper = document.getElementById('dbtSummaryWrapper');
        const btn = document.getElementById('toggleDbtSummaryBtn');
        const label = document.getElementById('toggleDbtSummaryLabel');
        const icon = document.getElementById('toggleDbtSummaryIcon');
        const collapsedBar = document.getElementById('dbtSummaryCollapsedBar');

        if (!isMobileDbtViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide Ringkasan';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileDbtSummaryOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileDbtSummaryOpen);
        btn?.classList.toggle('is-active', isMobileDbtSummaryOpen);
        btn?.setAttribute('aria-expanded', isMobileDbtSummaryOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileDbtSummaryOpen ? 'Hide Ringkasan' : 'Tampilkan Ringkasan';
        if (icon) icon.className = isMobileDbtSummaryOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-wallet';
    }

    function toggleDbtSummaryPanel() {
        if (!isMobileDbtViewport()) return;
        isMobileDbtSummaryOpen = !isMobileDbtSummaryOpen;
        applyDbtSummaryState();
    }

    function dismissDbtToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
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
        previewEl.style.color = sisa === 0 && paid > 0 ? '#15803d' : '#1e293b';
    }

    window.addEventListener('resize', function () {
        applyDbtSummaryState();
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyDbtSummaryState();
        updateRemainingPreview();
        const toasts = document.querySelectorAll('#dbtShowToastContainer .dbt-toast');
        toasts.forEach(t => {
            setTimeout(() => dismissDbtToast(t), 4800);
        });
    });
</script>
@endsection