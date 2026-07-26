<?php

use Laravel\Octane\Actions\ServeStaticHttpRequest;
use Laravel\Octane\Actions\TaskAction;
use Laravel\Octane\Actions\WorkerAction;
use Laravel\Octane\Commands\ConcurrencyCommand;
use Laravel\Octane\Commands\InstallCommand;
use Laravel\Octane\Commands\StartCommand;
use Laravel\Octane\Commands\StartRoadRunnerCommand;
use Laravel\Octane\Commands\StartSwooleCommand;
use Laravel\Octane\Commands\StopCommand;
use Laravel\Octane\Listeners\DisconnectListeners;
use Laravel\Octane\Listeners\FlushAutoloader;
use Laravel\Octane\Listeners\FlushGeneratedEvents;
use Laravel\Octane\Listeners\FlushLogContext;
use Laravel\Octane\Listeners\GarbageCollectHighTerminationListeners;
use Laravel\Octane\Listeners\OptimizeApplicationForHighPerformance;
use Laravel\Octane\Listeners\ReloadConfigFiles;
use Laravel\Octane\Listeners\TrimCacheData;
use Laravel\Octane\Listeners\TrimLogFiles;
use Laravel\Octane\Listeners\WriteRequestInfoToLogs;
use Laravel\Octane\RoadRunner\RoadRunnerServer;
use Laravel\Octane\Swoole\SwooleServer;

return [

    /*
    |--------------------------------------------------------------------------
    | Server
    |--------------------------------------------------------------------------
    |
    | This value determines the default server used by Octane to serve the
    | application's incoming requests. You may change this value if you
    | are want to run Octane with a custom server of your choosing.
    |
    | Supported: "roadrunner", "swoole"
    |
    */

    'server' => env('OCTANE_SERVER', 'roadrunner'),

    /*
    |--------------------------------------------------------------------------
    | HTTPS Relay Headers
    |--------------------------------------------------------------------------
    |
    | When your application is behind a load balancer or reverse proxy, you
    | need to trust the proxy headers to properly determine the app URL.
    |
    */

    'https' => env('OCTANE_HTTPS', false),

    /*
    |--------------------------------------------------------------------------
    | Octane Server Host
    |--------------------------------------------------------------------------
    |
    | This value determines the host used by Octane to serve the application's
    | incoming requests. You may change this value to host Octane on a
    | different host or IP address.
    |
    */

    'host' => env('OCTANE_HOST', '0.0.0.0'),

    /*
    |--------------------------------------------------------------------------
    | Octane Server Port
    |--------------------------------------------------------------------------
    |
    | This value determines the port used by Octane to serve the application's
    | incoming requests. You may change this value to run Octane on a
    | different port.
    |
    */

    'port' => env('OCTANE_PORT', 8000),

    /*
    |--------------------------------------------------------------------------
    | Workers Number
    |--------------------------------------------------------------------------
    |
    | This value determines the number of workers that Octane will use to
    | serve the application's incoming requests. You may change this value
    | to use a custom number of workers.
    |
    */

    'workers' => env('OCTANE_WORKERS', 1),

    /*
    |--------------------------------------------------------------------------
    | Task Workers Number
    |--------------------------------------------------------------------------
    |
    | This value determines the number of task workers that Octane will use to
    | serve the application's incoming requests. You may change this value
    | to use a custom number of task workers.
    |
    */

    'task_workers' => env('OCTANE_TASK_WORKERS', 2),

    /*
    |--------------------------------------------------------------------------
    | Max Requests
    |--------------------------------------------------------------------------
    |
    | This value determines the number of requests that Octane will serve
    | before reloading the workers. This is useful when you want to
    | periodically restart the workers to free up memory.
    |
    */

    'max_requests' => env('OCTANE_MAX_REQUESTS', 1000),

    /*
    |--------------------------------------------------------------------------
    | Garbage Collection Threshold
    |--------------------------------------------------------------------------
    |
    | This value determines the number of requests that Octane will serve
    | before running the garbage collector. This is useful when you want
    | to periodically free up memory.
    |
    */

    'gc_threshold' => env('OCTANE_GC_THRESHOLD', 256),

    /*
    |--------------------------------------------------------------------------
    | Watch
    |--------------------------------------------------------------------------
    |
    | This option determines if the Octane server should watch for changes
    | in the application's files and reload the server when they change.
    |
    */

    'watch' => env('OCTANE_WATCH', false),

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | The service providers that should be loaded when the application
    | is started. You may add your own providers here to customize
    | the Octane behavior for your application.
    |
    */

    'providers' => [
        // App\Providers\OctaneServiceProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Listeners
    |--------------------------------------------------------------------------
    |
    | These are the listeners that will be assigned to every worker.
    | Listeners are responsible for preparing the application for the
    | incoming request and cleaning up after the request is finished.
    |
    */

    'listeners' => [
        ReloadConfigFiles::class,
        FlushLogContext::class,
        DisconnectListeners::class,
        FlushAutoloader::class,
        FlushGeneratedEvents::class,
        GarbageCollectHighTerminationListeners::class,
        OptimizeApplicationForHighPerformance::class,
        TrimCacheData::class,
        TrimLogFiles::class,
        WriteRequestInfoToLogs::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Warm / Flush
    |--------------------------------------------------------------------------
    |
    | This option determines which services should be warmed when the
    | application starts and which should be flushed on every request.
    |
    */

    'warm' => [
        // Services that should be warmed on worker start
    ],

    'flush' => [
        // Services that should be flushed on every request
    ],

];
