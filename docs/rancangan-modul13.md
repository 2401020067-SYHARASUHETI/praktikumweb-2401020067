# Rancangan Praktik Aplikasi Terintegrasi - Modul 13

Nama : Syhara Suheti
NIM  : 2401020067
Mata Kuliah : Praktikum Pemrograman Web (INF11197)

## 1. Kasus
Katalog Buku Laboratorium. Petugas laboratorium (admin) mengelola data buku,
sedangkan mahasiswa (pembaca) mencari buku tanpa mengubah data.

## 2. Pengguna, Masalah, dan Kebutuhan Terukur

| Pengguna | Masalah | Kebutuhan terukur |
|---|---|---|
| Admin | Daftar buku sulit ditelusuri. | Dapat mencari judul dan memfilter kategori, serta tetap bisa tambah/ubah/hapus. |
| Pembaca | Tidak cepat menemukan buku. | Dapat mencari dan memfilter tanpa akses fungsi tulis. |

## 3. Matriks Fitur dan Hak Akses

| Fitur | Admin | Pembaca | Kriteria penerimaan |
|---|---|---|---|
| Login/logout | Ya | Ya | Kata sandi tersimpan ter-hash; keluar mengakhiri sesi. |
| Daftar dan cari | Ya | Ya | cari=Laravel menghasilkan BK002. |
| Filter kategori | Ya | Ya | Kategori Pemrograman menampilkan BK001 dan BK002. |
| Tambah/ubah/hapus | Ya | Tidak | Pembaca mendapat 403 walau mengetik URL langsung. |

## 4. Batasan
- Memakai HTML dan kontrol browser biasa, tanpa CSS.
- Satu aplikasi dan satu repository individu, dilanjutkan dari Modul 12.
- Tidak menambah fitur peminjaman atau tabel baru di luar kebutuhan ini.

## 5. Skema Data (3 Tabel)

| Entitas | Atribut pokok | Relasi / aturan |
|---|---|---|
| users | id, name, email, password, role | Email unik; role bernilai admin atau pembaca. |
| kategoris | id, nama | Nama kategori unik; satu kategori punya banyak buku. |
| bukus | id, kode, judul, kategori_id | Kode unik; kategori_id adalah FK ke kategoris.id. |

Relasi: kategoris (1) ke bukus (banyak). Satu buku hanya punya satu kategori.

## 6. Alur MVC Pencarian Buku

| Langkah | Komponen | Hasil |
|---|---|---|
| 1. Pembaca memasukkan cari=Laravel | GET /buku menuju BukuController@index | Query tervalidasi. |
| 2. Data difilter | Model Buku dengan relasi Kategori | Hanya BK002 ditemukan. |
| 3. Daftar disajikan | resources/views/buku/index.blade.php | Tabel satu baris tanpa kolom Aksi. |
| 4. Pembaca mencoba /buku/create | Middleware auth lalu can:kelola-buku | 403 sebelum controller CRUD dijalankan. |

## 7. Wireframe
Wireframe ada di file docs/wireframe-buku.html. Ini adalah rancangan tampilan
yang akan dikodekan pada Modul 14, bukan hasil program yang sudah dijalankan.

## 8. Backlog Praktik (untuk Modul 14)

| Urutan | Langkah praktik | Bukti selesai |
|---|---|---|
| 1 | Validasi cari (maksimal 100 karakter) dan kategori_id yang ada. | Input salah ditolak; input benar diterima. |
| 2 | BukuController@index memfilter data dengan Eloquent. | Hanya BK002 pada cari=Laravel. |
| 3 | Blade daftar menampilkan filter dan tetap membedakan peran. | Admin melihat aksi, pembaca tidak. |
| 4 | Uji CRUD admin, larangan pembaca, dan relasi kategori. | Matriks uji terisi dan issue ditutup. |
| 5 | Commit perubahan dan susun laporan. | Riwayat Git dan tangkapan layar browser asli. |

## 9. Kriteria Penerimaan

1. Diberikan akun pembaca dan data BK001/BK002; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil dan tidak ada kolom Aksi.
2. Diberikan akun admin; ketika GET /buku?cari=Laravel; maka hanya BK002 tampil dan kolom Aksi tetap ada.
3. Diberikan akun pembaca; ketika memilih kategori Pemrograman; maka BK001 dan BK002 tampil.
4. Diberikan akun apa pun; ketika cari dikosongkan dan kategori Semua; maka seluruh buku tampil.
5. Diberikan akun pembaca; ketika membuka URL /buku/create langsung; maka muncul halaman 403.
6. Diberikan input cari lebih dari 100 karakter atau kategori_id yang tidak ada; ketika dikirim; maka ditolak oleh validasi.

## 10. Rencana Repository
- Branch utama (master) dipertahankan tetap bekerja.
- Pada Modul 14 dibuat branch praktik/filter-buku.
- Perubahan dibatasi pada BukuController@index, view buku/index.blade.php, serta tes/dokumentasi.
- Rancangan diperiksa bersama dosen sebelum dikodekan.
- Tautan repository: - Tautan repository: https://github.com/2401020067-SYHARASUHETI/praktikumweb-2401020067

## 11. Hasil Konsultasi dan Revisi Rancangan
- Tanggal konsultasi : [ISI]
- Masukan dosen     : [ISI MASUKAN DOSEN]
- Revisi yang dibuat : [ISI REVISI, misalnya menambah kriteria untuk input kosong]