<?php

namespace App\Core\Support;

#[\Illuminate\Queue\Attributes\WithoutRelations]
class Job implements \Illuminate\Contracts\Queue\ShouldQueue {
    use
        \Illuminate\Foundation\Queue\Queueable ,
        \App\Core\Helpers\InitTenant ,
        \App\Core\Helpers\SelfMaker ,
        \App\Core\Helpers\Url ,
        \App\Core\Helpers\Storage ,
        \App\Core\Helpers\logger
    ;

    public $maxExceptions = 1 ;

    public function uniqueId( ) : string {
        return static::class ;
    }

    public function failed( ? \Throwable $throwable ) : void {
        if ( $throwable instanceof \Throwable ) $this -> LogError( $throwable , static::class . $this -> uniqueId( ) ) ;
    }
}
