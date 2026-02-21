<?php

namespace App\Core\Controllers;

class Storage extends \App\Core\Controllers\Controller {
    public function __invoke( string $Url ) {
        foreach ( collect( config( 'filesystems.disks' ) ) -> keys( ) as $disk ) {
            if ( ( $Storage = $this -> Storage( $disk ) ) -> exists( $Url ) ) {
                if ( \Illuminate\Support\Str::endsWith( $Url , '.mp3' ) ) {
                    return $this -> media( $Url , $Storage ) ;
                }
                if ( \Illuminate\Support\Str::endsWith( $Url , '.mp4' ) ) {
                    return $this -> media( $Url , $Storage ) ;
                }
                return $Storage -> response( $Url ) ;
            }
        };
    }

    public function media( string $Url , $Storage ) {
        return new \Symfony\Component\HttpFoundation\StreamedResponse( fn ( ) => fpassthru( $Storage -> readStream( $Url ) ), 200, [
            'Content-Type' => $Storage -> mimeType( $Url ) ,
            'Content-Length' => $Storage -> size    ( $Url ) ,
            'Content-Disposition' => 'inline; filename="' . basename( $Url ) . '"',
            'Accept-Ranges' => 'bytes', // Important for seeking/buffering
        ] );
    }
}
