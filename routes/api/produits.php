<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;

Route::prefix('produits')->group(function () {
    Route::delete('/{id}', [ProduitController::class, 'destroy'])
    ->whereNumber('id');
    Route::put('/{id}', [ProduitController::class, 'update'])
    ->whereNumber('id');

Route::patch('/{id}', [ProduitController::class, 'update'])
    ->whereNumber('id');

    Route::get('/', [ProduitController::class, 'index']);

    Route::get('/{id}', [ProduitController::class, 'show'])
        ->whereNumber('id');

Route::post('/', [ProduitController::class, 'store']);
});