{{-- Kartu statistik KaiAdmin. Variabel: $ikon, $warna, $label, $nilai, $keterangan (opsional) --}}
<div class="col-sm-6 col-md-3">
    <div class="card card-stats card-round">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-icon">
                    <div class="icon-big text-center icon-{{ $warna }} bubble-shadow-small">
                        <i class="{{ $ikon }}"></i>
                    </div>
                </div>
                <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                        <p class="card-category">{{ $label }}</p>
                        <h4 class="card-title">{{ $nilai }}</h4>
                        {{-- Baris keterangan selalu ada (walau kosong) agar tinggi semua kartu sama --}}
                        <small class="op-7 d-block" style="min-height: 1.3em;">{{ $keterangan ?? '' }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>