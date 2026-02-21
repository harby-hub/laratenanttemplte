<?php

namespace App\Core\Repositories;

use App\Core\Models\Tenant as Model;
use Illuminate\Database\Eloquent\Builder;

class Tenant extends Repository {
    public function __construct( public \App\Auth\Repositories\Auth $Auth ) {
    }

    public function BaseQuery( ) : Builder {
        return Model::query( ) ;
    }

    public function filters( Builder $Query , array $Array = [] ) : Builder {
        $this -> WhenArrayExists ( 'id', $Array , function ( array $ids ) use ( $Query ) {
            foreach ( $ids    as $id ) {
                $Query -> whereRaw( 'lower( id ) like ?', ['%' . $id . '%'] ) ;
            }
        } ) ;
        $this -> WhenArrayExists ( 'email', $Array , function ( array $emails ) use ( $Query ) {
            foreach ( $emails as $email ) {
                $Query -> whereHas( 'emails', fn ( $query ) => $query -> whereRaw( 'lower( email ) like ?', ['%' . $email . '%'] ) ) ;
            }
        } ) ;
        return $Query ;
    }
    public function map( callable $callback ) {
        return \App\Core\Models\Tenant::all( ) -> map( fn ( $Tenant ) => $Tenant -> run( fn ( ) => app( ) -> call( $callback , ['Tenant' => $Tenant] ) ) ) ;
        \App\Core\Repositories\Tenant::instance( ) -> map( function ( $Tenant ) {
        } ) ;
    }
}
