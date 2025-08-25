<?php
include '../koneksi.php';

// Tangkap data dari form
$no_agenda   = $_POST['no_agenda'];
$no_surat    = $_POST['no_surat'];
$isi         = $_POST['isi'];
$asal_surat  = $_POST['asal_surat'];
$tgl_surat   = $_POST['tgl_surat'];
$keterangan  = $_POST['keterangan'];

// Simpan ke database
mysqli_query($koneksi, "INSERT INTO tbl_surat_masuk (no_agenda, no_surat, isi, asal_surat, tgl_surat, keterangan) 
                        VALUES ('$no_agenda', '$no_surat', '$isi', '$asal_surat', '$tgl_surat', '$keterangan')");

// Arahkan kembali ke halaman data surat masuk
header("Location: ../jumlah_surat_masuk.php");
exit;
?>
