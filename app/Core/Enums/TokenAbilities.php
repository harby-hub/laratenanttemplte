<?php

namespace App\Core\Enums;

enum TokenAbilities : string {
    use \App\Core\Enums\Enum ;
    case Agent = 'Agent-*'             ;
    case AgentShow = 'Agent-Show'          ;
    case AgentBatch = 'Agent-Batch'         ;
    case Agentdispatch = 'Agent-dispatch'      ;
    case AgentConversations = 'Agent-Conversations' ;
    case AgentCalls = 'Agent-Calls'         ;

    public static function webChatTokenAbilities( ) : array {
        return [
            static::AgentShow          -> value ,
            static::AgentConversations -> value ,
        ];
    }

    public static function webBubbleTokenAbilities( ) : array {
        return static::webChatTokenAbilities( ) + [static::Agentdispatch -> value] ;
    }

    public static function ability( array $ability = TokenAbilities::Agent ) : string {
        return collect( [TokenAbilities::Agent] )
            -> merge( $ability )
            -> map( fn ( $ability ) => $ability -> value )
            -> join( ',' )
        ;
    }
}
