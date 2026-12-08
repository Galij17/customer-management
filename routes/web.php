<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/customers');
});

Route::view('/customers', 'customers.index')->name('web.customers.index');