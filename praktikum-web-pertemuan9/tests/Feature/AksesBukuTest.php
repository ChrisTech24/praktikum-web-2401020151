<?php

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function akunAkses(string $peran): User
{
    $user = User::factory()->create();
    $user->role = $peran;
    $user->save();

    return $user;
}

test('tamu dialihkan ke halaman login', function () {
    $this->get('/buku')->assertRedirect('/login');
});

test('pembaca dapat melihat daftar buku', function () {
    $this->actingAs(akunAkses('pembaca'))
        ->get('/buku')
        ->assertOk();
});

test('pembaca dilarang membuka form tambah buku', function () {
    $this->actingAs(akunAkses('pembaca'))
        ->get('/buku/create')
        ->assertForbidden();
});

test('admin dapat membuka form tambah buku', function () {
    $this->actingAs(akunAkses('admin'))
        ->get('/buku/create')
        ->assertOk();
});

test('pembaca dilarang menyimpan buku sehingga data tidak berubah', function () {
    $kategori = Kategori::create(['nama' => 'Pemrograman']);

    $this->actingAs(akunAkses('pembaca'))
        ->post(route('buku.store'), [
            'kode' => 'BK003',
            'judul' => 'Buku Larangan',
            'kategori_id' => $kategori->id,
        ])
        ->assertForbidden();

    expect(Buku::count())->toBe(0);
});
