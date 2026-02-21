<?php

namespace App\Core\Casts;

class webhook implements \Illuminate\Contracts\Support\Arrayable , \JsonSerializable {
    public ? string $link   ;
    public ? array $body    ;
    public ? array $headers ;
    public   array $events  ;

    public function __construct( string|array $webhook , array $events = [] ) {
        $webhook = is_string( $webhook ) ? json_decode( $webhook , true ) : $webhook ;
        $this -> link = $webhook [ 'link'    ] ?? null ;
        $this -> body = $webhook [ 'body'    ] ?? [] ;
        $this -> headers = $webhook [ 'headers' ] ?? [] ;
        $this -> events = ! empty( $webhook [ 'events' ] ) ? $webhook [ 'events' ] : $events ;
    }

    public function toArray( ) : array {
        return [
            'link' => $this -> link ?? false ,
            'body' => $this -> body ?? []   ,
            'headers' => $this -> headers ?? []   ,
            'events' => $this -> events ?? []   ,
        ] ;
    }

    public function jsonSerialize( ) : array {
        return $this -> toArray( ) ;
    }

    public function CanSendWebhook( string $type ) : bool {
        return ! is_null( $this -> link ) and ( ! empty( $this -> events ) ? in_array( $type , $this -> events ) : true ) ;
    }
}
