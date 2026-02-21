<?php

namespace App\Core\Providers;

class AppServiceProvider extends \Illuminate\Support\ServiceProvider {
    public function register( ) : void {
    }

    public function boot( ) : void {
        \Laravel\Passport\Passport::enablePasswordGrant( ) ;
        \Laravel\Sanctum\Sanctum::usePersonalAccessTokenModel( \App\Core\Models\PersonalAccessToken::class );
        \Maatwebsite\Excel\Imports\HeadingRowFormatter::extend( 'HeadingRowFormatter', fn ( $value ) => trim( $value ) );
    }
}
