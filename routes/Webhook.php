<?php

declare( strict_types=1 );

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Webhook Routes
|--------------------------------------------------------------------------
| Routes for external service webhooks
*/

Route::group( ['as' => 'Webhook.', 'prefix' => 'webhook'], function ( ) {
    // Add webhook endpoints here
    // These endpoints typically have custom authentication
    // Example: Route::post('external-service', [WebhookController::class , 'handle']);
} );
