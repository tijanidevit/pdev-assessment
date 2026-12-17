<?php

use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/roles/{role}/applications', [ApplicationController::class, 'index'])
    ->name('roles.applications.index');
