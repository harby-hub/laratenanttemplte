<?php

namespace App\Roles\Resources;

class Resource extends \App\Core\Resources\JsonResource {
    public function toArray( $request ) {
        return [
            'id' => $this -> id                ,
            'name' => $this -> name              ,
            'description' => $this -> description       ,
            'category' => $this -> category          ,
            'is_preset' => (bool) $this -> is_preset  ,
            'guard_name' => $this -> guard_name        ,
            'permissions_count' => $this -> whenCounted( 'permissions', $this -> permissions_count ) ,
            'permissions' => $this -> whenLoaded(
                'permissions',
                fn ( ) =>
                $this -> permissions -> map( fn ( $p ) => [
                    'id' => $p -> id          ,
                    'name' => $p -> name        ,
                    'description' => $p -> description ,
                    'domain' => $p -> domain      ,
                ] ) -> groupBy( 'domain' )
            ) ,
            'members_count' => $this -> when( isset( $this -> users_count ), fn ( ) => $this -> users_count ) ,
            'created_at' => $this -> created_at ,
            'updated_at' => $this -> updated_at ,
        ] ;
    }
}
