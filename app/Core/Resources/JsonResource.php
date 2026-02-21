<?php

namespace App\Core\Resources;

use Illuminate\Support\Carbon;

abstract class JsonResource extends \Illuminate\Http\Resources\Json\JsonResource {
    use Resource ;

    public function id( $request ) {
        return[
            'id' => $this -> id ,
        ] ;
    }

    public function timestamps( $request ) {
        return[
            'created_at' => $this -> date( $this -> created_at ) ,
            'updated_at' => $this -> date( $this -> updated_at ) ,
        ] ;
    }

    public function dates( $request ) {
        return[
            ... $this -> timestamps ( $request ) ,
            'deleted_at' => $this -> date( $this -> deleted_at ) ,
        ] ;
    }

    public function date( Carbon|null $attr ) : ? string {
        return $attr ?-> __toString( );
    }

    public function base( $request ) {
        return[
            ... $this -> id( $request ) ,
            ... $this -> timestamps( $request ) ,
        ] ;
    }

    public function Type( $type ) {
        return $this -> when( $type instanceof \BackedEnum , fn ( ) => \App\Core\Resources\Type::make( $type ) ) ;
    }
}
