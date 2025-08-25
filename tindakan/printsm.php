<?php
include '../koneksi.php';

$id_surat = $_GET['id_surat'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan."; exit;
}

function indoDate($date) {
    $bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tgl = date('d', strtotime($date));
    $bln = $bulan[(int)date('m', strtotime($date)) - 1];
    $thn = date('Y', strtotime($date));
    return "$tgl $bln $thn";
}

// Cek disposisi
$q_disposisi = mysqli_query($koneksi, "SELECT * FROM tbl_disposisi WHERE id_surat='$id_surat'");
$dispo = mysqli_fetch_assoc($q_disposisi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Disposisi Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: 14px;
        }
        .logo {
            height: 100px;
        }
        .line {
            border-bottom: 2px solid #000 !important;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        @media print {
            .btn-print {
                display: none;
            }
        }
        
    </style>
</head>
<body onload="window.print()">
    <div class="container my-4">
        <!-- Header -->
        <div class="row align-items-center">
            <div class="col-2 text-center">
                <img src="../upload/unma.png" class="logo" alt="Logo UNMA">
            </div>
            <div class="col-10 text-center">
                <h5 class="mb-0 text-uppercase fw-bold">Fakultas Teknik</h5>
                <h4 class="mb-0 text-uppercase fw-bold">Universitas Majalengka</h4>
                <p class="mb-0">Terakreditasi B</p>
                <p class="mb-0">Jl. Raya K H Abdul Halim No.103, Majalengka Kulon, Kec. Majalengka, Kab. Majalengka, Jawa Barat 45418</p>
            </div>
        </div>

        <div class="line"></div>

        <!-- Judul -->
        <h5 class="text-center fw-bold text-uppercase mb-4">Lembar Disposisi</h5>

        <!-- Tabel -->
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 30%;">Tanggal Surat</th>
                    <td colspan="2">: <?= indoDate($data['tgl_surat']) ?></td>
                </tr>
                <tr>
                    <th>Nomor Surat</th>
                    <td colspan="2">: <?= $data['no_surat'] ?></td>
                </tr>
                <tr>
                    <th>Asal Surat</th>
                    <td colspan="2">: <?= $data['asal_surat'] ?></td>
                </tr>
                <tr>
                    <th>Isi Ringkas</th>
                    <td colspan="2">: <?= $data['isi'] ?></td>
                </tr>
                <tr>
                    <th>Diterima Tanggal</th>
                    <td>: <?= indoDate($data['tgl_diterima']) ?></td>
                    <td><strong>No. Agenda</strong>: <?= $data['no_agenda'] ?></td>
                </tr>
                <tr>
                    <th>Tanggal Penyelesaian</th>
                    <td colspan="2">: </td>
                </tr>
                <tr style="height: 150px;">
                   <td colspan="2">
                <strong>Isi Disposisi :</strong><br>
                <?= $dispo ? $dispo['isi_disposisi'] : '-' ?>
            </td>

                    <td>
                        <strong>Diteruskan Kepada :</strong><br>
                        <?= $dispo ? $dispo['tujuan'] : '' ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- TTD -->
        <div class="text-end mt-5">
            <p class="mb-0">Majalengka, <?= indoDate(date('Y-m-d')) ?></p>
            <p class="mb-5">DEKAN</p>
            <p class="fw-bold text-decoration-underline">H. Riza Fachri, S.Kom.</p>
            <p>NIDN. 1234567890</p>
        </div>
    </div>
</body>
</html>
