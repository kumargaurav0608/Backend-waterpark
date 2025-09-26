<?php

use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//for add photos
// Route::get('/add-photos', function () {
//     //Calling Directly view through route 
//     return view('addGallery');
// });

//calling view through controller 
Route::get('/Gallery',[GalleryController::class ,'index'])->name('gallery.create');

Route::get('/add-photos',[GalleryController::class ,'create'])->name('gallery.create');

Route::post('/add-photos',[GalleryController::class ,'store'])->name('gallery.store');
