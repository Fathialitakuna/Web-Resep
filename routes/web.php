<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResepController;
use App\Models\Resep;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/team', function () {
    return view('team');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/blog', function () {
    return view('PagesDropdown.blog');
});

Route::get('/feature', function () {
    return view('PagesDropdown.feature');
});

Route::get('/testimonial', function () {
    return view('PagesDropdown.testimonial');
});

Route::get('/form', function () {
    return view('form');
});

// Route::get('/layout.dashboard', function () {
//     return view('dashboard');
// });

// Route::get('/resep', function () {
//     return view('resep');
// });

Route::get('/resep_index', [ResepController::class, 'index'])->name('reseps.index'); //reseps.index adalah nama routenya, ini yang dipake di sidebar
Route::get('/resep', [ResepController::class, 'create'])->name('reseps.create');
Route::post('/resep_form', [ResepController::class, 'store'])->name('reseps.store');
Route::get('/resep/{id}', [ResepController::class, 'edit'])->name('reseps.edit'); //routing untk method edit 
Route::put('/resep/edit{id}', [ResepController::class, 'update'])->name('reseps.update'); //routing untk method update 
Route::delete('/resep/delete{id}', [ResepController::class, 'delete'])->name('reseps.delete');