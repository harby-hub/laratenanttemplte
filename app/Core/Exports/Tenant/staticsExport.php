<?php

namespace App\Core\Exports\Tenant;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns;

class staticsExport implements Concerns\WithMultipleSheets {
    use Concerns\Exportable;

    public function __construct( public Collection $Collection , public Collection $users ) {
    }

    public function sheets( ) : array {
        return [
            'users' => new staticsPage( $this -> users , 'users', array_keys( $this -> users -> first( ) ?? [] ) ) ,
            'agent' => new staticsPage( $this -> Collection -> pluck( 'agent' ) -> flatten( 1 ), 'agent', array_keys( $this -> Collection -> pluck( 'agent' ) -> flatten( 1 ) -> first( ) ?? [] ) ) ,
            'channels' => new staticsPage( $this -> Collection -> pluck( 'channels' ) -> flatten( 1 ), 'channels', array_keys( $this -> Collection -> pluck( 'channels' ) -> flatten( 1 ) -> first( ) ?? [] ) ) ,
            'tools' => new staticsPage( $this -> Collection -> pluck( 'tools' ) -> flatten( 1 ), 'tools', array_keys( $this -> Collection -> pluck( 'tools' ) -> flatten( 1 ) -> first( ) ?? [] ) ) ,
        ] ;
    }
}
