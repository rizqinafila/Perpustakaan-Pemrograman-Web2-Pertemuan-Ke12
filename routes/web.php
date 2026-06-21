<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
use App\Models\Buku;
use App\Models\Anggota;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/hello', function () {
    return 'Hello Laravel';
});

Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();

        return "
            <h2>Koneksi database berhasil!</h2>
            <p>Database: <strong>{$dbName}</strong></p>
        ";
    } catch (\Exception $e) {
        return "
            <h2>Koneksi database gagal!</h2>
            <p>Error: {$e->getMessage()}</p>
        ";
    }
});

Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);
Route::get('/about', [PerpustakaanController::class, 'about']);

/*
|-------------------------------------------------------------------------- 
| DASHBOARD
|-------------------------------------------------------------------------- 
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|-------------------------------------------------------------------------- 
| BUKU - SEARCH & RESOURCE
|-------------------------------------------------------------------------- 
*/
// Route search buku
Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');

// Route bulk delete buku
Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
    ->name('buku.bulk-delete');

// Route export CSV buku
Route::get('/buku/export', [BukuController::class, 'export'])
    ->name('buku.export');
    
// Resource route buku
Route::resource('buku', BukuController::class);

// Custom filter kategori
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
    ->name('buku.kategori');

/*
|-------------------------------------------------------------------------- 
| ANGGOTA
|-------------------------------------------------------------------------- 
*/
Route::resource('anggota', AnggotaController::class);

/*
|-------------------------------------------------------------------------- 
| TESTING SCOPE & QUERY
|-------------------------------------------------------------------------- 
*/
Route::get('/test-query', function () {
    $html = '<h1>Testing Query Eloquent</h1>';

    $tersedia = Buku::tersedia()->get();
    $html .= '<h3>Buku Tersedia: ' . $tersedia->count() . '</h3>';
    $html .= '<ul>';
    foreach ($tersedia as $buku) {
        $html .= '<li>' . $buku->judul . ' - Stok: ' . $buku->stok . '</li>';
    }
    $html .= '</ul>';

    $programming = Buku::kategori('Programming')->get();
    $html .= '<h3>Buku Programming: ' . $programming->count() . '</h3>';
    $html .= '<ul>';
    foreach ($programming as $buku) {
        $html .= '<li>' . $buku->judul . '</li>';
    }
    $html .= '</ul>';

    $aktif = Anggota::aktif()->get();
    $html .= '<h3>Anggota Aktif: ' . $aktif->count() . '</h3>';
    $html .= '<ul>';
    foreach ($aktif as $anggota) {
        $html .= '<li>' . $anggota->nama . ' - ' . $anggota->email . '</li>';
    }
    $html .= '</ul>';

    return $html;
});

Route::get('/test-accessor-scope', function () {
    $html = '<h1>Test Accessor & Scope Tambahan</h1>';

    $html .= '<h2>Buku Mahal</h2>';
    $bukuMahal = Buku::hargaMahal()->get();
    foreach ($bukuMahal as $buku) {
        $html .= "
            <p>
                {$buku->judul} -
                {$buku->harga_format} -
                {$buku->status_stok}
            </p>
        ";
    }
    $html .= '<hr>';

    $html .= '<h2>Anggota Mahasiswa</h2>';
    $mahasiswa = Anggota::mahasiswa()->get();
    foreach ($mahasiswa as $anggota) {
        $html .= "
            <p>
                {$anggota->nama} -
                {$anggota->pekerjaan} -
                {$anggota->status_membership}
            </p>
        ";
    }

    return $html;
});

/*
|-------------------------------------------------------------------------- 
| KATEGORI
|-------------------------------------------------------------------------- 
*/
Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search']);
Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);