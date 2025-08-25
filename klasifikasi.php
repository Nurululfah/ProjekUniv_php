<?php
session_start();

//notif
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

          // Redirect ke login jika belum login
          if (!isset($_SESSION['nama']) || !isset($_SESSION['admin'])) {
            header("Location: login.php");
            exit();
          }
          include 'koneksi.php';
          include 'layouts/header.php';
          include 'layouts/navbar.php';
          include 'layouts/sidebar.php';
          ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Klasifikasi Surat</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <form method="GET" action="" class="form-inline d-flex justify-content-end mt-3 mb-1 position-relative" style="margin-right: 65px;">
      <div class="input-group input-group-sm">
        <input type="text" id="search" class="form-control" name="search" placeholder="Cari Kode surat dan Nama..." autocomplete="off" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
        <div class="input-group-append">
          <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </div>
      <div id="search-suggestions" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
    </form>

    <div class="content">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Klasifikasi Surat</h3>
                
               <div class="card-tools d-flex gap-2">
              <button class="btn btn-primary btn-sm mr-2" data-toggle="modal" data-target="#modal-tambah">
                <i class="fas fa-plus"></i> Tambah Data
              </button>
              <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-import">
                <i class="fas fa-file-upload"></i> Import Data
              </button>
            </div>
              </div>

              <div class="card-body">
                <?php
                if (isset($_GET['info'])) {
                  if ($_GET['info'] == "hapus") { ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h5><i class="icon fas fa-trash"></i> Sukses</h5>
                      Data berhasil dihapus
                    </div>
                  <?php } else if ($_GET['info'] == "simpan") { ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h5><i class="icon fas fa-check"></i> Sukses</h5>
                      Data berhasil disimpan
                    </div>
                  <?php } else if ($_GET['info'] == "update") { ?>
                    <div class="alert alert-success alert-dismissible">
                      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h5><i class="icon fas fa-edit"></i> Sukses</h5>
                      Data berhasil diupdate
                    </div>
                <?php }
                } ?>

               <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Uraian</th>
                    <th class="text-right" style="width: 18%;">
                      Tindakan
                      <button type="button" class="btn btn-link p-0 ml-2" data-toggle="modal" data-target="#modalPengaturan" title="Atur jumlah data yang ditampilkan">
                        <i class="fas fa-cog"></i>
                      </button>
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  include "koneksi.php";

                  $search = isset($_GET['search']) ? $_GET['search'] : '';
                  if ($search != '') {
                    $query = mysqli_query($koneksi, "SELECT * FROM tbl_klasifikasi WHERE kode LIKE '%$search%' OR nama LIKE '%$search%'");
                  } else {
                    $query = mysqli_query($koneksi, "SELECT * FROM tbl_klasifikasi");
                  }

                  if (!$query) {
                    die("Query error: " . mysqli_error($koneksi));
                  }

                  $jumlah_data = mysqli_num_rows($query);

                  if ($jumlah_data > 0) {
                    while ($data = mysqli_fetch_array($query)) {
                  ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data['kode']; ?> </td>
                        <td><?= $data['nama'] ?></td>
                        <td><?= $data['uraian'] ?></td>
                        <td>
                          <div class="mb-1">
                            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-ubah<?= $data['id_klasifikasi'] ?>">
                              <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-hapus<?= $data['id_klasifikasi'] ?>">
                              <i class="fas fa-trash"></i> Hapus
                            </button>
                          </div>
                        </td>
                      </tr>

                      <!-- Modal Hapus -->
                      <div class="modal fade" id="modal-hapus<?= $data['id_klasifikasi']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Hapus Klasifikasi Surat</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="tindakan/hapussm.php" method="post">
                              <div class="modal-body">
                                <p>Apakah Anda yakin akan menghapus data ini?</p>
                                <ul>
                                  <p><strong>Kode :</strong> <?= $data['kode']; ?></p>
                                  <p><strong>Nama :</strong> <?= $data['nama']; ?></p>
                                  <p><strong>Uraian :</strong> <?= $data['uraian']; ?></p>
                                </ul>
                                <input type="hidden" name="id_klasifikasi" value="<?= $data['id_klasifikasi']; ?>">
                              </div>
                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Hapus</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Modal Ubah -->
                      <div class="modal fade" id="modal-ubah<?= $data['id_klasifikasi']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Klasifikasi Surat</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form method="post" action="tindakan/editsm.php">
                              <div class="modal-body">
                                <input type="hidden" name="id_klasifikasi" value="<?= $data['id_klasifikasi']; ?>">
                                <div class="form-group">
                                  <label>Kode</label>
                                  <input type="text" name="kode" value="<?= $data['kode']; ?>" class="form-control" placeholder="Kode">
                                </div>
                                <div class="form-group">
                                  <label>Nama</label>
                                  <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control" placeholder="Nama">
                                </div>
                                <div class="form-group">
                                  <label>Uraian</label>
                                  <input type="text" name="uraian" value="<?= $data['uraian']; ?>" class="form-control" placeholder="Isi Uraian">
                                </div>
                              </div>
                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                  <?php
                    }
                  }
                  ?>
                </tbody>
              </table>

              <?php if ($jumlah_data == 0): ?>
                <div class="text-center mt-4 mb-2">
                  <p class="text-muted">Tidak ada data yang ditemukan. <a href="#" data-toggle="modal" data-target="#modal-tambah">Tambah data baru</a></p>
                </div>
              <?php endif; ?>


                <!-- modal pengaturan -->
                <div class="modal fade" id="modalPengaturan" tabindex="-1" role="dialog" aria-labelledby="modalPengaturanLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h5 class="modal-title" id="modalPengaturanLabel">Jumlah data yang ditampilkan per halaman</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>
                        <div class="modal-body">
                        <select class="form-control">
                            <option>5</option>
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- Modal Tambah -->
                <div class="modal fade" id="modal-tambah">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h4 class="modal-title">Tambah Klasifikasi Surat</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <form method="post" action="tindakan/simpan_suratsm.php">
                        <div class="modal-body">
                          <div class="form-group">
                            <label>Kode</label>
                            <input type="text" class="form-control" name="kode" placeholder="Kode">
                          </div>
                          <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" placeholder="Nama">
                          </div>
                          <div class="form-group">
                            <label>Uraian</label>
                            <textarea name="uraian" class="form-control" rows="3"></textarea>
                          </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- End Modal -->

                <!-- Modal Import -->
              <div class="modal fade" id="modal-import">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="tindakan/import_klasifikasi.php" method="post" enctype="multipart/form-data">
                      <div class="modal-header">
                        <h4 class="modal-title">Import Data Klasifikasi</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <p>Silakan pilih file referensi kode klasifikasi berformat *.csv (file excel) lalu klik tombol "Import" untuk melakukan import file. Contoh format file csv bisa di download melalui link dibawah ini.</p>
                        <div class="form-group">
                          <label for="file_excel">Pilih File</label>
                          <input type="file" class="form-control-file" name="file_excel" accept=".xls,.xlsx,.csv" required>
                        </div>
                      <a href="upload/contoh_format.csv" download>
                        <i class="fa fa-download" aria-hidden="true"></i> DOWNLOAD CONTOH FORMAT FILE CSV
                      </a>
                      </div>
                      <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Import</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>


              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- /.content-wrapper -->

<?php
include 'layouts/footer.php';
?>