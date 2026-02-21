<?php

namespace App\Core\Support;

class SlackWebhookHandler extends IncomingWebhookHandler {
    public function makeBody( array $record ) : array {
        return [
            'text' => $record [ 'message' ] ?? 'message' ,
            'username' => $this -> username ?? 'server'      ,
            'icon_emoji' => $this -> emoji ?? ':satellite:' ,
            'attachments' => [collect( ) -> when( ! empty( $record [ 'context' ] ), fn ( \Illuminate\Support\Collection $collection ) => $collection -> merge( [
                'text' => static::json( $record [ 'context' ] ) ,
                'footer' => collect( $this -> env( ) ) -> map( fn ( $value , $key ) => "*$key*: $value" ) -> join( ' | ' ),
                'ts' => now( ) -> timestamp ,
                'color' => $this -> color( )
            ] ) ) -> toArray( )]
        ] ;
    }
}
