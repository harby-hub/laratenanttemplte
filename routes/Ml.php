<?php

declare( strict_types=1 );

use App\Auth\Controllers\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ML/Dashboard Routes
|--------------------------------------------------------------------------
| Routes for internal APIs and multi-tenant dashboard access
*/

// ML/Internal API routes (no tenant context)
Route::group( [
    'as' => 'ML.',
    'prefix' => 'ML',
    'middleware' => [\App\Core\Middleware\ML::class]
], function ( ) {
    // Add your ML endpoints here
} );

// Dashboard routes (multi-tenant admin access)
Route::group( [
    'as' => 'Dashboard.',
    'prefix' => 'Dashboard',
    'middleware' => ['auth:Dashboard', \App\Core\Middleware\Dashboards::class]
], function ( ) {
    Route::get( 'Tenants', [Auth::class , 'GetTenants'] )->name( 'GetTenants' );

    Route::group( ['prefix' => '{tenant}'], function ( ) {
        // Add tenant-specific dashboard routes here
        // Example: Route::apiResource('Users', UserController::class);
    } );
} );
