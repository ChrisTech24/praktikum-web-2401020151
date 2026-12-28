# Catatan Konsultasi dan Revisi Rancangan (Modul 13)

- **Tanggal:** 1 Desember 2026
- **Tahap:** Sebelum implementasi Modul 14 (sebelum kode filter ditulis)
- **Pihak:** Konsultasi rancangan dengan dosen pengampu, Nolan Efranda, M.Kom.
- **Acuan:** Laporan Praktikum 13 bagian IV–V (`laporan/pdf/Praktikum13_2401020151.pdf`)

## Hasil Konsultasi

1. Validasi input pencarian tidak boleh memblokir pencarian kosong; parameter `cari`
   dan `kategori_id` harus opsional (`nullable`).
2. Perubahan Modul 14 harus dilakukan pada branch terpisah (`praktik/filter-buku`)
   agar branch `main` yang sudah berjalan (Modul 12) tetap aman.
3. Wireframe harus diberi label tegas sebagai artefak rancangan agar tidak dianggap
   sebagai hasil program yang sudah dijalankan.

## Revisi Rancangan (Sebelum → Sesudah)

| Aspek | Sebelum Revisi | Sesudah Revisi |
|---|---|---|
| Validasi filter | `cari` dan `kategori_id` divalidasi sebagai input wajib tanpa aturan `nullable`; spasi berlebih belum ditangani | Aturan `nullable` untuk `cari` (`string`, maks. 100) dan `kategori_id` (`integer`, `exists:kategoris,id`), lalu `trim()` pada `cari` |
| Hasil nol data | Tabel kosong tanpa keterangan ketika query menghasilkan nol baris | Blok `@empty` dengan pesan "Buku tidak ditemukan." dan `colspan` menyesuaikan peran |
| Isolasi perubahan | Implementasi direncanakan langsung di branch `main` | Branch khusus `praktik/filter-buku`, lalu di-merge ke `main` |
| Presentasi rancangan | Wireframe berisiko dibaca sebagai tangkapan layar aplikasi | Wireframe diberi label "WIREFRAME RANCANGAN (BUKAN HASIL PROGRAM)" |

## Ketertelusuran Penerapan

- Branch: `praktik/filter-buku` (commit `f8ac94c`), di-merge ke `main` melalui commit merge `cf89861`.
- Kode: `app/Http/Controllers/BukuController.php` (`index()`), `resources/views/buku/index.blade.php`
  (`@forelse`/`@empty` dan `@selected`), serta `tests/Feature/FilterBukuTest.php`.
- Berkas catatan ini disimpan di `praktikum-web-pertemuan9/laporan/pertemuan13/` dan
  ikut tercatat di riwayat Git pada commit yang sama dengan perbaikan dokumentasi Modul 12–15.
