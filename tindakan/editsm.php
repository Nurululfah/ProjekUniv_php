<?php
include '../koneksi.php';

if (isset($_POST['id_surat'])) {
    // menangkap data yang dikirim oleh form
    $id_surat = $_POST['id_surat'];
    $no_agenda = $_POST['no_agenda'];
    $no_surat = $_POST['no_surat'];
    $isi = $_POST['isi'];
    $asal_surat = $_POST['asal_surat']; 
    $tgl_surat = $_POST['tgl_surat'];
    $keterangan = $_POST['keterangan'];

    // update data ke db
    $query = "UPDATE tbl_surat_masuk SET 
                no_agenda = '$no_agenda',
                no_surat = '$no_surat',
                isi = '$isi',
                asal_surat = '$asal_surat',
                tgl_surat = '$tgl_surat',
                keterangan = '$keterangan'
              WHERE id_surat = '$id_surat'";

    mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
}

// mengalihkan halaman ke jumlah_surat_masuk.php
header("location:../jumlah_surat_masuk.php");
exit;
?>
