# Sistem Pengelolaan Parkir Mobil

Proyek Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web 2 dengan tema Sistem Pengelolaan Parkir Mobil berbasis PHP OOP, Bootstrap, dan Git.

## Identitas Mahasiswa
- Nama: Putri ayu pratama
- NIM: 701250112
- Mata Kuliah: Pemrograman Web 2
- Topik / Tema: Sistem Pengelolaan Parkir Mobil

## Aturan Tarif & Logika Bisnis
- Jenis Layanan & Tarif per Jam (`switch-case`):
  - Reguler: Rp 5.000 / jam
  - VIP: Rp 10.000 / jam
  - Valet: Rp 15.000 / jam
- Perhitungan Durasi: Pembulatan ke atas per jam (`ceil`), minimal terhitung 1 jam.
- Diskon & Biaya Tambahan (`if`):
  - Member Parkir: Diskon 20% dari tarif dasar (`durasi × tarif per jam`).
  - Biaya Inap: Jika durasi parkir $\ge 12$ jam** (bukan member), dikenakan biaya tambahan +Rp 20.000.
- Validasi & Kapasitas:
  - Plat nomor wajib diisi (otomatis dirapikan menjadi huruf kapital).
  - Waktu keluar harus lebih besar dari waktu masuk.
  - Kapasitas maksimal parkir dibatasi slot yang tersedia pada sesi aktif.

## Fitur Utama
- Form input transaksi parkir (plat nomor, jenis layanan, waktu masuk, waktu keluar, status member).
- Validasi data input dan perhitungan biaya otomatis menggunakan class `KendaraanParkir` (`classes/KendaraanParkir.php`).
- Rekap ringkasan (mobil tercatat, sisa slot parkir, total pendapatan) dan tabel riwayat parkir menggunakan perulangan `foreach`.
- Hapus transaksi per baris dan reset seluruh data parkir.
- Antarmuka responsif menggunakan Bootstrap 5.

## Cara Menjalankan di Lokal (XAMPP)
1. Pastikan proyek berada di folder `C:\xampp\htdocs\uas-parkir-mobil`.
2. Jalankan Apache melalui XAMPP Control Panel.
3. Buka browser dan akses `http://localhost/uas-parkir-mobil/`.