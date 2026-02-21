<?php

namespace App\Core\Support;

class Adapters {
    use \App\Core\Helpers\SelfMaker ;

    public function Throwable( \Throwable $throwable ) : array {
        return [
            'message' => $throwable -> getMessage( ) ,
            'context' => [
                'exception' => [
                    'type' => get_class( $throwable ) ,
                    'message' => $throwable -> getMessage ( ) ,
                    'file' => $throwable -> getFile    ( ) ,
                    'line' => $throwable -> getLine    ( ) ,
                ] ,
                'trace' => collect( $throwable -> getTrace( ) ) -> filter(
                    fn ( $trace ) =>
                    is_array( $trace ) and
                    array_key_exists( 'file', $trace ) and
                    ! \Illuminate\Support\Str::containsAll( $trace[ 'file' ], ['vendor'] )
                ) -> values( ) -> toArray( ) ,
                'request' => [
                    'Url' => request( ) -> fullUrl    ( ) ,
                    'body' => request( ) -> all        ( ) ,
                    'headers' => collect( request( ) -> headers -> all( ) ) -> toJson( )
                ] ,
                'command' => collect( request( ) -> server( 'argv' ) ) -> join( ' ' )
            ]
        ] ;
    }

    public function generateCurlFromHttpResponse( string $url , array $body = [], string $method = 'get', array $headers = [] ) {
        return strtr( 'curl -X METHOD "URL" HEADERS --data \'BODY\'', [
            'URL' => $url ,
            'BODY' => json_encode( $body ) ,
            'METHOD' => strtoupper( $method ) ,
            'HEADERS' => collect   ( $headers ) -> map( fn ( $value , $key ) => strtr( '-H "KEY: VALUE"', ['KEY' => $key , 'VALUE' => implode( ', ', $value )] ) ) -> join( ' ' ) ,
        ] ) ;
    }

    public function Response( \Illuminate\Http\Client\Response $response ) : array {
        $request = $response -> transferStats -> getRequest( ) ;
        return [
            'request' => [
                'url' => $url = (string) $request -> getUri( ) ,
                'body' => $body = json_decode( (string) $request -> getBody( ), true ) ,
                'method' => $method = $request -> getMethod  ( ) ,
                'headers' => $headers = $request -> getHeaders ( ) ,
                'curl' => static::generateCurlFromHttpResponse( $url , $body ?? [], $method , $headers ) ,
            ] ,
            'response' => [
                'status' => $response -> status( ) ,
                'total_time' => $response -> transferStats -> getTransferTime( ) ,
                'body' => $response -> json( ) ,
            ] ,
        ] ;
    }
}
