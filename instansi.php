<?php
session_start();

// Notifikasi
if (isset($_GET['info'])) {
  if ($_GET['info'] == "gagal") { ?>
    <div class="alert alert-warning alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-exclamation-triangle"></i> Mohon Maaf</h5>
      Login gagal! Username atau password salah.
    </div>
<?php 
  } else if ($_GET['info'] == "logout") { ?>
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-check"></i> Terimakasih</h5>
      Anda telah berhasil logout.
    </div>
<?php 
  } else if ($_GET['info'] == "login") { ?>
    <div class="alert alert-info alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
      <h5><i class="icon fas fa-info"></i> Mohon Maaf</h5>
      Anda harus login terlebih dahulu.
    </div>
<?php 
  }
}
// Redirect jika belum login
if (!isset($_SESSION['nama']) || !isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// Include layout
include 'koneksi.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
include 'layouts/sidebar.php';
?>

<!-- Mulai konten utama -->
<!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
        </div>
      </div>
    </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-center"> <!-- Ketengah -->
        <div class="col-md-12">
          <!-- General form elements -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Manajemen Instansi</h3>
            </div>
            <!-- form start -->
          <form>
          <div class="card-body">
             <?php
              include "koneksi.php";

              $query = mysqli_query($koneksi, "SELECT * FROM tbl_instansi");
              if (!$query) {
                die("Query error: " . mysqli_error($koneksi));
              }
              $data = mysqli_fetch_array($query); // Ambil satu baris (karena isinya biasanya 1)
              ?>

            <div class="row">
              <!-- Kolom Kiri -->
              <div class="col-md-6">
                 <div class="form-group">
                   <label>Nama Instansi</label>
                    <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
                <div class="form-group">
                   <label>Alamat</label>
                    <input type="text" name="alamat" value="<?= $data['alamat']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
                <div class="form-group">
                   <label>Website</label>
                    <input type="text" name="website" value="<?= $data['website']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
              </div>

              <!-- Kolom Kanan -->
              <div class="col-md-6">
                <div class="form-group">
                   <label>Nama Fakultas</label>
                    <input type="text" name="institusi" value="<?= $data['institusi']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
                <div class="form-group">
                   <label>Nama Dekan</label>
                    <input type="text" name="kepsek" value="<?= $data['kepsek']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
                <div class="form-group">
                   <label>NIDN Dekan</label>
                    <input type="text" name="nidn" value="<?= $data['nidn']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
                <div class="form-group">
                   <label>Email Fakultas</label>
                    <input type="email" name="email" value="<?= $data['email']; ?>" class="form-control" placeholder="Nomor Agenda">
                  </div>
              </div>
            </div>

            <!-- Upload File: dibatasi ke col-md-6 -->
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="fileUpload" class="font-weight-bold">FILE</label>
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="fileUpload" name="file"
                      accept=".jpg,.jpeg,.png,.doc,.docx,.pdf">
                    <label class="custom-file-label" for="fileUpload"><?= $data['file']; ?></label>
                  </div>
                  <small class="form-text text-danger mt-2">
                  *Format file yang diperbolehkan hanya *.JPG, *.PNG dan ukuran maksimal file 10 MB. Disarankan gambar berbentuk kotak atau lingkaran!
                  </small>
                </div>
              </div>
                <div class="col-md-6 d-flex align-items-center">
                <div>
                  <img src="upload/<?= $data['logo']; ?>" alt="Preview" class="img-thumbnail" style="max-width: 150px;">
                </div>
              </div>
            </div>
          </div> <!-- /.card-body -->

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-default">Batal</button>
          </div>
        </form>
         </div>
          <!-- /.card -->
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /.content-wrapper -->

<?php
include 'layouts/footer.php';
?>
