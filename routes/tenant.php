<?php

declare( strict_types=1 );

use App\Auth\Controllers\Auth;
use App\Management\Controllers\Staff;
use App\Roles\Controllers\Role;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
| These routes are loaded for each tenant and are assigned the "api" middleware.
*/

// Authentication routes (no auth required)
Route::group( ['as' => 'Auth.' , 'prefix' => 'Auth' , 'controller' => Auth::class], function ( ) {
    Route::post( 'VerifyOtp', 'VerifyOtp' );
    Route::post( 'SendOtp', 'SendOtp' );

    Route::post( 'registration', 'registration' )  /* ->middleware('otp:registration')->middleware('ratelimiter:registration ,1,15') */;
    Route::post( 'login', 'login' ) ->middleware( 'otp:login' );
    Route::post( 'reset-password', 'resetPassword' ) ->middleware( 'otp:reset_password' );

    // Protected auth routes
    Route::middleware( 'auth:staff' )->group( function ( ) {
        Route::post( 'update', 'update' );
        Route::get( 'me', 'me' );
        Route::post( 'logout', 'logout' );
    } );
} );

// Protected tenant routes
Route::middleware( 'auth:staff' )->group( function ( ) {
    // Staff Management Routes
    Route::middleware( ['permission:view_team'] )->group( function ( ) {
        Route::apiResource( 'Staff', Staff::class );
        Route::post ( 'Staff', [Staff::class , 'store'] ) ->middleware( 'permission:invite_members' );
        Route::patch( 'Staff/{Staff}/role', [Staff::class , 'changeRole'] ) ->middleware( 'permission:edit_member_roles' );
        Route::post ( 'Staff/{Staff}/transfer-ownership', [Staff::class , 'transferOwnership'] ) ->middleware( 'role:Owner' );
    } );

    // Role Management Routes
    Route::group( ['as' => 'Role.', 'prefix' => 'Role', 'middleware' => ['permission:view_team']], function ( ) {
        Route::get   ( '/', [Role::class , 'index'] )->name( 'index' )                          ;
        Route::get   ( '/permissions', [Role::class , 'permissions'] )->name( 'permissions' )                          ;
        Route::get   ( '/{Role}', [Role::class , 'show'] )->name( 'show' )                          ;
        Route::post  ( '/', [Role::class , 'store'] )->name( 'store' )->middleware( 'role:Owner' );
        Route::put   ( '/{Role}', [Role::class , 'update'] )->name( 'update' )->middleware( 'role:Owner' );
        Route::delete( '/{Role}', [Role::class , 'destroy'] )->name( 'destroy' )->middleware( 'role:Owner' );
    } );

    // Add your business logic routes here
    // Example:
    // Route::apiResource('Products', ProductController::class)
    //     ->middleware('permission:view_products');
} );
