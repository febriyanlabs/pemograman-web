/*
nama = febriyan pramana putra
nim = 252520087
kelas = teknologi informasi B
*/

create table matakuliah (
  kode_mk VARCHAR(10) not null primary key,
  nama_mk VARCHAR(100) not null,
  sks INT not null,
  semester INT not null,
  jenis ENUM('Wajib', 'Pilihan') not null,
  dosen_pengampu VARCHAR(50) not null
);

insert into matakuliah (kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu) values
('421303','PENGANTAR JARINGAN KOMPUTER',3,1,'Wajib','Dewi Chirzah, S.Kom., M.Cs.'),
('421314','LOGIKA INFORMATIKA',3,1,'Wajib','Wahju Tjahjo Saputro, S.Kom., M.Cs.'),
('423307','SISTEM OPERASI',3,3,'Wajib','Hanifatus Sa’diyah Widihasaniputri, M.Kom'),
('423305','PEMROGRAMAN WEB',3,3,'Wajib','Hamid Muhammad Jumasa S.T., M.Eng.'),
('422204','SISTEM PARADIGMA',2,2,'Wajib','Hanifatus Sa’diyah Widihasaniputri, M.Kom'),
('422301','INTERAKSI MANUSIA DAN KOMPUTER',3,3,'Wajib','Murhadi, S.Pd.T, M.Eng., MTCNA'),
('422207','PRAKTIKUM JARINGAN KOMPUTER',2,2,'Wajib','Dewi Chirzah, S.Kom., M.Cs.'),
('423204','PRAKTIKUM STRUKTUR DATA',2,3,'Wajib','Dewi Chirzah, S.Kom., M.Cs.');
