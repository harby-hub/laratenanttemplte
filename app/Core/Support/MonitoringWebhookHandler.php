<?php

namespace App\Core\Support;

class MonitoringWebhookHandler extends IncomingWebhookHandler {
    public function makeBody( array $record ) : array {
        return [
            'service_name' => 'agent_hub' ,
            'index_name' => $record [ 'message' ] ,
            'data' => $record [ 'context' ] + [
                'timestamp' => now( ) -> toIso8601String( ) ,
                'environment' => app ( ) -> environment( ) ,
                'client_id' => tenant( ) ?-> id ,
                'client_name' => tenant( ) ?-> id ,
            ]
        ] ;
    }
}
