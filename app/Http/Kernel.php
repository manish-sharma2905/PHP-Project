protected $middlewareAliases = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,

    'api.token' => \App\Http\Middleware\ApiTokenMiddleware::class,
];