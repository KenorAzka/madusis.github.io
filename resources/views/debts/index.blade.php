@extends('layouts.app')
@section('title', 'Madusis')

@section('styles')
<style>
    .dbt-index-wrap {
        flex: 1;
        min-height: 0;
        height: 100%;
        width: 100%;
        padding: 20px 28px;
        background: #f8fafc;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        gap: 14px;
        font-family: 'Poppins', sans-serif;
    }

    .dbt-index-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }
    .dbt-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Tombol Toggle & Bar Ringkasan KPI: Disembunyikan di PC, Aktif di Mobile */
    .dbt-kpi-toggle-btn {
        display: none;
    }
    .dbt-kpi-collapsed-bar {
        display: none;
    }

    /* KPI Strip Bergaya Gradien */
    .dbt-kpi-wrapper {
        display: block;
        flex-shrink: 0;
    }
    .kpi-showcase-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    @media (max-width: 1100px) {
        .kpi-showcase-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 600px) {
        .kpi-showcase-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
    }
    .kpi-gradient-card {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 16px 18px;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 108px;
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
    .kpi-grad-cyan {
        background: linear-gradient(135deg, #0694c7 0%, #0369a1 100%);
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
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .kpi-card-label {
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.95);
    }
    .kpi-card-value {
        font-size: 20px;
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
        color: rgba(255, 255, 255, 0.85);
        position: relative;
        z-index: 2;
    }
    .kpi-watermark-icon {
        position: absolute;
        right: -10px;
        bottom: -14px;
        font-size: 76px;
        color: rgba(255, 255, 255, 0.14);
        pointer-events: none;
        z-index: 1;
    }

    .dbt-toolbar {
        background: #ffffff;
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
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
    .dbt-input,
    .dbt-select {
        padding: 8px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        color: #1e293b;
        outline: none;
        box-sizing: border-box;
    }
    .dbt-input:focus,
    .dbt-select:focus {
        border-color: #1c2a3a;
        background: #ffffff;
    }

    .dbt-table-card {
        flex: 1;
        min-height: 0;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--border-color, #e2e8f0);
        padding: 16px 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-sizing: border-box;
    }

    .dbt-table-scroll {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #f1f5f9;
        border-radius: 10px;
        -webkit-overflow-scrolling: touch;
    }

    .dbt-table-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .dbt-table-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }

    .dbt-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .dbt-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .dbt-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .dbt-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f5f9;
        color: #475569;
        padding: 11px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Mobile Card View (<= 640px) */
    .dbt-mobile-list {
        display: none;
    }
    .dbt-mobile-card {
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
    .dbt-mobile-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
    }
    .dbt-mobile-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 7px 9px;
        min-width: 0;
    }
    .dbt-mobile-actions {
        display: flex;
        justify-content: flex-end;
        min-width: 0;
    }
    .dbt-mobile-actions .btn-dbt-manage {
        width: 100%;
        justify-content: center;
        padding: 7px 12px;
        font-size: 11px;
    }

    .badge-status-paid {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #dcfce7;
        color: #16a34a;
        display: inline-block;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .badge-status-partial {
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        background: #fef9c3;
        color: #ca8a04;
        display: inline-block;
        white-space: nowrap;
        flex-shrink: 0;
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
        flex-shrink: 0;
    }
    .btn-dbt-manage {
        background: #1c2a3a;
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        transition: background 0.18s ease;
    }
    .btn-dbt-manage:hover {
        background: #2c3e52;
    }
    .btn-dbt-archive {
        background: linear-gradient(135deg, #1c2a3a 0%, #0284c7 100%);
        border: none;
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.18s ease;
    }
    .btn-dbt-archive:hover {
        opacity: 0.94;
    }

    /* Toast Geser Masuk Kanan Atas */
    .dbt-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        max-width: 380px;
        width: calc(100% - 40px);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .dbt-toast {
        background: #ffffff;
        padding: 13px 16px;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        animation: dbtSlideIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .dbt-toast.is-hiding {
        opacity: 0;
        transform: translateX(30px);
    }
    @keyframes dbtSlideIn {
        from { opacity: 0; transform: translateX(34px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .debt-amount-due {
        color: #dc2626;
    }
    .debt-amount-settled {
        color: #16a34a;
    }

    /* Mode Mobile (<= 768px): KPI disembunyikan default & tombol toggle muncul */
    @media (max-width: 768px) {
        .dbt-index-wrap {
            padding: 12px 10px 14px;
            gap: 10px;
        }
        .dbt-index-header {
            padding: 11px 12px;
            border-radius: 14px;
            gap: 10px;
        }
        .dbt-kpi-toggle-btn {
            background: #ffffff;
            color: #1c2a3a;
            border: 1px solid #cbd5e1;
            padding: 9px 13px;
            border-radius: 10px;
            font-size: 11.5px;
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
        .dbt-kpi-toggle-btn.is-active {
            background: #1c2a3a;
            color: #ffffff;
            border-color: #1c2a3a;
        }
        .dbt-kpi-collapsed-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 9px 12px;
            flex-shrink: 0;
        }
        .dbt-kpi-collapsed-bar.is-hidden {
            display: none;
        }
        .dbt-quick-stats {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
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

        .dbt-kpi-wrapper {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            margin-top: -10px;
            pointer-events: none;
            transition: grid-template-rows 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.22s ease,
                        margin-top 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dbt-kpi-wrapper.is-open {
            grid-template-rows: 1fr;
            opacity: 1;
            margin-top: 0;
            pointer-events: auto;
        }
        .dbt-kpi-inner {
            overflow: hidden;
        }

        .dbt-toolbar {
            padding: 10px 12px;
            gap: 8px;
        }
        .dbt-table-card {
            padding: 12px;
            border-radius: 14px;
        }
    }

    @media (max-width: 640px) {
        .dbt-table-scroll {
            display: none;
        }
        .dbt-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 2px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 600px) {
        .dbt-index-header > div:first-child {
            width: 100%;
        }
        .dbt-header-actions {
            width: 100%;
        }
        .dbt-kpi-toggle-btn,
        .dbt-header-actions > form {
            flex: 1 1 130px;
            margin: 0;
        }
        .dbt-header-actions > form > .btn-dbt-archive {
            width: 100%;
        }
        .dbt-search-box,
        .dbt-select {
            flex: 1 1 100%;
            max-width: 100%;
            min-width: 0;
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
    <!-- Header Halaman -->
    <div class="dbt-index-header">
        <div>
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0;">Buku Utang &amp; Bon Pelanggan</h2>
            <p style="font-size: 12px; color: #64748b; margin: 3px 0 0 0;">
                Pantau sisa piutang, cicilan berjalan, dan pelunasan bon pelanggan warung
            </p>
        </div>

        <div class="dbt-header-actions">
            <!-- Tombol ini hanya muncul di mode mobile (<= 768px) -->
            <button type="button" class="dbt-kpi-toggle-btn" id="toggleDbtKpiBtn" onclick="toggleDbtKpiPanel()" aria-expanded="false" aria-controls="dbtKpiWrapper">
                <i class="fa-solid fa-chart-pie" id="toggleDbtKpiIcon"></i>
                <span id="toggleDbtKpiLabel">Tampilkan KPI</span>
            </button>

            <form action="{{ route('debts.archivePaid') }}" method="POST"
                style="margin: 0;"
                onsubmit="return confirm('Yakin ingin mengarsipkan semua utang yang sudah lunas?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-dbt-archive">
                    <i class="fa-solid fa-box-archive"></i> Arsipkan yang Lunas
                </button>
            </form>
        </div>
    </div>

    <!-- Bar Ringkasan Cepat Saat KPI Disembunyikan di Mobile -->
    <div class="dbt-kpi-collapsed-bar" id="dbtKpiCollapsedBar">
        <div class="dbt-quick-stats">
            <span class="dbt-quick-chip">
                <i class="fa-solid fa-wallet" style="color: #4653e5;"></i>
                Utang: <strong>Rp {{ number_format($totalRemainingAll, 0, ',', '.') }}</strong>
            </span>
            <span class="dbt-quick-chip">
                <i class="fa-solid fa-clock" style="color: #d97706;"></i>
                Belum Lunas: <strong>{{ $unpaidCount }}</strong>
            </span>
            <span class="dbt-quick-chip">
                <i class="fa-solid fa-circle-check" style="color: #047857;"></i>
                Lunas: <strong>{{ $paidCount }}</strong>
            </span>
        </div>
        <span style="font-size: 10.5px; color: #64748b;">
            KPI disembunyikan &bull; Klik <strong>Tampilkan KPI</strong>
        </span>
    </div>

    <!-- Panel KPI: Selalu tampil di PC, bisa di-toggle di Mobile -->
    <div class="dbt-kpi-wrapper" id="dbtKpiWrapper">
        <div class="dbt-kpi-inner">
            <div class="kpi-showcase-grid">
                <div class="kpi-gradient-card kpi-grad-indigo">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-wallet"></i></span>
                        <span class="kpi-card-label">Total Sisa Utang</span>
                    </div>
                    <div class="kpi-card-value">Rp {{ number_format($totalRemainingAll, 0, ',', '.') }}</div>
                    <div class="kpi-card-sub">Akumulasi piutang aktif</div>
                    <i class="fa-solid fa-sack-dollar kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-amber">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-clock"></i></span>
                        <span class="kpi-card-label">Belum Lunas</span>
                    </div>
                    <div class="kpi-card-value">{{ $unpaidCount }} Bon</div>
                    <div class="kpi-card-sub">Belum ada cicilan masuk</div>
                    <i class="fa-solid fa-clock kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-cyan">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-coins"></i></span>
                        <span class="kpi-card-label">Sedang Dicicil</span>
                    </div>
                    <div class="kpi-card-value">{{ $partialCount }} Bon</div>
                    <div class="kpi-card-sub">Pembayaran bertahap</div>
                    <i class="fa-solid fa-receipt kpi-watermark-icon"></i>
                </div>

                <div class="kpi-gradient-card kpi-grad-emerald">
                    <div class="kpi-card-top">
                        <span class="kpi-mini-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <span class="kpi-card-label">Sudah Lunas</span>
                    </div>
                    <div class="kpi-card-value">{{ $paidCount }} Bon</div>
                    <div class="kpi-card-sub">&#8599; Siap diarsipkan</div>
                    <i class="fa-solid fa-circle-check kpi-watermark-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Pencarian & Filter Status -->
    <div class="dbt-toolbar">
        <div class="dbt-toolbar-left">
            <div class="dbt-search-box">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 12px;"></i>
                <input type="text" id="debtSearchInput" oninput="filterDebtsTable()"
                    placeholder="Cari nama pelanggan atau ID order..." class="dbt-input" style="width: 100%; padding-left: 33px;">
            </div>

            <select id="debtStatusFilter" onchange="filterDebtsTable()" class="dbt-select">
                <option value="">Semua Status</option>
                <option value="unpaid">Belum Lunas</option>
                <option value="partial">Dicicil</option>
                <option value="paid">Lunas</option>
            </select>
        </div>

        <span style="font-size: 12px; color: #64748b;" id="debtCountInfo">
            Menampilkan <strong>{{ $debtList->count() }}</strong> data utang
        </span>
    </div>

    <!-- Tabel & Kartu Daftar Utang -->
    <div class="dbt-table-card">
        <!-- Tabel (PC & Tablet) -->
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
                        data-status="{{ strtolower((string) $debt->status) }}"
                        style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px; white-space: nowrap;">
                            <strong>#{{ $debt->order_id }}</strong><br>
                            <span style="font-size: 10px; color: #64748b;">{{ optional($debt->created_at)->format('d/m/Y H:i') }}</span>
                        </td>
                        <td style="padding: 12px; font-weight: 700; color: #1e293b; white-space: nowrap;">
                            {{ $debt->customer->name ?? 'Umum' }}
                        </td>
                        <td @class([
                                'debt-amount-due' => (float) $debt->remaining_debt > 0,
                                'debt-amount-settled' => (float) $debt->remaining_debt <= 0,
                            ])
                            style="padding: 12px; font-weight: 800; white-space: nowrap;">
                            Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}
                        </td>
                        <td style="padding: 12px; white-space: nowrap;">
                            @if($debt->status === 'paid')
                                <span class="badge-status-paid">LUNAS</span>
                            @elseif($debt->status === 'partial')
                                <span class="badge-status-partial">DICICIL</span>
                            @else
                                <span class="badge-status-unpaid">BELUM LUNAS</span>
                            @endif
                        </td>
                        <td style="padding: 12px; text-align: center; white-space: nowrap;">
                            <a href="{{ route('debts.show', $debt->id) }}" class="btn-dbt-manage">
                                <i class="fa-solid fa-eye"></i> Kelola / Bayar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyDebtRow">
                        <td colspan="5" style="text-align: center; padding: 34px; color: #94a3b8;">
                            <i class="fa-solid fa-folder-open" style="font-size: 26px; margin-bottom: 8px; display: block;"></i>
                            Tidak ada data utang atau bon saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu Ringkas (HP <= 640px) -->
        <div class="dbt-mobile-list" id="debtMobileList">
            @forelse($debtList as $debt)
            <div class="dbt-mobile-card debt-mobile-item"
                data-customer="{{ strtolower($debt->customer->name ?? 'umum') }}"
                data-order="{{ strtolower((string) $debt->order_id) }}"
                data-status="{{ strtolower((string) $debt->status) }}">
                <div class="dbt-mobile-top">
                    <div style="min-width: 0;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; overflow-wrap: anywhere;">
                            {{ $debt->customer->name ?? 'Umum' }}
                        </div>
                        <div style="font-size: 10px; color: #64748b; overflow-wrap: anywhere;">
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
                    <span style="font-size: 10px; font-weight: 600; color: #64748b; text-transform: uppercase;">Sisa Utang</span>
                    <span @class([
                            'debt-amount-due' => (float) $debt->remaining_debt > 0,
                            'debt-amount-settled' => (float) $debt->remaining_debt <= 0,
                        ])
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
            <div style="text-align: center; padding: 24px; color: #94a3b8; font-size: 12px;">
                <i class="fa-solid fa-folder-open" style="font-size: 22px; margin-bottom: 6px; display: block;"></i>
                Tidak ada data utang atau bon saat ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let isMobileDbtKpiOpen = false;

    function dismissDbtToast(el) {
        if (!el || el.classList.contains('is-hiding')) return;
        el.classList.add('is-hiding');
        setTimeout(() => {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 260);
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
            countInfo.innerHTML = `Menampilkan <strong>${visibleCount}</strong> data utang`;
        }
    }

    window.addEventListener('resize', function () {
        applyDbtKpiViewportState();
        filterDebtsTable();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const toasts = document.querySelectorAll('#dbtIndexToastContainer .dbt-toast');
        toasts.forEach(t => setTimeout(() => dismissDbtToast(t), 4800));
        applyDbtKpiViewportState();
        filterDebtsTable();
    });
</script>
@endsection