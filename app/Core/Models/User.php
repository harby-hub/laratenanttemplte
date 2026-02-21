<?php

namespace App\Core\Models;

class User extends Auth {
    use \Laravel\Passport\HasApiTokens ;

    protected static function newFactory( ) : \Illuminate\Database\Eloquent\Factories\Factory {
        return \Database\Factories\UserFactory::new( ) ;
    }

    public function findForPassport( string $username ) : ? static {
        return $this -> where( 'email', $username ) -> first( ) ;
    }

    public function isOwner( ) : bool {
        return $this -> hasRole( 'Owner' ) ;
    }

    public function isAdmin( ) : bool {
        return $this -> hasRole( 'Admin' ) ;
    }

    public function isOperator( ) : bool {
        return $this -> hasRole( 'Operator' ) ;
    }

    public function isViewer( ) : bool {
        return $this -> hasRole( 'Viewer' ) ;
    }

    public function getRoleLevel( ) : int {
        if ( $this -> isOwner( ) ) {
            return 4 ;
        }
        if ( $this -> isAdmin( ) ) {
            return 3 ;
        }
        if ( $this -> isOperator( ) ) {
            return 2 ;
        }
        if ( $this -> isViewer( ) ) {
            return 1 ;
        }
        return 0 ;
    }

    public function isAbove( User $other ) : bool {
        return $this -> getRoleLevel( ) > $other -> getRoleLevel( ) ;
    }
}
