DROP TABLE tbl_disposisi;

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

INSERT INTO tbl_disposisi VALUES("3","TU","tolong bantu mengerjakan website","Rahasia","2025-07-09","segera","7","1");
INSERT INTO tbl_disposisi VALUES("4","Akademik","pendataan mahasiswa","Penting","2025-07-29","segera","6","1");
INSERT INTO tbl_disposisi VALUES("5","panitia","benerr","Rahasia","2025-07-31","silent","8","1");



DROP TABLE tbl_instansi;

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

INSERT INTO tbl_instansi VALUES("1","Fakultas Teknik","Universitas Majalengka","Terakreditasi B","Jl. Raya K H Abdul Halim No.103, Majalengka Kulon, Kec. Majalengka, Kabupaten Majalengka, Jawa Barat 45418","Doni Susandy","-","https://ft.unma.ac.id/","universitasmajalengkat@gmail.com","unma.png","1");



DROP TABLE tbl_klasifikasi;

CREATE TABLE `tbl_klasifikasi` (
  `id_klasifikasi` int NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `uraian` mediumtext NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_klasifikasi`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;




DROP TABLE tbl_sett;

CREATE TABLE `tbl_sett` (
  `id_sett` tinyint(1) NOT NULL,
  `surat_masuk` tinyint NOT NULL,
  `surat_keluar` tinyint NOT NULL,
  `referensi` tinyint NOT NULL,
  `id_user` tinyint NOT NULL,
  PRIMARY KEY (`id_sett`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

INSERT INTO tbl_sett VALUES("1","10","10","10","1");



DROP TABLE tbl_surat_keluar;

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

INSERT INTO tbl_surat_keluar VALUES("1","1","nurul","2201","pengajuan","2025-02-04","2025-02-06","1935-133912359886875017.jpg","Permintaan Donasi penting","1");



DROP TABLE tbl_surat_masuk;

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

INSERT INTO tbl_surat_masuk VALUES("6","1","34/FT/UNMA/2025","Majalengka","Pengajuan Dana untuk registrasi peserta PSHT ","2025-02-06","2025-02-06","8260-ANALISA APLIKASI BERBASIS WEB.pdf","Segera","1");
INSERT INTO tbl_surat_masuk VALUES("7","2","17","majalengka","mengerjakan website ini 1","2025-07-07","2025-07-06","2450-WhatsApp Image 2025-03-02 at 18.10.15_5c4d4896.jpg","siap","1");
INSERT INTO tbl_surat_masuk VALUES("8","3","5","Bandung","benerrr","2025-07-30","2025-07-30","","hlooo","1");
INSERT INTO tbl_surat_masuk VALUES("9","4","FT/16/07X","Jakarta Timur","rekap surat","2025-08-07","2025-08-07","","belum diketahui","1");



DROP TABLE tbl_user;

CREATE TABLE `tbl_user` (
  `id_user` tinyint NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `password` varchar(35) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nip` varchar(25) NOT NULL,
  `admin` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

INSERT INTO tbl_user VALUES("1","hamim","827ccb0eea8a706c4c34a16891f84e7b","Hamim","102222373","1");
INSERT INTO tbl_user VALUES("3","User1","827ccb0eea8a706c4c34a16891f84e7b","User","1","2");
INSERT INTO tbl_user VALUES("4","malik","827ccb0eea8a706c4c34a16891f84e7b","malik","10222333","3");
INSERT INTO tbl_user VALUES("5","nurul","adc45303931ab8f2d52b19a874bae0b3","NURUL","23052008","3");
INSERT INTO tbl_user VALUES("9","susi234","6fd57bff06b423f6e7f18284192cbafb","suusi","080508","3");
INSERT INTO tbl_user VALUES("10","delia","b74763e943ef0ee5cf8d0f7ad9477337","Delia","2303498942","2");



