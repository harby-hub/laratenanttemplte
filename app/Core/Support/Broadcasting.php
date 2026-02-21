<?php

namespace App\Core\Support;

abstract class Broadcasting implements \Illuminate\Contracts\Broadcasting\ShouldBroadcast , \Illuminate\Contracts\Events\ShouldDispatchAfterCommit {
    use
        \Illuminate\Queue\SerializesModels ,
        \Illuminate\Foundation\Events\Dispatchable ,
        \Illuminate\Broadcasting\InteractsWithSockets ,
        \App\Core\Helpers\InitTenant ,
        \App\Core\Helpers\SelfMaker ,
        \App\Core\Helpers\Url ,
        \App\Core\Helpers\Storage ,
        \App\Core\Helpers\logger
    ;

    public $connection = 'redis';

    public $queue = 'default';

    function run( ) : void {
        event( $this ) ;
    }
}
