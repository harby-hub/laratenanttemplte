<?php

namespace App\Core\Mail\Tenant;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SendOtpEmail extends \App\Core\Mail\MailSender\Reminder {
    public function __construct( public string $name , public string $otp , public ?string $locale = null ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function envelope( ) : Envelope {
        return new Envelope(
            from    : $this -> Address( ),
            subject : __('emails.otp.subject', [], $this->locale),
        );
    }

    public function content( ) : Content {
        // Use language-specific template
        $view = $this->locale === 'ar' ? 'emails.otp.ar' : 'emails.otp.en';

        return new Content(
            view : $view,
            with : [
                'name' => $this -> name ,
                'otp' => $this -> otp  ,
                'locale' => $this->locale,
            ]
        ) ;
    }
}
