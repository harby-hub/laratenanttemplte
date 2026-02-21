<?php

namespace App\Core\Repositories;

use App\Core\Models\PersonalAccessToken as Model;
use Illuminate\Database\Eloquent\Builder;

// tenancy( ) -> initialize ( 'turuq' ) ;
// \App\Core\Repositories\Token::instance( ) -> createToken( \App\Management\Models\Staff::find( 2 ) , \App\Agents\Models\Agent::find( 1 ) , 'call api token for updated OTP agent' , [ 'Agent:dispatch' ] ) -> public_Token ;
class Token extends Repository {
    public array $relations = ['tokenable' , 'created_by'] ;

    public array $can_word_search_in = ['name' , 'phone'] ;

    public function filters( Builder $Query , array $Array = [] ) : Builder {
        $this -> WhenArrayExists ( 'agent_id', $Array , fn ( $items ) => $Query -> whereIn ( 'agent_id', $items ) ) ;
        $this -> WhenArrayExists ( 'channel_id', $Array , fn ( $items ) => $Query -> whereIn ( 'channel_id', $items ) ) ;
        $this -> WhenArrayExists ( 'agent_batch_id', $Array , fn ( $items ) => $Query -> whereIn ( 'agent_batch_id', $items ) ) ;
        $this -> WhenArrayExists ( 'name', $Array , fn ( $items ) => collect( $items ) -> map( fn ( $name ) => $Query -> orWhere( 'name', 'like', '%' . $name . '%' ) ) ) ;
        $this -> WhenArrayExists ( 'phone', $Array , fn ( $items ) => collect( $items ) -> map( fn ( $phone ) => $Query -> orWhere( 'phone', 'like', '%' . $phone . '%' ) ) ) ;
        return parent::filters( $Query , $Array ) ;
    }

    public function BaseQuery( ) : Builder {
        return Model::query( ) ;
    }

    public function createToken( \App\Core\Models\user $by , \App\Core\Models\Auth $Model , string $name , array $abilities = ['*'], ?\DateTimeInterface $expiresAt = null ) : \App\Core\Models\PersonalAccessToken {
        return $Model -> tokens( ) -> create( [
            'name' => $name ,
            'plainTextToken' => $plainTextToken = $Model -> generateTokenString( )  ,
            'token' => hash( 'sha256', $plainTextToken ) ,
            'abilities' => $abilities ,
            'expires_at' => $expiresAt ,
            'created_by_type' => get_class( $by ) ,
            'created_by_id' => $by -> id ,
        ] ) ;
    }
}
