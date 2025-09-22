<style>
    .content-wrapper {
        padding: 20px;
        background: #f4f6f9;
    }

    .box {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .box-header {
        background: #f1c40f;
        padding: 10px 15px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 6px;
    }

    .row-layout {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .col-left {
        flex: 1 1 55%;
    }

    .col-right {
        flex: 1 1 40%;
    }

    .pdf-preview {
        width: 100%;
        height: 450px;
        border: none;
        border-radius: 8px;
    }

    table {
        width: 100%;
        font-size: 14px;
        border-collapse: collapse;
    }

    th, td {
        padding: 6px 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background: #f9f9f9;
        font-weight: 600;
    }

    .btn-custom {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 14px;
        font-size: 14px;
        border-radius: 5px;
        background: #28a745;
        color: white;
        text-decoration: none;
    }

    .btn-custom:hover {
        background: #218838;
    }

    @media(max-width: 768px) {
        .row-layout {
            flex-direction: column;
        }

        .pdf-preview {
            height: 300px;
        }
    }
</style>

<div class="content-wrapper">
    <div class="box">
        <div class="box-header">
            <i class="fas fa-file-archive"></i> Detail Surat Masuk
        </div>

        <div class="box-body row-layout">
            <!-- Preview -->
            <div class="col-left">
                <?php
                    $file_path = base_url('./media/suratmasuk/' . $view['berkas']);
                    $ext = pathinfo($view['berkas'], PATHINFO_EXTENSION);
                    if (strtolower($ext) === 'pdf') {
                ?>
                    <embed src="<?= $file_path ?>" type="application/pdf" class="pdf-preview" />
                <?php } else { ?>
                    <p><i class="fas fa-file-alt fa-4x text-muted"></i></p>
                    <p class="text-muted">File tidak bisa ditampilkan langsung (<?= $ext ?>)</p>
                <?php } ?>

                <a href="<?= $file_path ?>" target="_blank" class="btn btn-custom">
                    <i class="fas fa-download"></i> Unduh Surat
                </a>
            </div>

            <!-- Identitas -->
            <div class="col-right">
                <table>
                    <tr><th>Nama Surat</th><td><?= $view['nama_surat'] ?></td></tr>
                    <tr><th>Nomor Surat</th><td><?= $view['nomor'] ?></td></tr>
                    <tr><th>Tanggal Surat</th><td><?= $view['tanggal'] ?></td></tr>
                    <tr><th>Pengirim</th><td><?= $view['pengirim'] ?></td></tr>
                    <tr><th>Perihal</th><td><?= $view['perihal'] ?></td></tr>
                    <tr><th>Disposisi</th><td><i class="fas fa-check-circle text-success"></i> <?= $view['disposisi'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
