@extends('layouts.admin')

@section('content')
<div class="content-wrapper" style="padding-bottom:25px;">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border:none; border-radius:12px; box-shadow:0 4px 18px rgba(122,79,79,.09); overflow:visible;">
                <div class="card-body p-3 p-md-4">
                    <div style="margin-bottom:25px;">
                        <h4 style="color:#7A4F4F; font-size:22px; font-weight:800; margin-bottom:7px;">
                            <i class="mdi mdi-history" style="color:#A97474;"></i>
                            History Hapus
                        </h4>
                        <p class="text-muted mb-0" style="font-size:13px;">
                            Riwayat data yang dihapus dari seluruh fitur aplikasi.
                        </p>
                    </div>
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

                        $bulanDipilih = request('bulan');
                        $tahunDipilih = request('tahun');
                        $tahunSekarang = (int) date('Y');
                    @endphp

                    <div style="background:#fcf8f8; border:1px solid #eadbdb; border-radius:10px; padding:15px; margin-bottom:25px;">
                        <form method="GET" action="{{ route('owner.historyhapus') }}" id="filterHistory">
                            <div style="display:flex; align-items:flex-end; flex-wrap:wrap; gap:12px;">
                                <div style="flex:1 1 150px; min-width:0; max-width:220px;">
                                    <label style="display:block; font-size:13px; font-weight:800; color:#493737; margin-bottom:7px;">
                                        Bulan
                                    </label>
                                    <div class="dropdown" style="width:100%;">
                                        <button type="button"
                                            class="btn dropdown-toggle"
                                            data-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            style="width:100%; min-height:42px; padding:8px 12px; border:1px solid #c9aaaa; border-radius:7px; background:#fff; color:#493737; font-size:13px; font-weight:800; text-align:left; display:flex; justify-content:space-between; align-items:center;">

                                            <span>
                                                @if($bulanDipilih && isset($daftarBulan[(int) $bulanDipilih]))
                                                    {{ $daftarBulan[(int) $bulanDipilih] }}
                                                @else
                                                    Semua Bulan
                                                @endif
                                            </span>
                                        </button>

                                        <div class="dropdown-menu" style="width:260px; max-width:calc(100vw - 40px); padding:10px; margin-top:5px; border:1px solid #dfcaca; border-radius:10px; background:#fff; box-shadow:0 8px 25px rgba(0,0,0,.18); z-index:1100;">
                                            <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:7px;">
                                                <label style="display:flex; align-items:center; justify-content:center; min-height:42px; width:100%; margin:0; padding:7px 4px; border:1.5px solid {{ !$bulanDipilih ? '#7A4F4F' : '#d8c5c5' }}; border-radius:7px; background:{{ !$bulanDipilih ? '#7A4F4F' : '#fff' }}; color:{{ !$bulanDipilih ? '#fff' : '#493737' }}; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.06);">
                                                    <input type="radio" name="bulan" value="" {{ !$bulanDipilih ? 'checked' : '' }} onchange="this.form.submit()" style="display:none;">
                                                    Semua
                                                </label>

                                                @foreach($daftarBulan as $angka => $nama)
                                                    @php
                                                        $bulanAktif = (string) $bulanDipilih === (string) $angka;
                                                    @endphp

                                                    <label style="display:flex; align-items:center; justify-content:center; min-height:42px; width:100%; margin:0; padding:7px 4px; border:1.5px solid {{ $bulanAktif ? '#7A4F4F' : '#d8c5c5' }}; border-radius:7px; background:{{ $bulanAktif ? '#7A4F4F' : '#fff' }}; color:{{ $bulanAktif ? '#fff' : '#493737' }}; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.06);">
                                                        <input type="radio" name="bulan" value="{{ $angka }}" {{ $bulanAktif ? 'checked' : '' }} onchange="this.form.submit()" style="display:none;">
                                                        {{ substr($nama, 0, 3) }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div style="flex:1 1 150px; min-width:0; max-width:220px;">
                                    <label style="display:block; font-size:13px; font-weight:800; color:#493737; margin-bottom:7px;">
                                        Tahun
                                    </label>
                                    <div class="dropdown" style="width:100%;">
                                        <button type="button"
                                            class="btn dropdown-toggle"
                                            data-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false"
                                            style="width:100%; min-height:42px; padding:8px 12px; border:1px solid #c9aaaa; border-radius:7px; background:#fff; color:#493737; font-size:13px; font-weight:800; text-align:left; display:flex; justify-content:space-between; align-items:center;">

                                            <span>{{ $tahunDipilih ?: 'Semua Tahun' }}</span>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-right" style="width:260px; max-width:calc(100vw - 40px); padding:10px; margin-top:5px; border:1px solid #dfcaca; border-radius:10px; background:#fff; box-shadow:0 8px 25px rgba(0,0,0,.18); z-index:1100;">
                                            <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:7px;">
                                                <label style="display:flex; align-items:center; justify-content:center; min-height:42px; width:100%; margin:0; padding:7px 4px; border:1.5px solid {{ !$tahunDipilih ? '#7A4F4F' : '#d8c5c5' }}; border-radius:7px; background:{{ !$tahunDipilih ? '#7A4F4F' : '#fff' }}; color:{{ !$tahunDipilih ? '#fff' : '#493737' }}; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.06);">
                                                    <input type="radio" name="tahun" value="" {{ !$tahunDipilih ? 'checked' : '' }} onchange="this.form.submit()" style="display:none;">
                                                    Semua
                                                </label>

                                                @for($tahun = $tahunSekarang; $tahun >= 2024; $tahun--)
                                                    @php
                                                        $tahunAktif = (string) $tahunDipilih === (string) $tahun;
                                                    @endphp

                                                    <label style="display:flex; align-items:center; justify-content:center; min-height:42px; width:100%; margin:0; padding:7px 4px; border:1.5px solid {{ $tahunAktif ? '#7A4F4F' : '#d8c5c5' }}; border-radius:7px; background:{{ $tahunAktif ? '#7A4F4F' : '#fff' }}; color:{{ $tahunAktif ? '#fff' : '#493737' }}; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.06);">
                                                        <input type="radio" name="tahun" value="{{ $tahun }}" {{ $tahunAktif ? 'checked' : '' }} onchange="this.form.submit()" style="display:none;">
                                                        {{ $tahun }}
                                                    </label>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="flex:0 0 auto;">
                                    <a href="{{ route('owner.historyhapus') }}"
                                        class="btn"
                                        style="min-height:42px; padding:0 16px; display:inline-flex; align-items:center; justify-content:center; gap:5px; border-radius:7px; background:#7A4F4F; color:white; border:1px solid #7A4F4F; font-size:13px; font-weight:700; white-space:nowrap;">
                                        <i class="mdi mdi-refresh"></i>
                                        Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div style="margin-bottom:15px;">
                        <h5 style="color:#514040; font-size:16px; font-weight:800; margin-bottom:4px;">
                            Daftar Riwayat Penghapusan
                        </h5>
                    </div>
                    <div class="table-responsive" style="width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch;">
                        <table class="table" style="min-width:1100px; margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">No.</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Jenis Data</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Nama Data</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Dihapus Oleh</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Tanggal Dihapus</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Batas Pemulihan</th>
                                    <th style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Status</th>
                                    <th class="text-center" style="background:#7A4F4F; color:white; font-size:12px; padding:15px 12px; border:none;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($history as $item)
                                    @php
                                        $batasPemulihan = \Carbon\Carbon::parse($item->dihapus_pada)->addDays(30);
                                        $sudahDipulihkan = !is_null($item->dipulihkan_pada);
                                        $sudahPermanen = !is_null($item->dihapus_permanen_pada);
                                        $melewatiBatas = now()->greaterThan($batasPemulihan);
                                    @endphp

                                    <tr>
                                        <td style="padding:14px 12px; vertical-align:middle; font-size:12px;">
                                            {{ $history->firstItem() + $loop->index }}
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            <span style="display:inline-block; background:#f0e0e0; color:#7A4F4F; border-radius:5px; padding:6px 10px; font-size:13px; font-weight:700;">
                                                {{ $item->jenis_data }}
                                            </span>
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            <strong style="font-size:14px; color:#493737;">
                                                {{ $item->nama_data ?? '-' }}
                                            </strong>
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            <strong style="font-size:14px; color:#493737;">
                                                <i class="mdi mdi-account-outline" style="color:#A97474;"></i>
                                                {{ $item->nama_user ?? '-' }}
                                            </strong>
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            <div style="min-width:115px; white-space:nowrap;">
                                                <strong style="display:block; color:#493737; font-size:14px;">
                                                    {{ \Carbon\Carbon::parse($item->dihapus_pada)->format('d-m-Y') }}
                                                </strong>
                                                <small style="display:block; margin-top:5px; color:#777; font-size:12px; font-weight:700;">
                                                    {{ \Carbon\Carbon::parse($item->dihapus_pada)->format('H:i') }} WIB
                                                </small>
                                            </div>
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            <div style="min-width:115px; white-space:nowrap;">
                                                <strong style="display:block; color:#493737; font-size:14px;">
                                                    {{ $batasPemulihan->format('d-m-Y') }}
                                                </strong>
                                                <small style="display:block; margin-top:5px; color:#777; font-size:12px; font-weight:700;">
                                                    {{ $batasPemulihan->format('H:i') }} WIB
                                                </small>
                                            </div>
                                        </td>
                                        <td style="padding:14px 12px; vertical-align:middle;">
                                            @if ($sudahDipulihkan)
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:8px 11px; border-radius:5px; background:#d9f2e2; color:#21834b; font-size:12px; font-weight:800; white-space:nowrap;">
                                                    <i class="mdi mdi-check-circle"></i> Dipulihkan
                                                </span>
                                            @elseif ($sudahPermanen)
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:8px 11px; border-radius:5px; background:#e3e3e3; color:#555; font-size:12px; font-weight:800; white-space:nowrap;">
                                                    <i class="mdi mdi-delete-forever"></i> Dihapus Permanen
                                                </span>
                                            @elseif ($melewatiBatas)
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:8px 11px; border-radius:5px; background:#fff0ce; color:#a16c00; font-size:12px; font-weight:800; white-space:nowrap;">
                                                    <i class="mdi mdi-alert-circle"></i> Masa Pemulihan Berakhir
                                                </span>
                                            @else
                                                <span style="display:inline-flex; align-items:center; gap:5px; padding:8px 11px; border-radius:5px; background:#dceefa; color:#2876a6; font-size:12px; font-weight:800; white-space:nowrap;">
                                                    <i class="mdi mdi-clock-outline"></i> Dalam Masa Pemulihan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center" style="padding:14px 12px; vertical-align:middle;">
                                            @if (!$sudahDipulihkan && !$sudahPermanen)
                                                <div style="display:flex; align-items:center; justify-content:center; gap:8px; min-width:220px;">
                                                    @if (!$melewatiBatas)
                                                        <form action="{{ route('owner.historyhapus.pulihkan', $item->id) }}"
                                                            method="POST"
                                                            class="form-pulihkan"
                                                            style="margin:0; flex:1;">
                                                            @csrf

                                                            <button type="submit"
                                                                style="width:100%; min-width:105px; min-height:38px; padding:7px 10px; background:#25975a; color:#fff; border:none; border-radius:5px; font-size:11px; font-weight:700; white-space:nowrap;">
                                                                <i class="mdi mdi-restore"></i>
                                                                Pulihkan
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <form action="{{ route('owner.historyhapus.permanen', $item->id) }}"
                                                        method="POST"
                                                        class="form-hapus-permanen"
                                                        style="margin:0; flex:1;">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            style="width:100%; min-width:105px; min-height:38px; padding:7px 10px; background:#c94343; color:#fff; border:none; border-radius:5px; font-size:11px; font-weight:700; white-space:nowrap;">
                                                            <i class="mdi mdi-delete-forever"></i>
                                                            Hapus Permanen
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div style="text-align:center; padding:45px 15px;">
                                                <i class="mdi mdi-delete-empty-outline" style="font-size:50px; color:#c9a7a7;"></i>
                                                <h5 style="color:#7A4F4F; font-weight:800; margin-top:10px;">
                                                    Belum Ada Riwayat
                                                </h5>
                                                <p style="color:#999; font-size:12px; margin:0;">
                                                    Belum terdapat data penghapusan sesuai filter yang dipilih.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:20px;">
                        <div style="color:#888; font-size:12px;">
                            Menampilkan {{ $history->firstItem() ?? 0 }}–{{ $history->lastItem() ?? 0 }}
                            dari {{ $history->total() }} data
                        </div>
                        <div style="max-width:100%; overflow-x:auto;">
                            {{ $history->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>

                    <div style="display:flex; gap:12px; align-items:flex-start; background:#f3f7fc; border:1px solid #d9e8f5; border-left:4px solid #428bca; border-radius:7px; padding:15px; margin-top:25px;">
                        <div style="color:#428bca; font-size:25px; flex-shrink:0;">
                            <i class="mdi mdi-information"></i>
                        </div>
                        <div>
                            <strong style="color:#3e6381; font-size:13px;">
                                Informasi Penghapusan
                            </strong>
                            <p style="color:#607d94; font-size:12px; line-height:1.7; margin:5px 0 0;">
                                Data dapat dipulihkan selama 30 hari sejak tanggal penghapusan.
                                Owner dapat menghapus data secara permanen kapan saja jika data sudah tidak diperlukan
                                atau terjadi kesalahan input. Data yang telah dihapus permanen tidak dapat dipulihkan kembali.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi Pulihkan
    document.querySelectorAll('.form-pulihkan').forEach(function (formPulihkan) {
        formPulihkan.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Pulihkan Data?',
                text: 'Data akan dikembalikan ke halaman asal dengan ID yang sama.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#25975a',
                cancelButtonColor: '#7A4F4F',
                confirmButtonText: 'Ya, Pulihkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    formPulihkan.submit();
                }
            });
        });
    });

    // Konfirmasi Hapus Permanen
    document.querySelectorAll('.form-hapus-permanen').forEach(function (formHapus) {
        formHapus.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Permanen?',
                text: 'Data yang dihapus secara permanen tidak dapat dipulihkan kembali!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c94343',
                cancelButtonColor: '#7A4F4F',
                confirmButtonText: 'Ya, Hapus Permanen',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    formHapus.submit();
                }
            });
        });
    });
});
</script>

@endsection