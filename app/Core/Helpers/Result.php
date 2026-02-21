<?php

namespace App\Core\Helpers;

use Illuminate\Http\JsonResponse ;
use Illuminate\Http\Resources\Json\JsonResource;

trait Result {

    public function ok( ... $args ) : JsonResponse {
        return $this -> Successful( [], ... $args ) ;
    }

    public function Successful( JsonResource|array|String|Int|Bool|null $array = [], string $message = null, bool $check = true , int $code = JsonResponse::HTTP_OK ) : JsonResponse {
        $message = $message ?? __('messages.success.default');
        return new JsonResponse( ['status' => [
            'message' => $message ,
            'check' => $check   ,
        ]] + collect( ) -> wrap( $array ) -> toArray( ), $code ) ;
    }

    public function Errors( string $message = null, bool $check = false , int $code = JsonResponse::HTTP_UNPROCESSABLE_ENTITY , array $array = [] ) : JsonResponse {
        $message = $message ?? __('messages.error.default');
        return new JsonResponse( ['status' => [
            'message' => $message ,
            'check' => $check   ,
        ] , 'errors' => $array], $code ) ;
    }

    public function Unauthenticated( ) : \Exception {
        return new \Illuminate\Auth\AuthenticationException( __('messages.auth.unauthenticated') ) ;
    }

}
