<?php
use Illuminate\Support\Facades\Route;
Route::get('/', [\App\Http\Controllers\HomeController::class,'home']); 
Route::get('/about', [\App\Http\Controllers\AboutController::class,'about']); 
Route::get('/', [\App\Http\Controllers\ArtikelBeritaController::class,'artikel.berita']); 
Route::get('/', [\App\Http\Controllers\FashionidController::class,'fashion.id']); 
Route::get('/about', function(){
     return view ('about');

});
   
Route::get('/Artikel/Berita', function(){
     return view ('artikel.berita');

});

Route::get('/fashion/id', function(){
     return view ('fashion.id');

});

Route::get('/user', function() {
     return "Halaman user | GET";

});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/siswa', [App\Http\Controllers\SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [\App\Http\Controllers\SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [\App\Http\Controllers\SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'show'])->name('siswa.show');
Route::get('/siswa/{id}/edit', [\App\Http\Controllers\SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::resource('/category', \App\Http\Controllers\CategoryController::class);
Route::resource('/articles', \App\Http\Controllers\ArticleController::class);

Route::resource('/mobil', \App\Http\Controllers\MobilController::class);
 
Route::resource('/suppliers', \App\Http\Controllers\SuppliersController::class);
Route::resource('/product', \App\Http\Controllers\ProductController::class);
Route::resource('/customers', \App\Http\Controllers\CustomersController::class);

