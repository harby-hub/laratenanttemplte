<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder {
    public function run( ) : void {
        app( )[ PermissionRegistrar::class ] -> forgetCachedPermissions( ) ;

        $guard = 'staff' ;

        // ─── Define all permissions by domain ───

        $permissions = [

            // TEAM MANAGEMENT (4)
            'team' => [
                ['name' => 'view_team'                    , 'description' => 'View team members list'] ,
                ['name' => 'invite_members'               , 'description' => 'Invite new members to the organization'] ,
                ['name' => 'edit_member_roles'            , 'description' => 'Change member roles'] ,
                ['name' => 'remove_members'               , 'description' => 'Remove members from the organization'] ,
            ] ,

            // SETTINGS & ADMIN (2)
            'settings' => [
                ['name' => 'view_organization_settings'   , 'description' => 'View organization settings and audit logs'] ,
                ['name' => 'edit_organization_settings'   , 'description' => 'Edit organization settings and manage API keys'] ,
            ] ,

        ] ;

        // ─── Create all permissions ───

        foreach ( $permissions as $domainPermissions ) {
            foreach ( $domainPermissions as $perm ) {
                Permission::firstOrCreate(
                    ['name' => $perm[ 'name' ] , 'guard_name' => $guard],
                    ['description' => $perm[ 'description' ]]
                ) ;
            }
        }

        // ─── Define role capability sets ───

        $allPermissions = collect( $permissions ) -> flatten( 1 ) -> pluck( 'name' ) -> all( ) ;

        $roles = [

            'Owner' => [
                'description' => 'Full access to all platform features'   ,
                'category' => 'system'                                 ,
                'is_preset' => true                                     ,
                'permissions' => $allPermissions                          ,
            ] ,

            'Admin' => [
                'description' => 'Broad platform management access'       ,
                'category' => 'preset'                                 ,
                'is_preset' => true                                     ,
                'permissions' => array_values( array_diff( $allPermissions , [
                    'edit_organization_settings'   , // Owner only
                ] ) )                                                     ,
            ] ,

            'Member' => [
                'description' => 'Basic team member access'               ,
                'category' => 'preset'                                 ,
                'is_preset' => true                                     ,
                'permissions' => [
                    'view_team'                    ,
                    'view_organization_settings'   ,
                ]                                                         ,
            ] ,

        ] ;

        // ─── Create roles and assign permissions ───

        foreach ( $roles as $roleName => $config ) {
            $role = Role::firstOrCreate(
                ['name' => $roleName , 'guard_name' => $guard],
                [
                    'description' => $config[ 'description' ] ,
                    'category'    => $config[ 'category'    ] ,
                    'is_preset'   => $config[ 'is_preset'   ] ,
                ]
            ) ;
            $role -> syncPermissions( $config[ 'permissions' ] ) ;
        }
    }
}
