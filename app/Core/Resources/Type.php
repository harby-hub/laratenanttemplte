<?php

namespace App\Core\Resources;

class Type extends JsonResource {
    public function toArray( $request ) {
        return [
            'name' => $this -> name ,
            'value' => $this -> value ,
            'translated' => __( 'types.' . get_class( $this -> resource ) . '.' . $this -> value ) ,
        ] + collect( \App\Core\Enums\locale::values( ) )
        -> map( fn ( $item ) => [$item => __( 'types.' . get_class( $this -> resource ) . '.' . $this -> value , [], $item )] )
        -> collapseWithKeys( )
        -> toArray( )
        ;
    }
}
