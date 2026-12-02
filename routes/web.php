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

Route::patch(
    '/children/{child}/activity/{activity}',
    [ScanController::class, 'updateActivity']
)->name('children.activity');

Route::get('/export-activities', [
    ActivityExportController::class,
    'export'
])->name('activities.export');