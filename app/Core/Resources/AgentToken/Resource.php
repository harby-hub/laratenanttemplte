<?php

namespace App\Core\Resources\AgentToken;

class Resource extends \App\Core\Resources\JsonResource {
    public function toArray( $request ) {
        return $this -> base( $request ) + [
            'name' => $this -> name        ,
            'is_expire' => $this -> isExpire   ,
            'expires_at' => $this -> expires_at ?-> toDateTimeString( ) ,
            'publicToken' => $this -> publicToken ,
            'abilities' => \App\Core\Resources\Type::collection( $this -> permissions ) ,
            'created_by_type' => class_basename( $this -> created_by_type ) ,
            'created_by' => $this -> created_by  ,
            'tokenable_type' => class_basename( $this -> tokenable_type ) ,
            'tokenable' => $this -> tokenable   ,
        ] ;
    }
}
