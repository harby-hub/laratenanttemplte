<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

// Middlewares to remove from default stacks
$removeMiddlewares = [
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class
];

// Exceptions to ignore in production logging
$ignoreException = [
    \League\OAuth2\Server\Exception\OAuthServerException::class,
    \Illuminate\Queue\MaxAttemptsExceededException::class,
    \Illuminate\Http\Client\ConnectionException::class
];

return \Illuminate\Foundation\Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        health: '/up',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        then: function () {
            // Tenant routes with tenancy middleware
            Route::middleware('tenancy')->group(function () {
                Route::group([], base_path('routes/tenant.php'));
            });

            // Central routes (without tenancy)
            Route::group([], function () {
                Route::group([], base_path('routes/Ml.php'));
                Route::group([], base_path('routes/Webhook.php'));
            });
            Route::name( 'passport.' )
                -> prefix( config( 'passport.path' , 'oauth' ) )
                -> middleware( \Stancl\Tenancy\Middleware\InitializeTenancyByRequestData::class )
                -> namespace( 'Laravel\Passport\Http\Controllers' )
                -> group( base_path( 'vendor/laravel/passport/routes/web.php' ) )
            ;
        },
    )
    ->withCommands([
        \App\Management\Commands\SetupRolesAndPermissions::class,
    ])
    ->withMiddleware(function (\Illuminate\Foundation\Configuration\Middleware $middleware) use ($removeMiddlewares) {
        // Define tenancy middleware group
        $middleware->group('tenancy', [
            'api',
            InitializeTenancyByDomain::class,
            PreventAccessFromCentralDomains::class
        ]);

        // Prepend global middleware
        $middleware->prepend([
            \App\Core\Middleware\ForceJsonResponse::class,
            \App\Core\Middleware\SetLanguage::class,
            \App\Core\Middleware\AddHeadersMiddleware::class,
            \Illuminate\Http\Middleware\HandleCors::class
        ]);

        // Middleware aliases
        $middleware->alias([
            'permission' => \App\Roles\Middleware\CheckPermission::class,
            'role' => \App\Roles\Middleware\CheckRole::class,
            'team-access' => \App\Management\Middleware\EnsureCanAccessTeamManagement::class,
            'otp' => \App\Core\Middleware\Otp::class,
            'ratelimiter' => \App\Core\Middleware\RateLimiter::class,
            'without_tenant' => \App\Core\Middleware\WithoutTenant::class,
            'sanctum-abilities' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
            'sanctum-ability' => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,
        ]);

        // Disable CSRF validation
        $middleware->validateCsrfTokens(except: ['*']);

        // Remove unwanted middlewares
        $middleware->remove($removeMiddlewares);
        $middleware->removeFromGroup('web', $removeMiddlewares);
    })
    ->withExceptions(function (\Illuminate\Foundation\Configuration\Exceptions $exceptions) use ($ignoreException): void {
        if (app()->isProduction()) {
            // Custom error logging
            $exceptions->report(fn (\Throwable $Throwable) =>
                !in_array(get_class($Throwable), $ignoreException)
                    ? \App\Core\Support\Logger::instance()->LogError($Throwable, $Throwable->getMessage())
                    : null
            );

            // Custom error rendering
            $exceptions->render(function (\Throwable $Throwable) {
                if ($Throwable instanceof \Illuminate\Validation\ValidationException) {
                    return response()->json([
                        'errors' => $Throwable->errors(),
                        'status' => [
                            'message' => $Throwable->getMessage(),
                            'check' => false,
                        ]
                    ], $Throwable->status);
                }

                return response()->json([
                    'errors' => [],
                    'status' => [
                        'message' => $Throwable->getMessage(),
                        'check' => false,
                    ]
                ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
            });

            // Validation exception handler
            $exceptions->render(fn (\Illuminate\Validation\ValidationException $Exception) =>
                response()->json([
                    'errors' => $Exception->errors(),
                    'status' => [
                        'message' => $Exception->getMessage(),
                        'check' => false,
                    ]
                ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY)
            );
        }
    })
    ->create();
