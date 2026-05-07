<?php

namespace App\Modules\Stock;

class StockModule
{
    public string $name = 'stock';
    public string $label = 'Gestion de Stock';
    public string $description = 'Gestion des produits, categories, fournisseurs, bons d\'entree/sortie et mouvements de stock.';
    public string $icon = '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>';
    public string $routes = __DIR__ . '/routes.php';
}
