<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tenant;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        // your actual routes
        Route::get('/', function () {
            return view('welcome');
        });

        Route::get('/tenant', function () {
            return Tenant::all();
        });
    });
}