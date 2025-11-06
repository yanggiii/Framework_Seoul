<?php
use App\Http\Controllers\CobaController;
use Illuminate\Support\Facades\Route;



Route::get('/indeex', function(){
    echo '<a href="'.route('halo').'">Halaman haloo</a>';
});

Route::get('/', function(){
    return view('kucing');
});

Route::get('/cat', function(){
    return view('hallo');
})->name('halo');


Route::get('/index/123/abcd', function(){
    echo '<a href="/index">Halaman Meng yang satu dua tiga</a> <br>';
    echo '<a href="'.route('kucing').'">Halaman Meng yang satu dua tiga empat</a> <br>';
});

Route::get('/aku', function(){
    echo 'Meng kucing cat';
})->name('kucing');


Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', function() {
        return 'Halaman Dashboard Admin';
    })->name('admin.dashboard');

    Route::get('/products', function() {
        return 'Daftar Produk Admin';
    })->name('admin.products');

    Route::get('/orders', function() {
        return 'Daftar Pesanan Admin';
    })->name('admin.orders');
});

route::get('/greating', function (){
    return 'Hello Word';
});


Route::get (uri: '/cakee', action: [CobaController::class, 'cakee']);
Route::get (uri: '/manu', action: [CobaController::class, 'manu']);
Route::get (uri: '/about', action: [CobaController::class, 'about']);
Route::get (uri: '/kontak', action: [CobaController::class, 'kontak']);

Route::get ("/produk", [produkController::class, 'index']);
Route::get ("/produk/show1", [produkController::class, 'show1']);
Route::get ("/produk/show2", [produkController::class, 'show2']);

Route::get('/halaman',function(){
$title = 'Harry Pooter';
$content = 'harry potter and the deathly hallows: part 2';
return view('content.halaman',compact('title','content'));
});