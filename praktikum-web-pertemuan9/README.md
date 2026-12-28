# Praktikum Pemrograman Web — Modul 9 s.d. 15

**Nama:** Christian Aprilio Sihite  
**NIM:** 2401020151  
**Mata kuliah:** Praktikum Pemrograman Web (INF11197)  
**Dosen pengampu:** Nolan Efranda, M.Kom.

Project ini merupakan lanjutan praktikum Modul 9 (CRUD mahasiswa) dengan aplikasi
katalog buku Laravel: CRUD Buku (Modul 10), autentikasi login/logout (Modul 11),
otorisasi multi-role admin/pembaca (Modul 12), perancangan (Modul 13), filter
katalog (Modul 14), serta UAT dan kesiapan deployment (Modul 15).

## Fitur

- Migration tabel `kategoris` dan `bukus` beserta foreign key `kategori_id`.
- Seeder dua kategori (`Pemrograman`, `Basis Data`) dan dua buku awal (`BK001`, `BK002`).
- CRUD buku: daftar, tambah, ubah, hapus, dengan validasi kode unik dan kategori valid.
- Login/logout dengan sesi dan proteksi CSRF.
- **Modul 12:** kolom `role` pada tabel `users` (default `pembaca`), Gate `kelola-buku`,
  dan middleware `can:kelola-buku` pada semua route tulis. Blade menyembunyikan tautan
  dan kolom aksi untuk pembaca.
- **Modul 13:** rancangan kebutuhan, matriks hak akses, skema tiga tabel, alur MVC,
  wireframe, dan backlog praktik (lihat `laporan/pertemuan13/laporan.html`).
- **Modul 14:** filter GET `cari` dan `kategori_id` pada `BukuController@index` dengan
  validasi dan Eloquent `when()`; view daftar menampilkan form filter dan pesan `@empty`.
- **Modul 15:** tes fitur `AksesBukuTest`, matriks UAT, uji CSRF manual, dan checklist
  deployment.

Route Modul 9 (`/mahasiswa`) tetap dipertahankan.

## Menjalankan project (lokal, SQLite)

Prasyarat: PHP 8.3+, Composer, dan ekstensi `pdo_sqlite`.

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`
3. Buat berkas basis data: `type nul > database\database.sqlite` (PowerShell:
   `New-Item database/database.sqlite -ItemType File -Force`)
4. `php artisan migrate --seed`
5. Siapkan akun uji lokal (lihat bagian berikut), misalnya:
   `php artisan db:seed --class=UserSeeder`
6. `php artisan serve`
7. Buka `http://127.0.0.1:8000/login` atau `http://127.0.0.1:8000/buku`

> Catatan: `.env.example` memakai SQLite agar sama dengan lingkungan praktikum.
> Jika ingin memakai MySQL, sesuaikan `DB_CONNECTION=mysql` dan kredensial basis data
> di `.env` lokal.

## Akun uji lokal (tanpa kredensial di repositori)

`UserSeeder` membuat dua akun dengan email tetap:

| Peran | Email |
|---|---|
| Admin | `admin@example.test` |
| Pembaca | `pembaca@example.test` |

Kata sandi **tidak ditulis di repositori**. Seeder membacanya dari `.env` lokal:

- `SEED_ADMIN_PASSWORD` untuk akun admin
- `SEED_PEMBACA_PASSWORD` untuk akun pembaca

Jika variabel tersebut kosong/tidak diatur, seeder membuat kata sandi acak dan
menampilkannya **sekali** di terminal saat seeding. Isi nilai lokal di `.env`
(masuk `.gitignore`) atau berikan saat perintah seeding dijalankan.

## Route utama

| Method | URI | Name | Akses |
|---|---|---|---|
| GET | `/login` | `login` | Tamu/umum |
| POST | `/login` | `login.store` | Tamu/umum |
| POST | `/logout` | `logout` | Pengguna login |
| GET | `/buku` | `buku.index` | Admin & pembaca (login) |
| GET | `/buku/create` | `buku.create` | Admin (`can:kelola-buku`) |
| POST | `/buku` | `buku.store` | Admin (`can:kelola-buku`) |
| GET | `/buku/{buku}/edit` | `buku.edit` | Admin (`can:kelola-buku`) |
| PUT/PATCH | `/buku/{buku}` | `buku.update` | Admin (`can:kelola-buku`) |
| DELETE | `/buku/{buku}` | `buku.destroy` | Admin (`can:kelola-buku`) |

Route `/mahasiswa` (Modul 9) tetap tersedia.

## Struktur tabel

### `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key, auto increment |
| `name` | VARCHAR(255) | Nama |
| `email` | VARCHAR(255) | Unik |
| `password` | VARCHAR(255) | Hash kata sandi |
| `role` | VARCHAR(20) | `admin` atau `pembaca` (default `pembaca`) |

### `kategoris`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key, auto increment |
| `nama` | VARCHAR(255) | Unik, wajib |

### `bukus`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key, auto increment |
| `kode` | VARCHAR(10) | Unik, wajib |
| `judul` | VARCHAR(255) | Wajib |
| `kategori_id` | BIGINT UNSIGNED | Foreign key ke `kategoris.id` |

## Pengujian

```bash
php artisan test --compact
```

Cakupan: `BukuCrudTest` (CRUD & validasi), `FilterBukuTest` (filter judul/kategori,
hasil kosong, input tidak valid, escaping HTML), `AksesBukuTest` (tamu, pembaca, admin),
dan `ExampleTest`.

## Alur demonstrasi dua peran (Modul 15)

1. Login sebagai pembaca, buka `/buku?cari=Laravel`, pastikan hanya BK002 tampil dan
   tidak ada kolom Aksi.
2. Coba buka `/buku/create` langsung - harus muncul 403 Forbidden.
3. Keluar, login sebagai admin, lalu tambah/ubah/hapus BK003.
4. Perlihatkan hasil `php artisan test --compact` dan riwayat commit.

## Catatan deployment

Arahkan document root ke folder `public`, set `APP_ENV=production` dan
`APP_DEBUG=false` pada lingkungan staging/produksi, jalankan
`composer install --no-dev --optimize-autoloader`, lakukan migrasi hanya setelah backup,
lalu `php artisan optimize`. Jangan menyertakan `.env`, `APP_KEY`, atau kata sandi pada
repository maupun laporan. Status praktikum saat ini: dijalankan lokal dengan
`php artisan serve` (belum dideploy ke staging publik).

## Laporan

Laporan praktikum beserta tangkapan layar tersedia pada folder [`laporan`](laporan):

- `laporan/pertemuan12/laporan.html` (PDF: `Tugas_Praktikum_12.pdf`)
- `laporan/pertemuan13/laporan.html` (PDF: `Tugas_Praktikum_13.pdf`)
- `laporan/pertemuan14/laporan.html` (PDF: `Tugas_Praktikum_14.pdf`)
- `laporan/pertemuan15/laporan.html` (PDF: `Tugas_Praktikum_15.pdf`)

Tangkapan layar Modul 12–15 berada di `laporan/aset/pertemuan12`, `pertemuan13`,
`pertemuan14`, `pertemuan15`, dan `pertemuan12-15`.
