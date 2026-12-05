# TP10DPBO2526C1
Tugas Praktikum 10 Model-View-ViewModel (MVVM)
# JANJI
Saya Wingko Prajna dengan NIM 2503358 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

---

## Deskripsi Aplikasi
Aplikasi **Booking Lapangan** merupakan sistem manajemen peminjaman/penyewaan lapangan kampus berbasis web menggunakan bahasa PHP dan database MySQL dengan arsitektur **MVVM (Model-View-ViewModel) Pure HTML View**.

---

## Struktur Folder
```text
TP10DPBO2526C1/
├── dokumentasi/                  # Folder penyimpanan file dokumentasi (screenrecord)
├── project/
│   ├── config/
│   │   └── database.php          # Konfigurasi koneksi PDO ke database booking_lapangan
│   ├── database/
│   │   └── booking_lapangan.sql  # Dump struktur tabel, data awal, constraint, dan trigger
│   ├── Models/
│   │   ├── DaftarSewaModel.php   # CRUD tabel daftar_sewa + JOIN lapangan & penyewa
│   │   ├── DosenModel.php        # CRUD tabel dosen
│   │   ├── KetuaHimpunanModel.php# CRUD tabel ketua_himpunan
│   │   ├── LapanganModel.php     # CRUD tabel lapangan
│   │   └── PenyewaModel.php      # Read-only gabungan penyewa (Dosen & Himpunan)
│   ├── ViewModels/
│   │   ├── BaseViewModel.php     # Utilitas render template HTML murni & escaping XSS
│   │   ├── DaftarSewaViewModel.php
│   │   ├── DosenViewModel.php
│   │   ├── KetuaHimpunanViewModel.php
│   │   └── LapanganViewModel.php
│   ├── Views/                    # Pure HTML View (tanpa kode PHP, hanya placeholder {{...}})
│   │   ├── layout.html
│   │   ├── sewa_list.html / sewa_form.html
│   │   ├── lapangan_list.html / lapangan_form.html
│   │   ├── dosen_list.html / dosen_form.html
│   │   └── himpunan_list.html / himpunan_form.html
│   └── index.php                 # Front Controller / Router utama aplikasi
└── README.md
```

---

## Struktur Database (`booking_lapangan`)

Database `booking_lapangan` terdiri dari 5 tabel yang saling berelasi:

1. **`penyewa`** *(tabel supertype)*
   - `id_penyewa` (`varchar(10)`, PK, wajib berformat `^[HD][0-9]{3}$`)
   - `jenis_penyewa` (`enum('Himpunan', 'Dosen')`)
   - Tabel ini **tidak diisi manual**, melainkan dikelola otomatis oleh trigger pada tabel `dosen` dan `ketua_himpunan`.

2. **`dosen`** *(tabel subtype penyewa)*
   - `id_dosen` (`varchar(10)`, PK & FK -> `penyewa.id_penyewa` `ON DELETE CASCADE ON UPDATE CASCADE`)
   - `nama_dosen` (`varchar(100)`)
   - `fakultas_dosen` (`enum('FPMIPA', 'FIP')`)
   - **Trigger**:
     - `trg_before_insert_dosen`: memvalidasi format `^D[0-9]{3}$` lalu otomatis menyisipkan `(id_dosen, 'Dosen')` ke tabel `penyewa`.
     - `trg_after_delete_dosen`: otomatis menghapus data terkait di tabel `penyewa` saat dosen dihapus.

3. **`ketua_himpunan`** *(tabel subtype penyewa)*
   - `id_himpunan` (`varchar(10)`, PK & FK -> `penyewa.id_penyewa` `ON DELETE CASCADE ON UPDATE CASCADE`)
   - `nama_himpunan` (`varchar(100)`)
   - `nama_kahim` (`varchar(100)`)
   - **Trigger**:
     - `trg_before_insert_himpunan`: memvalidasi format `^H[0-9]{3}$` lalu otomatis menyisipkan `(id_himpunan, 'Himpunan')` ke tabel `penyewa`.
     - `trg_after_delete_himpunan`: otomatis menghapus data terkait di tabel `penyewa` saat himpunan dihapus.

