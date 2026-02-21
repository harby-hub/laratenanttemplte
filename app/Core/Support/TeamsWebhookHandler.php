<?php

namespace App\Core\Support;

class TeamsWebhookHandler extends IncomingWebhookHandler {
    public function makeBody( array $record ) : array {
        return empty( $record [ 'context' ] ) ? $this -> text( $record ) : $this -> context( $record )  ;
    }

    public function text( array $record ) : array {
        return [
            'text' => $record [ 'message' ] ,
            'title' => $this -> username ,
        ] ;
    }

    public function context( array $record ) : array {
        return $this -> text( $record ) + [
            '@type' => 'MessageCard',
            '@context' => 'https://schema.org/extensions',
            'themeColor' => $this -> color( ) ,
            'sections' => [collect( [] ) -> when( ! empty( $record [ 'context' ] ), fn ( \Illuminate\Support\Collection $collection ) => $collection -> merge( [
                'text' => "```json \n" . static::json( $record [ 'context' ] ) . "\n```" ,
                'facts' => [['name' => '' , 'value' => collect( $this -> env( ) ) -> map( fn ( $value , $key ) => "*$key*: $value" ) -> join( ' | ' )]]
            ] ) ) -> toArray( )]
        ] ;
    }
}
