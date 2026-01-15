<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard', [
        'stats' => [
            'crops' => 12,
            'livestock' => 48,
            'income' => 18500,
            'inventory' => 92,
        ],
        'recentActivities' => [
            'Harvested 200kg of Corn',
            'Added new livestock record',
            'Updated fertilizer schedule',
            'Recorded monthly income',
        ],
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('crop-list', function () {
    // use lowercase folder name to match resources/js/pages/crop/CropList.vue
    return Inertia::render('crop/CropList');
})->middleware(['auth'])->name('crop');

Route::get('crop-schedule', function () {
    return Inertia::render('crop/CropSchedule');
})->middleware(['auth'])->name('crop');

Route::get('fertilizer-and-watering', function () {
    return Inertia::render('crop/FertilizerAndWatering');
})->middleware(['auth'])->name('crop');

Route::get('harvest-records', function () {
    return Inertia::render('crop/HarvestRecords');
})->middleware(['auth'])->name('crop');

Route::get('livestock-list', function () {
    return Inertia::render('livestock/LivestockList');
})->middleware(['auth'])->name('livestock.list');

Route::get('livestock-list/{species}', function (string $species) {
    // Convert slug to PascalCase (e.g., "saltwater-fish" -> "SaltwaterFish")
    $pageName = str_replace(' ', '', ucwords(str_replace('-', ' ', $species)));
    return Inertia::render('livestock/livestockSpecies/' . $pageName, [
        'species' => $species,
    ]);
})->middleware(['auth'])->name('livestock.species');

Route::get('livestock-schedule', function () {
    return Inertia::render('livestock/LivestockSchedule');
})->middleware(['auth'])->name('livestock');

Route::get('health-records', function () {
    return Inertia::render('livestock/HealthRecords');
})->middleware(['auth'])->name('livestock');

Route::get('breeding-and-production', function () {
    return Inertia::render('livestock/BreedingAndProduction');
})->middleware(['auth'])->name('livestock');



Route::get('all-products', function () {
    return Inertia::render('market/AllProducts');
})->middleware(['auth'])->name('market');

Route::get('sell-products', function () {
    return Inertia::render('market/SellProducts');
})->middleware(['auth'])->name('market');

Route::get('stock-list', function () {
    return Inertia::render('inventory/StockList');
})->middleware(['auth'])->name('inventory');

Route::get('add-stock', function () {
    return Inertia::render('inventory/AddStock');
})->middleware(['auth'])->name('inventory');

Route::get('staff-overview', function () {
    return Inertia::render('staff/StaffOverview');
})->middleware(['auth'])->name('staff');

Route::get('add-staff', function () {
    return Inertia::render('staff/AddStaff');
})->middleware(['auth'])->name('staff');

Route::get('income-vs-cost', function () {
    return Inertia::render('analytic/IncomeVsCost');
})->middleware(['auth'])->name('analytic');

Route::get('reports', function () {
    return Inertia::render('analytic/Reports');
})->middleware(['auth'])->name('analytic');

Route::get('farm-map', function () {
    return Inertia::render('FarmMap');
})->middleware(['auth'])->name('farm-map');

require __DIR__.'/settings.php';
