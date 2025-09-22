<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Background Gradient */
    .content-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #2c3e50, #3498db);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 30px; /* Perbesar padding */
    }

    /* Transparent Box Styling */
    .box {
        background: rgba(255, 255, 255, 0.85); /* semi-transparent */
        border-radius: 12px;
        padding: 40px; /* Perbesar padding */
        max-width: 1200px;
        width: 100%;
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.3); /* Perbesar shadow */
    }

    .box-header {
        background: rgba(0, 123, 255, 0.9);
        color: white;
        padding: 18px 25px; /* Perbesar padding */
        border-radius: 10px 10px 0 0;
        font-size: 24px; /* Perbesar ukuran font */
        font-weight: bold;
        text-align: center;
    }

    .row-layout {
        display: flex;
        flex-wrap: wrap;
        gap: 40px; /* Perbesar gap antar kolom */
        margin-top: 40px; /* Perbesar margin atas */
    }

    .col-left, .col-right {
        flex: 1 1 48%; /* Perbesar lebar kolom */
    }

    .pdf-preview {
        height: 600px; /* Perbesar ukuran preview PDF */
        width: 100%;
        border: none;
        border-radius: 12px; /* Tambah radius untuk sudut yang lebih halus */
    }

    /* Button Styling */
    .btn-custom {
        border-radius: 30px;
        padding: 15px 30px; /* Perbesar padding tombol */
        font-size: 18px; /* Perbesar ukuran font tombol */
        font-weight: 600; /* Perbesar font-weight tombol */
        display: inline-flex;
        align-items: center;
        gap: 10px; /* Perbesar gap antar icon dan teks */
        text-decoration: none;
        margin-top: 20px; /* Perbesar margin atas */
    }

    .btn-success {
        background: #28a745;
        color: #fff;
        border: none;
    }

    .btn-success:hover {
        background: #218838;
    }

    .btn-primary {
        background: #1abc9c;
        color: #fff;
    }

    .btn-primary:hover {
        background: #16a085;
    }

    .btn-secondary {
        background: #e74c3c;
        color: #fff;
    }

    .btn-secondary:hover {
        background: #c0392b;
    }

    /* Table Styling */
    table {
        width: 100%;
        margin-top: 20px; /* Perbesar margin atas */
        border-collapse: collapse;
    }

    th, td {
        padding: 16px; /* Perbesar padding */
        font-size: 18px; /* Perbesar ukuran font */
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: rgba(249, 249, 249, 0.9);
        font-weight: bold;
    }

    /* Button positioning */
    .btn-top-left, .btn-top-right {
        position: absolute;
        top: 30px; /* Perbesar jarak atas */
        z-index: 10;
        padding: 15px 30px; /* Perbesar padding tombol */
        font-size: 18px; /* Perbesar ukuran font tombol */
        border-radius: 30px;
        font-weight: bold;
    }

    .btn-top-left {
        left: 30px; /* Perbesar jarak kiri */
        background: #e74c3c;
        color: white;
    }

    .btn-top-right {
        right: 30px; /* Perbesar jarak kanan */
        background: #1abc9c;
        color: white;
    }

    .btn-top-left:hover {
        background: #c0392b;
    }

    .btn-top-right:hover {
        background: #16a085;
    }

    @media(max-width: 768px){
        .pdf-preview {
            height: 350px; /* Perkecil sedikit ukuran preview di perangkat kecil */
        }

        .row-layout {
            flex-direction: column;
        }

        .col-left, .col-right {
            width: 100%;
        }
    }
</style>

<div class="content-wrapper">
    <!-- Back and Home Buttons -->
    <button onclick="window.history.back();" class="btn-top-left">
        <i class="fas fa-arrow-left"></i> Kembali
    </button>
    <a href="<?= base_url('home') ?>" class="btn-top-right">
        <i class="fas fa-home"></i> Beranda
    </a>

    <div class="box">
        <div class="box-header">
            <i class="fas fa-file-pdf"></i> Detail Ijazah
        </div>

        <div class="box-body row-layout">
            <!-- Preview -->
            <div class="col-left">
                <?php
                    $file_path = base_url('./media/ijazah/'.$detail['berkas']);
                    $ext = pathinfo($detail['berkas'], PATHINFO_EXTENSION);
                    if (strtolower($ext) === 'pdf') {
                ?>
                    <embed src="<?= $file_path ?>" type="application/pdf" class="pdf-preview" />
                <?php } else { ?>
                    <p><i class="fas fa-file-alt fa-5x text-muted"></i></p>
                    <p class="text-muted">File tidak bisa ditampilkan langsung (<?= $ext ?>)</p>
                <?php } ?>

                <a href="<?= $file_path ?>" target="_blank" class="btn btn-custom btn-success">
                    <i class="fas fa-download"></i> Unduh Ijazah
                </a>
            </div>

            <!-- Data Table -->
            <div class="col-right">
                <table>
                    <tr><th>Nama Lengkap</th><td><?= $detail['nama_lengkap'] ?></td></tr>
                    <tr><th>Tempat, Tgl Lahir</th><td><?= $detail['tempat_lahir'].' / '.$detail['tgl_lahir'] ?></td></tr>
                    <tr><th>No. Peserta Ujian</th><td><?= $detail['no_un'] ?></td></tr>
                    <tr><th>Nomor Ijazah</th><td><?= $detail['no_ijazah'] ?></td></tr>
                    <tr><th>Tahun Lulus</th><td><?= $detail['tahun_lulus'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
