<?php

use Illuminate\Support\Facades\Route;
use App\Events\PaymentSuccess;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test-event', function () {
    event(new PaymentSuccess('hello world'));
    return "Event sent!";
});
