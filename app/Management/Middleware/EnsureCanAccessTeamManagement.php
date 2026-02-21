<?php

namespace App\Management\Middleware;

use App\Roles\Services\RoleHierarchy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanAccessTeamManagement {
    use \App\Core\Helpers\Result;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle( Request $request , Closure $next ) : Response {
        $user = $request->user( 'staff' );

        if ( !$user ) {
            throw $this->Unauthenticated();
        }

        if ( !RoleHierarchy::canAccessTeamManagement( $user ) ) {
            RoleHierarchy::logViolationAttempt( $user , 'access_team_management', [
                'route' => $request->route( )->getName( ),
                'url' => $request->url( ),
            ] );

            throw \Illuminate\Validation\ValidationException::withMessages([
                'access' => ['Access denied. Only Owner and Admin roles can access team management.']
            ]);
        }

        return $next( $request );
    }
}
