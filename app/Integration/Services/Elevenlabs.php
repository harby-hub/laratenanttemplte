<?php

namespace App\Integration\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Str;

class Elevenlabs extends \App\Core\Support\http {
    protected $_timeout = 50;

    public function setbaseUrl( string|null $url = null ) : static {
        $this->baseUrl( $this->config( 'url', 'https://api.elevenlabs.io' ) );
        $this->acceptJson( );
        $this->asJson( );
        $this->withHeader( 'xi-api-key', $this->config( 'auth' ) );
        return $this;
    }

    public function createAgent( array $data ) : Response {
        $response = $this->post( $this->config( __FUNCTION__ ), $data );
        $this->LogResponse( $response , static::class , channel: 'stderr' );
        return $response;
    }

    public function updateAgent( string $agentId , array $data ) : Response {
        return $this->patch(
            Str::swap( ['agent_id' => $agentId], $this->config( __FUNCTION__ ) ),
            $data
        );
    }

    public function getAgent( string $agentId ) : Response {
        return $this->get(
            Str::swap( ['agent_id' => $agentId], $this->config( __FUNCTION__ ) )
        );
    }
}
