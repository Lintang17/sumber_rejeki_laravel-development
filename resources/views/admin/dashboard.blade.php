@extends('layouts.admin')

@section('content')
<style>
    body {
        background: #f4f6fb;
    }
    .card {
        border: 0;
        border-radius: 18px;
        overflow: visible;
        transition: .3s;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
    }
    .card:hover{
        transform: translateY(-4px);
        box-shadow:0 18px 40px rgba(0,0,0,.15);
    }
    .content-wrapper{
        padding-top:0px;
    }
    .stats-card::before{
        content:"";
        position:absolute;
        right:-35px;
        top:-35px;
        width:120px;
        height:120px;
        border-radius:50%;
        background:rgba(255,255,255,.08);
    }
    .stats-card::after{
        content:"";
        position:absolute;
        left:-40px;
        bottom:-40px;
        width:120px;
        height:120px;
        border-radius:50%;
        background:rgba(255,255,255,.05);
    }
    .stats-card{
        border-radius:18px;
        overflow:visible;
        position:relative;
        height:100%;
    }
    .stats-card .card-body{
        display:flex;
        flex-direction:column;
        justify-content:space-between;
        min-height:150px;
        padding:15px;
    }
    .stats-card .btn{
        margin-top:auto;
        width:fit-content;
    }
    .dashboard-icon{
        width:58px;
        height:58px;
        border-radius:16px;
        background:rgba(255,255,255,.18);
        display:flex;
        align-items:center;
        justify-content:center;
        margin-bottom:20px;
    }
    .dashboard-icon i{
        color:#fff;
        font-size:28px;
    }
    .count-number{
        color:white;
        font-size:3rem;
        font-weight:700;
        margin-bottom:10px;
        line-height:1;
        text-shadow:0 5px 12px rgba(0,0,0,.18);
    }
    .dashboard-title{
        color:rgba(255,255,255,.92);
        font-size:15px;
        margin-bottom:15px;
    }
    .grid-margin{
        margin-bottom:25px;
    }
    .stats-card:hover .dashboard-icon{
        transform:rotate(-8deg) scale(1.08);
    }
    .stats-card:hover .btn-light{
        background:white;
    }
    .btn-light i{
        margin-right:4px;
    }
    .count-produk{
        margin-bottom:12px;
    }
    .count-uang{
        margin-bottom:12px;
        word-break:break-word;
    }
    .btn-light{
        border-radius:30px;
        font-weight:600;
        padding:8px 20px;
    }
    .notification-icon{
        width:50px;
        height:50px;
        border-radius:15px;
        background:#F8EFE9;
        display:flex;
        align-items:center;
        justify-content:center;
        margin-right:15px;
    }
    .notification-icon i{
        font-size:24px;
        color:#A7727D;
    }
    .po-title{
        display:flex;
        align-items:center;
    }
    .po-heading{
        color:#333;
        font-size:18px;
        font-weight:800 !important;
        letter-spacing:.3px;
    }
    .po-card{
        background:#fff;
        border-radius:20px;
        box-shadow:0 8px 25px rgba(0,0,0,.08);
        border:1px solid #790000;
    }
    .po-count{
        background:#A7727D;
        color:white;
        border-radius:30px;
        padding:8px 18px;
        margin-right:10px;
        font-size:13px;
    }
    .po-item:last-child{
        margin-bottom:0;
    }
    .po-item{
        background:#FFF8F3;
        border:1px solid #E9D5C5;
        color:#333;
        margin-bottom:12px;
        padding:16px 20px;
        border-radius:14px;
        transition:.3s;
    }
    .po-item:hover{
        background:#FDF1E8;
    }
    .po-code{
        color:#5A3D2B;
        font-weight:700;
        font-size:15px;
    }
    .po-date{
        color:#8A6B55;
        font-weight:700;
        font-size:15px;
    }
    .badge-status{
        padding:8px 16px;
        border-radius:25px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.5px;
        box-shadow:0 4px 10px rgba(0,0,0,.18);
    }
    .empty-po{
        padding:60px 20px;
        text-align:center;
        color:#9ca3af;
    }
    .empty-icon{
        font-size:65px;
        color:#d1d5db;
        margin-bottom:15px;
    }
    .empty-po h6{
        font-weight:700;
        color:#555;
    }
    .empty-po p{
        margin-bottom:0;
    }
    .dashboard-header-icon{
        width:65px;
        height:65px;
        border-radius:18px;
        background:rgba(255,255,255,.18);
        display:flex;
        justify-content:center;
        align-items:center;
    }
    .dashboard-header-icon i{
        color:#fff;
        font-size:32px;
    }
    .text-white-50{
        color:rgba(255,255,255,.8)!important;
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
    }
    .filter-period-item .dropdown-menu input[type="radio"] {
        display: none;
    }
    .filter-period-item .dropdown-menu .btn-outline-secondary {
        color: #555;
        border-color: #ddd;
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
    }
    
