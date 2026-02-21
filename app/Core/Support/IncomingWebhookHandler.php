<?php

namespace App\Core\Support;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Monolog\Level;

abstract class IncomingWebhookHandler extends \Monolog\Handler\AbstractProcessingHandler {
    public function __construct( public string $url , public string $username = 'laravel', int|string|Level $level = Level::Debug , bool $bubble = true ) {
        parent::__construct( $level , $bubble ) ;
    }

    public function write( array | \Monolog\LogRecord $record ) : void {
        $this -> setLevel( $record -> level ) ;
        $record = is_array( $record ) ? $record : $record -> toArray( ) ;
        try {
            Http::post( $this -> url , $this -> makeBody( $record ) ) -> body( );
        } catch ( \Exception $e ) {
            \Illuminate\Support\Facades\Log::channel( 'single' ) -> error( $e ) ;
            return ;
        }
    }

    abstract public function makeBody( array $value ) : array ;

    public function env( ) : array {
        return [
            'tenant' => tenant( ) ?-> id ?? 'no tenant' ,
            'level' => $this -> getLevel( ) -> name ,
            'environment' => App::environment( ) ,
            'is_cli' => App::runningInConsole( ) ? 'true' : 'false'
        ];
    }

    public function json( mixed $value ) : string {
        return json_encode( $value , JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) ;
    }

    public function color( ) : string {
        return match ( $this -> getLevel( ) ) {
            Level::Debug => '#9E9E9E' ,
            Level::Info => '#2196F3' ,
            Level::Notice => '#00BCD4' ,
            Level::Alert => '#9C27B0' ,
            Level::Warning => '#FF9800' ,
            Level::Emergency => '#212121' ,
            Level::Critical => '#B71C1C' ,
            Level::Error => '#F44336' ,
            default => '#2196F3'
        } ;
    }
}
