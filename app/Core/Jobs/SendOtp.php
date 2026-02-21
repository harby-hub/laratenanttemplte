<?php

namespace App\Core\Jobs;

class SendOtp extends \App\Core\Support\Job {
    public function __construct( public string $email_or_phone , public string $otp , public ?string $locale = null ) {
        $this->locale = $locale ?? app()->getLocale();
    }

    public function handle( ) {
        $this -> log( static::class , [
            'email_or_phone' => $this -> email_or_phone ,
            'otp' => $this -> otp            ,
            'locale' => $this -> locale      ,
        ], 'slack' ) ;
        match ( true ) {
            (bool) filter_var( $this -> email_or_phone , FILTER_VALIDATE_EMAIL ) => $this -> email( ) ,
            preg_match( '/^\+[1-9]\d{6,14}$/', $this -> email_or_phone ) => $this -> phone( ) ,
            default => throw new \Exception( 'this key is not valid' )
        } ;
    }

    public function email( ) {
        \Illuminate\Support\Facades\Mail::to( $this -> email_or_phone ) -> send(
            new \App\Core\Mail\Tenant\SendOtpEmail(
                explode( '@', $this -> email_or_phone ) [ 0 ],
                $this -> otp,
                $this -> locale
            )
        ) ;
    }

    public function phone( ) {
        $message = $this->locale === 'ar'
            ? 'مرحباً! رمز التحقق الخاص بك هو: ' . $this -> otp
            : 'Hello! This is your otp : ' . $this -> otp;
        \App\Integration\Services\PhoneMessage::instance( ) -> sms( $this -> email_or_phone , $message ) ;
    }
}
