
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\ActivityExportController;

Route::get('/', [ScanController::class, 'index'])
    ->name('scanner.index');

Route::get('/dashboard-stats', [ScanController::class, 'stats'])
    ->name('scanner.stats');

Route::post('/scan', [ScanController::class, 'scan'])
    ->name('scanner.scan');

// Child activities
Route::patch(
    '/children/{child}/activity/{activity}',
    [ScanController::class, 'updateActivity']
)->name('children.activity');

// Add another guardian
Route::post(
    '/children/{child}/guardians',
    [ScanController::class, 'addGuardian']
)->name('children.guardians.store');

// Update guardian activity
Route::patch(
    '/children/{child}/guardians/{guardian}/activity/{activity}',
    [ScanController::class, 'updateGuardianActivity']
)->name('children.guardians.activity');

// Remove guardian
Route::delete(
    '/children/{child}/guardians/{guardian}',
    [ScanController::class, 'removeGuardian']
)->name('children.guardians.destroy');

// Export activities
Route::get('/export-activities', [
    ActivityExportController::class,
    'export'
])->name('activities.export');
