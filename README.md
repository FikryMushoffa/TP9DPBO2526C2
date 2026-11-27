# Janji

Saya R Mohammad Fikry Mushoffa S dengan NIM 2502049 mengerjakan Tugas Praktikum 9 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

---

# Proyek MVP — Manajemen Data Rekrutmen HR

Aplikasi web berbasis PHP Native dan MySQL untuk mengelola data rekrutmen HR yang menerapkan pola arsitektur **Model–View–Presenter (MVP)** edisi **Strict Passive View (*Dumb View*)**. Aplikasi ini mengelola data **Kandidat Karyawan** dan **Jadwal Interview**.

## Setup Awal

1. Nyalakan **Apache** dan **MySQL** (melalui Laragon atau XAMPP).
2. Buka `phpMyAdmin`, lalu *import* file `mvp_db.sql` untuk membuat database `mvp_kandidat_db` beserta tabel `kandidat` dan `jadwal_interview` berikut data awalnya.
3. Pastikan folder proyek berada di `www/` (Laragon) atau `htdocs/` (XAMPP), lalu buka di browser:
   - `http://localhost/TP9DPBO2526C2/project/index.php`

---

## Desain Program (Arsitektur MVP)

Aplikasi memisahkan tanggung jawab menjadi tiga lapisan utama yang seluruh komunikasinya dihubungkan melalui **interface (contract)**:

### 1. Model (`project/models/`)
Bertanggung jawab terhadap akses database MySQL menggunakan **PDO Prepared Statement** (`DB.php`) serta pemetaan baris hasil query menjadi objek *Entity*.
- **Entity**: `Kandidat.php`, `JadwalInterview.php`
- **Contract / Interface**: `KontrakModel.php`, `KontrakModelJadwal.php`
- **Implementasi**: `TabelKandidat.php`, `TabelJadwalInterview.php`

### 2. View (`project/views/`)
Bertanggung jawab murni untuk membaca template HTML dan mengganti *placeholder token* (`{{...}}`).
- Menerapkan prinsip **Strict Passive View (*Dumb View*)**: tidak mengimpor class Model/Entity, tidak melakukan perulangan (`foreach`), dan tidak menghitung agregat (`count()`).
- **Contract / Interface**: `KontrakView.php` (`renderDaftar()`, `renderForm()`)
- **Implementasi**: `ViewKandidat.php`, `ViewJadwalInterview.php`

### 3. Presenter (`project/presenters/`)
Bertindak sebagai penghubung antara Model dan View. Presenter mengambil data dari Model, menghitung total data, merakit baris tabel HTML (`buildRowHtml()`), menyiapkan data *prefill* form edit (termasuk status opsi `selected` pada dropdown), serta meneruskan aksi CRUD ke Model dan melakukan *redirect*.
- **Contract / Interface**: `KontrakPresenter.php`, `KontrakPresenterJadwal.php`
- **Implementasi**: `PresenterKandidat.php`, `PresenterJadwalInterview.php`

---

## Desain Database

Database `mvp_kandidat_db` memiliki dua tabel standalone:

1. **Tabel `kandidat`**
   | Kolom | Tipe | Keterangan |
   | --- | --- | --- |
   | `id` | `INT(11) PK AI` | ID unik kandidat |
   | `nama` | `VARCHAR(100)` | Nama lengkap kandidat |
   | `posisi` | `VARCHAR(100)` | Posisi yang dilamar |
   | `domisili` | `VARCHAR(100)` | Kota domisili |
   | `skorTes` | `INT(11)` | Skor tes seleksi (0–100) |
   | `pengalamanTahun` | `INT(11)` | Lama pengalaman kerja (tahun) |

