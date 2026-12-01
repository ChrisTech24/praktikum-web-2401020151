<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BukuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Redirect utama
Route::redirect('/', '/mahasiswa');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    Route::middleware('can:kelola-buku')->group(function (): void {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
    });
});

// 1. READ + PENCARIAN + FILTER
Route::get('/mahasiswa', function (Request $request) {
    $katakunci = trim((string) $request->query('q', ''));
    $programStudiId = $request->query('program_studi_id', '');

    try {
        $pdo = DB::connection()->getPdo();
        $sql = 'SELECT m.id, m.nim, m.nama, m.email, m.usia, m.program_studi_id, p.nama_prodi
                FROM mahasiswa AS m
                JOIN program_studi AS p ON p.id = m.program_studi_id
                WHERE 1=1';
        $parameter = [];

        if ($katakunci !== '') {
            $sql .= ' AND (m.nim LIKE :kata_kunci_nim OR m.nama LIKE :kata_kunci_nama OR m.email LIKE :kata_kunci_email)';
            $nilaiPencarian = '%'.$katakunci.'%';
            $parameter['kata_kunci_nim'] = $nilaiPencarian;
            $parameter['kata_kunci_nama'] = $nilaiPencarian;
            $parameter['kata_kunci_email'] = $nilaiPencarian;
        }

        if ($programStudiId !== '') {
            $sql .= ' AND m.program_studi_id = :program_studi_id';
            $parameter['program_studi_id'] = (int) $programStudiId;
        }

        $sql .= ' ORDER BY m.nim';

        $ambilMahasiswa = $pdo->prepare($sql);
        $ambilMahasiswa->execute($parameter);
        $daftarMahasiswa = $ambilMahasiswa->fetchAll(PDO::FETCH_ASSOC);

        $ambilProdi = $pdo->prepare('SELECT id, nama_prodi FROM program_studi ORDER BY nama_prodi');
        $ambilProdi->execute();
        $daftarProgramStudi = $ambilProdi->fetchAll(PDO::FETCH_ASSOC);

        return view('mahasiswa', compact('daftarMahasiswa', 'daftarProgramStudi', 'katakunci', 'programStudiId'));
    } catch (Throwable $error) {
        report($error);

        return response('Data tidak dapat dibaca. Periksa koneksi dan query.', 500);
    }
})->name('mahasiswa.index');

// 2. CREATE
Route::post('/mahasiswa', function (Request $request) {
    $data = $request->validate([
        'nim' => ['required', 'string', 'max:20'],
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:100'],
        'usia' => ['required', 'integer', 'min:15', 'max:100'],
        'program_studi_id' => ['required', 'integer'],
    ], [
        'nim.required' => 'NIM wajib diisi.',
        'nim.max' => 'NIM maksimal 20 karakter.',
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama maksimal 100 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.max' => 'Email maksimal 100 karakter.',
        'usia.required' => 'Usia wajib diisi.',
        'usia.integer' => 'Usia harus berupa angka.',
        'usia.min' => 'Usia minimal 15 tahun.',
        'usia.max' => 'Usia maksimal 100 tahun.',
        'program_studi_id.required' => 'Program studi wajib dipilih.',
        'program_studi_id.integer' => 'Program studi tidak valid.',
    ]);

    try {
        $pdo = DB::connection()->getPdo();

        $cek = $pdo->prepare('SELECT COUNT(*) FROM mahasiswa WHERE nim = :nim OR email = :email');
        $cek->execute(['nim' => $data['nim'], 'email' => $data['email']]);

        if ((int) $cek->fetchColumn() > 0) {
            return back()->withInput()->with('gagal', 'NIM atau email sudah digunakan.');
        }

        $simpan = $pdo->prepare('INSERT INTO mahasiswa (nim, nama, email, usia, program_studi_id) VALUES (:nim, :nama, :email, :usia, :program_studi_id)');
        $simpan->execute($data);

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil ditambahkan.');
    } catch (Throwable $error) {
        report($error);

        return back()->withInput()->with('gagal', 'Data gagal disimpan. Periksa koneksi dan data.');
    }
})->name('mahasiswa.store');

