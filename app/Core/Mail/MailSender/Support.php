<?php

namespace App\Core\Mail\MailSender;

use Illuminate\Mail\Mailables\Address;

abstract class Support extends \App\Core\Support\Mailable {
    public function Address( ) : Address {
        return new Address( config( 'mail.from.support_address' ), config( 'mail.from.support_name' ) ) ;
    }
}
