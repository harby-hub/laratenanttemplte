<?php

namespace App\Management\Mail\Staff;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class Removed extends \App\Core\Mail\MailSender\Reply {
    public function __construct(
        public string  $staffName ,
        public ?string $roleName ,
        public ?string $locale = null
    ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function envelope( ) : Envelope {
        $subject = $this->locale === 'ar'
            ? 'تمت إزالتك من الفريق'
            : 'You have been removed from the team';

        return new Envelope(
            from    : $this -> Address( ),
            subject : $subject,
        ) ;
    }

    public function content( ) : Content {
        $view = $this->locale === 'ar' ? 'emails.staff.removed-ar' : 'emails.staff.removed-en';

        return new Content(
            view : $view,
            with : [
                'name' => $this -> staffName ,
                'role' => $this -> roleName  ,
                'locale' => $this->locale
            ]
        ) ;
    }
}
