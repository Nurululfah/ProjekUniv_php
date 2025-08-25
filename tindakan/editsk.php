<?php
include '../koneksi.php';

if (isset($_POST['id_surat'])) {
    // menangkap data yang dikirim oleh form
    $id_surat = $_POST['id_surat'];
    $no_agenda = $_POST['no_agenda'];
    $no_surat = $_POST['no_surat'];
    $keterangan = $_POST['keterangan'];
    $tujuan = $_POST['tujuan']; 
    $tgl_surat = $_POST['tgl_surat'];

    // update data ke db
    $query = "UPDATE tbl_surat_keluar SET 
                no_agenda = '$no_agenda',
                no_surat = '$no_surat',
                keterangan = '$keterangan',
                tujuan = '$tujuan',
                tgl_surat = '$tgl_surat'
              WHERE id_surat = '$id_surat'";

    mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
}

// mengalihkan halaman ke jumlah_surat_masuk.php
header("location:../jumlah_surat_keluar.php");
exit;
?>
