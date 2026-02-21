<?php

namespace App\Core\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;

trait Storage {
    public function Storage( string | null $disk = null ) : \Illuminate\Filesystem\FilesystemAdapter {
        return \Illuminate\Support\Facades\Storage::disk( $disk ?? config( 'filesystems.default', 's3' ) );
    }

    public function storage_route( $path ) : string {
        return $this -> Url_route( 'storage', ['Url' => $path] ) ;
    }

    public function storage_file_name_conve( string $directory , string $name , string $extension ) {
        return strtr( 'tenant/directory/uuid-name.extension', [
            'tenant' => tenant( ) -> id ,
            'directory' => $directory ,
            'uuid' => uniqid( ) ,
            'name' => $name ,
            'extension' => $extension
        ] ) ;
    }

    public function storage_convertFileToUrl( string $directory , UploadedFile $file ) {
        $path = $this -> storage_file_name_conve( $directory , Str::slug( pathinfo( $file -> getClientOriginalName( ), PATHINFO_FILENAME ), '-' ), $file -> clientExtension( ) ) ;
        $this -> Storage( ) -> put( $path , $file -> get( ), 'public' ) ;
        return $path ;
    }

    public function storage_convertLinkToUrl( string $directory , string $file ) {
        $pathinfo = pathinfo( $file ) ;
        $path = $this -> storage_file_name_conve( $directory , Str::slug( $pathinfo[ 'filename' ], '-' ), $pathinfo[ 'extension' ] ?? $this -> storage_guessExtensionOnLink( $file ) ) ;
        $this -> Storage( ) -> put( $path , file_get_contents( $file ), 'public' ) ;
        return $path ;
    }

    public function storage_convertBase64ToUrl( string $content , string $directory , string $file , string $type ) {
        $path = $this -> storage_file_name_conve( $directory , Str::slug( $file , '-' ), ( new MimeTypes ) -> getExtensions( explode( ';', $type ) [ 0 ] )[ 0 ] ) ;
        $this -> Storage( ) -> put( $path , base64_decode( $content ), 'public' ) ;
        return $path ;
    }

    public function storage_get_file_type_from_bytes( $base64_data ) {
        $binary_data = base64_decode( $base64_data );
        $finfo = new \finfo( FILEINFO_MIME_TYPE );
        $mime_type = $finfo->buffer( $binary_data );
        return $mime_type ;
    }

    public function storage_replaceFile( string $path , string $file ) {
        $this -> Storage( ) -> put( $path , file_get_contents( $file ), 'public' ) ;
        return $path ;
    }

    public function storage_guessExtensionOnLink( string $url , bool $can_throw = true ) : ? string {
        $headers = collect( get_headers( $url ) ) -> map( fn ( $item ) => [( $key = Str::before( $item , ': ' ) ) => Str::after( $item , $key . ': ' )] ) -> collapseWithKeys( ) -> get( 'Content-Type', null );
        if ( is_null( $headers ) ) {
            return $can_throw ? throw_if( $can_throw , \Illuminate\Validation\ValidationException::withMessages( ['link' => ['no extension in ' . $url]] ) ) : null ;
        }
        return ( new MimeTypes ) -> getExtensions( $headers )[ 0 ] ?? 'application/octet-stream' ;
    }

    public function storage_temporaryUploadUrl( string $fileName , int $expirationAfter = 6000, array $options = [] ) {
        return $this -> Storage( ) -> temporaryUploadUrl( $fileName , now( ) -> addMinutes( $expirationAfter ), $options + ['ResponseContentDisposition' => 'inline' , 'ACL' => 'public-read'] )[ 'url' ] ;
    }

    public function storage_ConvertArrayToCsvUploadedFile( array $data ) : UploadedFile {
        $Directory = \Spatie\TemporaryDirectory\TemporaryDirectory::make( ) -> name( 'csv' . uniqid( ) ) -> create( ) ;
        $path = $Directory -> path( $name = uniqid( ) . '.csv' ) ;
        $file = fopen( $path , 'w' );
        fputcsv( $file , array_merge( ['phone'], array_keys( $data[ 0 ] [ 'values' ] ) ) ) ;
        foreach ( $data as $row ) {
            fputcsv( $file , ['phone' => $row[ 'phone' ]] + $row[ 'values' ] );
        }
        return new UploadedFile( $path , $name , 'text/csv', UPLOAD_ERR_OK , true );
    }

    public function files( string $path , array $files ) : array {
        return collect( $files ) -> map( fn ( $file ) => [
            'link' => $this -> storage_route              ( $link = $this -> storage_file_name_conve( $path , $file[ 'name' ], $file[ 'extension' ] ) ) ,
            'uploud' => $this -> storage_temporaryUploadUrl ( $link , options : ['ResponseContentType' => $file[ 'mimetype' ]] ) ,
        ] ) -> toArray( );
    }
}
