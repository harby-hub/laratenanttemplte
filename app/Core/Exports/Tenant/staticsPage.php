<?php

namespace App\Core\Exports\Tenant;

use Maatwebsite\Excel\Concerns;

class staticsPage extends \App\Core\Support\Export implements Concerns\WithTitle , Concerns\WithHeadings , Concerns\FromCollection {
    public function title( ) : string {
        return $this -> sheet_name ;
    }

    public function headings( ) : array {
        return $this -> sheet_header ;
    }

    public function collection( ) {
        return $this -> Collection ;
    }

    public function __construct( public \Illuminate\Support\Collection $Collection , public string $sheet_name , public array $sheet_header ) {
    }
}
