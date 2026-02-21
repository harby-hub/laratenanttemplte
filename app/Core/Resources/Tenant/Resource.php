<?php

namespace App\Core\Resources\Tenant;

class Resource extends \App\Core\Resources\JsonResource {
    public function toArray( $request ) {
        return [
            'id' => $this -> id         ,
            'created_at' => $this -> created_at ,
            'updated_at' => $this -> updated_at ,
        ] ;
    }
}
