<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function akunPeran(string $peran): User
{
    $user = User::factory()->create();
    $user->role = $peran;
    $user->save();

    return $user;
}

beforeEach(function (): void {
    $kategori = Kategori::create(['nama' => 'Pemrograman']);

    Buku::create([
        'kode' => 'BK001',
        'judul' => 'Dasar PHP',
        'kategori_id' => $kategori->id,
    ]);

    Buku::create([
        'kode' => 'BK002',
        'judul' => 'Belajar Laravel',
        'kategori_id' => $kategori->id,
    ]);
});

test('admin mencari Laravel hanya mendapat BK002 dan melihat kolom aksi', function () {
    $this->actingAs(akunPeran('admin'))
        ->get(route('buku.index', ['cari' => 'Laravel']))
        ->assertOk()
        ->assertSee('BK002')
        ->assertDontSee('BK001')
        ->assertSee('Aksi');
});

test('pembaca mencari Laravel hanya mendapat BK002 tanpa kolom aksi', function () {
    $this->actingAs(akunPeran('pembaca'))
        ->get(route('buku.index', ['cari' => 'Laravel']))
        ->assertOk()
        ->assertSee('BK002')
        ->assertDontSee('BK001')
        ->assertDontSee('Aksi');
});

test('filter kategori menampilkan seluruh buku pada kategori tersebut', function () {
    $kategori = Kategori::where('nama', 'Pemrograman')->firstOrFail();

    $this->actingAs(akunPeran('pembaca'))
        ->get(route('buku.index', ['kategori_id' => $kategori->id]))
        ->assertOk()
        ->assertSee('BK001')
        ->assertSee('BK002');
});

test('pencarian tanpa hasil menampilkan pesan buku tidak ditemukan', function () {
    $this->actingAs(akunPeran('pembaca'))
        ->get(route('buku.index', ['cari' => 'TidakAda']))
        ->assertOk()
        ->assertSee('Buku tidak ditemukan.')
        ->assertDontSee('BK001');
});

test('kategori_id yang tidak ada ditolak oleh validasi', function () {
    $this->actingAs(akunPeran('pembaca'))
        ->get(route('buku.index', ['kategori_id' => 999]))
        ->assertSessionHasErrors('kategori_id');
});

test('judul berisi tag HTML ditampilkan sebagai teks', function () {
    $kategori = Kategori::where('nama', 'Pemrograman')->firstOrFail();
    Buku::create([
        'kode' => 'BK003',
        'judul' => '<b>Uji</b>',
        'kategori_id' => $kategori->id,
    ]);

    $this->actingAs(akunPeran('admin'))
        ->get(route('buku.index'))
        ->assertOk()
        ->assertSee('&lt;b&gt;Uji&lt;/b&gt;', false)
        ->assertDontSee('<b>Uji</b>', false);
});
