<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlurayController;
use App\Http\Controllers\DvdController;
use App\Http\Controllers\CassetteController;
use App\Http\Controllers\VhsController;
use App\Http\Controllers\VinylController;
use App\Http\Controllers\DvdaudioController;
use App\Http\Controllers\AuthController;





Route::apiResource('dvds', DvdController::class);