</style>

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

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm"
                    style="background:linear-gradient(135deg,#A7727D,#8B5E5E); border-radius:20px;">
                    <div class="card-body py-4 px-4">
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="ml-3">
                                <h3 class="text-white font-weight-bold mb-1">
                                    Dashboard Admin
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

        <div class="card shadow-sm po-card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap pb-3 mb-4"
                    style="border-bottom:1px solid #710c0c;">
                    <h5 class="po-title mb-0">
                        <span class="notification-icon">
                            <i class="mdi mdi-bell-ring"></i>
                        </span>

                        <div>
                            <div class="po-heading">
                                Notifikasi PO Terbaru
                            </div>
                        </div>
                    </h5>

                    <div class="d-flex align-items-center">
                        <span class="po-count">
                            {{ $poBaru->count() }} PO
                        </span>

                        <a href="{{ url('admin/po') }}"
                            class="btn btn-sm btn-light"
                            style="font-weight:600;">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                @if($poBaru && $poBaru->count() > 0)

                    <div class="mt-4">
                        @foreach($poBaru as $po)

                            <a href="{{ url('admin/po') }}"
                                class="po-item d-flex justify-content-between align-items-center text-decoration-none">                            
                                <div>
                                    <div class="po-code">
                                        {{ $po->kode_po }} - {{ $po->customer }}
                                    </div>

                                    <div class="po-date">
                                        {{ $po->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>

                                <span class="badge-status"
                                    style="
                                    @if($po->status == 'Pending')
                                        background:#facc15;color:#000;
                                    @elseif($po->status == 'Disetujui')
                                        background:#3b82f6;color:#fff;
                                    @elseif($po->status == 'Diproses')
                                        background:#06b6d4;color:#fff;
                                    @elseif($po->status == 'Diambil')
                                        background:#8b5cf6;color:#fff;
                                    @elseif($po->status == 'Dikirim')
                                        background:#f97316;color:#fff;
                                    @elseif($po->status == 'Selesai')
                                        background:#22c55e;color:#fff;
                                    @else
                                        background:#ef4444;color:#fff;
                                    @endif">
                                        {{ strtoupper($po->status) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else

                <div class="empty-po">
                    <i class="mdi mdi-bell-off-outline empty-icon"></i>
                    <h6>Belum Ada Purchase Order</h6>
                    <p>
                        Semua Purchase Order terbaru akan muncul di sini.
                    </p>
                </div>
                @endif
            </div>
        </div>

        <div class="row">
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
                                                    <label class="{{ $filters['showroom_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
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
                                                    <label class="{{ $filters['showroom_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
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
                    <a href="{{ url('admin/showroomdaftar') . '?' . http_build_query([
                        'bulan' => $filters['showroom_bulan'],
                        'tahun' => $filters['showroom_tahun']
                    ]) }}"
                        class="btn btn-light">
                        <i class="mdi mdi-arrow-right-circle-outline"></i>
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

                        @foreach(request()->except(['produksi_bulan', 'produksi_tahun']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach

                        <strong>Filter Data Produksi</strong>
                        <div class="filter-period-row">
                            <div class="filter-period-item" >
                                <label>Bulan</label>
                                <div class="dropdown">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                        data-toggle="dropdown">
                                        {{ substr($daftarBulan[$filters['produksi_bulan']], 0, 3) }}
                                    </button>
                                    <div class="dropdown-menu">
                                        <div class="row no-gutters">
                                            @foreach($daftarBulan as $angka => $nama)
                                                <div class="col-4 p-1">
                                                    <label class="{{ $filters['produksi_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                        <input type="radio"
                                                            name="produksi_bulan"
                                                            value="{{ $angka }}"
                                                            {{ $filters['produksi_bulan'] == $angka ? 'checked' : '' }}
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
                                        {{ $filters['produksi_tahun'] }}
                                    </button>
                                    <div class="dropdown-menu">
                                        <div class="row no-gutters">
                                            @foreach($daftarTahun as $tahun)
                                                <div class="col-4 p-1">
                                                    <label class="{{ $filters['produksi_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                        <input type="radio"
                                                            name="produksi_tahun"
                                                            value="{{ $tahun }}"
                                                            {{ $filters['produksi_tahun'] == $tahun ? 'checked' : '' }}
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
                        <i class="mdi mdi-factory"></i>
                    </div>
                    <div class="count-number count-produk"
                        data-target="{{ $jumlahproduk }}">
                        0
                    </div>
                    <div class="dashboard-title">
                        Data Barang Produksi
                    </div>
                    <div class="filter-period">
                        {{ $daftarBulan[$filters['produksi_bulan']] }}
                        {{ $filters['produksi_tahun'] }}
                    </div>   
                    <a href="{{ url('admin/produksidaftar') . '?' . http_build_query([
                        'bulan' => $filters['produksi_bulan'],
                        'tahun' => $filters['produksi_tahun']
                    ]) }}"
                        class="btn btn-light">
                        <i class="mdi mdi-arrow-right-circle-outline"></i>
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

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

                        @foreach(request()->except(['konfirmasi_bulan', 'konfirmasi_tahun']) as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach

                        <strong>Filter Menunggu Konfirmasi</strong>
                        <div class="filter-period-row">
                            <div class="filter-period-item">
                                <label>Bulan</label>
                                <div class="dropdown">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm font-weight-bold text-dark dropdown-toggle"
                                        data-toggle="dropdown">
                                        {{ substr($daftarBulan[$filters['konfirmasi_bulan']], 0, 3) }}
                                    </button>
                                    <div class="dropdown-menu">
                                        <div class="row no-gutters">
                                            @foreach($daftarBulan as $angka => $nama)
                                                <div class="col-4 p-1">
                                                    <label class="{{ $filters['konfirmasi_bulan'] == $angka ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                        <input type="radio"
                                                            name="konfirmasi_bulan"
                                                            value="{{ $angka }}"
                                                            {{ $filters['konfirmasi_bulan'] == $angka ? 'checked' : '' }}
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
                                        {{ $filters['konfirmasi_tahun'] }}
                                    </button>
                                    <div class="dropdown-menu">
                                        <div class="row no-gutters">
                                            @foreach($daftarTahun as $tahun)
                                                <div class="col-4 p-1">
                                                    <label class="{{ $filters['konfirmasi_tahun'] == $tahun ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                        <input type="radio"
                                                            name="konfirmasi_tahun"
                                                            value="{{ $tahun }}"
                                                            {{ $filters['konfirmasi_tahun'] == $tahun ? 'checked' : '' }}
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
                        <i class="mdi mdi-truck-delivery"></i>
                    </div>
                    <div class="count-number count-produk"
                        data-target="{{ $menungguKonfirmasi }}">
                        0
                    </div>
                    <div class="dashboard-title">
                        Menunggu Konfirmasi
                    </div>
                    <div class="filter-period">
                        {{ $daftarBulan[$filters['konfirmasi_bulan']] }}
                        {{ $filters['konfirmasi_tahun'] }}
                    </div>         
                    <a href="{{ url('admin/penjualandaftar') . '?' . http_build_query([
                        'bulan' => $filters['konfirmasi_bulan'],
                        'tahun' => $filters['konfirmasi_tahun'],
                        'statuspengiriman' => 'Menunggu Konfirmasi'
                    ]) }}"
                        class="btn btn-light">
                        <i class="mdi mdi-arrow-right-circle-outline"></i>
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

            {{-- Pengeluaran Hari Ini 
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card" style="background-color: #C49292;">
                    <div class="card-body">
                        <h5 class="count-number count-uang" data-target="{{ $totalpembelianhariini }}">0</h5>
                        <p class="text-white mb-0" style="font-size: 16px;">Pengeluaran Hari Ini</p>
                        <a href="{{ url('admin/barangmasukdaftar') }}" class="btn btn-light btn-sm mt-3">Baca Selengkapnya</a>
                    </div>
                </div>
            </div> --}}

            {{-- Pemasukan Hari Ini 
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card" style="background-color: #614040;">
                    <div class="card-body">
                        <h5 class="count-number count-uang" data-target="{{ $totalpenjualanhariini }}">0</h5>
                        <p class="text-white mb-0" style="font-size: 16px;">Pemasukan Hari Ini</p>
                        <a href="{{ url('admin/barangkeluardaftar') }}" class="btn btn-light btn-sm mt-3">Baca Selengkapnya</a>
                    </div>
                </div>
            </div> --}}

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

    // Menutup filter dengan tombol Escape
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            semuaFilter.forEach(filter => {
                filter.removeAttribute('open');
            });
        }
    });

    // Animasi angka 
    const counters = document.querySelectorAll('.count-number');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = Number(counter.getAttribute('data-target')) || 0;
            let count = Number(counter.innerText.replace(/[^0-9]/g, ''));
            const increment = target / 200;
            if (count < target) {
                count = Math.ceil(count + increment);
                if (counter.classList.contains('count-uang')) {
                    counter.innerText = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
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
                        minimumFractionDigits: 0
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