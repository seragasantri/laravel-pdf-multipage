<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/pdf-gabungan', [PdfController::class, 'generate']);
Route::get('/pdf-laporan', [PdfController::class, 'laporan']);
