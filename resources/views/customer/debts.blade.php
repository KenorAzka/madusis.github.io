@extends('layouts.customer')

@section('title', 'Utang & Riwayat Cicilan - MADUSIS')

@section('styles')
<style>
    .debts-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .debts-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .debts-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--ink-primary);
        margin-bottom: 4px;
    }

    .debts-subtitle {
        font-size: 12.5px;
        color: var(--ink-muted);
    }

    /* Ringkasan Saldo Utang */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .summary-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 16px 18px;
        box-shadow: var(--shadow-sm);
    }

    .summary-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--ink-muted);
        display: block;
        margin-bottom: 6px;
    }

    .summary-value {
        font-size: 17px;
        font-weight: 800;
        color: var(--ink-primary);
    }

    .summary-value.paid {
        color: var(--success);
    }

    .summary-value.remaining {
        color: var(--danger);
    }

    /* Daftar Kartu Utang */
    .debts-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
    }

    .debt-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .debt-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .debt-order-id {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink-primary);
    }

    .debt-date {
        font-size: 11.5px;
        color: var(--ink-muted);
        margin-top: 2px;
    }

    .debt-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 999px;
        white-space: nowrap;
        letter-spacing: 0.3px;
    }

    .debt-badge-paid {
        background: var(--success-soft);
        color: var(--success);
    }

    .debt-badge-partial {
        background: var(--accent-soft);
        color: var(--accent-dark);
    }

    .debt-badge-unpaid {
        background: var(--danger-soft);
        color: var(--danger);
    }

    .debt-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        background: var(--surface-muted);
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 13px 15px;
    }

    .metric-item .m-label {
        font-size: 11px;
        color: var(--ink-muted);
        display: block;
        margin-bottom: 3px;
    }

    .metric-item .m-val {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink-primary);
    }

    .metric-item .m-val.paid {
        color: var(--success);
    }

    .metric-item .m-val.remaining {
        color: var(--danger);
        font-size: 14.5px;
    }

    /* Riwayat Pembayaran / Cicilan */
    .installment-section {
        border-top: 1px dashed #e2e8f0;
        padding-top: 14px;
    }

    .installment-title {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--ink-primary);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .installment-title i {
        color: var(--accent);
    }

    .installment-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .installment-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 12px;
    }

    .installment-meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .installment-date {
        font-weight: 600;
        color: var(--ink-primary);
    }

    .installment-note {
        font-size: 11px;
        color: var(--ink-muted);
    }

    .installment-amount {
        font-weight: 700;
        color: var(--success);
        white-space: nowrap;
    }

    .installment-empty {
        font-size: 12px;
        color: var(--ink-muted);
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        text-align: center;
    }

    .empty-debts {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 46px 20px;
        text-align: center;
        color: var(--ink-muted);
    }

    .empty-debts i {
        font-size: 36px;
        color: #cbd5e1;
        margin-bottom: 10px;
        display: block;
    }

    @media (max-width: 768px) {
        .debts-page {
            gap: 14px;
        }

        .debts-title {
            font-size: 17px;
        }

        .summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .summary-card {
            padding: 13px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-label {
            margin-bottom: 0;
        }

        .summary-value {
            font-size: 15px;
        }

        .debt-card {
            padding: 15px;
            gap: 13px;
        }

        .debt-metrics {
            grid-template-columns: 1fr;
            gap: 10px;
            padding: 11px 12px;
        }

        .metric-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .metric-item .m-label {
            margin-bottom: 0;
        }

        .installment-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
    }
</style>
@endsection

@section('content')
<div class="debts-page">
    <div class="debts-header">
        <div>
            <h1 class="debts-title">Utang & Riwayat Cicilan Saya</h1>
            <p class="debts-subtitle">Informasi tagihan bon serta riwayat pembayaran cicilan yang tercatat di sistem.</p>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <span class="summary-label">Total Bon Awal</span>
            <span class="summary-value">Rp {{ number_format($totalInitialDebt ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Sudah Dibayar</span>
            <span class="summary-value paid">Rp {{ number_format($totalPaidDebt ?? 0, 0, ',', '.') }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Sisa Utang</span>
            <span class="summary-value remaining">Rp {{ number_format($totalRemainingDebt ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="debts-list">
        @forelse($debts as $debt)
            @php
                $remaining = max(0, (float) $debt->remaining_debt);
                $initial = (float) $debt->total_debt;
                $paidAmount = max(0, $initial - $remaining);

                $isPaid = $remaining <= 0 || $debt->status === 'paid';
                $isPartial = !$isPaid && ($debt->status === 'partial' || $paidAmount > 0);

                $badgeClass = $isPaid ? 'debt-badge-paid' : ($isPartial ? 'debt-badge-partial' : 'debt-badge-unpaid');
                $statusText = $isPaid ? 'LUNAS' : ($isPartial ? 'DICICIL' : 'BELUM LUNAS');

                $payments = $debt->payments ?? collect();
            @endphp

            <article class="debt-card">
                <div class="debt-card-top">
                    <div>
                        <div class="debt-order-id">Transaksi #{{ $debt->order_id }}</div>
                        <div class="debt-date">
                            Dicatat: {{ optional($debt->created_at)->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                    <span class="debt-badge {{ $badgeClass }}">{{ $statusText }}</span>
                </div>

                <div class="debt-metrics">
                    <div class="metric-item">
                        <span class="m-label">Total Bon Awal</span>
                        <span class="m-val">Rp {{ number_format($initial, 0, ',', '.') }}</span>
                    </div>
                    <div class="metric-item">
                        <span class="m-label">Total Terbayar</span>
                        <span class="m-val paid">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="metric-item">
                        <span class="m-label">Sisa Utang</span>
                        <span class="m-val remaining">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="installment-section">
                    <div class="installment-title">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Riwayat Pembayaran / Cicilan ({{ $payments->count() }})</span>
                    </div>

                    @if($payments->count() > 0)
                        <div class="installment-list">
                            @foreach($payments as $pay)
                                @php
                                    $payNominal = $pay->amount ?? $pay->paid_amount ?? 0;
                                    $payDate = $pay->paid_at ?? $pay->created_at ?? null;
                                @endphp
                                <div class="installment-row">
                                    <div class="installment-meta">
                                        <span class="installment-date">
                                            {{ $payDate ? \Carbon\Carbon::parse($payDate)->format('d M Y, H:i') . ' WIB' : '-' }}
                                        </span>
                                        @if(!empty($pay->note))
                                            <span class="installment-note">{{ $pay->note }}</span>
                                        @endif
                                    </div>
                                    <span class="installment-amount">+ Rp {{ number_format($payNominal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="installment-empty">
                            Belum ada riwayat pembayaran atau cicilan yang tercatat untuk bon ini.
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty-debts">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                Belum ada catatan utang atau riwayat cicilan saat ini.
            </div>
        @endforelse
    </div>
</div>
@endsection