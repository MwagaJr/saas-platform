<?php

use App\Http\Controllers\Api\TenantController;
use Illuminate\Support\Facades\Route;


Route::post('/tenant/register', [TenantController::class, 'register']);
