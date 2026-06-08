<div class="row">
    <div class="col-xl-12 col-md-12">
        <div class="card">
            <div class="card-body">
                <p>Lokasi: <b id="desa"></b> (<span id="adm4"></span>)</p>
                <p>Kecamatan: <span id="kecamatan"></span></p>
                <p>Kabupaten: <span id="kabupaten"></span></p>
                <p>Provinsi: <span id="provinsi"></span></p>
                <p>Lintang: <span id="lat"></span></p>
                <p>Bujur: <span id="lon"></span></p>
                <p>Lihat Lokasi || <a id="maps" href="#" target="_blank">Link</a></p>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title fw-semibold">Prakiraan Cuaca 3 Hari Kedepan</h4>
            </div>
            <div class="card-body">
                <ul class="task-list" id="list-cuaca"></ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $.ajax({
            url: "{{ url('/apicuaca') }}",
            method: "GET",
            dataType: "json",
            success: function (res) {
                console.log("Data cuaca berhasil diambil:", res);

                if (!res || !res.lokasi || !res.data || !res.data[0] || !res.data[0].cuaca) {
                    $('#list-cuaca').html('<li class="text-danger">Format data cuaca tidak sesuai.</li>');
                    return;
                }

                let lokasi = res.lokasi;

                $('#desa').text(lokasi.desa ?? '-');
                $('#adm4').text(lokasi.adm4 ?? '-');
                $('#kecamatan').text(lokasi.kecamatan ?? '-');
                $('#kabupaten').text(lokasi.kotkab ?? '-');
                $('#provinsi').text(lokasi.provinsi ?? '-');
                $('#lat').text(lokasi.lat ?? '-');
                $('#lon').text(lokasi.lon ?? '-');

                let maps = 'https://www.google.com/maps?q=' + lokasi.lat + ',' + lokasi.lon;
                $('#maps').attr('href', maps);

                let cuaca = res.data[0].cuaca;
                let html = '';

                cuaca.forEach(function (group) {
                    if (!group || group.length === 0) {
                        return;
                    }

                    let tanggal = group[0].tanggal_indo ?? group[0].local_datetime.split(' ')[0];

                    html += `
                        <li class="mb-2 mt-3">
                            <h6 class="fw-bold text-danger">${tanggal}</h6>
                        </li>
                    `;

                    group.forEach(function (item) {
                        let jam = '-';

                        if (item.local_datetime) {
                            jam = item.local_datetime.split(' ')[1].substring(0, 5);
                        }

                        html += `
                            <li class="d-sm-flex mb-3">
                                <div>
                                    <i class="task-icon bg-primary"></i>
                                    <h6 class="fw-semibold">
                                        ${item.weather_desc ?? '-'}
                                        <span class="text-muted fs-11 mx-2 fw-normal">${jam}</span>
                                    </h6>

                                    <p class="text-muted fs-12">
                                        Suhu: ${item.t ?? '-'}° C |
                                        Angin: ${item.ws ?? '-'} km/jam |
                                        Arah: ${item.wd ?? '-'} - ${item.wd_to ?? '-'}
                                    </p>
                                </div>

                                <div class="ms-auto d-md-flex align-items-center">
                                    <img src="${item.image}" width="40" alt="icon cuaca">
                                </div>
                            </li>
                        `;
                    });
                });

                $('#list-cuaca').html(html);
            },
            error: function (xhr) {
                console.log('Gagal mengambil data cuaca:', xhr.responseText);
                $('#list-cuaca').html('<li class="text-danger">Gagal mengambil data cuaca.</li>');
            }
        });
    });
</script>
@endpush
