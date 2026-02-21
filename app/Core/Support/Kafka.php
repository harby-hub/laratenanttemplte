<?php

namespace App\Core\Support;

use App\Core\Helpers;
use Illuminate\Support\Facades\Config;
use Junges\Kafka\Facades\Kafka as Broker ;

abstract class Kafka {
    use
        Helpers\Url ,
        Helpers\SelfMaker ,
        Helpers\Storage ,
        Helpers\logger
    ;

    public function setbrokers( string | null $key ) : void {
        $this -> brokers = $key ?? $this -> Config( 'brokers' ) ;
        return ;
    }

    public function settopic( string | null $key ) : void {
        $this -> topic = $key ?? $this -> Config( 'topics.' . $key ) ;
        return ;
    }

    public function __construct(
        public string | null $brokers = null ,
        public string | null $topic = null
    ) {
        if ( is_null( $this -> brokers ) ) {
            $this -> setbrokers( null ) ;
        }
        if ( is_null( $this -> topic ) ) {
            $this -> settopic  ( null ) ;
        }
    }

    public function Config( string $key ) : string | null {
        return Config::get( 'kafka.' . $key ) ;
    }

    public function push( array $data ) : void {
        try {
            if ( is_null( $this -> brokers ) ) {
                $this -> setbrokers( null ) ;
            }
            \Illuminate\Support\Facades\Log::channel( 'Kafka_Push' ) -> info( 'Kafka push', ['topic' => $this -> topic , 'data' => $data] ) ;
            Broker::publish( $this -> brokers ) -> onTopic( $this -> topic ) -> withMessage( new \Junges\Kafka\Message\Message( body : $data ) ) -> send( ) ;
        } catch ( \Throwable $Throwable ) {
            $this -> LogError( $Throwable , static::class ) ;
        }
    }

    public function consumer( array $topics , \Closure $Handler ) : void {
        try {
            $responses = collect( $topics ) -> map( fn ( $topic ) => $this -> Config( 'topics.' . $topic . '.response' ) ) -> all( ) ;
            \Illuminate\Support\Facades\Log::channel( 'Kafka_Consumer' ) -> info( 'Kafka Consumer', ['topics' => $topics , 'responses' => $responses] ) ;
            Broker::consumer( $responses ) -> withBrokers( $this -> brokers ) -> withAutoCommit( ) -> withHandler( $Handler ) -> build( ) -> consume( ) ;
        } catch ( \Throwable $Throwable ) {
            $this -> LogError( $Throwable , static::class ) ;
        }
    }
}
