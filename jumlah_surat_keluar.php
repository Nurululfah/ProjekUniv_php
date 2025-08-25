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
            <h1 class="m-0">Jumlah Surat Masuk</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <form method="GET" action="" class="form-inline d-flex justify-content-end mt-3 mb-1 position-relative" style="margin-right: 65px;">
      <div class="input-group input-group-sm">
        <input type="text" id="search" class="form-control" name="search" placeholder="Cari No surat dan agenda..." autocomplete="off" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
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
                <h3 class="card-title">Data Surat Masuk</h3>
                <div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <div class="input-group-append">
                      <button type="submit" class="btn btn-primary" data-toggle="modal" data-target="#modal-tambah">
                        <i class="fas fa-plus"></i> Tambah Data
                      </button>
                    </div>
                  </div>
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
                      <th>Isi Ringkas <br>File</th>
                      <th>Tujuan</th>
                      <th>No. Surat <br>Tgl Surat</th>
                      <th>Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    include "koneksi.php";

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    if ($search != '') {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_keluar WHERE no_surat LIKE '%$search%' OR no_agenda LIKE '%$search%'");
                    } else {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_keluar");
                    }

                    if (!$query) {
                      die("Query error: " . mysqli_error($koneksi));
                    }

                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td>
                        <?= $data['isi']; ?>
                        <div class="mt-2">
                        <strong>File:</strong>
                        <?php if (!empty($data['file'])): ?>
                            <a href="upload/surat_keluar/<?= htmlspecialchars($data['file']); ?>" 
                              class="btn btn-sm btn-outline-primary mt-1" target="_blank">
                                <i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['file']); ?>
                            </a>
                        <?php else: ?>
                            <em class="text-muted">Tidak ada file yang di-upload</em>
                        <?php endif; ?>
                    </div>
                    </td>
                        <td><?= $data['tujuan'] ?></td>
                        <td><?= $data['no_surat'] ?><br><?= date('d-m-Y', strtotime($data['tgl_surat'])) ?></td>
                        <td>
                          <div class="mb-1">
                            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-ubah<?= $data['id_surat'] ?>">
                              <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-hapus<?= $data['id_surat'] ?>">
                              <i class="fas fa-trash"></i> Hapus
                            </button>
                          </div>
                          <div>
                          <a href="tindakan/printsm.php?id_surat=<?= $data['id_surat'] ?>" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-print"></i> Print
                        </a>
                          </div>
                        </td>
                      </tr>

                      <!-- Modal Hapus -->
                      <div class="modal fade" id="modal-hapus<?= $data['id_surat']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Hapus Data Surat</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="tindakan/hapussm.php" method="post">
                              <div class="modal-body">
                                <p>Apakah Anda Yakin Akan Menghapus Surat dengan Isi Ringkas <b><?= $data['isi'] ?></b>?</p>
                                <input type="hidden" name="id_surat" value="<?= $data['id_surat']; ?>">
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
                      <div class="modal fade" id="modal-ubah<?= $data['id_surat']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Surat Keluar</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                           <form method="post" action="tindakan/editsk.php" enctype="multipart/form-data">
                            <div class="modal-body">
                              <input type="hidden" name="id_surat" value="<?= $data['id_surat']; ?>">

                              <div class="row">
                                <!-- Kolom kiri -->
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label>Nomor Agenda</label>
                                    <input type="text" name="no_agenda" value="<?= $data['no_agenda']; ?>" class="form-control" placeholder="Nomor Agenda">
                                  </div>
                                  <div class="form-group">
                                    <label>Nomor Surat</label>
                                    <input type="text" name="no_surat" value="<?= $data['no_surat']; ?>" class="form-control" placeholder="Nomor Surat">
                                  </div>
                                  <div class="form-group">
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Isi ringkas surat"><?= $data['keterangan']; ?></textarea>
                                  </div>
                                </div>

                                <!-- Kolom kanan -->
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label>Tujuan Surat</label>
                                    <input type="text" name="tujuan" value="<?= $data['tujuan']; ?>" class="form-control" placeholder="Tujuan">
                                  </div>
                                  <div class="form-group">
                                    <label>Tanggal Surat</label>
                                    <input type="date" name="tgl_surat" value="<?= $data['tgl_surat']; ?>" class="form-control">
                                  </div>
                                 
                                </div>
                              </div>
                              <div class="form-group">
                              <label for="fileUpload" class="d-block font-weight-bold">FILE</label>
                              <div class="custom-file">
                                <input type="file" class="custom-file-input" id="fileUpload" name="file"
                                      accept=".jpg,.jpeg,.png,.doc,.docx,.pdf">
                                <label class="custom-file-label" for="fileUpload"><?= $data['file']; ?></label>
                              </div>
                              <small class="form-text text-danger mt-2">
                                *Format file yang diperbolehkan: *.JPG, *.PNG, *.DOC, *.DOCX, *.PDF dan ukuran maksimal file 10 MB!
                              </small>
                            </div>
                            <!-- Footer buttons -->
                            <div class="modal-footer justify-content-between">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                           </div>
                            </div> 
                          </form>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </tbody>
                </table>

                <!-- Modal Tambah -->
                <div class="modal fade" id="modal-tambah">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h4 class="modal-title">Tambah Data Surat</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                     <form method="post" action="simpan_surat.php">
                      <div class="modal-body">
                        <div class="row">
                          <!-- Kolom kiri -->
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Nomor Agenda</label>
                              <input type="text" class="form-control" name="no_agenda" placeholder="Nomor Agenda">
                            </div>
                            <div class="form-group">
                              <label>Nomor Surat</label>
                              <input type="text" class="form-control" name="no_surat" placeholder="Nomor Surat">
                            </div>
                            <div class="form-group">
                              <label>Keterangan</label>
                              <input type="text" class="form-control" name="keterangan" placeholder="Keterangan">
                            </div>
                          </div>

                          <!-- Kolom kanan -->
                          <div class="col-md-6">
                            <div class="form-group">
                              <label>Tujuan</label>
                              <input type="text" class="form-control" name="tujuan" placeholder="Tujuan Surat">
                            </div>
                            <div class="form-group">
                              <label>Tanggal Surat</label>
                              <input type="date" class="form-control" name="tgl_surat">
                            </div>
                            <div class="form-group">
                              <label>Isi</label>
                              <textarea name="isi" class="form-control" rows="3"></textarea>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                      <label for="fileUpload" class="d-block font-weight-bold">FILE</label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="fileUpload" name="file_surat"
                              accept=".jpg,.jpeg,.png,.doc,.docx,.pdf">
                        <label class="custom-file-label" for="fileUpload">Upload file/scan gambar surat keluar</label>
                      </div>
                      <small class="form-text text-danger mt-2">
                        *Format file yang diperbolehkan: *.JPG, *.PNG, *.DOC, *.DOCX, *.PDF dan ukuran maksimal file 10 MB!
                      </small>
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