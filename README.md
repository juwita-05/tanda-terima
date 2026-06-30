````markdown
# E-Receipt - Digital Courier System PT Pusri Palembang

E-Receipt adalah sistem monitoring digital berbasis web yang dirancang untuk mencatat dan mengelola proses serah terima dokumen/surat internal di lingkungan PT Pusri Palembang. Sistem ini menggantikan pencatatan tanda terima manual dengan alur kerja digital yang dilengkapi fitur tanda tangan langsung di layar (digital signature) serta unggah foto bukti berkas fisik.

## 🚀 Fitur Utama

1. **Kurir APP (Form Input Serah Terima)**
   - Pencatatan nomor dokumen/surat secara real-time.
   - Input nama lengkap penerima dan perihal surat keterangan.
   - Struktur instansi tujuan bertingkat (Direktorat, Kompartmen, dan Departemen).
   - Unggah foto fisik dokumen sebagai bukti pendukung (opsional).
   - Fitur **Tanda Tangan Digital** langsung pada area Canvas perangkat kurir/penerima.

2. **E-Receipt Admin (Dashboard Monitoring)**
   - Fitur autentikasi Login Admin yang aman untuk menjaga kerahasiaan data ekspedisi.
   - Ringkasan statistik cepat (Total Dokumen Masuk Keseluruhan & Dokumen Masuk Hari Ini).
   - Tabel monitoring real-time data serah terima berkas surat internal.
   - Detail dokumen dan pratinjau lembar tanda tangan digital penerima.
   - Fitur manajemen data berupa tombol Edit & Hapus berkas.

3. **Pelaporan & Manajemen Data**
   - **Cetak Laporan:** Fitur cetak halaman monitoring langsung ke mesin printer atau simpan sebagai PDF dengan layout lanskap yang rapi.
   - **Export Excel:** Mengunduh seluruh rekapitulasi riwayat pengiriman surat ke dalam format file spreadsheet `.xlsx`.

---

## 🗄️ Struktur Database (`db_ekspedisi_internal`)

Proyek ini menggunakan basis data relasional MySQL yang terdiri dari dua tabel utama:

### 1. Tabel `tanda_terima`

Menyimpan detail informasi dari setiap dokumen atau surat yang diserahterimakan.

| Kolom          | Tipe Data    | Keterangan                                           |
| :------------- | :----------- | :--------------------------------------------------- |
| `id`           | int(11)      | Primary Key, Auto Increment                          |
| `nomor_surat`  | varchar(100) | Nomor resmi surat/dokumen                            |
| `penerima`     | varchar(100) | Nama lengkap personel yang menerima berkas           |
| `departmen`    | varchar(50)  | Departemen tujuan dokumen                            |
| `kompartmen`   | varchar(255) | Kompartmen tingkat di atas departemen                |
| `direktorat`   | varchar(255) | Direktorat penanggung jawab utama                    |
| `perihal`      | varchar(255) | Ringkasan isi atau perihal surat                     |
| `foto_dokumen` | varchar(255) | Nama file foto fisik berkas yang diunggah            |
| `foto_ttd`     | longtext     | Data format Base64 dari goresan tanda tangan digital |
| `waktu_terima` | timestamp    | Waktu otomatis saat berkas berhasil disimpan         |

### 2. Tabel `users`

Menyimpan data kredensial akun administrator untuk mengamankan halaman dashboard monitoring.

| Kolom      | Tipe Data    | Keterangan                  |
| :--------- | :----------- | :-------------------------- |
| `id`       | int(11)      | Primary Key, Auto Increment |
| `username` | varchar(50)  | Username akun admin         |
| `password` | varchar(255) | Password akun admin         |

---

## 🛠️ Langkah Instalasi Lokal

1. **Clone atau Ekstrak Repository**
   Pindahkan seluruh folder berkas kodingan proyek ke dalam direktori server lokal Anda (misalnya: `C:\xampp\htdocs\tanda-terima\`).

2. **Impor Database**
   - Aktifkan modul Apache dan MySQL di aplikasi XAMPP Control Panel.
   - Buka web browser Anda lalu akses `http://localhost/phpmyadmin/`.
   - Buat database baru dengan nama `db_ekspedisi_internal`.
   - Pilih menu **Import**, cari berkas SQL database proyek ini, lalu klik tombol **Go**.

3. **Konfigurasi Koneksi**
   Sesuaikan kredensial server database lokal Anda di file konfigurasi PHP utama (`koneksi.php`):
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "db_ekspedisi_internal";
   ```
````
