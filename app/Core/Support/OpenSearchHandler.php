<?php

namespace App\Core\Support;

use Illuminate\Support\Facades\App;
use Monolog\Level;
use OpenSearch\Client;

class OpenSearchHandler extends \Monolog\Handler\AbstractProcessingHandler {
    static Client | null $openClient = null ;

    public function __construct( public array $options , public string $username = 'laravel', int|string|Level $level = Level::Debug , bool $bubble = true ) {
        parent::__construct( $level , $bubble ) ;
    }

    public function write( array | \Monolog\LogRecord $record ) : void {
        $data = ( is_array( $record ) ? $record : $record -> toArray( ) ) ;
        try {
            $this -> Client( ) -> index( [
                'index' => $this -> index_name( $record -> level , $data ) ,
                'body' => json_encode( array_merge( $data[ 'context' ], $this -> env( $record -> level ) ) )
            ] ) ;
        } catch ( \Exception $e ) {
            \Illuminate\Support\Facades\Log::channel( 'single' ) -> error( $e ) ;
            return ;
        }
    }

    public function env( Level $Level ) : array {
        return [
            'tenant' => tenant( ) ?-> id ?? 'no tenant' ,
            'level' => strtolower( $Level -> getName( ) ) ,
            'environment' => App::environment( ) ,
            'is_cli' => App::runningInConsole( ) ? 'true' : 'false' ,
            'timestamp' => now( ) -> timestamp ,
        ];
    }

    public function index_name( Level $Level , $data ) : string {
        return \Illuminate\Support\Str::replace( ['<' , '*' , '?' , '>' , '|' , ',' , '/' , '\\' , ' ' , '\'' , '"'], '', strtolower( strtr( 'index_type_level_date', [
            'index' => $this -> options[ 'index' ] ?? 'agent_hub_logs' ,
            'type' => $data[ 'message' ] ,
            'level' => $Level -> getName( ) ,
            'date' => now( ) -> format( $this -> options[ 'format' ] ?? 'Y_m_d' )
        ] ) ) ) ;
    }

    public function Client( ) : Client {
        if ( is_null( static::$openClient ) ) {
            static::$openClient = ( new \OpenSearch\GuzzleClientFactory( ) ) -> create( [
                'base_uri' => $this -> options[ 'hosts' ] ,
                'verify' => $this -> options[ 'ssl'   ] ,
                'auth' => [$this -> options[ 'name' ] , $this -> options[ 'pass' ]] ,
            ] ) ;
        }
        return static::$openClient ;
    }
}
