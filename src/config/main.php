<?php

use Illuminate\Routing\Middleware\SubstituteBindings;

return [

    /*
    |--------------------------------------------------------------------------
    | Controller Directories
    |--------------------------------------------------------------------------
    |
    | Define the directories where the package should scan for controllers
    | with route attributes. Paths are relative to the application base path.
    | You may use wildcard (*) patterns for dynamic directory segments.
    |
    */

    'controllers_directories' => [
        'app/Http/Controllers',
        'app/Modules/*/App/Http/Controllers',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware added after the middleware of every attribute route. Set it
    | to an empty array when your routes name a middleware group (such as
    | "api") that already contains SubstituteBindings.
    |
    */

    'default_middleware' => [
        SubstituteBindings::class,
    ],

];
