<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Data Buku</h3>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success bg-success-gradient" data-bs-toggle="modal" data-bs-target="#modaltambah">
                        Tambah
                    </button>
                    <a href="/cetak1" target="_blank" class="btn btn-danger bg-danger-gradient mt-3">Cetak PDF Statis</a>
                    <a href="/cetak2" target="_blank" class="btn btn-info bg-info-gradient mt-3">Cetak Data Buku</a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-nowrap border-bottom" id="tblbuku">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Aksi</th>
                                <th>Kode Buku</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modaltambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row mb-4">
                    <label class="col-md-3 form-label">Kode Buku</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control ftambah" id="txtkode" maxlength="6" placeholder="Isi kode buku">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Judul Buku</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control ftambah" id="txtjudul" placeholder="Isi judul buku">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Pengarang</label>
                    <div class="col-md-9">
                        <select class="form-select ftambah" id="slpengarang">
                            <option value="">Pilih salah satu...</option>
                            @foreach($dtpengarang as $p)
                                <option value="{{ $p->ID_Pengarang }}">{{ $p->Nama_Pengarang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Penerbit</label>
                    <div class="col-md-9">
                        <select class="form-select ftambah" id="slpenerbit">
                            <option value="">Pilih salah satu...</option>
                            @foreach($dtpenerbit as $p)
                                <option value="{{ $p->ID_Penerbit }}">{{ $p->Nama_Penerbit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Tahun Terbit</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control ftambah" id="txttahun" maxlength="4" placeholder="Contoh: 2014">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">ISBN</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control ftambah" id="txtisbn" placeholder="Isi ISBN">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Rak</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control ftambah" id="txtrak" maxlength="3" placeholder="Contoh: B97">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="kosongkanForm()">Kosongkan</button>
                <button type="button" class="btn btn-primary" onclick="simpanData()">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL UPDATE --}}
<div class="modal fade" id="modalupdate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row mb-4">
                    <label class="col-md-3 form-label">Kode Buku</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control fupdate" id="edkode" readonly>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Judul Buku</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control fupdate" id="edjudul">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Pengarang</label>
                    <div class="col-md-9">
                        <select class="form-select fupdate" id="edpengarang">
                            <option value="">Pilih salah satu...</option>
                            @foreach($dtpengarang as $p)
                                <option value="{{ $p->ID_Pengarang }}">{{ $p->Nama_Pengarang }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Penerbit</label>
                    <div class="col-md-9">
                        <select class="form-select fupdate" id="edpenerbit">
                            <option value="">Pilih salah satu...</option>
                            @foreach($dtpenerbit as $p)
                                <option value="{{ $p->ID_Penerbit }}">{{ $p->Nama_Penerbit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Tahun Terbit</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control fupdate" id="edtahun" maxlength="4">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">ISBN</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control fupdate" id="edisbn">
                    </div>
                </div>

                <div class="row mb-4">
                    <label class="col-md-3 form-label">Rak</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control fupdate" id="edrak" maxlength="3">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="updateData()">Update</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let tabelku;

    $(document).ready(function() {
        tabelku = $("#tblbuku").DataTable({
            ajax: {
                url: "{{ url('/bukuRaw') }}",
                type: "GET",
                dataSrc: ""
            },
            columns: [
                {
                    data: "Kode_Buku",
                    render: function(id, tipe, baris, meta) {
                        let edit = `<button type="button" class="btn btn-success btn-sm me-1" data-kode="${id}" onclick="tampilUpdate(this)">Update</button>`;
                        let hapus = `<button type="button" class="btn btn-danger btn-sm" data-kode="${id}" data-nama="${baris.Judul}" onclick="hapusData(this)">Hapus</button>`;
                        return edit + " " + hapus;
                    }
                },
                { data: "Kode_Buku" },
                { data: "Judul" },
                { data: "Pengarang" }
            ]
        });
    });

    function kosongkanForm() {
        $(".ftambah").val("");
        $("#slpengarang").val("");
        $("#slpenerbit").val("");
    }

    function simpanData() {
        let kode = $("#txtkode").val();
        let judul = $("#txtjudul").val();
        let pengarang = $("#slpengarang").val();
        let penerbit = $("#slpenerbit").val();
        let th = $("#txttahun").val();
        let isbn = $("#txtisbn").val();
        let rak = $("#txtrak").val();

        if (kode === "" || judul === "" || pengarang === "" || penerbit === "" || th === "" || isbn === "" || rak === "") {
            Swal.fire({ title: "Isian belum lengkap!", icon: "warning" });
            return false;
        }

        $.ajax({
            url: "{{ url('/tambahdata') }}",
            method: "POST",
            dataType: "json",
            data: {
                "_token": "{{ csrf_token() }}",
                a: kode,
                b: judul,
                c: pengarang,
                d: penerbit,
                e: th,
                f: isbn,
                g: rak
            },
            success: function(data) {
                if (data.kode === "01") {
                    Swal.fire({ title: data.pesan, icon: "success" });

                    bootstrap.Modal.getOrCreateInstance(document.getElementById("modaltambah")).hide();

                    kosongkanForm();
                    tabelku.ajax.reload(null, false);
                } else {
                    Swal.fire({ title: data.pesan, icon: "error" });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: "Koneksi gagal ke server",
                    text: xhr.responseText,
                    icon: "error"
                });
            }
        });
    }

    function tampilUpdate(el) {
        let kode = $(el).data("kode");

        if (kode === "") {
            Swal.fire({ title: "Kode buku tidak valid", icon: "error" });
            return;
        }

        $.ajax({
            url: "{{ url('/bukuDetail') }}/" + kode,
            method: "GET",
            dataType: "json",
            success: function(data) {
                if (data == null) {
                    Swal.fire({ title: "Data tidak ditemukan", icon: "error" });
                    return;
                }

                $("#edkode").val(data.Kode_Buku);
                $("#edjudul").val(data.Judul);
                $("#edpengarang").val(data.ID_Pengarang);
                $("#edpenerbit").val(data.ID_Penerbit);
                $("#edtahun").val(data.Tahun_Terbit);
                $("#edisbn").val(data.ISBN);
                $("#edrak").val(data.Rak);

                bootstrap.Modal.getOrCreateInstance(document.getElementById("modalupdate")).show();
            },
            error: function(xhr) {
                Swal.fire({
                    title: "Gagal mengambil data",
                    text: xhr.responseText,
                    icon: "error"
                });
            }
        });
    }

    function updateData() {
        let kode = $("#edkode").val();
        let judul = $("#edjudul").val();
        let pengarang = $("#edpengarang").val();
        let penerbit = $("#edpenerbit").val();
        let th = $("#edtahun").val();
        let isbn = $("#edisbn").val();
        let rak = $("#edrak").val();

        if (kode === "" || judul === "" || pengarang === "" || penerbit === "" || th === "" || isbn === "" || rak === "") {
            Swal.fire({ title: "Isian update belum lengkap!", icon: "warning" });
            return false;
        }

        $.ajax({
            url: "{{ url('/dataUpdate') }}",
            method: "POST",
            dataType: "json",
            data: {
                "_token": "{{ csrf_token() }}",
                a: kode,
                b: judul,
                c: pengarang,
                d: penerbit,
                e: th,
                f: isbn,
                g: rak
            },
            success: function(data) {
                if (data.kode === "01") {
                    Swal.fire({ title: data.pesan, icon: "success" });

                    bootstrap.Modal.getOrCreateInstance(document.getElementById("modalupdate")).hide();

                    tabelku.ajax.reload(null, false);
                } else {
                    Swal.fire({ title: data.pesan, icon: "error" });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    title: "Update gagal",
                    text: xhr.responseText,
                    icon: "error"
                });
            }
        });
    }

    function hapusData(el) {
        let id = $(el).data("kode");
        let nama = $(el).data("nama");

        if (id === "") {
            Swal.fire({ title: "Data Buku Invalid", icon: "error" });
            return;
        }

        Swal.fire({
            title: `Apakah Anda yakin ingin menghapus data buku judul: ${nama}?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('/dataHapus') }}",
                    method: "POST",
                    dataType: "json",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        idx: id
                    },
                    success: function(data) {
                        if (data.kode === "01") {
                            Swal.fire({ title: data.pesan, icon: "success" });
                            tabelku.ajax.reload(null, false);
                        } else {
                            Swal.fire({ title: data.pesan, icon: "error" });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: "Koneksi ke server gagal",
                            text: xhr.responseText,
                            icon: "error"
                        });
                    }
                });
            }
        });
    }
</script>
@endpush