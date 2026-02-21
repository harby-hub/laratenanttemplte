<?php

namespace App\Core\Support;

class Import implements \Maatwebsite\Excel\Concerns\WithHeadingRow {
    use \Maatwebsite\Excel\Concerns\Importable;

    public static function file( string $path ) {
        return ( new static( new \Illuminate\Support\Collection ) ) -> toCollection( $path , config( 'filesystems.default', 's3' ) ) ;
        $heder = $Collection -> skip( 1 ) ;
        return $heder ;
    }
}
