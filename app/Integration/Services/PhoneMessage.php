<?php

namespace App\Integration\Services;

class PhoneMessage extends \App\Core\Support\http {
    public function setbaseUrl( string|null $url = null ) : static {
        $this->baseUrl( $this->config( 'url', 'https://text-agent.example.com' ) );
        return $this;
    }

    public function sms( string $phone , string $message ) : void {
        $this->post( $this->config( __FUNCTION__ ), [
            'senderName' => config( 'app.name' ),
            'message' => $message ,
            'phoneNumber' => $phone ,
        ] );
    }
}
