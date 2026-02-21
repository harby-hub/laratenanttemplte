<?php

namespace App\Core\Jobs;

class NewTenantDatabase extends \App\Core\Support\Job {
    public function __construct( public \App\Core\Models\Tenant $tenant , public array $body = [] ) {
    }

    public function handle( ) {
        // php artisan tenants:seed --tenants=christiana
        $Staff = \App\Management\Models\Staff::get( 'email' ) -> pluck( 'email' ) ;
        $this -> tenant_central( fn ( ) => $Staff -> map( fn ( $email ) => \App\Core\Models\EmailTenant::create( ['email' => $email , 'tenant_id' => $this -> tenant -> id] ) ) );
        \Illuminate\Support\Facades\Artisan::call( 'tenants:seed', ['--tenants' => [$this -> tenant -> getTenantKey( )] , '--force' => true] ) ;
        \App\Payment\Models\PaymentPlan::create( [
            'is_available' => true ,
            'is_active' => true ,
            'amount' => 0    ,
            'price' => 0    ,
            'currency' => null ,
            'period_type' => \App\Payment\Enums\Periodtype::Monthly -> value  ,
            'started_at' => now( ) -> toDateTimeString( ) ,
            'expires_at' => now( ) -> addWeek( ) -> toDateTimeString( ) ,
            'renew_at' => null ,
            'plan_type' => \App\Payment\Enums\PlanType::FreePlan -> value ,
            'price_list' => \App\Payment\Casts\PriceList::PRICE_LIST ,
            'credit' => 20
        ] ) ;
        \App\Payment\Repositories\PaymentPlan::instance( ) -> PlanLog( whatHappened : 'free plan' ) ;
        unset( $this -> body[ 'password' ] ) ;
        $this -> LogNews( 'New Tenant :office: : *"tenant"* , Phone : *"phone"* , Email : *"email"* :rocket: ', [
            'tenant' => $this -> body[ 'tenant_name' ] ,
            'phone' => $this -> body[ 'phone'       ] ,
            'email' => $this -> body[ 'email'       ] ,
        ] ) ;
        $this -> Log( 'new_tenant', [
            'tenant' => $this -> body[ 'tenant_name' ] ,
            'phone' => $this -> body[ 'phone'       ] ,
            'email' => $this -> body[ 'email'       ] ,
        ], 'n8n-velents' ) ;
        \Illuminate\Support\Facades\Mail::to( $this -> body[ 'email' ] ) -> send( new \App\Core\Mail\Tenant\Welcome( $this -> body[ 'tenant_name' ] ) ) ;
        // \Illuminate\Support\Facades\Mail::to( 'mahmoud.harby@velents.com' ) -> send( new \App\Core\Mail\Tenant\Welcome( 'tenant_name' ) ) ;
    }
}
