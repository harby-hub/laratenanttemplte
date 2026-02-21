<?php

namespace App\Core\Commands;

class statics extends \App\Core\Commands\OnAllTenants {
    protected $signature = 'statics:all {--start=}';

    public function handle( ) : void {
        $this -> info( 'start => ' . $start = ( now( ) -> parse( $this -> option( 'start' ) ?? now( ) -> subDay( ) -> toDateTimeString( ) ) ) ) ;
        $users = \App\Core\Models\User::whereBetween( 'created_at', [$start , now( ) -> toDateTimeString( )] ) -> get( ) -> map( fn ( $user ) => [
            'tenant' => $user -> tenant_id ,
            'name' => $user -> name      ,
            'email' => $user -> email     ,
            'phone' => $user -> phone     ,
            'created_at' => $user -> created_at -> toDateTimeString( ) ,
        ] ) ;
        $data = collect( $this -> OnInitializeTenants( [$this , method_exists( $this , 'onTenant' ) ? 'onTenant' : '__invoke'] ) );
        \Illuminate\Support\Facades\Mail::to( ['mahmoud.harby@velents.com'] ) -> send( new \App\Core\Mail\Tenant\statics( new \App\Core\Exports\Tenant\staticsExport( $data , $users ) ) ) ;
    }

    public function onTenant( \App\Core\Models\Tenant $Tenant , \App\Agents\Repositories\Agent $Agent ) : mixed {
        $data = $Agent -> Query( [], true ) -> get( ) -> map( fn ( $agent ) => [
            'agent' => [
                'tenant' => $Tenant -> id                 ,
                'created_at' => $agent -> created_at  -> toDateTimeString( ) ,
                'public_id' => $agent -> public_id           ,
                'conversations_count' => $agent -> conversations_count ,
                'calls_count' => $agent -> calls_count         ,
                'batchs_count' => $agent -> batchs_count        ,
                'knowledge_base' => $agent -> knowledgeBase -> count( ) ,
                'schema' => $agent -> schema   -> pluck( 'name' ) -> join( ', ' ) ,
                'channels' => $agent -> channels -> pluck( 'name' ) -> join( ', ' ) ,
                'tools' => $agent -> Tools    -> pluck( 'name' ) -> join( ', ' ) ,
            ] ,
            'channels' => $agent -> channels -> map( fn ( $channels ) => [
                'tenant' => $Tenant   -> id        ,
                'agent' => $agent    -> public_id ,
                'name' => $channels -> name      ,
                'is_active' => $channels -> pivot     -> is_active ,
                'payload' => json_encode( $channels -> pivot -> payload ?? [] ) ,
            ] ) ,
            'tools' => $agent -> Tools -> map( fn ( $tools ) => [
                'tenant' => $Tenant -> id         ,
                'agent' => $agent  -> public_id  ,
                'name' => $tools  -> name       ,
                'is_active' => $tools  -> pivot -> is_active ,
                'payload' => json_encode( $tools -> pivot -> payload ?? [] ) ,
            ] )
        ] ) ;
        return [
            'agent' => $data -> pluck( 'agent' )                 ,
            'channels' => $data -> pluck( 'channels' ) -> flatten( 1 ) ,
            'tools' => $data -> pluck( 'tools' ) -> flatten( 1 ) ,
        ] ;
    }
}
