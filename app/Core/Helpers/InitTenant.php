<?php

namespace App\Core\Helpers;

trait InitTenant {
    public function public_id( string $column = 'id' ) : string { //public_id
        return strtr( 'app_tenant_model_column', [
            'app' => config( 'app.name' ) ,
            'tenant' => tenant( ) -> id ,
            'model' => class_basename( $this ) ,
            'column' => $this -> $column ,
        ] ) ;
    }

    public function resolve_public_id( string $public_id ) : array {
        [$app , $tenant , $model , $column] = explode( '_', $public_id ) ;
        return [
            'app' => $app    ,
            'tenant' => $tenant ,
            'model' => $model  ,
            'column' => $column ,
        ];
    }

    public function data_public_id( string $public_id ) {
        $array = $this -> resolve_public_id( $public_id ) ;
        tenancy( ) -> initialize( $array[ 'tenant' ] ) ;
        return match ( $array[ 'model' ] ) {
            'Staff' => \App\Management\Models\Staff           :: ByPublicId( $array[ 'column' ] ) ,
            'Agent' => \App\Agents\Models\Agent               :: ByPublicId( $array[ 'column' ] ) ,
            'knowledgeBase' => \App\Agents\Models\knowledgeBase       :: ByPublicId( $array[ 'column' ] ) ,
            'AgentBatch' => \App\Agents\Models\AgentBatch          :: ByPublicId( $array[ 'column' ] ) ,
            'AgentProvider' => \App\Agents\Models\AgentProvider       :: ByPublicId( $array[ 'column' ] ) ,
            'Call' => \App\Calls\Models\Call                 :: ByPublicId( $array[ 'column' ] ) ,
            'Conversation' => \App\Conversations\Models\Conversation :: ByPublicId( $array[ 'column' ] ) ,
            'AgentCalendarSlot' => \App\Agents\Models\AgentCalendarSlot   :: ByPublicId( $array[ 'column' ] ) ,
            'PaymentPlanTemplate' => \App\Payment\Models\PaymentPlanTemplate:: ByPublicId( $array[ 'column' ] ) ,
            'ConversationAnalysis' => \App\Analytics\Models\ConversationAnalysis:: ByPublicId( $array[ 'column' ] ) ,
            default => null
        } ;
    }

    public function tenant_central( callable $callback ) {
        return \Stancl\Tenancy\Facades\Tenancy::central( $callback ) ;
    }
}
