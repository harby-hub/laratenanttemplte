<?php

namespace Database\Seeders\Tenant;

class DatabaseSeeder extends \Illuminate\Database\Seeder {
    /**
     * Seed the application's database.
     */
    public function run( ) : void {
        $this -> call( [
            RolesAndPermissionsSeeder::class ,
            firstStaffSeeder ::class ,
        ] ) ;
    }
}
