@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .owner-reports-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 18px 24px 22px;
        overflow-y: auto;
        overflow-x: hidden;
        background: #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
        -webkit-overflow-scrolling: touch;
    }
    .owner-reports-wrap::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .owner-reports-wrap::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .owner-reports-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .owner-reports-wrap::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        flex-shrink: 0;
    }
    .reports-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .rep-kpi-toggle-btn {
        display: none;
    }
    .rep-kpi-collapsed-bar {
        display: none;
    }

    .reports-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        min-width: 0;
        box-sizing: border-box;
        flex-shrink: 0;
    }

    /* KPI Strip Bergaya Gradien */
    .rep-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 960px) {
        .kpi-showcase-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 8px;
        }
    }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        padding: 15px 18px;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 106px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-gradient-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.16);
    }
    .kpi-grad-indigo {
        background: linear-gradient(135deg, #5b6cf9 0%, #4653e5 100%);
    }
    .kpi-grad-emerald {
        background: linear-gradient(135deg, #0ea57e 0%, #047857 100%);
    }
    .kpi-grad-amber {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    .kpi-card-top {
        display: flex;
        align-items: center;
        gap: 9px;
        position: relative;
        z-index: 2;
    }
    .kpi-mini-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-card-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
    }
    .kpi-card-value {
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
        margin: 8px 0 4px 0;
        position: relative;
        z-index: 2;
        letter-spacing: -0.3px;
        word-break: break-word;
    }
    .kpi-card-sub {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.9);
        position: relative;
        z-index: 2;
    }
    .kpi-watermark-icon {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 74px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    .reports-breakdown-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        flex-shrink: 0;
    }
    @media (max-width: 960px) {
        .reports-breakdown-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 540px) {
        .reports-breakdown-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    .breakdown-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 14px;
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    /* Filter Controls */
    .rep-filter-controls {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .rep-desktop-filters {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .rep-mobile-dropdown-wrap {
        display: none;
    }
    .rep-input,
    .rep-select {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 12px;
        color: #1e293b;
        outline: none;
        background: #f8fafc;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .rep-input:focus,
    .rep-select:focus {
        border-color: #1c2a3a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(28, 42, 58, 0.08);
    }

    /* Kop & Footer Khusus Cetak */
    .print-report-kop {
        display: none;
    }
    .print-report-signoff {
        display: none;
    }

    .badge-status-paid {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #dcfce7;
        color: #15803d;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-status-unpaid {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #fee2e2;
        color: #dc2626;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-status-void {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-payment-cicilan {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #e0f2fe;
        color: #0369a1;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-method {
        text-transform: uppercase;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #1e293b;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-cashier-cell {
        font-size: 11px;
        font-weight: 600;
        color: #1e293b;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 3px 8px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .btn-receipt-sm {
        background: rgba(28, 42, 58, 0.06);
        color: #1c2a3a;
        border: 1px solid rgba(28, 42, 58, 0.25);
        font-size: 11px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 7px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .btn-receipt-sm:hover {
        background: rgba(28, 42, 58, 0.12);
    }

    /* Table Scroll & Custom Scrollbar */
    .rep-table-scroll {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 380px;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }
    .custom-scroll {
        max-height: 360px;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }
    .rep-table-scroll::-webkit-scrollbar,
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .rep-table-scroll::-webkit-scrollbar-track,
    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .rep-table-scroll::-webkit-scrollbar-thumb,
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .rep-table-scroll::-webkit-scrollbar-thumb:hover,
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Mobile Card Lists (<= 640px) */
    .rep-mobile-list {
        display: none;
    }
    .rep-mobile-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex-shrink: 0;
    }
    .rep-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
    }
    .rep-mobile-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 8px;
        min-width: 0;
    }
    .rep-mobile-meta-item {
        display: flex;
        flex-direction: column;
        gap: 1px;
        min-width: 0;
    }
    .rep-mobile-meta-label {
        font-size: 9px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
    }
    .rep-mobile-meta-val {
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }
    .rep-mobile-items {
        font-size: 11px;
        color: #334155;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 10px;
    }

    /* Modal Struk Digital */
    .report-receipt-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }
    .report-receipt-card {
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 45px rgba(28, 42, 58, 0.25);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }
    .report-receipt-body {
        padding: 18px 20px;
        overflow-y: auto;
        color: #1e293b;
    }
    .report-receipt-divider {
        border-top: 1px dashed #cbd5e1;
        margin: 12px 0;
    }
    .row-order-void {
        opacity: 0.72;
        background: #fffafa;
    }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol Hide/Show KPI muncul */
    @media (max-width: 768px) {
        .owner-reports-wrap {
            padding: 10px 10px 16px;
            gap: 8px;
        }
        .rep-kpi-toggle-btn {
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
        .rep-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .rep-kpi-collapsed-bar {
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
        .rep-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .rep-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }
        .rep-quick-chip {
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
        .rep-quick-chip strong {
            color: #0f172a;
            font-weight: 700;
        }

        .rep-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -8px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .rep-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .rep-kpi-inner {
            overflow: hidden;
        }

        .reports-card {
            padding: 12px 14px;
            border-radius: 12px;
        }
    }

    /* Khusus Mobile (<= 640px): Sembunyikan filter desktop, tampilkan dropdown scrollable mobile & kartu list */
    @media (max-width: 640px) {
        .reports-header > div:first-child {
            width: 100%;
        }
        .reports-header-actions {
            width: 100%;
        }
        .rep-kpi-toggle-btn,
        .reports-header-actions button {
            flex: 1 1 130px;
        }

        .rep-desktop-filters {
            display: none;
        }
        .rep-mobile-dropdown-wrap {
            position: relative;
            display: block;
            width: 100%;
            min-width: 0;
        }
        .rep-mobile-dd-trigger {
            width: 100%;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            cursor: pointer;
            box-sizing: border-box;
        }
        .rep-mobile-dd-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 90;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            max-height: 240px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            padding: 4px 0;
        }
        .rep-mobile-dd-menu.is-open {
            display: block;
        }
        .rep-mobile-dd-group {
            padding: 5px 10px 3px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .rep-mobile-dd-group:first-child {
            border-top: none;
        }
        .rep-mobile-dd-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            padding: 7px 12px;
            font-size: 11.5px;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .rep-mobile-dd-item:hover,
        .rep-mobile-dd-item.is-selected {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
        }
        .rep-mobile-dd-dates {
            padding: 8px 10px 10px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .rep-table-scroll,
        .custom-scroll {
            display: none;
        }
        .rep-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 360px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 2px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            -webkit-overflow-scrolling: touch;
        }
    }

    /* Struktur Cetak Laporan Terstandar */
    @media print {
        @page {
            size: A4 portrait;
            margin: 14mm 12mm;
        }
        body {
            background: #ffffff !important;
            color: #0f172a !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body * {
            visibility: hidden !important;
        }
        body.printing-receipt #reportReceiptPrintArea,
        body.printing-receipt #reportReceiptPrintArea * {
            visibility: visible !important;
        }
        body.printing-receipt #reportReceiptPrintArea {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 12px !important;
            background: #ffffff !important;
        }
        body:not(.printing-receipt) .owner-reports-wrap,
        body:not(.printing-receipt) .owner-reports-wrap * {
            visibility: visible !important;
        }
        body:not(.printing-receipt) .owner-reports-wrap {
            position: static !important;
            width: 100% !important;
            height: auto !important;
            overflow: visible !important;
            padding: 0 !important;
            background: #ffffff !important;
        }
        body:not(.printing-receipt) .reports-header,
        body:not(.printing-receipt) .rep-kpi-collapsed-bar,
        body:not(.printing-receipt) .rep-mobile-list {
            display: none !important;
        }
        body:not(.printing-receipt) .rep-kpi-wrapper {
            display: block !important;
            opacity: 1 !important;
            margin-top: 0 !important;
            pointer-events: auto !important;
        }
        body:not(.printing-receipt) .rep-table-scroll,
        body:not(.printing-receipt) .custom-scroll {
            display: block !important;
            max-height: none !important;
            overflow: visible !important;
            border: none !important;
        }
        body:not(.printing-receipt) .print-report-kop {
            display: block !important;
            border-bottom: 2px solid #1c2a3a;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        body:not(.printing-receipt) .print-report-signoff {
            display: flex !important;
            justify-content: flex-end;
            margin-top: 26px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .no-print {
            display: none !important;
        }
        .kpi-showcase-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 10px !important;
            margin-bottom: 12px !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .kpi-gradient-card {
            box-shadow: none !important;
            min-height: 92px !important;
            padding: 12px 14px !important;
            border-radius: 10px !important;
        }
        .kpi-card-value {
            font-size: 17px !important;
            margin: 6px 0 4px 0 !important;
        }
        .reports-breakdown-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .reports-card,
        .breakdown-pill {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 12px 14px !important;
            margin-bottom: 14px !important;
        }
        .reports-card h4 {
            page-break-after: avoid;
            break-after: avoid;
        }
        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        thead {
            display: table-header-group !important;
        }
        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        th, td {
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 7px 8px !important;
            font-size: 11px !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $selectedMethod = (string) request('payment_method', '');
    $selectedStatus = (string) request('status', '');
    $ordersCollection = collect(is_object($allOrders ?? null) && method_exists($allOrders, 'items') ? $allOrders->items() : ($allOrders ?? []));

    $filteredOrders = $ordersCollection->filter(function ($o) use ($selectedMethod, $selectedStatus) {
        if (!is_object($o) && !is_array($o)) {
            return false;
        }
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

    $methodLabels = [
        ''     => 'Semua Metode',
        'cash' => 'CASH',
        'qris' => 'QRIS',
        'debt' => 'DEBT (BON)',
    ];
    $statusLabels = [
        ''          => 'Semua Status',
        'paid'      => 'PAID (LUNAS)',
        'unpaid'    => 'UNPAID',
        'cancelled' => 'CANCELLED (VOID)',
    ];

    $receiptPayload = $filteredOrders->mapWithKeys(function ($ord) {
        $ordId = data_get($ord, 'id');
        $createdAt = data_get($ord, 'created_at');
        $timeStr = '-';
        if ($createdAt instanceof \DateTimeInterface) {
            $timeStr = $createdAt->format('d/m/Y H:i:s') . ' WIB';
        } elseif (!empty($createdAt)) {
            try {
                $timeStr = \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y H:i:s') . ' WIB';
            } catch (\Throwable $e) {
                $timeStr = (string) $createdAt;
            }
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
                    return [
                        'name' => data_get($it, 'product.name') ?? 'Produk',
                        'quantity' => $qty,
                        'price' => $price,
                        'subtotal' => $sub > 0 ? $sub : ($price * $qty),
                    ];
                })->values()->all(),
            ],
        ];
    })->all();
@endphp

<div class="owner-reports-wrap">
    <!-- Kop Resmi Khusus Cetak -->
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

    <!-- Header Page -->
    <div class="reports-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Laporan Keuangan &amp; Audit Utang</h2>
            <p style="font-size: 11.5px; color: #64748b; margin: 3px 0 0 0;">
                Audit riwayat transaksi penjualan, kasir bertugas, metode pembayaran, dan aktivitas pelunasan bon
                @if(!empty($startDate) || !empty($endDate))
                    &bull; Periode: <strong>{{ ($startDate ?? '') ?: 'Awal' }}</strong> s/d <strong>{{ ($endDate ?? '') ?: 'Sekarang' }}</strong>
                @endif
            </p>
        </div>
        <div class="reports-header-actions no-print">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="rep-kpi-toggle-btn" id="toggleRepKpiBtn" onclick="toggleRepKpiPanel()" aria-expanded="false" aria-controls="repKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleRepKpiIcon"></i>
                <span id="toggleRepKpiLabel">Tampilkan KPI</span>
            </button>

            <button type="button" onclick="printFullReport()"
                style="background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%); color: #fff; border: none; padding: 10px 16px; border-radius: 10px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px; white-space: nowrap; box-shadow: 0 4px 12px rgba(28, 42, 58, 0.14);">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="rep-kpi-collapsed-bar no-print" id="repKpiCollapsedBar">
        <div class="rep-quick-stats">
            <span class="rep-quick-chip">
                <i class="fa-solid fa-receipt" style="color: #4653e5;"></i>
                Trx: <strong>{{ (int) ($totalReportTransactions ?? 0) }}</strong>
            </span>
            <span class="rep-quick-chip">
                <i class="fa-solid fa-coins" style="color: #047857;"></i>
                Omzet: <strong>Rp {{ number_format((float) ($totalReportOmzet ?? 0), 0, ',', '.') }}</strong>
            </span>
            <span class="rep-quick-chip">
                <i class="fa-solid fa-wallet" style="color: #d97706;"></i>
                Bon: <strong>Rp {{ number_format((float) ($totalReportDebt ?? 0), 0, ',', '.') }}</strong>
            </span>
        </div>
        <span style="font-size: 10px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="rep-kpi-wrapper" id="repKpiWrapper">
        <div class="rep-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-receipt"></i></span>
                        <span class="kpi-card-label">Total Transaksi</span>
                    </div>
                    <div class="kpi-card-value">{{ (int) ($totalReportTransactions ?? 0) }} Aktivitas</div>
                    <div class="kpi-card-sub">Akumulasi catatan periode ini</div>
                    <i class="fa-solid fa-receipt kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-coins"></i></span>
                        <span class="kpi-card-label">Total Omzet Masuk</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format((float) ($totalReportOmzet ?? 0), 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">&#8599; Pendapatan bersih tercatat</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-wallet"></i></span>
                        <span class="kpi-card-label">Sisa Utang Aktif</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format((float) ($totalReportDebt ?? 0), 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Piutang pelanggan berjalan</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="reports-card no-print">
        <form method="GET" action="{{ route('owner.reports') }}" id="repFilterForm" class="rep-filter-controls">
            <div style="flex: 1; min-width: 190px;">
                <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Cari ID / Pelanggan / Kasir / Metode</label>
                <input type="text" name="search" id="repSearchInput" value="{{ $search ?? '' }}" placeholder="Ketik kata kunci..."
                    class="rep-input" style="width: 100%;">
            </div>

            <!-- Filter Desktop -->
            <div class="rep-desktop-filters">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Dari Tanggal</label>
                    <input type="date" name="start_date" id="repStartDesktop" value="{{ $startDate ?? '' }}" class="rep-select">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="repEndDesktop" value="{{ $endDate ?? '' }}" class="rep-select">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Metode Bayar</label>
                    <select name="payment_method" id="repMethodSelect" class="rep-select">
                        @foreach($methodLabels as $mKey => $mLabel)
                            <option value="{{ $mKey }}" {{ $selectedMethod === $mKey ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Status Order</label>
                    <select name="status" id="repStatusSelect" class="rep-select">
                        @foreach($statusLabels as $sKey => $sLabel)
                            <option value="{{ $sKey }}" {{ $selectedStatus === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Dropdown Scrollable Khusus Mobile (<= 640px) -->
            <div class="rep-mobile-dropdown-wrap" id="repMobileDropdownWrap">
                <label style="display: block; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px;">Filter Metode, Status &amp; Tanggal</label>
                <button type="button" class="rep-mobile-dd-trigger" id="repMobileDdTrigger" onclick="toggleRepMobileDropdown(event)" aria-expanded="false">
                    <span id="repMobileDdLabel">
                        {{ $methodLabels[$selectedMethod] ?? 'Semua Metode' }} &bull; {{ $statusLabels[$selectedStatus] ?? 'Semua Status' }}
                    </span>
                    <i class="fa-solid fa-chevron-down" id="repMobileDdChevron" style="font-size: 10px; color: #64748b;"></i>
                </button>
                <div class="rep-mobile-dd-menu" id="repMobileDdMenu" role="listbox">
                    <div class="rep-mobile-dd-group">Metode Pembayaran</div>
                    @foreach($methodLabels as $mKey => $mLabel)
                        <button type="button"
                            class="rep-mobile-dd-item rep-dd-method {{ $selectedMethod === $mKey ? 'is-selected' : '' }}"
                            data-method="{{ $mKey }}"
                            onclick="selectRepMobileMethod(this)">
                            <span>{{ $mLabel }}</span>
                        </button>
                    @endforeach

                    <div class="rep-mobile-dd-group">Status Order</div>
                    @foreach($statusLabels as $sKey => $sLabel)
                        <button type="button"
                            class="rep-mobile-dd-item rep-dd-status {{ $selectedStatus === $sKey ? 'is-selected' : '' }}"
                            data-status="{{ $sKey }}"
                            onclick="selectRepMobileStatus(this)">
                            <span>{{ $sLabel }}</span>
                        </button>
                    @endforeach

                    <div class="rep-mobile-dd-dates">
                        <div>
                            <label for="repStartMobile" style="display: block; font-size: 10px; font-weight: 700; color: #475569; text-transform: uppercase;">Dari Tanggal</label>
                            <input type="date" id="repStartMobile" value="{{ $startDate ?? '' }}" class="rep-input" style="width: 100%; padding: 6px 10px; font-size: 11.5px;" onchange="syncRepDatesFromMobile()">
                        </div>
                        <div>
                            <label for="repEndMobile" style="display: block; font-size: 10px; font-weight: 700; color: #475569; text-transform: uppercase;">Sampai Tanggal</label>
                            <input type="date" id="repEndMobile" value="{{ $endDate ?? '' }}" class="rep-input" style="width: 100%; padding: 6px 10px; font-size: 11.5px;" onchange="syncRepDatesFromMobile()">
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="submit"
                    style="background: #0284c7; color: #fff; border: none; padding: 8px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                <a href="{{ route('owner.reports') }}"
                    style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 8px 14px; border-radius: 9px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center;">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Breakdown Metode Pembayaran & Cicilan (Halaman Aktif) -->
    <div class="reports-breakdown-grid">
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #15803d;">PENJUALAN CASH (HALAMAN INI)</span>
            <strong style="font-size: 14px; color: #1e293b;">Rp {{ number_format($sumCash, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #0284c7;">PENJUALAN QRIS (HALAMAN INI)</span>
            <strong style="font-size: 14px; color: #1e293b;">Rp {{ number_format($sumQris, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #dc2626;">TRANSAKSI BON / DEBT (HALAMAN INI)</span>
            <strong style="font-size: 14px; color: #1e293b;">Rp {{ number_format($sumDebt, 0, ',', '.') }}</strong>
        </div>
        <div class="breakdown-pill">
            <span style="font-size: 10px; font-weight: 700; color: #0369a1;">PEMBAYARAN CICILAN UTANG</span>
            <strong style="font-size: 14px; color: #15803d;">+ Rp {{ number_format($sumCicilan, 0, ',', '.') }}</strong>
        </div>
    </div>

    <!-- Tabel 1: Transaksi Penjualan Utama -->
    <div class="reports-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
            <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0;">1. Riwayat Penjualan POS</h4>
            <span style="font-size: 11px; color: #64748b;">{{ $filteredOrders->count() }} data ditampilkan</span>
        </div>

        <div class="rep-table-scroll">
            <table style="width: 100%; min-width: 780px; border-collapse: collapse; font-size: 12px;">
                <thead>
                    <tr style="background: #f1f5f9; text-align: left; color: #475569; position: sticky; top: 0; z-index: 5;">
                        <th style="padding: 10px;">ID / Waktu</th>
                        <th style="padding: 10px;">Pelanggan</th>
                        <th style="padding: 10px;">Kasir Bertugas</th>
                        <th style="padding: 10px;">Item Dibeli</th>
                        <th style="padding: 10px;">Metode &amp; Pembayaran</th>
                        <th style="padding: 10px;">Status</th>
                        <th style="padding: 10px; text-align: right;">Total Transaksi</th>
                        <th style="padding: 10px; text-align: center;" class="no-print">Aksi</th>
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
                        if ($ordCreatedAt instanceof \DateTimeInterface) {
                            $ordTimeShort = $ordCreatedAt->format('d/m/Y H:i');
                        } elseif (!empty($ordCreatedAt)) {
                            try {
                                $ordTimeShort = \Illuminate\Support\Carbon::parse($ordCreatedAt)->format('d/m/Y H:i');
                            } catch (\Throwable $e) {
                                $ordTimeShort = (string) $ordCreatedAt;
                            }
                        }
                        $paidAmt = (float) data_get($ord, 'paid_amount', 0);
                        $changeAmt = (float) data_get($ord, 'change_amount', 0);
                        $totalAmt = (float) data_get($ord, 'total_amount', 0);
                    @endphp
                    <tr @class(['row-order-void' => $ordStatus === 'cancelled']) style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; white-space: nowrap;">
                            <strong>#{{ $ordId }}</strong><br>
                            <span style="font-size: 10px; color: #64748b;">{{ $ordTimeShort }}</span>
                        </td>
                        <td style="padding: 10px; font-weight: 600; color: #1e293b; white-space: nowrap;">{{ data_get($ord, 'user.name') ?? 'Umum' }}</td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <span class="badge-cashier-cell">
                                <i class="fa-solid fa-user-tie" style="color: #0284c7;"></i>
                                {{ data_get($ord, 'cashier.name') ?? 'Kasir' }}
                            </span>
                        </td>
                        <td style="padding: 10px;">
                            <ul style="padding-left: 15px; margin: 0; font-size: 11px; color: #475569;">
                                @foreach(data_get($ord, 'orderItems', []) as $item)
                                    <li>
                                        {{ data_get($item, 'product.name') ?? 'Produk' }} (x{{ data_get($item, 'quantity', 0) }})
                                        @if(!is_null(data_get($item, 'subtotal')))
                                            &mdash; <strong>Rp {{ number_format((float) data_get($item, 'subtotal', 0), 0, ',', '.') }}</strong>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td style="padding: 10px;">
                            <span class="badge-method">{{ $ordMethod }}</span>
                            @if($ordMethod === 'cash')
                                <div style="font-size: 10px; color: #64748b; margin-top: 4px;">
                                    Diterima: <strong>Rp {{ number_format($paidAmt, 0, ',', '.') }}</strong>
                                    @if($changeAmt > 0)
                                        <br>Kembalian: <span style="color: #15803d;">Rp {{ number_format($changeAmt, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            @elseif($ordMethod === 'debt' && $paidAmt > 0)
                                <div style="font-size: 10px; color: #0284c7; margin-top: 4px;">
                                    DP/Awal: <strong>Rp {{ number_format($paidAmt, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            @if($ordStatus === 'cancelled')
                                <span class="badge-status-void">CANCELLED (VOID)</span>
                            @elseif($ordStatus === 'paid')
                                <span class="badge-status-paid">PAID</span>
                            @else
                                <span class="badge-status-unpaid">{{ strtoupper($ordStatus) }}</span>
                            @endif
                        </td>
                        <td style="padding: 10px; text-align: right; font-weight: 800; color: #1e293b; white-space: nowrap;">
                            Rp {{ number_format($totalAmt, 0, ',', '.') }}
                        </td>
                        <td style="padding: 10px; text-align: center; white-space: nowrap;" class="no-print">
                            <button type="button" onclick="openReportReceipt('{{ $ordId }}')" class="btn-receipt-sm">
                                <i class="fa-solid fa-print"></i> Struk
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 24px; color: #64748b;">
                            Tidak ada data transaksi sesuai filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas Penjualan (HP <= 640px) -->
        <div class="rep-mobile-list">
            @forelse($filteredOrders as $ord)
            @php
                $ordId = data_get($ord, 'id');
                $ordStatus = (string) (data_get($ord, 'status') ?? 'unpaid');
                $ordMethod = (string) (data_get($ord, 'payment_method') ?? 'cash');
                $ordCreatedAt = data_get($ord, 'created_at');
                $ordTimeShort = '-';
                if ($ordCreatedAt instanceof \DateTimeInterface) {
                    $ordTimeShort = $ordCreatedAt->format('d/m/Y H:i');
                } elseif (!empty($ordCreatedAt)) {
                    try {
                        $ordTimeShort = \Illuminate\Support\Carbon::parse($ordCreatedAt)->format('d/m/Y H:i');
                    } catch (\Throwable $e) {
                        $ordTimeShort = (string) $ordCreatedAt;
                    }
                }
                $totalAmt = (float) data_get($ord, 'total_amount', 0);
            @endphp
            <div class="rep-mobile-card {{ $ordStatus === 'cancelled' ? 'row-order-void' : '' }}">
                <div class="rep-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12px; font-weight: 800; color: #0f172a;">
                            #{{ $ordId }} &bull; {{ data_get($ord, 'user.name') ?? 'Umum' }}
                        </div>
                        <div style="font-size: 10px; color: #64748b;">
                            {{ $ordTimeShort }} &bull; Kasir: <strong>{{ data_get($ord, 'cashier.name') ?? 'Kasir' }}</strong>
                        </div>
                    </div>
                    @if($ordStatus === 'cancelled')
                        <span class="badge-status-void">VOID</span>
                    @elseif($ordStatus === 'paid')
                        <span class="badge-status-paid">PAID</span>
                    @else
                        <span class="badge-status-unpaid">{{ strtoupper($ordStatus) }}</span>
                    @endif
                </div>

                <div class="rep-mobile-meta">
                    <div class="rep-mobile-meta-item">
                        <span class="rep-mobile-meta-label">Metode</span>
                        <span class="rep-mobile-meta-val" style="text-transform: uppercase;">{{ $ordMethod }}</span>
                    </div>
                    <div class="rep-mobile-meta-item">
                        <span class="rep-mobile-meta-label">Total</span>
                        <span class="rep-mobile-meta-val">Rp {{ number_format($totalAmt, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="rep-mobile-items">
                    @foreach(data_get($ord, 'orderItems', []) as $item)
                        <div>&bull; {{ data_get($item, 'product.name') ?? 'Produk' }} (x{{ data_get($item, 'quantity', 0) }})</div>
                    @endforeach
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="button" onclick="openReportReceipt('{{ $ordId }}')" class="btn-receipt-sm">
                        <i class="fa-solid fa-print"></i> Lihat Struk
                    </button>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 20px; color: #64748b; font-size: 12px;">
                Tidak ada data transaksi sesuai filter.
            </div>
            @endforelse
        </div>

        <!-- Paginasi -->
        @if(is_object($allOrders ?? null) && method_exists($allOrders, 'total'))
        <div class="no-print" style="margin-top: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 12px; color: #64748b;">
            <div>
                Menampilkan <strong>{{ $allOrders->firstItem() ?? 0 }}</strong> - <strong>{{ $allOrders->lastItem() ?? 0 }}</strong> dari <strong>{{ $allOrders->total() }}</strong> transaksi
            </div>
            <div style="display: flex; gap: 6px;">
                @if ($allOrders->onFirstPage())
                    <span style="padding: 5px 11px; background: #f1f5f9; color: #94a3b8; border-radius: 6px; cursor: not-allowed;">&laquo; Prev</span>
                @else
                    <a href="{{ $allOrders->withQueryString()->previousPageUrl() }}" style="padding: 5px 11px; background: #fff; border: 1px solid #cbd5e1; color: #1e293b; text-decoration: none; border-radius: 6px; font-weight: 600;">&laquo; Prev</a>
                @endif
                @if ($allOrders->hasMorePages())
                    <a href="{{ $allOrders->withQueryString()->nextPageUrl() }}" style="padding: 5px 11px; background: #fff; border: 1px solid #cbd5e1; color: #1e293b; text-decoration: none; border-radius: 6px; font-weight: 600;">Next &raquo;</a>
                @else
                    <span style="padding: 5px 11px; background: #f1f5f9; color: #94a3b8; border-radius: 6px; cursor: not-allowed;">Next &raquo;</span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Tabel 2: Riwayat Pembayaran & Cicilan Utang -->
    <div class="reports-card" style="margin-bottom: 0; display: flex; flex-direction: column;">
        <h4 style="font-size: 14px; font-weight: 700; color: #1e293b; margin: 0 0 12px 0; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
            2. Log Pelunasan &amp; Pembayaran Cicilan Utang
        </h4>
        <div class="custom-scroll">
            <table style="width: 100%; min-width: 560px; border-collapse: collapse; font-size: 12px;">
                <thead>
                    <tr style="background: #f1f5f9; text-align: left; color: #475569; position: sticky; top: 0; z-index: 5;">
                        <th style="padding: 10px;">Waktu Pembayaran</th>
                        <th style="padding: 10px;">Nama Pelanggan</th>
                        <th style="padding: 10px;">Nominal Dibayar</th>
                        <th style="padding: 10px;">Sisa Utang Terakhir</th>
                        <th style="padding: 10px;">Status Bon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentsCollection as $payment)
                    @php
                        $pDate = data_get($payment, 'created_at');
                        $pDateStr = '-';
                        if ($pDate instanceof \DateTimeInterface) {
                            $pDateStr = $pDate->format('d/m/Y H:i');
                        } elseif (!empty($pDate)) {
                            try {
                                $pDateStr = \Illuminate\Support\Carbon::parse($pDate)->format('d/m/Y H:i');
                            } catch (\Throwable $e) {
                                $pDateStr = (string) $pDate;
                            }
                        }
                        $remDebt = (float) data_get($payment, 'debt.remaining_debt', 0);
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; font-weight: 600; color: #64748b; white-space: nowrap;">
                            {{ $pDateStr }}
                        </td>
                        <td style="padding: 10px; font-weight: 700; color: #1e293b;">
                            {{ data_get($payment, 'debt.customer.name') ?? 'Pelanggan' }}
                        </td>
                        <td style="padding: 10px; font-weight: 700; color: #15803d; white-space: nowrap;">
                            + Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}
                        </td>
                        <td style="padding: 10px; font-weight: 600; color: #dc2626; white-space: nowrap;">
                            Rp {{ number_format($remDebt, 0, ',', '.') }}
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <span class="{{ $remDebt <= 0 ? 'badge-status-paid' : 'badge-payment-cicilan' }}">
                                {{ $remDebt <= 0 ? 'LUNAS' : 'DICICIL' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">
                            Belum ada riwayat pembayaran cicilan utang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas Cicilan (HP <= 640px) -->
        <div class="rep-mobile-list">
            @forelse($paymentsCollection as $payment)
            @php
                $pDate = data_get($payment, 'created_at');
                $pDateStr = '-';
                if ($pDate instanceof \DateTimeInterface) {
                    $pDateStr = $pDate->format('d/m/Y H:i');
                } elseif (!empty($pDate)) {
                    try {
                        $pDateStr = \Illuminate\Support\Carbon::parse($pDate)->format('d/m/Y H:i');
                    } catch (\Throwable $e) {
                        $pDateStr = (string) $pDate;
                    }
                }
                $remDebt = (float) data_get($payment, 'debt.remaining_debt', 0);
            @endphp
            <div class="rep-mobile-card">
                <div class="rep-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">
                            {{ data_get($payment, 'debt.customer.name') ?? 'Pelanggan' }}
                        </div>
                        <div style="font-size: 10px; color: #64748b;">{{ $pDateStr }}</div>
                    </div>
                    <span class="{{ $remDebt <= 0 ? 'badge-status-paid' : 'badge-payment-cicilan' }}">
                        {{ $remDebt <= 0 ? 'LUNAS' : 'DICICIL' }}
                    </span>
                </div>
                <div class="rep-mobile-meta">
                    <div class="rep-mobile-meta-item">
                        <span class="rep-mobile-meta-label">Dibayar</span>
                        <span class="rep-mobile-meta-val" style="color: #15803d;">+ Rp {{ number_format((float) data_get($payment, 'amount_paid', 0), 0, ',', '.') }}</span>
                    </div>
                    <div class="rep-mobile-meta-item">
                        <span class="rep-mobile-meta-label">Sisa Bon</span>
                        <span class="rep-mobile-meta-val" style="color: #dc2626;">Rp {{ number_format($remDebt, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 20px; color: #64748b; font-size: 12px;">
                Belum ada riwayat pembayaran cicilan utang.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Blok Pengesahan Khusus Cetak -->
    <div class="print-report-signoff">
        <div style="width: 210px; text-align: center; font-size: 11px; color: #1e293b;">
            <div>Mengetahui,</div>
            <div style="font-weight: 700; margin-top: 2px;">Owner Madusis</div>
            <div style="height: 52px;"></div>
            <div style="border-top: 1px solid #475569; padding-top: 4px; font-weight: 700;">
                {{ auth()->user()->name ?? '________________________' }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<div id="reportReceiptModal" class="report-receipt-backdrop" data-orders="{{ json_encode($receiptPayload) }}">
    <div class="report-receipt-card">
        <div class="no-print" style="background: #1c2a3a; color: #ffffff; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-file-invoice"></i>
                <span style="font-size: 13px; font-weight: 700;">Invoice &amp; Struk Digital</span>
            </div>
            <button type="button" onclick="closeReportReceipt()" style="background: none; border: none; color: #cbd5e1; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="reportReceiptPrintArea" class="report-receipt-body">
            <div style="text-align: center; margin-bottom: 10px;">
                <div style="font-size: 16px; font-weight: 800; color: #1c2a3a; letter-spacing: 0.5px;">MADUSIS</div>
                <div style="font-size: 11px; color: #64748b;">Salinan Struk Audit Transaksi</div>
                <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                    No. Order: <strong id="repRcptOrderId">-</strong>
                </div>
                <div style="font-size: 10px; color: #64748b;" id="repRcptOrderTime">-</div>
                <div id="repRcptVoidBadge" style="display: none; margin-top: 6px;">
                    <span class="badge-status-void">CANCELLED (VOID)</span>
                </div>
            </div>

            <div class="report-receipt-divider"></div>

            <div style="font-size: 11px; display: flex; flex-direction: column; gap: 4px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Kasir</span>
                    <strong style="color: #1e293b;" id="repRcptCashierName">-</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Pelanggan</span>
                    <strong style="color: #1e293b;" id="repRcptCustomerName">-</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Metode Bayar</span>
                    <strong style="color: #1c2a3a; text-transform: uppercase;" id="repRcptPaymentMethod">-</strong>
                </div>
            </div>

            <div class="report-receipt-divider"></div>
            <div id="repRcptItemsList" style="display: flex; flex-direction: column; gap: 8px;"></div>
            <div class="report-receipt-divider"></div>
            <div id="repRcptTotalsBox" style="font-size: 11px; display: flex; flex-direction: column; gap: 5px;"></div>
            <div class="report-receipt-divider"></div>

            <div style="text-align: center; font-size: 10px; color: #64748b;">
                Dokumen audit internal <strong>Madusis</strong>.
            </div>
        </div>

        <div class="no-print" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; gap: 10px;">
            <button type="button" onclick="closeReportReceipt()" style="flex: 1; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #ffffff; color: #1c2a3a; font-size: 12px; font-weight: 600; cursor: pointer;">
                Tutup
            </button>
            <button type="button" onclick="printSingleReceipt()" style="flex: 1.5; padding: 9px 12px; border-radius: 10px; border: none; background: #1c2a3a; color: #ffffff; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileRepKpiOpen = false;

    function isMobileRepViewport() {
        return window.innerWidth <= 768;
    }

    function applyRepKpiViewportState() {
        const wrapper = document.getElementById('repKpiWrapper');
        const btn = document.getElementById('toggleRepKpiBtn');
        const label = document.getElementById('toggleRepKpiLabel');
        const icon = document.getElementById('toggleRepKpiIcon');
        const collapsedBar = document.getElementById('repKpiCollapsedBar');

        if (!isMobileRepViewport()) {
            wrapper?.classList.remove('is-open');
            collapsedBar?.classList.add('is-hidden');
            btn?.classList.remove('is-active');
            btn?.setAttribute('aria-expanded', 'true');
            if (label) label.innerText = 'Hide KPI';
            if (icon) icon.className = 'fa-solid fa-eye-slash';
            return;
        }

        wrapper?.classList.toggle('is-open', isMobileRepKpiOpen);
        collapsedBar?.classList.toggle('is-hidden', isMobileRepKpiOpen);
        btn?.classList.toggle('is-active', isMobileRepKpiOpen);
        btn?.setAttribute('aria-expanded', isMobileRepKpiOpen ? 'true' : 'false');
        if (label) label.innerText = isMobileRepKpiOpen ? 'Hide KPI' : 'Tampilkan KPI';
        if (icon) icon.className = isMobileRepKpiOpen ? 'fa-solid fa-eye-slash' : 'fa-solid fa-chart-pie';
    }

    function toggleRepKpiPanel() {
        if (!isMobileRepViewport()) return;
        isMobileRepKpiOpen = !isMobileRepKpiOpen;
        applyRepKpiViewportState();
    }

    function updateRepMobileTriggerLabel() {
        const methodEl = document.getElementById('repMethodSelect');
        const statusEl = document.getElementById('repStatusSelect');
        const labelEl = document.getElementById('repMobileDdLabel');
        if (!methodEl || !statusEl || !labelEl) return;

        const mText = methodEl.options[methodEl.selectedIndex]?.text || 'Semua Metode';
        const sText = statusEl.options[statusEl.selectedIndex]?.text || 'Semua Status';
        labelEl.textContent = `${mText} • ${sText}`;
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
        if (chevron) {
            chevron.className = willOpen ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down';
        }
    }

    function closeRepMobileDropdown() {
        const menu = document.getElementById('repMobileDdMenu');
        const trigger = document.getElementById('repMobileDdTrigger');
        const chevron = document.getElementById('repMobileDdChevron');
        menu?.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.className = 'fa-solid fa-chevron-down';
    }

    function selectRepMobileMethod(btn) {
        const val = btn?.getAttribute('data-method') ?? '';
        const methodEl = document.getElementById('repMethodSelect');
        if (methodEl) methodEl.value = val;
        document.querySelectorAll('#repMobileDdMenu .rep-dd-method').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });
        updateRepMobileTriggerLabel();
    }

    function selectRepMobileStatus(btn) {
        const val = btn?.getAttribute('data-status') ?? '';
        const statusEl = document.getElementById('repStatusSelect');
        if (statusEl) statusEl.value = val;
        document.querySelectorAll('#repMobileDdMenu .rep-dd-status').forEach(item => {
            item.classList.toggle('is-selected', item === btn);
        });
        updateRepMobileTriggerLabel();
    }

    function syncRepDatesFromMobile() {
        const startMob = document.getElementById('repStartMobile');
        const endMob = document.getElementById('repEndMobile');
        const startDesk = document.getElementById('repStartDesktop');
        const endDesk = document.getElementById('repEndDesktop');
        if (startMob && startDesk) startDesk.value = startMob.value || '';
        if (endMob && endDesk) endDesk.value = endMob.value || '';
    }

    document.addEventListener('click', function (e) {
        const ddWrap = document.getElementById('repMobileDropdownWrap');
        if (ddWrap && !ddWrap.contains(e.target)) {
            closeRepMobileDropdown();
        }
    });

    window.addEventListener('resize', function () {
        applyRepKpiViewportState();
    });

    const repReceiptModalEl = document.getElementById('reportReceiptModal');
    const reportOrdersMap = repReceiptModalEl
        ? JSON.parse(repReceiptModalEl.getAttribute('data-orders') || '{}')
        : {};

    function formatRp(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function openReportReceipt(orderId) {
        const ord = reportOrdersMap[orderId];
        if (!ord || !repReceiptModalEl) return;

        document.getElementById('repRcptOrderId').innerText = ord.id;
        document.getElementById('repRcptOrderTime').innerText = ord.time;
        document.getElementById('repRcptCashierName').innerText = ord.cashier || '-';
        document.getElementById('repRcptCustomerName').innerText = ord.customer;
        document.getElementById('repRcptPaymentMethod').innerText = ord.payment_method || '-';

        const voidBadge = document.getElementById('repRcptVoidBadge');
        if (voidBadge) {
            voidBadge.style.display = (ord.status === 'cancelled') ? 'block' : 'none';
        }

        const itemsContainer = document.getElementById('repRcptItemsList');
        itemsContainer.innerHTML = '';
        if (ord.items && ord.items.length > 0) {
            ord.items.forEach(item => {
                const row = document.createElement('div');
                row.style.cssText = 'display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; font-size: 11px;';
                row.innerHTML = `
                    <div style="min-width: 0;">
                        <div style="font-weight: 600; color: #1e293b;">${item.name}</div>
                        <div style="font-size: 10px; color: #64748b;">${item.quantity} &times; ${formatRp(item.price)}</div>
                    </div>
                    <div style="font-weight: 700; color: #1c2a3a; white-space: nowrap;">${formatRp(item.subtotal)}</div>
                `;
                itemsContainer.appendChild(row);
            });
        } else {
            itemsContainer.innerHTML = '<div style="font-size: 11px; color: #94a3b8; font-style: italic;">Rincian item tidak tersedia</div>';
        }

        const totalsBox = document.getElementById('repRcptTotalsBox');
        let html = `
            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: #1c2a3a;">
                <span>Total</span>
                <span>${formatRp(ord.total_amount)}</span>
            </div>
        `;
        if (ord.payment_method === 'cash') {
            html += `
                <div style="display: flex; justify-content: space-between; color: #475569;">
                    <span>Dibayar</span>
                    <span>${formatRp(ord.paid_amount)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #15803d; font-weight: 700;">
                    <span>Kembalian</span>
                    <span>${formatRp(ord.change_amount)}</span>
                </div>
            `;
        } else if (ord.payment_method === 'debt') {
            const sisa = Math.max(0, Number(ord.total_amount || 0) - Number(ord.paid_amount || 0));
            html += `
                <div style="display: flex; justify-content: space-between; color: #475569;">
                    <span>DP / Awal</span>
                    <span>${formatRp(ord.paid_amount)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #dc2626; font-weight: 700;">
                    <span>Sisa Bon</span>
                    <span>${formatRp(sisa)}</span>
                </div>
            `;
        }
        totalsBox.innerHTML = html;
        repReceiptModalEl.style.display = 'flex';
    }

    function closeReportReceipt() {
        if (repReceiptModalEl) repReceiptModalEl.style.display = 'none';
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

    document.addEventListener('click', function (e) {
        if (repReceiptModalEl && e.target === repReceiptModalEl) {
            closeReportReceipt();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeReportReceipt();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        applyRepKpiViewportState();
        updateRepMobileTriggerLabel();
    });
</script>
@endsection