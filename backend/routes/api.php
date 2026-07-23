<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicationController;


Route::apiResource('publications', PublicationController::class);
