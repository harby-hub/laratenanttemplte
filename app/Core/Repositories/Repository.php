<?php

namespace App\Core\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as Query;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

abstract class Repository {
    use
        \App\Core\Helpers\InitTenant ,
        \App\Core\Helpers\SelfMaker  ,
        \App\Core\Helpers\logger     ,
        \App\Core\Helpers\Storage    ,
        \App\Core\Helpers\Url
    ;

    abstract public function BaseQuery( ) : Builder ;

    public array $relations = [] ;
    public array $counters = [] ;
    public array $can_word_search_in = [] ;
    public array $can_sorted_by = ['id' , 'created_at'] ;
    public array $can_filterd_By = [
        ['key' => 'id'              , 'type' => 'number[]'] ,
        ['key' => 'agent_batch_id'  , 'type' => 'number[]'] ,
        ['key' => 'created_at_from' , 'type' => 'dateTime:Y-m-d H:i:s'] ,
        ['key' => 'created_at_to'   , 'type' => 'dateTime:Y-m-d H:i:s']
    ] ;

    public function relations( ) : array {
        return $this -> relations          ;
    }
    public function counters( ) : array {
        return $this -> counters           ;
    }
    public function can_sorted_by( ) : array {
        return $this -> can_sorted_by      ;
    }
    public function can_filterd_By( ) : array {
        return $this -> can_filterd_By     ;
    }
    public function can_word_search_in( ) : array {
        return $this -> can_word_search_in ;
    }

    public function filters( Builder $Query , array $Array = [] ) : Builder {
        $this -> WhenArrayExists ( 'id', $Array , fn ( array $items ) => $Query -> whereIn      ( 'id', $items ) ) ;
        $this -> WhenExistsFT    ( 'created_at', $Array , fn ( array $dates ) => $Query -> whereBetween ( 'created_at', $dates ) ) ;
        $this -> WhenArrayExists ( 'sorting', $Array , fn ( array $items ) => collect( $items ) -> filter( fn ( $item ) => in_array( $item[ 'by' ] ?? null , $this -> can_sorted_by     ( ) ) ) -> map( fn ( $sort ) => $Query -> orderBy( $sort[ 'by' ], $sort[ 'as' ] ?? 'asc' ) ) ) ;
        $this -> WhenArrayExists ( 'word', $Array , fn ( array $items ) => $Query -> where( fn ( $Query ) => collect( $this -> can_word_search_in( ) ) -> crossJoin( $items ) -> map( fn ( $item ) => $Query -> orWhere( $item[ 0 ], 'like', '%' . $item[ 1 ] . '%' ) ) ) ) ;
        return $Query ;
    }

    public function Query( array $Array = [], bool $with = false ) : Builder {
        $Query = $this -> filters ( $this -> BaseQuery ( ), $Array ) -> withCount ( $this -> counters( ) ) ;
        if ( $with ) {
            $Query = $Query -> with ( $this -> relations ( ) ) ;
        }
        return $Query ;
    }

    public function loudData( Model $Model ) : Model {
        return $Model
            -> loadMissing ( $this -> relations( ) )
            -> loadCount   ( $this -> Counters ( ) )
        ;
    }

    public function statment( ) : Query {
        return DB::query( ) ;
    }

    public function afterCommit( callable $callback ) {
        return DB::afterCommit( $callback ) ;
    }

    public function transaction( \Closure $callback , int $attempts = 1 ) : mixed {
        return DB::transaction( $callback , $attempts ) ;
    }

    public function create( array $payload ) : Model {
        return $this -> transaction( fn ( ) => $this -> loudData( $this -> baseQuery( ) -> create( $payload ) -> refresh( ) ) ) ;
    }

    public function update( Model $Model , array $newDetails ) : Model {
        return $this -> transaction( function ( ) use ( $newDetails , $Model ) {
            $Model -> update( $newDetails ) ;
            return $this -> loudData( $Model -> refresh( ) ) ;
        } ) ;
    }

    public function WhenArrayExists( string | int $key , array $Array = [], \Closure | null $Closure = null , $default = null ) {
        if ( Arr::has( $Array , $key ) ) {
            return value( $Closure , Arr::wrap( Arr::get( $Array , $key ) ) ) ;
        }
        return func_num_args( ) === 4 ? value( $Closure , (array) $default ) : null ;
    }

    public function WhenBoolExists( string | int $key , array $Array = [], \Closure | null $Closure = null , $default = null ) {
        if ( Arr::has( $Array , $key ) and is_bool( $bool = filter_var( Arr::get( $Array , $key ), FILTER_VALIDATE_BOOLEAN ) ) ) {
            return value( $Closure , $bool ) ;
        }
        return func_num_args( ) === 4 ? value( $Closure , (array) $default ) : null ;
    }

    public function WhenExists( string | int $key , array $Array = [], \Closure | null $Closure = null , $default = null ) {
        if ( Arr::has( $Array , $key ) ) {
            return value( $Closure , Arr::get( $Array , $key ) ) ;
        }
        return func_num_args( ) === 4 ? value( $Closure , $default ) : null ;
    }

    public function WhenExistsFT( string $key , array $Array = [], \Closure | null $Closure = null , $default = null ) {
        if ( Arr::has( $Array , [$key . '_from' , $key . '_to'] ) ) {
            return value( $Closure , (array) [Arr::get( $Array , $key . '_from', fn ( ) => now( ) -> subYear( ) ) , Arr::get( $Array , $key . '_to', fn ( ) => now( ) -> addYear( ) )] ) ;
        }
        return func_num_args( ) === 4 ? value( $Closure , (array) $default ) : null ;
    }

    public static function Relation( string $Relation , Builder $Query , array $Array = [] ) : Builder {
        return $Query -> whereRelation ( $Relation , fn ( Builder $Query ) => self::instance( ) -> filters( $Query , $Array ) ) ;
    }
}
