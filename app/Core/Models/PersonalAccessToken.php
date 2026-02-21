<?php

namespace App\Core\Models;

use App\Core\Enums\TokenAbilities;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PersonalAccessToken extends \Laravel\Sanctum\PersonalAccessToken {
    use \App\Core\Helpers\InitTenant ;

    protected $fillable = [
        'name'            ,
        'token'           ,
        'abilities'       ,
        'expires_at'      ,
        'company_id'      ,
        'tokenable_type'  ,
        'tokenable_id'    ,
        'last_used_at'    ,
        'created_by_type' ,
        'created_by_id'   ,
        'plainTextToken'  ,
    ] ;

    public function publicToken( ) : Attribute {
        return Attribute::get( fn ( ) => $this -> public_id( 'plainTextToken' ) ) ;
    }

    public function isExpire( ) : Attribute {
        return Attribute::get( fn ( ) => $this -> expires_at <= now( ) ) ;
    }

    public function permissions( ) : Attribute {
        return Attribute::get(
            fn ( ) => collect( $this -> abilities )
            -> map( fn ( $ability ) => TokenAbilities::tryFrom( $ability ) )
            -> filter( fn ( $ability ) => $ability instanceof TokenAbilities )
            -> unique( )
            -> values( )
            -> toArray( )
        );
    }

    public function created_by( ) {
        return $this -> morphTo( 'created_by' ) ;
    }
}
