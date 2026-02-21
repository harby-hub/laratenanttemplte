<?php

namespace App\Management\Mail\Staff;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RoleChanged extends \App\Core\Mail\MailSender\Reply {
    public function __construct(
        public string  $name ,
        public ?string $oldRole ,
        public string  $newRole ,
        public string  $changedBy ,
        public ?string $locale = null
    ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function envelope( ) : Envelope {
        $subject = $this->locale === 'ar'
            ? 'تم تحديث دورك'
            : 'Your role has been updated';

        return new Envelope(
            from    : $this -> Address( ),
            subject : $subject,
        ) ;
    }

    public function content( ) : Content {
        $view = $this->locale === 'ar' ? 'emails.staff.role-changed-ar' : 'emails.staff.role-changed-en';

        return new Content(
            view : $view,
            with : [
                'name' => $this->name,
                'oldRole' => $this->oldRole,
                'newRole' => $this->newRole,
                'changedBy' => $this->changedBy,
                'locale' => $this->locale
            ]
        ) ;
    }
}
