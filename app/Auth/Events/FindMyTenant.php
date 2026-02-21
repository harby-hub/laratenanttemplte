<?php

namespace App\Auth\Events;

class FindMyTenant extends \App\Core\Support\Broadcasting {
    public function __construct( public string $request_id , public array $tenants ) {
    }

    public function broadcastAs( ) : string {
        return 'login' ;
    }

    public function broadcastOn( ) : array {
        return [
            new \Illuminate\Broadcasting\Channel( $this -> request_id ) ,
        ] ;
    }
}
