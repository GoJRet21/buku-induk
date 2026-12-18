USE db_ci3_auth;

-- Jalankan sekali saja.
CREATE TABLE mahasiswa (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nim    VARCHAR(20)  NOT NULL,
  nama   VARCHAR(100) NOT NULL,
  email  VARCHAR(100) NOT NULL,
  prodi  VARCHAR(100) NOT NULL DEFAULT 'Informatika',
  status VARCHAR(20)  NOT NULL DEFAULT 'Aktif'
);

INSERT INTO mahasiswa (nim, nama, prodi, email, status) VALUES
('20230001','Andi Saputra','Teknik Informatika','andi.saputra@example.com','Aktif'),
('20230002','Budi Santoso','Sistem Informasi','budi.santoso@example.com','Aktif'),
('20230003','Citra Lestari','Teknik Komputer','citra.lestari@example.com','Cuti'),
('20230004','Dewi Anggraini','Teknik Informatika','dewi.anggraini@example.com','Lulus'),
('20230005','Eko Prasetyo','Sistem Informasi','eko.prasetyo@example.com','Aktif'),
('20230006','Fitri Handayani','Teknologi Informasi','fitri.handayani@example.com','Non-Aktif'),
('20230007','Gilang Ramadhan','Teknik Informatika','gilang.ramadhan@example.com','Aktif'),
('20230008','Hana Permata','Sistem Informasi','hana.permata@example.com','Aktif'),
('20230009','Irfan Maulana','Teknik Komputer','irfan.maulana@example.com','Cuti'),
('20230010','Jihan Aulia','Teknologi Informasi','jihan.aulia@example.com','Aktif'),
('20230011','Kurniawan Adi','Teknik Informatika','kurniawan.adi@example.com','Lulus'),
('20230012','Lestari Wulandari','Sistem Informasi','lestari.wulandari@example.com','Aktif'),
('20230013','Muhammad Rizky Pratama','Teknik Komputer','rizky.pratama@example.com','Aktif'),
('20230014','Nabila Zahra','Teknologi Informasi','nabila.zahra@example.com','Non-Aktif');
