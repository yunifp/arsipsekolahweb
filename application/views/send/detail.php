<style>
/* Layout dua kolom dan gaya */
.row-layout {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 20px;
}

.col-left {
    flex: 1 1 60%;
    text-align: center;
}

.col-right {
    flex: 1 1 35%;
}

.pdf-preview {
    height: 500px; /* Ukuran preview lebih kecil */
    width: 100%;
    border: none;
    border-radius: 10px;
}

@media(max-width: 768px){
    .row-layout {
        flex-direction: column;
    }

    .col-left, .col-right {
        width: 100%;
    }

    .pdf-preview {
        height: 350px; /* Ukuran preview kecil pada perangkat kecil */
    }
}

.box-header {
    background-color: #f1c40f;
    padding: 10px;
    font-weight: bold;
    border-radius: 5px;
}
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="box">
            <div class="box-header">
                <i class="fas fa-file-archive"></i> Detail Surat Keluar
            </div>

            <div class="box-body row-layout">
                <!-- Kolom Kiri: Preview -->
                <div class="col-left text-center">
                    <?php
                        $file_path = base_url('./media/suratkeluar/' . $views['berkas']);
                        $ext = pathinfo($views['berkas'], PATHINFO_EXTENSION);
                        if (strtolower($ext) === 'pdf') {
                    ?>
                        <embed src="<?= $file_path ?>" type="application/pdf" class="pdf-preview" />
                    <?php } else { ?>
                        <p><i class="fas fa-file-alt fa-5x text-muted"></i></p>
                        <p class="text-muted">File tidak bisa ditampilkan langsung (<?= $ext ?>)</p>
                    <?php } ?>

                    <a href="<?= $file_path ?>" target="_blank" class="btn btn-success" style="margin-top: 10px;">
                        <i class="fas fa-download"></i> Unduh Surat
                    </a>
                </div>

                <!-- Kolom Kanan: Identitas Surat -->
                <div class="col-right">
                    <table>
                        <tr><th>Nama Surat</th><td><?= $views['namasurat'] ?></td></tr>
                        <tr><th>Nomor Surat</th><td><?= $views['nomor'] ?></td></tr>
                        <tr><th>Tanggal Surat</th><td><?= $views['tanggal'] ?></td></tr>
                        <tr><th>Pengirim</th><td><?= $views['pengirim'] ?></td></tr>
                        <tr><th>Tertuju</th><td><?= $views['tertuju'] ?></td></tr>
                        <tr><th>Alamat</th><td><i class="fas fa-map-marker-alt"></i> <?= $views['alamat'] ?></td></tr>
                        <tr><th>Perihal</th><td><?= $views['perihal'] ?></td></tr>
                        <tr><th>Disposisi</th><td><span class="text-success"><i class="fas fa-check-circle"></i></span> <?= $views['disposisi'] ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
