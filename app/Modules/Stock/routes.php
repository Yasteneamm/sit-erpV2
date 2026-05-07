<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Stock\Controllers\CategorieController;
use App\Modules\Stock\Controllers\FournisseurController;
use App\Modules\Stock\Controllers\ProduitController;
use App\Modules\Stock\Controllers\BonEntreeController;
use App\Modules\Stock\Controllers\BonSortieController;
use App\Modules\Stock\Controllers\MouvementStockController;
use App\Modules\Stock\Controllers\DashboardController;

Route::prefix('stock')->name('stock.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategorieController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('produits', ProduitController::class);

    Route::resource('bon-entrees', BonEntreeController::class);
    Route::post('bon-entrees/{bon_entree}/valider', [BonEntreeController::class, 'valider'])->name('bon-entrees.valider');

    Route::resource('bon-sorties', BonSortieController::class);
    Route::post('bon-sorties/{bon_sortie}/valider', [BonSortieController::class, 'valider'])->name('bon-sorties.valider');

    Route::resource('mouvements', MouvementStockController::class)->only(['index', 'show']);
});
