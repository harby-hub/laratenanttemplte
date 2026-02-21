<?php

namespace App\Management\Commands;

use App\Core\Models\Tenant;
use App\Management\Models\Staff;
use Spatie\Permission\Models\Role;

class SetupRolesAndPermissions extends \App\Core\Commands\OnAllTenants {
    protected $signature = 'roles:setup' ;
    protected $description = 'Setup roles and permissions for all tenants and assign Owner role to all existing staff' ;

    public function onTenant( Tenant $Tenant ) : void {
        $this -> info( "Processing tenant: {$Tenant->id}" ) ;

        // 1. Seed roles and permissions
        $this -> call( 'db:seed', [
            '--class' => \Database\Seeders\Tenant\RolesAndPermissionsSeeder::class ,
            '--force' => true ,
        ] ) ;

        $this -> info( '  Roles and permissions seeded.' ) ;

        // 2. Assign Owner to all staff without a role
        $staffWithoutRoles = Staff::doesntHave( 'roles' ) -> orderBy( 'id' ) -> get( ) ;

        if ( $staffWithoutRoles -> isEmpty( ) ) {
            $this -> info( '  All staff already have roles assigned.' ) ;
            return ;
        }

        $this -> info( "  Found {$staffWithoutRoles->count( )} staff without roles." ) ;

        foreach ( $staffWithoutRoles as $staff ) {
            $staff -> assignRole( 'Owner' ) ;
            $this -> info( "  Assigned Owner to: {$staff->email}" ) ;
        }

        $this -> info( "  Tenant {$Tenant->id} complete." ) ;
    }
}
