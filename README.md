## Janji
Saya Muhamad Raditya Novandrian dengan NIM 2508283 mengerjakan TP-9 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan.

### Desain Class & Arsitektur MVP
- **Arsitektur MVP (Model-View-Presenter):** Memisahkan akses database, antarmuka pengguna, dan logika penghubung aplikasi melalui *interface* (`KontrakModel`, `KontrakView`, `KontrakPresenter`) agar setiap modul terstandarisasi dan mudah dikembangkan.
- **Inheritance & Encapsulation:** Class `TabelKandidat` dan `TabelLowongan` mewarisi class `DB` untuk eksekusi query PDO dan dapat diakses melalui *getter* and *setter*.
- **Struktur Database (`mvp_kandidat_db`):** Terdiri dari 2 tabel independen yang masing-masing memiliki alur CRUD lengkap:
  - `lowongan`: Menyimpan data lowongan pekerjaan yang tersedia (`id`, `posisi`, `jumlah`).


## Penjelasan Atribut dan Methods yang Ditambah

### Class `Lowongan` & `TabelLowongan` (Model)
- **Deskripsi:** `Lowongan` merepresentasikan objek entitas data, sedangkan `TabelLowongan` mengimplementasikan kontrak model untuk operasi CRUD ke database.
- **Atribut Entitas `Lowongan`:**
  - `$id`, `$posisi`, `$jumlah` (`private`): Menyimpan ID lowongan, nama posisi yang dibuka, dan jumlah kuota yang dibutuhkan.
- **Methods Utama CRUD (`TabelKandidat` & `TabelLowongan`):**
  - `getAllLowongan()`: Mengambil seluruh daftar data dari tabel dan memetakannya menjadi array objek entitas.
  - `getLowonganById($id)`: Mengambil satu data spesifik berdasarkan `id` untuk kebutuhan form ubah data.
  - `addLowongan($posisi, $jumlah)`: Menambahkan baris data baru ke dalam tabel menggunakan prepared statement.
  - `updateLowongan($id, $posisi, $jumlah)`: Memperbarui data yang sudah ada berdasarkan id menggunakan .
  - `deleteLowongan($id)`: Menghapus baris data berdasarkan id menggunakan.

### Class `ViewLowongan` (View)
- **Deskripsi:** Mengatur tampilan HTML dengan membaca file template eksternal (`skin_lowongan.html`, `form_lowongan.html`) tanpa mencampurkan logika query database.
- **Atribut:**
  - `$skinPath` & `$formPath`: Menyimpan lokasi path file template daftar tabel dan template form.
- **Methods Utama:**
  - `renderDaftar($tableRowsHtml, $totalData)`: Mengganti token `{{TABLE_ROWS}}` dan `{{TOTAL_DATA}}` pada template tabel.
  - `renderForm($title, $action, $formData)`: Mengisi token form seperti `{{FORM_TITLE}}`, `{{ACTION}}`, `{{ID}}`, `{{POSISI}}`, dan `{{JUMLAH}}`.

### Class `PresenterKandidat` & `PresenterLowongan` (Presenter)
- **Deskripsi:** Menjadi perantara antara input pengguna, Model, dan View, sekaligus memformat baris data sebelum dikirim ke View.
- **Atribut:**
  - `$model` & `$view` (`private`): Instance kontrak Model dan View masing-masing modul.
- **Methods Utama:**
  - `buildRowHtml($no, $entity)`: Membuat HTML untuk setiap item data lengkap dengan tombol aksi Edit dan form Hapus.
  - `tampilkanLowongan()`: Mengambil seluruh data dari Model, menyusun baris tabel, dan merendernya melalui View.
  - `tampilkanFormLowongan($id)`: Menampilkan form kosong untuk mode tambah atau form terisi data lama untuk mode ubah.
  - `tambah()`, `ubah()`, & `hapus()`: Meneruskan perintah perubahan data ke Model.

## Penjelasan Alur Program
- **Routing & Navigasi Tab (`index.php`):** Website dimulai dari `index.php` yang membaca parameter `tab` (`$_POST['tab'] ?? $_GET['tab'] ?? 'kandidat'`) untuk menentukan modul aktif `kandidat` atau `lowongan`, parameter `screen` (`list`, `add`, `edit`) untuk menampilkan halaman via `GET`, serta `action` (`tambah`, `ubah`, `hapus`) untuk memproses perubahan data via `POST`. 
- **Input:** Seluruh query CRUD menggunakan Prepared Statements. Input form dikonversi tipenya `(int)` untuk data bertipe angka, sementara output HTML disaring dengan `htmlspecialchars()`.
- **UI:** Tampilan berupa tabel `kandidat` dan `lowongan`. Pengguna dapat berpindah tab dengan memilih tab diatas judul tabel serta disetiap tab, pengguna dapat `edit`, `create`, dan `update` data tersebut.

## Dokumentasi (Video)

https://github.com/user-attachments/assets/36ea2782-4ff6-4b41-b26b-27779b7cab01



