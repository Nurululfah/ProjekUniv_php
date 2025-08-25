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
            <h1 class="m-0">Manajemen User</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <form method="GET" action="" class="form-inline d-flex justify-content-end mt-3 mb-1 position-relative" style="margin-right: 65px;">
      <div class="input-group input-group-sm">
        <input type="text" id="search" class="form-control" name="search" placeholder="Cari user dan nip..." autocomplete="off" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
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
                <h3 class="card-title">Data User</h3>
                <div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                     <div class="input-group-append">
                      <button type="submit" class="btn btn-primary" data-toggle="modal" data-target="#modal-tambah">
                        <i class="fas fa-user-plus"></i> Tambah User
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
                      <th>Username</th>
                      <th>Nama <br>NIP</th>
                      <th>Level </th>
                      <th>Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    include "koneksi.php";

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    if ($search != '') {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username LIKE '%$search%' OR nip LIKE '%$search%'");
                    } else {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_user");
                    }

                    if (!$query) {
                      die("Query error: " . mysqli_error($koneksi));
                    }

                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td>
                        <?= $data['username']; ?>
                    </td>
                        <td><?= $data['nama'] ?><br><?= $data['nip'] ?></td>
                        <td><?= $data['nip'] ?></td>
                        <td>
                          <div class="mb-1">
                            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-ubah<?= $data['id_user'] ?>">
                              <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-hapus<?= $data['id_user'] ?>">
                              <i class="fas fa-trash"></i> Hapus
                            </button>
                          </div>
                        </td>
                      </tr>

                      <!-- Modal Hapus -->
                      <div class="modal fade" id="modal-hapus<?= $data['id_user']; ?>">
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
                                <p>Apakah Anda Yakin Akan Menghapus User <b><?= $data['username'] ?></b>?</p>
                                <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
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
                      <div class="modal fade" id="modal-ubah<?= $data['id_user']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit User</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form method="post" action="tindakan/edituser.php">
                              <div class="modal-body">
                                <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
                                <div class="form-group">
                                  <label>Username</label>
                                  <input type="text" name="username" value="<?= $data['username']; ?>" class="form-control" placeholder="User1">
                                </div>
                                <div class="form-group">
                                  <label>Nama</label>
                                  <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control" placeholder="user">
                                </div>
                               <div class="form-group">
                              <label>Pilih Tipe User</label>
                              <select name="tipe" class="form-control">
                                <option value="Administrator" <?= (isset($data['tipe']) && $data['tipe'] == 'Administrator') ? 'selected' : '' ?>>Administrator</option>
                                <option value="User Biasa" <?= (isset($data['tipe']) && $data['tipe'] == 'User Biasa') ? 'selected' : '' ?>>User Biasa</option>
                              </select>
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

                    <?php } ?>
                  </tbody>
                </table>

                <!-- Modal Tambah -->
                <div class="modal fade" id="modal-tambah">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h4 class="modal-title">Tambah User</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <form method="post" action="tindakan/simpan_user.php">
                        <div class="modal-body">
                          <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" placeholder="username">
                          </div>
                          <div class="form-group">
                            <label>Password</label>
                            <input type="text" class="form-control" name="password" placeholder="password">
                          </div>
                          <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" placeholder="nama">
                          </div>
                          <div class="form-group">
                            <label>Nip</label>
                            <input type="text" class="form-control" name="nip" placeholder="nip">
                          </div>
                          <div class="form-group">
                              <label>Pilih Tipe User</label>
                              <select name="tipe" class="form-control">
                                <option value="Administrator" <?= (isset($data['tipe']) && $data['tipe'] == 'Administrator') ? 'selected' : '' ?>>Administrator</option>
                                <option value="User Biasa" <?= (isset($data['tipe']) && $data['tipe'] == 'User Biasa') ? 'selected' : '' ?>>User Biasa</option>
                              </select>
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