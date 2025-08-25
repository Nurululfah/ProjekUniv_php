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
          ?>



<body class="hold-transition sidebar-mini layout-fixed">


  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="" class="brand-link">
      <img src="assets/img/unma.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light ">UNIVERSITAS <br>MAJALENGKA</span>
    </a>

     <!-- Sidebar -->
    <div class="sidebar">
      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

  <!-- Sidebar Menu -->
  <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

      <li class="nav-item">
        <a href="index.php" class="nav-link">
          <i class="nav-icon fas fa-th"></i>
          <p>
            Beranda
          </p>
        </a>
      </li>

      <li class="nav-item has-treeview active">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-copy"></i>
          <p>
            Transaksi Surat
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="jumlah_surat_masuk.php" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Surat Masuk</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="jumlah_surat_keluar.php" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Surat Keluar</p>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
          <i class="nav-icon fas fa-chart-pie"></i>
          <p>
           Buku Agenda
            <i class="right fas fa-angle-left"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="pages/charts/chartjs.html" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Agenda Masuk</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/charts/flot.html" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Agenda Keluar</p>
            </a>
          </li>
        </ul>
      </li>

       <li class="nav-item has-treeview">
        <a href="#" class="nav-link">
          <i class="nav-icon far fa-image"></i>
          <p>
            Galeri
            <i class="fas fa-angle-left right"></i>
          </p>
        </a>
        <ul class="nav nav-treeview">
          <li class="nav-item">
            <a href="pages/layout/top-nav.html" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Galeri Masuk</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/layout/top-nav-sidebar.html" class="nav-link">
              <i class="far fa-circle nav-icon"></i>
              <p>Galeri Keluar</p>
            </a>
          </li>
        </ul>
      </li>

       <li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-tree"></i>
        <p>Referensi</p>
      </a>
    </li>

      
    </ul>
  </nav>
  <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->

  </aside>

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
                     <a href="print.php?filter=<?= isset($_GET['filter']) ? $_GET['filter'] : '' ?>" target="_blank" class="btn btn-primary">
                      <i class="fas fa-print"></i> Print Laporan</a>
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
                 <form method="GET" class="form-inline mb-3">
                <label for="filter" class="mr-2">Filter berdasarkan:</label>
                <select name="filter" class="form-control mr-2" onchange="this.form.submit()">
                    <option value="">-- Semua --</option>
                    <option value="hari" <?= isset($_GET['filter']) && $_GET['filter'] == 'hari' ? 'selected' : '' ?>>Hari ini</option>
                    <option value="minggu" <?= isset($_GET['filter']) && $_GET['filter'] == 'minggu' ? 'selected' : '' ?>>Minggu ini</option>
                    <option value="bulan" <?= isset($_GET['filter']) && $_GET['filter'] == 'bulan' ? 'selected' : '' ?>>Bulan ini</option>
                </select>
            </form>

                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Tgl Diterima</th>
                      <th>No. Surat</th>
                      <th>Asal Surat</th>
                      <th>Isi</th>
                      <th>Tgl Surat</th>
                      <th>File</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    include "koneksi.php";
                    $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
                    $where = "";

                    if ($filter == 'hari') {
                        $where = "WHERE DATE(tbl_surat_masuk.tgl_surat) = CURDATE()";
                    } elseif ($filter == 'minggu') {
                        $where = "WHERE WEEK(tbl_surat_masuk.tgl_surat) = WEEK(CURDATE()) AND YEAR(tbl_surat_masuk.tgl_surat) = YEAR(CURDATE())";
                    } elseif ($filter == 'bulan') {
                        $where = "WHERE MONTH(tbl_surat_masuk.tgl_surat) = MONTH(CURDATE()) AND YEAR(tbl_surat_masuk.tgl_surat) = YEAR(CURDATE())";
                    }

                    $search = isset($_GET['search']) ? $_GET['search'] : '';
                    if ($search != '') {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_masuk WHERE no_surat LIKE '%$search%' OR no_agenda LIKE '%$search%'");
                    } else {
                      $query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_masuk");
                    }

                    if (!$query) {
                      die("Query error: " . mysqli_error($koneksi));
                    }

                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td>
                        <?= $data['tgl_diterima']; ?>
                    </td>
                        <td><?= $data['no_surat'] ?><br><?= date('d-m-Y', strtotime($data['tgl_surat'])) ?></td>
                         <td><?= $data['asal_surat'] ?></td>
                         <td><?= $data['isi'] ?></td>
                          <td><?= $data['tgl_surat'] ?></td>
                        <td><div class="mt-2">
                        <?php if (!empty($data['file'])): ?>
                           <a href="upload/surat_masuk/<?= htmlspecialchars($data['file']); ?>" 
                            target="_blank" class="text-primary font-weight text-decoration-none">Lihat File</a>

                        <?php else: ?>
                            <em class="text-muted">-</em>
                        <?php endif; ?>
                    </div></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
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