<?php

namespace App\Core\Support;

use Illuminate\Http\Client\Response;

class PendingRequest extends \Illuminate\Http\Client\PendingRequest {
    use \App\Core\Helpers\SelfMaker ;
    use \App\Core\Helpers\Url ;
    use \App\Core\Helpers\logger ;

    protected $tries = 3    ;

    protected $retryThrow = false ;

    protected $_timeout = 30   ;

    public function __construct( ... $args ) {
        parent::__construct( ... $args ) ;
        $this -> options = [
            'connect_timeout' => $this -> options  [ 'connect_timeout' ] ,
            'crypto_method' => $this -> options  [ 'crypto_method'   ] ,
            'http_errors' => $this -> options  [ 'http_errors'     ] ,
            'timeout' => $this -> _timeout                      ,
        ];
    }

    public function send( ... $args ) : Response {
        try {
            return $this -> ResponseData( parent::send( ... $args ) ) ;
        } catch ( \Illuminate\Http\Client\RequestException $Exception ) {
            $this -> ResponseData( $Exception -> response ) ;
            $this -> ErrorData( $Exception );
            throw $Exception ;
        } catch ( \Throwable $Throwable ) {
            $this -> ErrorData( $Throwable );
            throw $Throwable ;
        }
    }

    public function ResponseData( Response $response , string $channel = 'Response_Webhook' ) : Response {
        $this -> LogResponse( $response , static::class , channel : $channel ) ;
        return $response ;
    }

    public function ErrorData( \Throwable $Throwable , string|null $message = null , string $channel = 'Errors_Webhook' ) : void {
        $this -> LogError( $Throwable , $message , channel : $channel );
    }
}