// 3. EDIT FORM
Route::get('/mahasiswa/{id}/edit', function (int $id) {
    try {
        $pdo = DB::connection()->getPdo();

        $ambilMahasiswa = $pdo->prepare('SELECT id, nim, nama, email, usia, program_studi_id FROM mahasiswa WHERE id = :id');
        $ambilMahasiswa->execute(['id' => $id]);
        $mahasiswa = $ambilMahasiswa->fetch(PDO::FETCH_ASSOC);

        if (! $mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('gagal', 'Data mahasiswa tidak ditemukan.');
        }

        $ambilProdi = $pdo->prepare('SELECT id, nama_prodi FROM program_studi ORDER BY nama_prodi');
        $ambilProdi->execute();
        $daftarProgramStudi = $ambilProdi->fetchAll(PDO::FETCH_ASSOC);

        return view('mahasiswa-edit', compact('mahasiswa', 'daftarProgramStudi'));
    } catch (Throwable $error) {
        report($error);

        return redirect()->route('mahasiswa.index')->with('gagal', 'Data gagal dibuka untuk diubah.');
    }
})->name('mahasiswa.edit');

// 4. UPDATE
Route::put('/mahasiswa/{id}', function (Request $request, int $id) {
    $data = $request->validate([
        'nim' => ['required', 'string', 'max:20'],
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:100'],
        'usia' => ['required', 'integer', 'min:15', 'max:100'],
        'program_studi_id' => ['required', 'integer'],
    ], [
        'nim.required' => 'NIM wajib diisi.',
        'nim.max' => 'NIM maksimal 20 karakter.',
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama maksimal 100 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.max' => 'Email maksimal 100 karakter.',
        'usia.required' => 'Usia wajib diisi.',
        'usia.integer' => 'Usia harus berupa angka.',
        'usia.min' => 'Usia minimal 15 tahun.',
        'usia.max' => 'Usia maksimal 100 tahun.',
        'program_studi_id.required' => 'Program studi wajib dipilih.',
        'program_studi_id.integer' => 'Program studi tidak valid.',
    ]);

    try {
        $pdo = DB::connection()->getPdo();

        $cek = $pdo->prepare('SELECT COUNT(*) FROM mahasiswa WHERE (nim = :nim OR email = :email) AND id <> :id');
        $cek->execute(['nim' => $data['nim'], 'email' => $data['email'], 'id' => $id]);

        if ((int) $cek->fetchColumn() > 0) {
            return back()->withInput()->with('gagal', 'NIM atau email sudah digunakan mahasiswa lain.');
        }

        $ubah = $pdo->prepare('UPDATE mahasiswa SET nim = :nim, nama = :nama, email = :email, usia = :usia, program_studi_id = :program_studi_id WHERE id = :id');
        $ubah->execute([
            'nim' => $data['nim'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'usia' => $data['usia'],
            'program_studi_id' => $data['program_studi_id'],
            'id' => $id,
        ]);

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil diperbarui.');
    } catch (Throwable $error) {
        report($error);

        return back()->withInput()->with('gagal', 'Data gagal diperbarui. Periksa koneksi dan data.');
    }
})->name('mahasiswa.update');

// 5. DELETE
Route::delete('/mahasiswa/{id}', function (int $id) {
    try {
        $pdo = DB::connection()->getPdo();

        $hapus = $pdo->prepare('DELETE FROM mahasiswa WHERE id = :id');
        $hapus->execute(['id' => $id]);

        if ($hapus->rowCount() === 0) {
            return redirect()->route('mahasiswa.index')->with('gagal', 'Data mahasiswa tidak ditemukan.');
        }

        return redirect()->route('mahasiswa.index')->with('berhasil', 'Data mahasiswa berhasil dihapus.');
    } catch (Throwable $error) {
        report($error);

        return redirect()->route('mahasiswa.index')->with('gagal', 'Data gagal dihapus. Periksa relasi atau koneksi.');
    }
})->name('mahasiswa.destroy');
