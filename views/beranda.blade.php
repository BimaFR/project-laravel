@php
    $jumlah_buku = 0;
    $jumlah_pengarang = 0;
    $jumlah_penerbit = 0;
    $pengarang_terbanyak = "-";

    if (isset($rekap) && is_array($rekap) && count($rekap) > 0) {
        $jumlah_buku = $rekap[0]->jumlah_buku ?? 0;
        $jumlah_pengarang = $rekap[0]->jumlah_pengarang ?? 0;
        $jumlah_penerbit = $rekap[0]->jumlah_penerbit ?? 0;
        $pengarang_terbanyak = $rekap[0]->pengarang_terbanyak ?? "-";
    }
@endphp

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xl-12">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="mt-2">
                                <h6 class="">Jumlah Buku</h6>
                                <h2 class="mb-0 number-font">{{ $jumlah_buku }} Buku</h2>
                            </div>
                            <div class="ms-auto">
                                <div class="chart-wrapper mt-1">
                                    <canvas id="saleschart" class="h-8 w-9 chart-dropshadow"></canvas>
                                </div>
                            </div>
                        </div>
                        <span class="text-muted fs-12"><span class="text-secondary"><i
                                    class="fe fe-arrow-up-circle  text-secondary"></i> 5%</span>
                            Last week</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="mt-2">
                                <h6 class="">Jumlah Pengarang</h6>
                                <h2 class="mb-0 number-font">{{ $jumlah_pengarang }}</h2>
                            </div>
                            <div class="ms-auto">
                                <div class="chart-wrapper mt-1">
                                    <canvas id="leadschart" class="h-8 w-9 chart-dropshadow"></canvas>
                                </div>
                            </div>
                        </div>
                        <span class="text-muted fs-12"><span class="text-pink"><i
                                    class="fe fe-arrow-down-circle text-pink"></i> 0.75%</span>
                            Last 6 days</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="mt-2">
                            <h6 class="">Jumlah Penerbit</h6>
                            <h2 class="mb-0 number-font">{{ $jumlah_penerbit }}</h2>
                            </div>
                            <div class="ms-auto">
                                <div class="chart-wrapper mt-1">
                                    <canvas id="profitchart" class="h-8 w-9 chart-dropshadow"></canvas>
                                </div>
                            </div>
                        </div>
                        <span class="text-muted fs-12"><span class="text-green"><i
                                    class="fe fe-arrow-up-circle text-green"></i> 0.9%</span>
                            Last 9 days</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xl-3">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="mt-2">
                                <h6 class="">Pengarang Terbanyak</h6>
                                <h2 class="mb-0 number-font" style="font-size: 18px;">{{ $pengarang_terbanyak }}</h2>
                            </div>
                            <div class="ms-auto">
                                <div class="chart-wrapper mt-1">
                                    <canvas id="costchart" class="h-8 w-9 chart-dropshadow"></canvas>
                                </div>
                            </div>
                        </div>
                        <span class="text-muted fs-12"><span class="text-warning"><i
                                    class="fe fe-arrow-up-circle text-warning"></i> 0.6%</span>
                            Last year</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>