<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\XmlExportController;
use App\Http\Controllers\XmlController;





use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [ImportController::class, 'store'])->name('import.store');
});

// Visualisation des fichiers importés
Route::get('/imports', [\App\Http\Controllers\ImportController::class, 'files'])->name('import.files');
Route::get('/imports/show', [\App\Http\Controllers\ImportController::class, 'show'])->name('import.show');

Route::delete('/import/delete-batch', [ImportController::class, 'destroyBatch'])->name('import.destroyBatch');
Route::delete('/import', [ImportController::class, 'destroy'])->name('import.destroy');

Route::post('/import/inline-update/{id}', [ImportController::class, 'inlineUpdate'])->name('import.inlineUpdate');



Route::post('/xml/prepare', [XmlController::class, 'prepare'])->name('xml.prepare');

// Route unique pour l'export XML (génération du fichier)
Route::get('/export/xml', [XmlExportController::class, 'generate'])->name('xml.export');


require __DIR__.'/auth.php';
