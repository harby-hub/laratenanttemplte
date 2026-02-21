<?php

namespace App\Core\Support;

use Illuminate\Support\Facades\Http;
use Monolog\Level;

class logOnWebHookHandler extends \Monolog\Handler\AbstractProcessingHandler {
    public function __construct( public string $url , int|string|Level $level = Level::Debug , bool $bubble = true ) {
        parent::__construct( $level , $bubble ) ;
    }

    public function json( mixed $value ) : string {
        return json_encode( $value , JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) ;
    }

    public function write( array | \Monolog\LogRecord $record ) : void {
        $this -> setLevel( $record -> level ) ;
        try {
            Http::post( $this -> url , [
                'event' => $record -> message ,
                'attachments' => $record -> context ,
                'date' => now( ) -> toDateTimeString( )
            ] ) -> body( ) ;
        } catch ( \Exception $e ) {
            info( static::class , [$e] ) ;
            return ;
        }
    }
}
