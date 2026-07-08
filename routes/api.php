<?php

use App\Http\Controllers\Admin\Tenant\CreateTenantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
 

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/make-tenant', [CreateTenantController::class, 'createTenant']);
 