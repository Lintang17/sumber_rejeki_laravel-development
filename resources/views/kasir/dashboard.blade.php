@extends('layouts.admin')

@section('content')
@php
    $daftarBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
@endphp
<style>
    .card {
        border-radius: 15px;
        transition: transform .3s ease, box-shadow .3s ease;
    }
    .card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,.25);
    }
    .card-body {
        padding-top: 3rem;
        padding-bottom: 3rem;
        text-align: center;
    }
    .count-number {
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        color: #fff !important;
        text-shadow:
            0 0 5px rgba(255,255,255,.8),
            0 0 10px rgba(255,255,255,.6),
            0 0 15px rgba(0,0,0,.7);
    }
    .count-produk {
        font-size: 3.2rem;
    }
    .count-uang {
        font-size: 3rem;
    }
    .text-white-50 {
        color: rgba(255,255,255,.85) !important;
    }
    .badge-status {
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        color: #fff !important;
    }
    .notification-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: #F8EFE9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
    }
    .notification-icon i {
        font-size: 24px;
        color: #A7727D;
    }
    .penjualan-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,.08);
        border: 1px solid #790000;
    }
    .penjualan-title {
        display: flex;
        align-items: center;
    }
    .penjualan-heading {
        font-size: 18px;
        font-weight: 700;
        color: #333;
    }
    .penjualan-count {
        background: #A7727D;
        color: #fff;
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 600;
        margin-right: 10px;
        white-space: nowrap;
    }
    .penjualan-item {
        background: #fff8f5;
        border: 1px solid #f1dfd8;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 12px;
        transition: .3s;
        color: #333;
    }
    .penjualan-item:hover {
        background: #fdf2ee;
        text-decoration: none;
        color: #333;
    }
    .penjualan-code {
        font-weight: 700;
        color: #5d4037;
    }
    .penjualan-date {
        color: #666;
        font-size: 14px;
        font-weight: 700;
        text-align: left;
        margin-top: 4px;
        display: block;
    }
    .empty-penjualan {
        text-align: center;
        padding: 45px 0;
    }
    .empty-icon {
        font-size: 55px;
        color: #ccc;
        margin-bottom: 10px;
    }
    .stats-card {
        border-radius: 18px;
        overflow: visible !important;
        position: relative;
        height: 100%;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
    }
    .stats-card::before {
        content: "";
        position: absolute;
        right: -35px;
        top: -35px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        pointer-events: none;
    }
    .stats-card::after {
        content: "";
        position: absolute;
        left: -40px;
        bottom: -40px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,.05);
        pointer-events: none;
    }
    .stats-card .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 170px;
        padding: 20px;
        text-align: left;
        position: relative;
        z-index: 1;
    }
    .dashboard-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: rgba(255,255,255,.18);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        flex-shrink: 0;
    }
    .dashboard-icon i {
        color: #fff;
        font-size: 28px;
    }
    .dashboard-title {
        color: rgba(255,255,255,.92);
        font-size: 15px;
        margin-bottom: 15px;
    }
    .btn-light {
        border-radius: 30px;
        font-weight: 600;
        width: fit-content;
        padding: 8px 20px;
    }
    .grid-margin {
        margin-bottom: 25px;
        position: relative;
    }
    .grid-margin:has(.card-filter[open]) {
        z-index: 200;
    }
    .card-filter {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 100;
    }
    .btn-filter {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 12px;
        background: rgba(255,255,255,.20);
        color: white;
        font-size: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .btn-filter:hover {
        background: rgba(255,255,255,.38);
    }
    .card-filter summary {
        list-style: none;
        cursor: pointer;
    }
    .card-filter summary::-webkit-details-marker {
        display: none;
    }
    .filter-dropdown {
        position: absolute;
        top: 48px;
        right: 0;
        width: 260px;
        max-width: calc(100vw - 30px);
        background: white;
        padding: 15px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,.2);
        color: #333;
        z-index: 1000;
    }
    .filter-dropdown strong {
        display: block;
        margin-bottom: 13px;
        color: #8B5E5E;
        font-size: 14px;
    }
    .filter-period-row {
        display: flex;
        gap: 8px;
        width: 100%;
    }
    .filter-period-item {
        width: 50%;
        min-width: 0;
    }
    .filter-period-item > label {
        display: block;
        color: #555;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .filter-period-item .dropdown {
        width: 100%;
    }
    .filter-period-item .dropdown-toggle {
        width: 100%;
        height: 38px;
        padding: 6px 8px;
        font-size: 12px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        border-radius: 8px;
    }
    .filter-period-item .dropdown-menu {
        width: 220px;
        max-width: calc(100vw - 35px);
        padding: 8px;
        border: 0;
        border-radius: 10px;
        box-shadow: 0 5px 18px rgba(0,0,0,.18);
        z-index: 1100;
    }
    .filter-period-item .dropdown-menu .row {
        margin-left: -4px;
        margin-right: -4px;
    }
    .filter-period-item .dropdown-menu .col-4 {
        padding: 4px !important;
    }
    .filter-period-item .dropdown-menu label {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 38px;
        margin: 0;
        padding: 8px 3px;
        border: 1.5px solid #A7727D !important;
        border-radius: 7px;
        background: #fff;
        color: #493737;
        font-size: 12px;
        font-weight: 800;
        text-align: center;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 1px 3px rgba(0,0,0,.08);
    }
    .filter-period-item .dropdown-menu input[type="radio"] {
        display: none;
    }
    .filter-period-item .dropdown-menu .btn-outline-secondary:hover {
        background: #f3e8eb;
        color: #8B5E5E;
        border-color: #A7727D;
    }
    .filter-period-item .dropdown-menu .btn-primary {
        background: #A7727D;
        border-color: #A7727D;
        color: white;
    }
    .filter-period {
        color: rgba(255,255,255,.8);
        font-size: 11px;
        margin-top: -8px;
        margin-bottom: 12px;
    }
    @media (max-width: 768px) {
        .count-number {
            font-size: 2.5rem;
        }
        .stats-card .card-body {
            min-height: 170px;
        }
    }
    @media (max-width: 576px) {
        .card-filter {
            top: 12px;
            right: 12px;
        }
        .filter-dropdown {
            width: min(260px, calc(100vw - 30px));
            padding: 13px;
        }
        .filter-period-row {
            gap: 7px;
        }
        .filter-period-item .dropdown-menu {
            width: 200px;
        }
        .count-number {
            font-size: 2.2rem;
        }
        .penjualan-heading {
            font-size: 15px;
        }
        .penjualan-item {
            padding: 12px;
        }
        .penjualan-code,
        .penjualan-date {
            font-size: 12px;
        }
        .badge-status {
            padding: 6px 9px;
            font-size: 10px;
        }
        .penjualan-count {
            padding: 7px 12px;
            font-size: 11px;
        }
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm"
                    style="background:linear-gradient(135deg,#A7727D,#8B5E5E); border-radius:20px;">
                    <div class="card-body py-4 px-4">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="text-left">
                                <h3 class="text-white font-weight-bold mb-1">
                                    Dashboard Kasir
                                </h3>
                                <p class="mb-0 text-white-50">
                                    Selamat datang di Sistem Informasi UD Sumber Rejeki.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4"
            style="background:#fff; border-radius:18px; border:1px solid #790000; box-shadow:0 8px 25px rgba(0,0,0,.08);">
            <div class="card-body"
                style="padding:clamp(14px, 3vw, 25px); text-align:left;">
                <div class="d-flex justify-content-between align-items-center flex-wrap"
                    style="gap:12px; padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid #710c0c;">
                    <div class="d-flex align-items-center"
                        style="gap:10px; min-width:0; flex:1;">
                        <span style="width:clamp(38px, 10vw, 50px);
                            height:clamp(38px, 10vw, 50px);
                            min-width:clamp(38px, 10vw, 50px);
                            border-radius:12px;
                            background:#F8EFE9;
                            display:flex;
                            align-items:center;
                            justify-content:center;">
                            <i class="mdi mdi-bell-ring"
                                style="font-size:clamp(20px, 5vw, 25px); color:#A7727D;">
                            </i>
                        </span>
                        <div style="min-width:0;">
                            <div style="font-size:clamp(14px, 3.5vw, 18px);
                                font-weight:700;
                                color:#333;
                                overflow-wrap:anywhere;">
                                Transaksi Penjualan Terbaru
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap"
                        style="gap:8px;">
                        <span style="background:#A7727D;
                            color:#fff;
                            padding:7px 12px;
                            border-radius:30px;
                            font-size:11px;
                            font-weight:700;
                            white-space:nowrap;">
                            {{ $penjualanTerbaru->count() }} Transaksi
                        </span>
                        <a href="{{ url('kasir/penjualandaftar') }}"
                            class="btn btn-sm btn-light"
                            style="border-radius:30px;
                            font-size:12px;
                            font-weight:600;
                            padding:7px 13px;
                            white-space:nowrap;">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                @if($penjualanTerbaru->count() > 0)
                    @foreach($penjualanTerbaru as $penjualan)
                        <a href="{{ url('kasir/penjualandaftar') }}"
                            class="d-flex justify-content-between align-items-center text-decoration-none"
                            style="gap:10px;
                            width:100%;
                            min-width:0;
                            background:#fff8f5;
                            border:1px solid #f1dfd8;
                            border-radius:12px;
                            padding:clamp(10px, 2.5vw, 16px);
                            margin-bottom:10px;
                            color:#333;">

                            <div style="min-width:0; flex:1;">
                                <div style="font-size:clamp(12px, 3vw, 14px);
                                    font-weight:700;
                                    color:#5d4037;
                                    overflow-wrap:anywhere;
                                    word-break:break-word;">
                                    {{ $penjualan->kodenota }}
                                    @if($penjualan->namapembeli)
                                        - {{ $penjualan->namapembeli }}
                                    @endif
                                </div>
                                <div style="font-size:clamp(10px, 2.7vw, 13px);
                                    color:#666;
                                    font-weight:600;
                                    margin-top:5px;
                                    text-align:left;">
                                    <i class="mdi mdi-calendar-clock"></i>
                                    {{ \Carbon\Carbon::parse($penjualan->tanggalpenjualan)->format('d M Y') }}
                                </div>
                            </div>
                            <span style="flex-shrink:0;
                                background:#28a745;
                                color:#fff;
                                padding:7px clamp(8px, 2vw, 13px);
                                border-radius:30px;
                                font-size:clamp(9px, 2.5vw, 12px);
                                font-weight:700;
                                white-space:nowrap;
                                text-align:center;">
                                Rp {{ number_format($penjualan->grandtotal, 0, ',', '.') }}
                            </span>
                        </a>
                    @endforeach
                @else
                    <div style="text-align:center; padding:35px 10px;">
                        <i class="mdi mdi-bell-off-outline"
                            style="font-size:48px; color:#ccc;">
                        </i>
                        <h6 style="font-size:14px; font-weight:700; color:#555; margin-top:10px;">
                            Belum Ada Transaksi Penjualan Terbaru
                        </h6>
                        <p style="font-size:12px; color:#888; margin-bottom:0;">
                            Transaksi penjualan terbaru akan muncul di sini.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 grid-margin stretch-card">
                <div class="card stats-card"
                    style="background:linear-gradient(135deg,#4E342E,#2E1F1B);">
                    <details class="card-filter">
                        <summary class="btn-filter">
                            <i class="mdi mdi-filter-variant"></i>
                        </summary>
                        <form action="{{ url()->current() }}"
                            method="GET"
                            class="filter-dropdown">

                            @foreach(request()->except(['pemasukan_bulan', 'pemasukan_tahun']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach

                            <strong>Filter Pemasukan Penjualan</strong>
                            <div class="filter-period-row">
                                <div class="filter-period-item">
                                    <label>Bulan</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ substr($daftarBulan[$filters['pemasukan_bulan']], 0, 3) }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarBulan as $angka => $nama)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['pemasukan_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="pemasukan_bulan"
                                                                value="{{ $angka }}"
                                                                {{ $filters['pemasukan_bulan'] == $angka ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ substr($nama, 0, 3) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-period-item">
                                    <label>Tahun</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ $filters['pemasukan_tahun'] }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarTahun as $tahun)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['pemasukan_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="pemasukan_tahun"
                                                                value="{{ $tahun }}"
                                                                {{ $filters['pemasukan_tahun'] == $tahun ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ $tahun }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </details>
                    <div class="card-body">
                        <div class="dashboard-icon">
                            <i class="mdi mdi-cash-multiple"></i>
                        </div>
                        <div class="count-number count-uang"
                            data-target="{{ $totalpenjualan }}">
                            0
                        </div>
                        <div class="dashboard-title">
                            Pemasukan Penjualan
                        </div>
                        <div class="filter-period">
                            {{ $daftarBulan[$filters['pemasukan_bulan']] }}
                            {{ $filters['pemasukan_tahun'] }}
                        </div>
                        <a href="{{ url('kasir/penjualandaftar') . '?' . http_build_query([
                            'bulan' => $filters['pemasukan_bulan'],
                            'tahun' => $filters['pemasukan_tahun']
                        ]) }}" class="btn btn-light">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 grid-margin stretch-card">
                <div class="card stats-card"
                    style="background:linear-gradient(135deg,#8D6E63,#5D4037);">
                    <details class="card-filter">
                        <summary class="btn-filter">
                            <i class="mdi mdi-filter-variant"></i>
                        </summary>
                        <form action="{{ url()->current() }}"
                            method="GET"
                            class="filter-dropdown">

                            @foreach(request()->except(['showroom_bulan', 'showroom_tahun']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach

                            <strong>Filter Barang Showroom</strong>
                            <div class="filter-period-row">
                                <div class="filter-period-item">
                                    <label>Bulan</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ substr($daftarBulan[$filters['showroom_bulan']], 0, 3) }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarBulan as $angka => $nama)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['showroom_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="showroom_bulan"
                                                                value="{{ $angka }}"
                                                                {{ $filters['showroom_bulan'] == $angka ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ substr($nama, 0, 3) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-period-item">
                                    <label>Tahun</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ $filters['showroom_tahun'] }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarTahun as $tahun)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['showroom_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="showroom_tahun"
                                                                value="{{ $tahun }}"
                                                                {{ $filters['showroom_tahun'] == $tahun ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ $tahun }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </details>
                    <div class="card-body">
                        <div class="dashboard-icon">
                            <i class="mdi mdi-sofa"></i>
                        </div>
                        <div class="count-number count-produk"
                            data-target="{{ $jumlahbarangshowroom }}">
                            0
                        </div>
                        <div class="dashboard-title">
                            Barang Showroom
                        </div>
                        <div class="filter-period">
                            {{ $daftarBulan[$filters['showroom_bulan']] }}
                            {{ $filters['showroom_tahun'] }}
                        </div>
                        <a href="{{ url('kasir/showroomdaftar') . '?' . http_build_query([
                            'bulan' => $filters['showroom_bulan'],
                            'tahun' => $filters['showroom_tahun']
                        ]) }}" class="btn btn-light">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 grid-margin stretch-card">
                <div class="card stats-card"
                    style="background:linear-gradient(135deg,#C48B9F,#8E5A6A);">
                    <details class="card-filter">
                        <summary class="btn-filter">
                            <i class="mdi mdi-filter-variant"></i>
                        </summary>
                        <form action="{{ url()->current() }}"
                            method="GET"
                            class="filter-dropdown">

                            @foreach(request()->except(['transaksi_bulan', 'transaksi_tahun']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach

                            <strong>Filter Transaksi Penjualan</strong>
                            <div class="filter-period-row">
                                <div class="filter-period-item">
                                    <label>Bulan</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ substr($daftarBulan[$filters['transaksi_bulan']], 0, 3) }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarBulan as $angka => $nama)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['transaksi_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="transaksi_bulan"
                                                                value="{{ $angka }}"
                                                                {{ $filters['transaksi_bulan'] == $angka ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ substr($nama, 0, 3) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-period-item">
                                    <label>Tahun</label>
                                    <div class="dropdown">
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                            data-toggle="dropdown">
                                            {{ $filters['transaksi_tahun'] }}
                                        </button>
                                        <div class="dropdown-menu">
                                            <div class="row no-gutters">
                                                @foreach($daftarTahun as $tahun)
                                                    <div class="col-4 p-1">
                                                        <label class="btn btn-sm btn-block mb-0 font-weight-bold {{ $filters['transaksi_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                            <input type="radio"
                                                                name="transaksi_tahun"
                                                                value="{{ $tahun }}"
                                                                {{ $filters['transaksi_tahun'] == $tahun ? 'checked' : '' }}
                                                                onchange="this.form.submit()">
                                                            {{ $tahun }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </details>
                    <div class="card-body">
                        <div class="dashboard-icon">
                            <i class="mdi mdi-cart-outline"></i>
                        </div>
                        <div class="count-number count-produk"
                            data-target="{{ $jumlahpenjualan }}">
                            0
                        </div>
                        <div class="dashboard-title">
                            Transaksi Penjualan
                        </div>
                        <div class="filter-period">
                            {{ $daftarBulan[$filters['transaksi_bulan']] }}
                            {{ $filters['transaksi_tahun'] }}
                        </div>
                        <a href="{{ url('kasir/penjualandaftar') . '?' . http_build_query([
                            'bulan' => $filters['transaksi_bulan'],
                            'tahun' => $filters['transaksi_tahun']
                        ]) }}" class="btn btn-light">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const semuaFilter = document.querySelectorAll('.card-filter');
        document.addEventListener('click', function(event) {
            semuaFilter.forEach(filter => {
                if (!filter.contains(event.target)) {
                    filter.removeAttribute('open');
                }
            });
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                semuaFilter.forEach(filter => {
                    filter.removeAttribute('open');
                });
            }
        });
        const counters = document.querySelectorAll('.count-number');
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                let count = +counter.innerText.replace(/[^0-9]/g, '');
                const increment = target / 200;
                if (count < target) {
                    count = Math.ceil(count + increment);
                    if (counter.classList.contains('count-uang')) {
                        counter.innerText = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0,
                        }).format(count);
                    } else {
                        counter.innerText = count;
                    }
                    setTimeout(updateCount, 10);
                } else {
                    if (counter.classList.contains('count-uang')) {
                        counter.innerText = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0,
                        }).format(target);
                    } else {
                        counter.innerText = target;
                    }
                }
            };
            updateCount();
        });
    });
</script>
@endsection