<?php

namespace App\Core\Mail\Tenant;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class Welcome extends \App\Core\Mail\MailSender\Reply {
    public function __construct( public $name = '' , public ?string $locale = null ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function envelope( ) : Envelope {
        return new Envelope(
            from : $this -> Address( ),
            subject : __('emails.welcome.subject', ['app' => config('app.name')], $this->locale)
        ) ;
    }

    public function content( ) : Content {
        // Use language-specific template
        $view = $this->locale === 'ar' ? 'emails.welcome.ar' : 'emails.welcome.en';

        return new Content(
            view : $view,
            with : [
                'name' => $this -> name,
                'locale' => $this->locale
            ]
        ) ;
    }
}
