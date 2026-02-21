<?php

namespace App\Core\Support;

use Illuminate\Support\Collection;

class Export implements \Maatwebsite\Excel\Concerns\FromCollection {

    public function __construct( public Collection $Collection ) { }

    public function collection( ) {
        return $this -> Collection ;
    }

    public static function download( array | Collection $data , string $name ) {
        return \Maatwebsite\Excel\Facades\Excel::download( new static( \Illuminate\Support\Collection::wrap( $data ) ), $name . '.csv', \Maatwebsite\Excel\Excel::CSV ) ;
    }
}
