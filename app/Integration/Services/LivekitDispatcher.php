<?php

namespace App\Integration\Services;

class LivekitDispatcher extends \App\Core\Support\http {
    public function setbaseUrl( string|null $url = null ) : static {
        $this->baseUrl( $this->config( 'url', 'https://livekit-dispatcher.example.com' ) );
        return $this;
    }

    public function registerOutboundTrunk( array $data ) {
        return $this->post( $this->config( __FUNCTION__ ), $data );
    }

    public function registerInboundTrunk( array $data ) {
        return $this->post( $this->config( __FUNCTION__ ), $data );
    }

    public function liveKitAuth( array $callData ) : array {
        $metadata = json_encode( $callData );
        $roomName = 'room_' . \Illuminate\Support\Str::random( 10 );
        $identity = 'user_' . \Illuminate\Support\Str::random( 10 );

        return [
            'serverUrl' => $this->config( 'livekit.url' ),
            'roomName' => $roomName ,
            'participantName' => 'user',
            'metadata' => $metadata ,
            // Note: Requires agence104/livekit-server-sdk-php package
            // 'participantToken' => (new AccessToken(...))->toJwt( )
        ];
    }
}
