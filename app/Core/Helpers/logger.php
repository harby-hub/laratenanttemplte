<?php

namespace App\Core\Helpers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait logger {
    public function Log( string|\Stringable $message , array $context = [], string $channel = 'stderr', string $type = 'info' ) : void {
        Log::channel( $channel ) -> $type( Str::limit( $message , 300 ), $context ) ;
    }

    public function LogError( \Throwable $throwable , string|null $message = null , array $context = [], string $channel = 'Errors' ) : void {
        $exception = \App\Core\Support\Adapters::instance( ) -> Throwable( $throwable ) ;
        $this -> log( $message ?? static::class , ['message' => $exception[ 'message' ] , 'context' => $exception[ 'context' ]] + $context , $channel , 'error' ) ;
        Log::channel( 'op-log' ) -> info( $channel , $exception ) ;
    }

    public function LogResponse( \Illuminate\Http\Client\Response $response , string|null $message = null , array $context = [], string $channel = 'Responses' ) : void {
        $data = \App\Core\Support\Adapters::instance( ) -> Response( $response ) + $context ;
        $this -> log( $message ?? static::class , $data , $channel ) ;
        Log::channel( 'op-log' ) -> info( $channel , $data ) ;
    }

    public function LogNews( string $message , array $vars = [], string $channel = 'Teams-news' ) : void {
        $this -> log( strtr( $message , $vars ), [], channel : $channel ) ;
    }
}
