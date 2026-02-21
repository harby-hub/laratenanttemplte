<?php

namespace App\Management\Mail\Staff;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class Create extends \App\Core\Mail\MailSender\Reply {
    public static array $roleDescriptions = [
        'Owner' => 'Full access to all platform features including billing , organization settings , and team management' ,
        'Admin' => 'Broad platform management access including team management , integrations , and all operational features' ,
        'Operator' => 'Create and manage agents , campaigns , knowledge base , and view analytics and conversations' ,
        'Viewer' => 'Read-only access to monitor agents , conversations , analytics , campaigns , and reports' ,
    ] ;

    public function __construct(
        public string $url ,
        public string $name ,
        public string $organizationName ,
        public string $inviterName ,
        public string $inviterRole ,
        public string $role ,
        public string $expiresAt ,
        public ?string $locale = null
    ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function envelope( ) : Envelope {
        $subject = $this->locale === 'ar'
            ? "أنت مدعو للانضمام إلى " . $this -> organizationName
            : "You're Invited to Join " . $this -> organizationName;

        return new Envelope(
            from    : $this -> Address( ),
            subject : $subject ,
        ) ;
    }

    public function content( ) : Content {
        // Use language-specific template
        $view = $this->locale === 'ar' ? 'emails.staff.create-ar' : 'emails.staff.create-en';

        return new Content(
            view : $view,
            with : [
                'url' => $this -> url              ,
                'name' => $this -> name             ,
                'organizationName' => $this -> organizationName ,
                'inviterName' => $this -> inviterName      ,
                'inviterRole' => $this -> inviterRole      ,
                'role' => $this -> role             ,
                'roleDescription' => static::$roleDescriptions[ $this -> role ] ?? 'Access to platform features' ,
                'expiresAt' => $this -> expiresAt        ,
                'locale' => $this->locale          ,
            ]
        ) ;
    }
}
