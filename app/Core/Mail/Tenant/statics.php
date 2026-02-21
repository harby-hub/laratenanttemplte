<?php

namespace App\Core\Mail\Tenant;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class statics extends \App\Core\Mail\MailSender\Support {
    public function __construct( public \App\Core\Exports\Tenant\staticsExport $raw ) {
    }

    public function envelope( ) : Envelope {
        return new Envelope(
            from : $this -> Address( ),
            subject : 'data statics',
        );
    }

    public function content( ) : Content {
        return new Content(
            view : 'Extraction',
        ) ;
    }

    public function attachments( ) : array {
        return [\Illuminate\Mail\Mailables\Attachment::fromData( fn ( ) => $this -> raw -> raw( \Maatwebsite\Excel\Excel::XLSX ), 'statics' . now( ) -> toDateTimeString( ) . '.xlsx' )] ;
    }
}
