<?php

$compiledPath = env('VIEW_COMPILED_PATH', storage_path('framework/views'));

if (! preg_match('/^(?:[A-Za-z]:[\\\\\\/]|\/)/', $compiledPath)) {
    $compiledPath = base_path($compiledPath);
}

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk. Here you may specify
    | an array of paths that should be checked for your views. Of course
    | the usual Laravel view path has already been registered for you.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | This option determines where all the compiled Blade templates will be
    | stored for your application. We resolve relative env values to an
    | absolute project path so Windows/PHP can rename compiled view files
    | reliably during local testing.
    |
    */

    'compiled' => $compiledPath,

];
