<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/migrate', function(){
    $stream = fopen("php://output", "w");
    Artisan::call('migrate', [
        '--force' => true,
    ], new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

Route::get('/migrate-fresh', function () {
    $stream = fopen("php://output", "w");
    Artisan::call("migrate:fresh", [
        '--seed' => true,
        '--force' => true
    ], new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

//Clear config cache:
Route::get('/clear', function () {
    $stream = fopen("php://output", "w");
    Artisan::call("config:clear", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("cache:clear", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("config:cache", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("route:clear", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("view:clear", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("clear-compiled", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("api:cache", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    Artisan::call("api:routes", array(), new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

// Seed:
Route::get('/seed', function () {
    $stream = fopen("php://output", "w");
    Artisan::call("db:seed",         
        ['--force' => true,
            ], new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

Route::get('/seed/{class}', function ($class) {
    $stream = fopen("php://output", "w");
    Artisan::call('db:seed', [
        '--class' => $class, 
        '--force' => true
    ], new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

Route::get('/storage', function () {
    $stream = fopen("php://output", "w");
    Artisan::call('storage:link', [], new Symfony\Component\Console\Output\StreamOutput($stream));
    return Artisan::output();
});

Route::get('/session-test', function (\Illuminate\Http\Request $request) {
    
    $count = session()->get('count', 0) + 1;
    session(['count' => $count]);
    Session::put('fubu', $count);
    cache()->put('session_probe', $count, 600);

    return [
        'count' => $count,
        'session_id' => $request->session()->getId(),
        'db_session' => DB::table('sessions')->where('id', $request->session()->getId())->first(),
        'cache_probe' => cache()->get('session_probe'),
        'driver' => config('session.driver'),
        'domain' => config('session.domain'),
        'secure' => config('session.secure'),
        'same_site' => config('session.same_site'),
    ];
});