4. **`lapangan`**
   - `id_lapangan` (`varchar(10)`, PK, `CHECK` format `^L[0-9]{3}$`)
   - `nama_lapangan` (`varchar(100)`)
   - `jenis_lapangan` (`varchar(50)`)
   - `ukuran_lapangan` (`int`)

5. **`daftar_sewa`** *(tabel transaksi booking)*
   - `id_daftar_sewa` (`int`, `AUTO_INCREMENT`, PK)
   - `id_lapangan` (`varchar(10)`, FK -> `lapangan.id_lapangan` `ON DELETE RESTRICT ON UPDATE CASCADE`)
   - `id_penyewa` (`varchar(10)`, FK -> `penyewa.id_penyewa` `ON DELETE RESTRICT ON UPDATE CASCADE`)
   - `tanggal_sewa` (`date`)
   - `jam_mulai` (`time`)
   - `jam_selesai` (`time`, `CHECK` `jam_selesai > jam_mulai`)
   - **Trigger anti-bentrok**:
     - `trg_before_insert_sewa` & `trg_before_update_sewa`: menolak penyimpanan jika terdapat jadwal lain di lapangan dan tanggal yang sama dengan rentang jam yang bertumpukan (`NEW.jam_mulai < jam_selesai AND NEW.jam_selesai > jam_mulai`).

---

## Arsitektur MVVM Pure HTML View & Alur Program

1. **Request Masuk (`project/index.php`)**
   - Pengguna mengakses aplikasi melalui `index.php?entity=<entitas>&action=<aksi>`.
   - Secara default, `entity` bernilai `sewa` dan `action` bernilai `list`.
   - `index.php` menginisialisasi koneksi `$pdo` dari `config/database.php`, membuat instance **Model** dan **ViewModel** yang sesuai, lalu mengeksekusi aksi yang diminta.

2. **Alur Tampil Data (`action=list`, `action=add`, `action=edit`)**
   - `index.php` memanggil `renderList()` atau `renderForm()` pada **ViewModel**.
   - **ViewModel** mengambil data dari **Model** (PDO prepared statement / query), memformat data menjadi string HTML yang aman terhadap XSS (`htmlspecialchars`), lalu menyisipkannya ke file **Pure HTML View** (`Views/*.html`) dengan mengganti placeholder `{{...}}`.
   - Hasil konten dibungkus ke dalam kerangka `Views/layout.html` oleh `BaseViewModel::renderView()` dan ditampilkan ke browser.
   - Seluruh file di folder `Views/` murni berisi HTML dan CSS tanpa logika PHP sama sekali.

3. **Alur Simpan, Ubah, dan Hapus (`action=save`, `action=update`, `action=delete`)**
   - Data form dikirim via `POST` ke `index.php`, diteruskan ke method **ViewModel** (`add*`, `update*`, `delete*`), lalu dieksekusi oleh **Model** ke MySQL.
   - Menggunakan pola **POST-Redirect-GET**: setelah berhasil, pengguna diarahkan kembali ke halaman daftar (`action=list`).
   - **Penanganan Error Trigger & Constraint**: jika database melempar `PDOException` (misalnya jadwal bentrok dari trigger `SQLSTATE '45000'`, format ID salah, `jam_selesai <= jam_mulai`, atau data tidak bisa dihapus karena `ON DELETE RESTRICT`), `formatDbError()` di `index.php` menangkap pesan error tersebut dan menampilkannya sebagai banner peringatan di halaman terkait.

---

## Cara Menjalankan
1. Import file `project/database/booking_lapangan.sql` ke MySQL (membuat database `booking_lapangan` beserta data awal dan trigger).
2. Sesuaikan konfigurasi koneksi pada `project/config/database.php` jika diperlukan (default: `host=localhost`, `dbname=booking_lapangan`, `username=root`, `password=''`).
3. Jalankan web server lokal (misalnya Laragon) lalu buka `http://localhost/TP10DPBO2526C1/project/index.php` di browser.

---

## Dokumentasi

Screen Record Lengkap ada di [Google Drive](https://drive.google.com/file/d/1kjF8kJFMNg30Rj5AoJSw1q-XGCTVNjkA/view?usp=sharing).

