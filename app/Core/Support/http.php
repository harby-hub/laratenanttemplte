<?php

namespace App\Core\Support;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Config;

class http extends PendingRequest {
    protected $_timeout = 30   ;

    public function __construct( ... $args ) {
        parent::__construct( ... $args ) ;
        $this -> setbaseUrl( ) ;
    }

    public function setbaseUrl( string | null $url = null ) : static {
        return $this ;
    }

    public function ResponseData( Response $response , string $channel = 'Responses' ) : Response {
        return parent::ResponseData( $response , channel : $channel ) ;
    }

    public function ErrorData( \Throwable $Throwable , string|null $message = null , string $channel = 'Errors' ) : void {
        parent::ErrorData( $Throwable , channel : $channel ) ;
    }

    public function config( $key = null , $default = null ) {
        return Config::get( 'services.' . class_basename( static::class ) . '.' . $key , $default ) ;
    }
}
