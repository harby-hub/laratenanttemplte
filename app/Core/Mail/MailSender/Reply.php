<?php

namespace App\Core\Mail\MailSender;

use Illuminate\Mail\Mailables\Address;

abstract class Reply extends \App\Core\Support\Mailable {
    public function Address( ) : Address {
        return new Address( config( 'mail.from.reply_address' ), config( 'mail.from.reply_name' ) ) ;
    }
}
