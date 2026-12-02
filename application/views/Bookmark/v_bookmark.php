    <style>
        /* Batasi seluruh area tabel agar tidak melewati box daftar bookmark. */
        #tabelBookmark_wrapper,
        #tabelBookmark_wrapper .dataTables_scroll,
        .bookmark-table-wrap {
            width: 100%;
            max-width: 100%;
        }

        .bookmark-table-wrap {
            overflow-x: auto;
        }

        #tabelBookmark {
            width: 100% !important;
            max-width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
        }

        #tabelBookmark th,
        #tabelBookmark td {
            white-space: normal !important;
            overflow-wrap: anywhere;
            word-wrap: break-word;
            word-break: break-word;
            vertical-align: top;
        }

        #tabelBookmark td a {
            display: inline-block;
            max-width: 100%;
            overflow-wrap: anywhere;
            word-break: break-all;
        }

        #tabelBookmark th:nth-child(1),
        #tabelBookmark td:nth-child(1) { width: 5%; }

        #tabelBookmark th:nth-child(2),
        #tabelBookmark td:nth-child(2) { width: 23%; }

        #tabelBookmark th:nth-child(3),
        #tabelBookmark td:nth-child(3) { width: 42%; }

        #tabelBookmark th:nth-child(4),
        #tabelBookmark td:nth-child(4) { width: 18%; }

        #tabelBookmark th:nth-child(5),
        #tabelBookmark td:nth-child(5) { width: 12%; }

        #tabelBookmark td:last-child {
            white-space: nowrap !important;
        }
    </style>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Bookmark <small>Pengelolaan tautan tersimpan</small></h1>
        </section>
        <section class="content">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Folder</label>
                            <select id="filter_folder" class="form-control">
                                <option value="">Semua Folder</option>
                                <?php foreach ($folder as $f): ?>
                                    <option value="<?= (int)$f->id; ?>"><?= html_escape($f->folder_path); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label>Cari Bookmark</label>
                            <input type="text" id="keyword" class="form-control" placeholder="Cari judul, alamat URL, folder, atau catatan...">
                        </div>
                        <div class="col-md-3" style="padding-top:25px;">
                            <button type="button" class="btn btn-primary" id="btnTambah"><i class="fa fa-plus"></i> Tambah Bookmark</button>
                            <button type="button" class="btn btn-default" id="btnReset"><i class="fas fa-sync"></i></button>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <div class="bookmark-table-wrap">
                    <table id="tabelBookmark" class="table table-bordered table-striped table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th width="45">No.</th>
                                <th>Nama Bookmark</th>
                                <th>Alamat URL</th>
                                <th>Folder</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
<div class="modal fade" id="modalBookmark">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formBookmark">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="judulModal">Tambah Bookmark</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="bookmark_id">
                    <div class="form-group">
                        <label>Nama Bookmark</label>
                        <input type="text" class="form-control" name="judul" id="judul" required maxlength="500">
                    </div>
                    <div class="form-group">
                        <label>Alamat URL</label>
                        <input type="text" class="form-control" name="url" id="url" required placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label>Folder</label>
                        <select class="form-control" name="folder_id" id="folder_id" required>
                            <?php foreach ($folder as $f): ?>
                                <option value="<?= (int)$f->id; ?>"><?= html_escape($f->folder_path); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan (opsional)</label>
                        <textarea class="form-control" name="catatan" id="catatan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function($) {
    var base = "<?= site_url('Bookmark'); ?>";
    var table;

    function esc(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    function loadTable() {
        if (table) table.destroy();
        table = $('#tabelBookmark').DataTable({
            processing: true,
            autoWidth: false,
            responsive: false,
            scrollX: false,
            ajax: {
                url: base + '/load_data',
                type: 'POST',
                data: function(d) {
                    d.search = $('#keyword').val();
                    d.folder_id = $('#filter_folder').val();
                }
            },
            columns: [
                {data: 'no'},
                {data: 'judul', render: function(d) { return '<strong>' + esc(d) + '</strong>'; }},
                {data: 'url', render: function(d) {
                    var safe = esc(d);
                    return '<a href="' + safe + '" target="_blank" rel="noopener noreferrer">' + safe + '</a>';
                }},
                {data: 'folder_path', render: function(d) { return esc(d); }},
                {data: null, orderable: false, searchable: false, render: function(d, type, row) {
                    return '<button class="btn btn-xs btn-warning btnEdit" data-id="' + row.id + '" title="Ubah"><i class="fas fa-pen"></i></button> ' +
                           '<button class="btn btn-xs btn-danger btnHapus" data-id="' + row.id + '" title="Hapus"><i class="fa fa-trash"></i></button>';
                }}
            ],
            pageLength: 25,
            order: [[1, 'asc']]
        });
    }

    $(function() {
        loadTable();
        $('#keyword').on('keyup', function() { table.ajax.reload(); });
        $('#filter_folder').on('change', function() { table.ajax.reload(); });
        $('#btnReset').on('click', function() {
            $('#keyword').val('');
            $('#filter_folder').val('');
            table.ajax.reload();
        });
        $('#btnTambah').on('click', function() {
            $('#formBookmark')[0].reset();
            $('#bookmark_id').val('');
            $('#judulModal').text('Tambah Bookmark');
            $('#modalBookmark').modal('show');
        });
        $('#tabelBookmark').on('click', '.btnEdit', function() {
            $.getJSON(base + '/detail/' + $(this).data('id'), function(row) {
                $('#bookmark_id').val(row.id);
                $('#judul').val(row.judul);
                $('#url').val(row.url);
                $('#folder_id').val(row.folder_id);
                $('#catatan').val(row.catatan);
                $('#judulModal').text('Ubah Bookmark');
                $('#modalBookmark').modal('show');
            });
        });
        $('#formBookmark').on('submit', function(e) {
            e.preventDefault();
            $.post(base + '/simpan', $(this).serialize(), function(res) {
                alert(res.message);
                if (res.success) {
                    $('#modalBookmark').modal('hide');
                    table.ajax.reload(null, false);
                }
            }, 'json');
        });
        $('#tabelBookmark').on('click', '.btnHapus', function() {
            if (!confirm('Hapus bookmark ini?')) return;
            $.post(base + '/hapus/' + $(this).data('id'), function(res) {
                alert(res.message);
                table.ajax.reload(null, false);
            });
        });
    });
})(jQuery);
</script>
