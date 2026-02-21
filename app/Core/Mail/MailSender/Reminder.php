<?php

namespace App\Core\Mail\MailSender;

use Illuminate\Mail\Mailables\Address;

abstract class Reminder extends \App\Core\Support\Mailable {
    public function Address( ) : Address {
        return new Address( config( 'mail.from.reminder_address' ), config( 'mail.from.reminder_name' ) ) ;
    }
}
