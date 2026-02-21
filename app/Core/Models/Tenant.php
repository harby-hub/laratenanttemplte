<?php

namespace App\Core\Models;

class Tenant extends \Stancl\Tenancy\Database\Models\Tenant implements \Stancl\Tenancy\Contracts\TenantWithDatabase {
    use
        \Stancl\Tenancy\Database\Concerns\HasDatabase ,
        \Stancl\Tenancy\Database\Concerns\HasDomains
    ;

    public function users( ) {
        return $this -> hasMany( \App\Core\Models\User::class );
        \App\Core\Models\Tenant::CreateNew( 'demo' ) ;
    }

    public function emails( ) {
        return $this -> hasMany( \App\Core\Models\EmailTenant::class );
    }

    public static function CreateNew( string $id ) : void {
        $Tenant = static::firstOrCreate( ['id' => $id], ['id' => $id] );
        $Tenant -> domains ( ) -> updateOrCreate( ['domain' => $id . '.localhost'] );
        tenancy( ) -> initialize( $Tenant );
        \App\Management\Models\Staff::updateOrCreate( $date = ['email' => 'root@velents.com'], $date + \App\Core\Models\User::factory( ) -> raw( ['name' => 'super root'] ) ) ;
        return ;
        \App\Core\Models\Tenant::CreateNew( 'demo' ) ;
    }
}
