<?php

namespace App\Core\Casts;

class typeWebhook implements \Illuminate\Contracts\Database\Eloquent\CastsAttributes {
    public function get( \Illuminate\Database\Eloquent\Model $model , string $key , mixed $value , array $attributes ) : webhook {
        return new webhook( $value , [] ) ;
    }

    public function set( \Illuminate\Database\Eloquent\Model $model , string $key , mixed $value , array $attributes ) : string {
        return json_encode( $value ) ;
    }
}
