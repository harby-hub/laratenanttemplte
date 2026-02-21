<?php

namespace Database\Seeders\Tenant;

use App\Management\Models\Staff;

class firstStaffSeeder extends \Illuminate\Database\Seeder {
    /**
     * Seed the application's database.
     */
    public function run( ) : void {
        $staff = Staff::firstOrCreate( $date = ['email' => 'staff@' . tenant( 'id' ) . '.com'], $date + Staff::factory( ) -> raw( ['name' => 'super staff'] ) ) ;
        if ( ! $staff -> hasRole( 'Owner' ) ) {
            $staff -> assignRole( 'Owner' ) ;
        }
    }
}
