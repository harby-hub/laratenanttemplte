<?php

namespace App\Core\Commands;

class OnAllTenants extends Command {
    public function handle( ) : void {
        $this -> OnInitializeTenants( [$this , method_exists( $this , 'onTenant' ) ? 'onTenant' : '__invoke'] ) ;
    }

    public function OnInitializeTenants( callable $callback ) {
        return \App\Core\Repositories\Tenant::instance( ) -> map( fn ( $Tenant ) => \Illuminate\Support\Facades\DB::transaction( fn ( ) => $this -> laravel -> call( $callback , ['Tenant' => $Tenant] ) ) ) ;
    }
}
