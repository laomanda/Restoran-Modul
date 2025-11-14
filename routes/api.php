<?php

use App\Http\Controllers\FeatureController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('meja/{id}/edit', [FeatureController::class, 'meja_edit'])->name('api.meja.edit');