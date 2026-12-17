<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->as('roles.')->group(function (): void {
    Route::get('/', [RoleController::class, 'index'])->name('index');

    Route::get('/{roleId}/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');
});

Route::prefix('applications')->as('applications.')->group(function (): void {
    Route::patch('/{applicationId}/status', [ApplicationController::class, 'updateStatus'])
        ->name('status.update');
});
