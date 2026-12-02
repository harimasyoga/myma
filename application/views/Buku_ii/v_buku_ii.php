<style>
    .buku-ii-search-hint { font-size: 12px; color: #6c757d; }
    #tabelBukuII { width: 100% !important; table-layout: fixed; }
    #tabelBukuII th, #tabelBukuII td {
        white-space: normal !important;
        overflow-wrap: anywhere;
        vertical-align: top;
    }
    #tabelBukuII th:nth-child(1), #tabelBukuII td:nth-child(1) { width: 5%; }
    #tabelBukuII th:nth-child(2), #tabelBukuII td:nth-child(2) { width: 13%; }
    #tabelBukuII th:nth-child(3), #tabelBukuII td:nth-child(3) { width: 67%; }
    #tabelBukuII th:nth-child(4), #tabelBukuII td:nth-child(4) { width: 15%; }
    #isiHalamanBukuII {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        max-height: 65vh;
        overflow: auto;
        padding: 15px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-family: Arial, sans-serif;
        font-size: 13px;
        line-height: 1.55;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-8">
                    <h1 style="font-size:22px;">Buku II - Basis Pengetahuan</h1>
                </div>
                <div class="col-sm-4">
                    <ol class="breadcrumb float-sm-right"></ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card shadow mb-3">
            <div class="card-header">
                <h3 class="card-title" style="color:#4e73df;">
                    <b><?= html_escape(isset($judul) ? $judul : 'Buku II - Basis Pengetahuan'); ?></b>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                        data-toggle="tooltip" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="alert alert-info">
                    Cari istilah atau pokok pembahasan untuk menemukan halaman-halaman Buku II yang memuatnya.
                    Setiap hasil tetap ditampilkan berdasarkan halaman sumber agar konteks aslinya dapat diperiksa.
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <label for="kataBukuII">Cari isi Buku II</label>
                        <div class="input-group mb-2">
                            <input type="text" id="kataBukuII" class="form-control"
                                placeholder="Contoh: surat kuasa, pemeriksaan saksi, minutasi...">
                            <div class="input-group-append">
                                <button type="button" id="btnCariBukuII" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                        <div class="buku-ii-search-hint">
                            Pencarian awal menggunakan teks yang diekstrak dari PDF. Gunakan beberapa kata untuk mempersempit hasil.
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="filterTopikBukuII">Filter topik terindeks</label>
                        <select id="filterTopikBukuII" class="form-control">
                            <option value="">Semua topik</option>
                        </select>
                        <div class="buku-ii-search-hint mt-1">
                            Topik merupakan indeks kurasi dan belum diisi otomatis dari isi buku.
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                    <span id="statusCariBukuII" class="text-muted small">
                        Masukkan kata kunci untuk memulai pencarian.
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnKelolaTopik">
                        <i class="fas fa-tags"></i> Kelola Indeks Topik
                    </button>
                </div>

                <div class="table-responsive">
                    <table id="tabelBukuII" class="table table-bordered table-striped table-hover">
                        <thead class="color-tabel">
                            <tr>
                                <th>No.</th>
                                <th>Halaman Sumber</th>
                                <th>Cuplikan Isi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="small text-muted mt-2">
                    Nomor halaman PDF menunjukkan posisi fisik halaman dalam berkas PDF. Nomor halaman sumber
                    adalah nomor tercetak pada dokumen apabila berhasil dikenali.
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modalDetailBukuII" tabindex="-1" role="dialog"
    aria-labelledby="judulModalBukuII" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width:95%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModalBukuII">Halaman Buku II</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="loadingBukuII" class="text-center" style="display:none;">
                    <i class="fas fa-spinner fa-spin"></i> Memuat halaman...
                </div>
                <div id="errorBukuII" class="alert alert-danger" style="display:none;"></div>
                <div id="detailBukuII" style="display:none;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <b>Halaman tercetak:</b> <span id="nomorCetakBukuII"></span>
                            &nbsp; | &nbsp;
                            <b>Halaman PDF:</b> <span id="nomorPdfBukuII"></span>
                        </div>
                        <a href="#" id="linkPdfBukuII" class="btn btn-sm btn-outline-primary"
                            target="_blank" rel="noopener">
                            <i class="fas fa-file-pdf"></i> Buka halaman pada PDF asli
                        </a>
                    </div>
                    <div class="mb-2">
                        <b>Topik terhubung:</b>
                        <span id="topikHalamanBukuII" class="text-muted">Belum ada topik yang dikurasi.</span>
                    </div>
                    <div class="card card-outline card-secondary mb-3">
                        <div class="card-body p-2">
                            <div class="form-row align-items-end">
                                <div class="col-md-4">
                                    <label for="pilihTopikHalaman">Hubungkan ke topik</label>
                                    <select id="pilihTopikHalaman" class="form-control form-control-sm">
                                        <option value="">Pilih topik</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="catatanTopikHalaman">Catatan konteks (opsional)</label>
                                    <input type="text" id="catatanTopikHalaman" class="form-control form-control-sm"
                                        maxlength="500" placeholder="Contoh: persyaratan surat kuasa khusus">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" id="btnHubungkanTopik" class="btn btn-sm btn-primary btn-block">
                                        Hubungkan
                                    </button>
                                </div>
                            </div>
                            <div id="daftarRelasiTopik" class="mt-2 small"></div>
                        </div>
                    </div>
                    <div id="isiHalamanBukuII"></div>
                    <div class="alert alert-warning mt-3 mb-0 small">
                        Teks di atas merupakan hasil ekstraksi teks PDF untuk membantu pencarian.
                        Untuk memastikan tata letak, tabel, bagan, tanda tangan, atau bagian yang tidak terbaca
                        oleh ekstraksi, periksa PDF asli.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function ($) {
    'use strict';

    var urlCari = '<?= site_url('Buku_ii/cari'); ?>';
    var urlDetail = '<?= site_url('Buku_ii/detail'); ?>';
    var urlTopik = '<?= site_url('Buku_ii/daftar_topik'); ?>';
    var urlSimpanTopik = '<?= site_url('Buku_ii/simpan_topik'); ?>';
    var urlHubungkanTopik = '<?= site_url('Buku_ii/hubungkan_topik'); ?>';
    var urlHapusRelasi = '<?= site_url('Buku_ii/hapus_hubungan_topik'); ?>';
    var csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
    var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
    var halamanAktif = 0;
    var urlPdf = '<?= base_url('assets/dokumen/Buku_II_2026.pdf'); ?>';
    var table = null;

    function esc(value) {
        return (value === null || value === undefined || value === '') ? '-' : String(value);
    }

    function perbaruiCsrf(response) {
        if (response && response.csrf_name && response.csrf_hash) {
            csrfName = response.csrf_name;
            csrfHash = response.csrf_hash;
        }
    }

    function dataDenganCsrf(data) {
        data = data || {};
        if (csrfName) data[csrfName] = csrfHash;
        return data;
    }

    function muatTopik() {
        $.getJSON(urlTopik, function (response) {
            var select = $('#filterTopikBukuII');
            var selectDetail = $('#pilihTopikHalaman');
            select.find('option:not(:first)').remove();
            selectDetail.find('option:not(:first)').remove();
            if (response && response.data) {
                $.each(response.data, function (_, item) {
                    $('<option>').val(item.id_topik).text(item.nama_topik).appendTo(select);
                    $('<option>').val(item.id_topik).text(item.nama_topik).appendTo(selectDetail);
                });
            }
        });
    }

    function muatTabelTopik() {
        $.getJSON(urlTopik, function (response) {
            var tbody = $('#tabelDaftarTopik tbody').empty();
            if (!response || !response.data || !response.data.length) {
                tbody.append('<tr><td colspan="2" class="text-center text-muted">Belum ada topik.</td></tr>');
                return;
            }
            $.each(response.data, function (_, item) {
                var tr = $('<tr>');
                $('<td>').text(item.nama_topik).appendTo(tr);
                $('<td>').text(item.deskripsi || '-').appendTo(tr);
                tbody.append(tr);
            });
        });
    }

    function tampilkanHasil() {
        var q = $.trim($('#kataBukuII').val());
        var idTopik = $('#filterTopikBukuII').val();

        if (!q && !idTopik) {
            $('#statusCariBukuII').text('Masukkan kata kunci atau pilih topik.');
            if (table) table.clear().draw();
            return;
        }

        $('#statusCariBukuII').text('Sedang mencari...');
        $.getJSON(urlCari, { q: q, id_topik: idTopik }, function (response) {
            var rows = response && response.data ? response.data : [];
            if (table) {
                table.clear();
                table.rows.add(rows).draw();
            }
            var status = 'Ditemukan ' + (response.total || rows.length) + ' halaman yang cocok.';
            if (response.dibatasi) status += ' Hasil dibatasi 500 halaman; persempit kata kunci.';
            $('#statusCariBukuII').text(status);
        }).fail(function () {
            $('#statusCariBukuII').text('Pencarian gagal. Periksa koneksi atau konfigurasi database.');
        });
    }

    $(document).ready(function () {
        if ($.fn.DataTable) {
            table = $('#tabelBukuII').DataTable({
                data: [],
                columns: [
                    { data: 'no', className: 'text-center' },
                    {
                        data: null,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return 'Cetak: ' + $('<div>').text(esc(row.halaman_cetak)).html() +
                                '<br><small class="text-muted">PDF: ' + parseInt(row.halaman_pdf, 10) + '</small>';
                        }
                    },
                    {
                        data: 'cuplikan',
                        render: function (data) {
                            return $('<div>').text(esc(data)).html();
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return '<button type="button" class="btn btn-xs btn-info btn-detail-buku-ii" data-id="' +
                                parseInt(row.id_halaman, 10) + '"><i class="fas fa-eye"></i> Buka</button>';
                        }
                    }
                ],
                pageLength: 25,
                ordering: false,
                autoWidth: false,
                language: {
                    emptyTable: 'Belum ada hasil pencarian.',
                    processing: 'Memuat data...',
                    search: 'Cari di hasil:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya'
                    }
                }
            });
        } else {
            $('#statusCariBukuII').text('Plugin DataTables tidak ditemukan pada template.');
        }

        muatTopik();

        $('#btnCariBukuII').on('click', tampilkanHasil);

        $('#btnKelolaTopik').on('click', function () {
            $('#idTopikEdit, #namaTopikBaru, #deskripsiTopikBaru').val('');
            $('#pesanKelolaTopik').text('');
            muatTabelTopik();
            $('#modalKelolaTopikBukuII').modal('show');
        });

        $('#btnBatalEditTopik').on('click', function () {
            $('#idTopikEdit, #namaTopikBaru, #deskripsiTopikBaru').val('');
        });

        $('#btnSimpanTopik').on('click', function () {
            var nama = $.trim($('#namaTopikBaru').val());
            if (!nama) {
                $('#pesanKelolaTopik').addClass('text-danger').text('Nama topik wajib diisi.');
                return;
            }
            var data = dataDenganCsrf({
                id_topik: $('#idTopikEdit').val(),
                nama_topik: nama,
                deskripsi: $('#deskripsiTopikBaru').val()
            });
            $.ajax({
                url: urlSimpanTopik, type: 'POST', data: data, dataType: 'json'
            }).done(function (response) {
                perbaruiCsrf(response);
                $('#pesanKelolaTopik').removeClass('text-danger').addClass(response.status ? 'text-success' : 'text-danger')
                    .text(response.message || 'Permintaan selesai.');
                if (response.status) {
                    $('#idTopikEdit, #namaTopikBaru, #deskripsiTopikBaru').val('');
                    muatTopik();
                    muatTabelTopik();
                }
            }).fail(function () {
                $('#pesanKelolaTopik').addClass('text-danger').text('Gagal menyimpan topik. Periksa sesi/CSRF.');
            });
        });
        $('#kataBukuII').on('keydown', function (e) {
            if (e.key === 'Enter') tampilkanHasil();
        });
        $('#filterTopikBukuII').on('change', tampilkanHasil);

        $('#tabelBukuII').on('click', '.btn-detail-buku-ii', function () {
            var id = $(this).data('id');
            $('#errorBukuII').hide().text('');
            $('#detailBukuII').hide();
            $('#loadingBukuII').show();
            $('#modalDetailBukuII').modal('show');

            halamanAktif = parseInt(id, 10);
            $.getJSON(urlDetail + '/' + encodeURIComponent(id), function (response) {
                $('#loadingBukuII').hide();
                if (!response || response.status !== true || !response.data) {
                    $('#errorBukuII').text('Halaman tidak ditemukan.').show();
                    return;
                }

                var d = response.data;
                $('#nomorCetakBukuII').text(esc(d.halaman_cetak));
                $('#nomorPdfBukuII').text(esc(d.halaman_pdf));
                $('#isiHalamanBukuII').text(esc(d.isi_teks));
                $('#linkPdfBukuII').attr('href', urlPdf + '#page=' + parseInt(d.halaman_pdf, 10));

                var names = [];
                if (d.topik && d.topik.length) {
                    $.each(d.topik, function (_, t) { names.push(t.nama_topik); });
                }
                $('#topikHalamanBukuII').text(names.length ? names.join(', ') : 'Belum ada topik yang dikurasi.');
                var relasi = $('#daftarRelasiTopik').empty();
                if (d.topik && d.topik.length) {
                    $.each(d.topik, function (_, t) {
                        var btn = $('<button type="button" class="btn btn-xs btn-outline-danger ml-1">')
                            .text('Lepas: ' + t.nama_topik)
                            .attr('data-topik', t.id_topik);
                        relasi.append(btn);
                    });
                } else {
                    relasi.text('Belum ada topik yang dihubungkan ke halaman ini.');
                }
                muatTopik();
                $('#detailBukuII').show();
            }).fail(function () {
                $('#loadingBukuII').hide();
                $('#errorBukuII').text('Terjadi kesalahan saat mengambil halaman.').show();
            });
        });

        $('#btnHubungkanTopik').on('click', function () {
            var idTopik = $('#pilihTopikHalaman').val();
            if (!halamanAktif || !idTopik) {
                alert('Pilih topik terlebih dahulu.');
                return;
            }
            $.ajax({
                url: urlHubungkanTopik,
                type: 'POST',
                dataType: 'json',
                data: dataDenganCsrf({
                    id_halaman: halamanAktif,
                    id_topik: idTopik,
                    catatan_konteks: $('#catatanTopikHalaman').val()
                })
            }).done(function (response) {
                perbaruiCsrf(response);
                if (!response.status) {
                    alert(response.message || 'Topik tidak dapat dihubungkan.');
                    return;
                }
                $('#catatanTopikHalaman').val('');
                $('#tabelBukuII').trigger('refresh');
                $('#tabelBukuII .btn-detail-buku-ii[data-id="' + halamanAktif + '"]').trigger('click');
            }).fail(function () {
                alert('Gagal menghubungkan topik. Periksa sesi/CSRF.');
            });
        });

        $('#daftarRelasiTopik').on('click', 'button[data-topik]', function () {
            var idTopik = $(this).attr('data-topik');
            $.ajax({
                url: urlHapusRelasi,
                type: 'POST',
                dataType: 'json',
                data: dataDenganCsrf({ id_halaman: halamanAktif, id_topik: idTopik })
            }).done(function (response) {
                perbaruiCsrf(response);
                $('#tabelBukuII .btn-detail-buku-ii[data-id="' + halamanAktif + '"]').trigger('click');
            }).fail(function () {
                alert('Gagal melepas hubungan topik.');
            });
        });
    });
})(jQuery);
</script>
