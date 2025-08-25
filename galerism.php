<?php
session_start();
include 'koneksi.php';

// Redirect ke login jika belum login
if (!isset($_SESSION['nama']) || !isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'layouts/header.php';
include 'layouts/navbar.php';
include 'layouts/sidebar.php';

// Fungsi untuk format tanggal ke Bahasa Indonesia
function indoDate($date) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    );
    $pecah = explode('-', $date);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Cek apakah form disubmit
$formSubmitted = isset($_POST['submit']);
$result = [];
$dari_tanggal = '';
$sampai_tanggal = '';

if ($formSubmitted) {
    $dari_tanggal = $_POST['dari_tanggal'];
    $sampai_tanggal = $_POST['sampai_tanggal'];

    if ($dari_tanggal !== "" && $sampai_tanggal !== "") {
        $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_masuk WHERE tgl_diterima BETWEEN '$dari_tanggal' AND '$sampai_tanggal' ORDER BY tgl_diterima DESC");
        $result = mysqli_fetch_all($query, MYSQLI_ASSOC);
    }
} else {
    // Ambil 10 data terbaru sebagai default sebelum filter
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_masuk ORDER BY tgl_diterima DESC LIMIT 10");
    $result = mysqli_fetch_all($query, MYSQLI_ASSOC);
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container">
            <h3 class="mb-3">Galeri Surat Masuk</h3>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container">
            <!-- Filter Form -->
            <form method="post" action="">
                <div class="form-row align-items-end">
                    <div class="form-group col-md-4">
                        <label for="dari_tanggal">Dari Tanggal</label>
                        <input type="date" class="form-control" name="dari_tanggal" value="<?= $formSubmitted ? $dari_tanggal : '' ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="sampai_tanggal">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="sampai_tanggal" value="<?= $formSubmitted ? $sampai_tanggal : '' ?>" required>
                    </div>
                    <div class="form-group col-md-2">
                        <button type="submit" name="submit" class="btn btn-success btn-block">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                    </div>

                    <?php if ($formSubmitted): ?>
                    <div class="form-group col-md-2">
                        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-danger btn-block">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Notifikasi Tanggal -->
            <?php if ($formSubmitted): ?>
                <div class="alert alert-info mt-3" role="alert">
                    Galeri Surat Masuk dari tanggal <strong><?= indoDate($dari_tanggal) ?></strong> sampai dengan tanggal <strong><?= indoDate($sampai_tanggal) ?></strong>.
                </div>
            <?php endif; ?>

            <!-- Data Tabel -->
            <div class="row">
                <?php if (!empty($result)): ?>
                    <?php foreach ($result as $row): ?>
                        <?php
                        $file = $row['file'];
                        if (empty($file)) continue;

                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        $filePath = 'upload/surat_masuk/' . $file;
                        $tanggal = indoDate($row['tgl_diterima']);

                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                            // Tampilkan gambar
                            echo '
                            <div class="col-md-3 mb-4">
                                <div class="card">
                                    <img src="' . $filePath . '" class="card-img-top img-fluid" alt="Lampiran">
                                    <div class="card-body text-center">
                                        <p class="card-text">' . $tanggal . '</p>
                                        <a href="' . $filePath . '" target="_blank" class="btn btn-success btn-sm">Lihat Tampilan penuh</a>
                                    </div>
                                </div>
                            </div>';
                        } elseif (in_array($ext, ['pdf'])) {
                            // Tampilkan ikon PDF
                            echo '
                            <div class="col-md-3 mb-4">
                                <div class="card text-center">
                                    <img src="assets/img/pdf.png" class="card-img-top img-fluid p-4" style="height: 150px; object-fit: contain;" alt="PDF">
                                    <div class="card-body">
                                        <p class="card-text">' . $tanggal . '</p>
                                        <a href="' . $filePath . '" target="_blank" class="btn btn-danger btn-sm">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>';
                        } elseif (in_array($ext, ['doc', 'docx'])) {
                            // Tampilkan ikon Word
                            echo '
                            <div class="col-md-3 mb-4">
                                <div class="card text-center">
                                    <img src="assets/img/word.png" class="card-img-top img-fluid p-4" style="height: 150px; object-fit: contain;" alt="Word">
                                    <div class="card-body">
                                        <p class="card-text">' . $tanggal . '</p>
                                        <a href="' . $filePath . '" target="_blank" class="btn btn-primary btn-sm">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>';
                        } else {
                            // Jika ekstensi tidak dikenali
                            echo '
                            <div class="col-md-3 mb-4">
                                <div class="card text-center">
                                    <img src="./assets/img/file.png" class="card-img-top img-fluid p-4" style="height: 150px; object-fit: contain;" alt="File">
                                    <div class="card-body">
                                        <p class="card-text">' . $tanggal . '</p>
                                        <a href="' . $filePath . '" target="_blank" class="btn btn-secondary btn-sm">Lihat Detail</a>
                                    </div>
                                </div>
                            </div>';
                        }
                        ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center">
                            Tidak ada data surat masuk pada rentang tanggal yang dipilih.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>
