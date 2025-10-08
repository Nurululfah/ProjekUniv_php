DROP TABLE IF EXISTS `sk`;
CREATE TABLE `sk` (
  `id_sk` int NOT NULL AUTO_INCREMENT,
  `no_sk` varchar(100) NOT NULL,
  `tgl_sk` date NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `sumber_sk` enum('Rektorat','Fakultas','Yayasan') NOT NULL,
  `file` varchar(255) NOT NULL,
  PRIMARY KEY (`id_sk`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `sk` VALUES('5','3','2025-09-23','SK lulus','Yayasan','sk_68d29db4708e18.16246701.jpg');
INSERT INTO `sk` VALUES('10','14/FT/3635','2025-09-22','Penerimaan Beasiswa Hukum ','Rektorat','sk_68d29ba8013103.93919211.jpg');
INSERT INTO `sk` VALUES('13','5','2025-09-24','Penerimaan Beasiswa Hukum ','Fakultas','sk_68d31871006f36.64644881.jpg');


DROP TABLE IF EXISTS `tbl_disposisi`;
CREATE TABLE `tbl_disposisi` (
  `id_disposisi` int NOT NULL AUTO_INCREMENT,
  `tujuan` varchar(250) NOT NULL,
  `isi_disposisi` mediumtext NOT NULL,
  `sifat` varchar(100) NOT NULL,
  `batas_waktu` date NOT NULL,
  `catatan` varchar(250) NOT NULL,
  `id_surat` int NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_disposisi`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

INSERT INTO `tbl_disposisi` VALUES('3','TU ','tolong bantu mengerjakan website','biasa','2025-07-09','segera','7','1');
INSERT INTO `tbl_disposisi` VALUES('4','Akademik','pendataan mahasiswa','Penting','2025-07-29','segera','6','1');
INSERT INTO `tbl_disposisi` VALUES('9','majalengka','118','penting','2025-09-18','pentingg','28','10');


DROP TABLE IF EXISTS `tbl_instansi`;
CREATE TABLE `tbl_instansi` (
  `id_instansi` tinyint(1) NOT NULL,
  `institusi` varchar(150) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `status` varchar(150) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `kepsek` varchar(50) NOT NULL,
  `nidn` varchar(25) DEFAULT NULL,
  `website` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `logo` varchar(250) NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_instansi`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_instansi` VALUES('1','Fakultas Teknik','Universitas Majalengka','Terakreditasi B','Jl. Raya K H Abdul Halim No.103, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45418','Doni Susandy','-','https://ft.unma.ac.id/','universitasmajalengkat@gmail.com','logo_1756364306.png','1');


DROP TABLE IF EXISTS `tbl_klasifikasi`;
CREATE TABLE `tbl_klasifikasi` (
  `id_klasifikasi` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `uraian` mediumtext NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_klasifikasi`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=latin1;

INSERT INTO `tbl_klasifikasi` VALUES('71','A','Pendidikan','Pendidikan Sekolah Menengah Kejuruan','1');
INSERT INTO `tbl_klasifikasi` VALUES('72','B','Sarana','Bangunan Sekolah dan Sarana Pendukung Lainnya','1');
INSERT INTO `tbl_klasifikasi` VALUES('73','C','Kurikulum','Kurikulum 2016','1');
INSERT INTO `tbl_klasifikasi` VALUES('74','D','Kegiatan','Ekstrakurikuler','1');
INSERT INTO `tbl_klasifikasi` VALUES('75','E','Administrasi','Administrasi Keuangan','1');


DROP TABLE IF EXISTS `tbl_sett`;
CREATE TABLE `tbl_sett` (
  `id_sett` tinyint(1) NOT NULL,
  `surat_masuk` tinyint NOT NULL,
  `surat_keluar` tinyint NOT NULL,
  `referensi` tinyint NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_sett`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO `tbl_sett` VALUES('1','10','10','5','1');


DROP TABLE IF EXISTS `tbl_surat_keluar`;
CREATE TABLE `tbl_surat_keluar` (
  `id_surat` int NOT NULL AUTO_INCREMENT,
  `no_agenda` int NOT NULL,
  `tujuan` varchar(250) NOT NULL,
  `no_surat` varchar(50) NOT NULL,
  `isi` mediumtext NOT NULL,
  `tgl_surat` date NOT NULL,
  `tgl_catat` date NOT NULL,
  `file` varchar(250) NOT NULL,
  `keterangan` varchar(250) NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_surat`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

INSERT INTO `tbl_surat_keluar` VALUES('1','1','nurul','22','pengajuan','2024-11-02','2025-02-06','logo_1756364258.png','Permintaan Donasi penting','1');
INSERT INTO `tbl_surat_keluar` VALUES('4','4','heaven','8','yuhuuu','2025-08-28','2025-08-28','tugas.docx','good','1');
INSERT INTO `tbl_surat_keluar` VALUES('16','1','delia','5','','2025-09-17','2025-09-17','','siap','10');


DROP TABLE IF EXISTS `tbl_surat_masuk`;
CREATE TABLE `tbl_surat_masuk` (
  `id_surat` int NOT NULL AUTO_INCREMENT,
  `no_agenda` int NOT NULL,
  `no_surat` varchar(50) NOT NULL,
  `asal_surat` varchar(250) NOT NULL,
  `isi` mediumtext NOT NULL,
  `tgl_surat` date NOT NULL,
  `tgl_diterima` date NOT NULL,
  `file` varchar(250) NOT NULL,
  `keterangan` varchar(250) NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_surat`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

INSERT INTO `tbl_surat_masuk` VALUES('6','1','34/FT/UNMA/2025','Majalengka','','2025-02-06','2025-02-06','8260-ANALISA APLIKASI BERBASIS WEB.pdf','Segera','1');
INSERT INTO `tbl_surat_masuk` VALUES('7','2','17','majalengka','mengerjakan website ini 1','2025-07-07','2025-07-06','c.jpg','siap','1');
INSERT INTO `tbl_surat_masuk` VALUES('26','1','01','Bank Indonesia','keuangan','2025-09-10','2025-09-10','','','5');
INSERT INTO `tbl_surat_masuk` VALUES('28','5','5','jakarta','apa aja','2025-05-08','2025-09-17','','penting\r\n','10');


DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user` (
  `id_user` tinyint NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(225) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nip` varchar(25) NOT NULL,
  `admin` tinyint(1) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

INSERT INTO `tbl_user` VALUES('1','hamim','','827ccb0eea8a706c4c34a16891f84e7b','Hamim','102222373','1','');
INSERT INTO `tbl_user` VALUES('3','User1','','6968a2c57c3a4fee8fadc79a80355e4d','User','1','2','');
INSERT INTO `tbl_user` VALUES('4','malik','','6968a2c57c3a4fee8fadc79a80355e4d','malik','10222333','3','');
INSERT INTO `tbl_user` VALUES('5','petugas','','b53fe7751b37e40ff34d012c7774d65f','petugas','23052008','3','');
INSERT INTO `tbl_user` VALUES('10','admin','','e00cf25ad42683b3df678c61f42c6bda','admin','2303498942','2','');
INSERT INTO `tbl_user` VALUES('17','wonwoo','ulfahnurul521@gmail.com','50ef692f37c7163d7bddc90e84c3fa24','wonwoo','199865','3','');


