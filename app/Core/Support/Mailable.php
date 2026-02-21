<?php

namespace App\Core\Support;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Headers;

abstract class Mailable extends \Illuminate\Mail\Mailable {
    protected ?string $locale = null;

    public function Address( ) : Address {
        return new Address( config( 'mail.from.address' ), config( 'mail.from.name' ) ) ;
    }

    public function headers( ) : Headers {
        return new Headers(
            // messageId: 'custom-message-id@example.com',
            // references: ['previous-message@example.com'],
            text : [
                'X-SES-CONFIGURATION-SET' => env( 'X_SES_CONFIGURATION_SET' ),
                'X-Language' => $this->locale ?? app()->getLocale()
            ],
        ) ;
    }

    /**
     * Set the locale for this mail
     */
    public function locale(?string $locale = null): self
    {
        $this->locale = $locale ?? app()->getLocale();
        return $this;
    }
}