2. **Tabel `jadwal_interview`**
   | Kolom | Tipe | Keterangan |
   | --- | --- | --- |
   | `id` | `INT(11) PK AI` | ID unik jadwal interview |
   | `namaKandidat` | `VARCHAR(100)` | Nama kandidat yang diwawancara |
   | `pewawancara` | `VARCHAR(100)` | Nama & peran pewawancara |
   | `tanggal` | `DATE` | Tanggal pelaksanaan interview |
   | `waktu` | `VARCHAR(10)` | Waktu pelaksanaan (format `HH:MM`) |
   | `metode` | `VARCHAR(50)` | Metode (`Online - Zoom`, `Online - Google Meet`, `Onsite - Kantor`) |
   | `status` | `VARCHAR(30)` | Status (`Terjadwal`, `Selesai`, `Dibatalkan`) |

---

## Alur Program

1. **Request & Routing (`project/index.php`)**:
   - Membaca parameter `modul` (`kandidat` sebagai default, atau `jadwal`) dari `$_POST` maupun `$_GET`.
   - Menginisialisasi pasangan Model, View, dan Presenter sesuai modul aktif.
2. **Request `GET` (Read & Form)**:
   - `screen=list` (default): Presenter mengambil seluruh data dari Model, menghitung total data, merakit baris `<tr>...</tr>`, lalu menyerahkannya ke `View::renderDaftar()`.
   - `screen=add`: Presenter memanggil `View::renderForm()` untuk menampilkan form kosong dengan `action="tambah"`.
   - `screen=edit&id=...`: Presenter mengambil 1 data dari Model berdasarkan `id`, lalu memanggil `View::renderForm()` dengan data *prefill* dan `action="ubah"`.
3. **Request `POST` (Create, Update, Delete — *Post-Redirect-Get*)**:
   - `action=tambah`: Presenter memanggil `add...()` pada Model lalu *redirect* kembali ke halaman daftar.
   - `action=ubah`: Presenter memanggil `update...()` pada Model lalu *redirect* kembali ke halaman daftar.
   - `action=hapus`: Presenter memanggil `delete...()` pada Model lalu *redirect* kembali ke halaman daftar.

---

## Struktur Folder

```text
TP9DPBO2526C2/
├── project/
│   ├── models/
│   │   ├── DB.php
│   │   ├── Kandidat.php
│   │   ├── KontrakModel.php
│   │   ├── TabelKandidat.php
│   │   ├── JadwalInterview.php
│   │   ├── KontrakModelJadwal.php
│   │   └── TabelJadwalInterview.php
│   ├── presenters/
│   │   ├── KontrakPresenter.php
│   │   ├── PresenterKandidat.php
│   │   ├── KontrakPresenterJadwal.php
│   │   └── PresenterJadwalInterview.php
│   ├── views/
│   │   ├── KontrakView.php
│   │   ├── ViewKandidat.php
│   │   └── ViewJadwalInterview.php
│   ├── template/
│   │   ├── skin.html
│   │   ├── form.html
│   │   ├── skin_jadwal.html
│   │   └── form_jadwal.html
│   └── index.php
├── dokumentasi/
│   └── Record.mp4
├── mvp_db.sql
└── README.md
```

---

## Fitur CRUD

1. **Modul Kandidat Karyawan**
   - **Create**: Menambahkan data kandidat baru (`Nama`, `Posisi Dilamar`, `Domisili`, `Skor Tes`, `Pengalaman Kerja`).
   - **Read**: Menampilkan tabel daftar kandidat terurut dari skor tes tertinggi beserta total kandidat.
   - **Update**: Mengubah data kandidat melalui form *prefill*.
   - **Delete**: Menghapus kandidat dengan dialog konfirmasi.

2. **Modul Jadwal Interview**
   - **Create**: Menambahkan jadwal interview baru (`Nama Kandidat`, `Pewawancara`, `Tanggal`, `Waktu`, `Metode`, `Status`).
   - **Read**: Menampilkan tabel jadwal interview terurut berdasarkan tanggal dan waktu beserta total jadwal.
   - **Update**: Mengubah jadwal interview dengan *prefill* seluruh input dan dropdown.
   - **Delete**: Menghapus jadwal interview dengan dialog konfirmasi.

---

## Dokumentasi

https://github.com/user-attachments/assets/f5af17a1-945d-4b4c-a2a5-487000fb0e09


