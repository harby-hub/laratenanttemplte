<?php

namespace App\Management\Resources\Staff;

class Resource extends \App\Core\Resources\JsonResource {
    public function toArray( $request ) {
        return [
            'id' => $this -> id    ,
            'name' => $this -> name  ,
            'phone' => $this -> phone ,
            'email' => $this -> email ,
            'role' => $this -> whenLoaded( 'roles', fn ( ) => $this -> roles -> first( ) ? strtolower( $this -> roles -> first( ) -> name ) : null ) ,
            'role_details' => $this -> whenLoaded( 'roles', fn ( ) => $this -> roles -> first( ) ? [
                'id' => $this -> roles -> first( ) -> id          ,
                'name' => $this -> roles -> first( ) -> name        ,
                'description' => $this -> roles -> first( ) -> description ,
                'category' => $this -> roles -> first( ) -> category    ,
                'is_preset' => (bool) $this -> roles -> first( ) -> is_preset ,
            ] : null ) ,
            'permissions' => $this -> whenLoaded(
                'roles',
                fn ( ) =>
                $this -> getAllPermissions( ) -> pluck( 'name' ) -> values( )
            ) ,
            'lastActive' => $this -> lastActiveFormatted( ) ,
            'isCurrentUser' => $request -> user( 'staff' ) ?-> id === $this -> id ,
            'created_at' => $this -> created_at ,
            'updated_at' => $this -> updated_at ,
        ];
    }

    protected function lastActiveFormatted( ) : string {
        if ( ! $this -> last_active_at ) {
            return 'Unknown' ;
        }
        return now( ) -> diffInMinutes( $this -> last_active_at ) < 5 ? 'Now' : $this -> last_active_at -> diffForHumans( ) ;
    }
}
