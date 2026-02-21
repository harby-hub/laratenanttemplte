<?php

namespace App\Core\Requests;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class FormRequest extends \Illuminate\Foundation\Http\FormRequest {
    use \App\Core\Helpers\Result ;
    use \App\Core\Helpers\InitTenant ;

    /**
        * [failedValidation [Overriding the event validator for custom error response]]
    */
    public function failedValidation( \Illuminate\Contracts\Validation\Validator $validator ) : HttpResponseException {
        throw new HttpResponseException( $this -> Errors( static::summarize ( $validator -> errors( ) -> all( ) ), array : $validator -> errors( ) -> getMessages( ) ) );
    }

    /**
     * Create a error message summary from the validation errors.
    */
    public static function summarize( array $messages ) : string {
        if ( ! count( $messages ) ) {
            return __('messages.validation_summary.default') ;
        }
        $message = array_shift( $messages );
        if ( $additional = count( $messages ) ) {
            $pluralized = 1 === $additional ? 'error' : 'errors';
            $message = __('messages.validation_summary.with_errors', [
                'message' => $message,
                'count' => $additional,
                'errors' => $pluralized
            ]);
        }
        return $message;
    }

    public function _file( string $required = 'required', string $type = 'csv', int $sizeByMiga = 1024 ) : array {
        return [$required , 'file' , 'extensions:' . $type , 'max:' . 2 * $sizeByMiga] ;
    }

    public function webhookData( string | null $eventEnum = null , array $add = [] ) : array {
        return collect( [] )
            ->  merge( [
                'webhook' => ['sometimes' , 'array'] ,
                'webhook.link' => ['required_with:webhook' , 'nullable' , 'url'] ,
                'webhook.body' => ['sometimes' , 'nullable' , 'array'] ,
                'webhook.headers' => ['sometimes' , 'nullable' , 'array'] ,
                'webhook.events' => ['sometimes' , 'nullable' , 'array'] ,
                'webhook.body.*' => ['required_with:webhook.body'    , 'string'] ,
                'webhook.headers.*' => ['required_with:webhook.headers' , 'string'] ,
                'webhook.body.*.*' => ['required_with:webhook.body.*.*'    , 'string'] ,
                'webhook.headers.*.*' => ['required_with:webhook.headers.*.*' , 'string'],
                'webhook.events.*' => ['required_with:webhook.events'      , ! is_null( $eventEnum ) ? \Illuminate\Validation\Rule::enum( $eventEnum ) : 'string']
            ] )
            -> merge( $add )
            -> toArray( )
        ;
    }

    //https://laracasts.com/discuss/channels/laravel/laravel-date-and-time-validation?page=1&replyId=444377
    public function inFuture( string $required = 'required', string $date = 'now', array $add = [] ) : array {
        return [$required , 'date_format:"Y-m-d H:i:s"' , fn ( $attribute , $value , $fail ) => Carbon::parse( $value ) -> isBefore( $date ) ? $fail( $attribute . ' must be on or after ' . Carbon::parse( $date ) -> toDateTimeString( ) ) : null , ...$add] ;
    }

    public function addattributes( array $attributes = [] ) : void {
        $this -> merge( $attributes ) ;
        $this -> request -> add( $attributes ) ;
    }

    public function email( string $required = 'required', array $add = [] ) : array {
        return [$required , 'email' , ...$add] ;
    }

    public function password( string $required = 'required', int $min = 8, array $add = [] ) : array {
        return [$required , Password::min( $min ) -> letters( ) -> numbers( ) , ...$add] ;
    }

    public function auth_type( string $required = 'required', array $add = [] ) : array {
        return [$required , Rule::enum( \App\Auth\Enums\AuthType::class ) , ...$add] ;
    }
}
