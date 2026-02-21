<?php

namespace App\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

abstract class Model extends \Illuminate\Database\Eloquent\Model {
    use
        \App\Core\Helpers\Url ,
        \App\Core\Helpers\Storage ,
        \App\Core\Helpers\InitTenant
    ;

    public function publicPath( ) : Attribute { //public_path
        return Attribute::get( fn ( ) => ! is_null( $this -> path ) ? $this -> storage_route( $this -> path ) : null ) ;
    }

    public function AwsPath( ) : Attribute { //aws_path
        return Attribute::get( fn ( ) => ! is_null( $this -> path ) ? $this -> Storage( 's3' ) -> url( $this -> path ) : null ) ;
    }

    public function ScopeByPublicId( Builder $Builder , string $id , string $column = 'id' ) {
        return $Builder -> where( $column , $id ) -> first( ) ;
    }

    public function publicId( ) : Attribute {
        return Attribute::get( fn ( ) => $this -> public_id( 'id' ) ) ;
    }
}
