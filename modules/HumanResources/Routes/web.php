<?php

/*
|--------------------------------------------------------------------------
| Web Routes - Human Resources Module
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth', 'redirect.module', 'locked.tenant'])->prefix('human-resources')->group(function () {
    
    // Workers routes
    Route::prefix('workers')->group(function () {
        Route::get('/', 'Tenant\WorkerController@index')->name('human-resources.workers.index');
        Route::get('/create', 'Tenant\WorkerController@create')->name('human-resources.workers.create');
        Route::post('/', 'Tenant\WorkerController@store')->name('human-resources.workers.store');
        Route::get('/data', 'Tenant\WorkerController@getWorkers')->name('human-resources.workers.data');
        Route::get('/for-select', 'Tenant\WorkerController@getWorkersForSelect')->name('human-resources.workers.for-select');
        Route::get('/{id}', 'Tenant\WorkerController@show')->name('human-resources.workers.show');
        Route::get('/{id}/edit', 'Tenant\WorkerController@edit')->name('human-resources.workers.edit');
        Route::put('/{id}', 'Tenant\WorkerController@update')->name('human-resources.workers.update');
        Route::delete('/{id}', 'Tenant\WorkerController@destroy')->name('human-resources.workers.destroy');
        Route::put('/{id}/schedules', 'Tenant\WorkerController@updateSchedules')->name('human-resources.workers.schedules.update');
    });

    // Attendances routes
    Route::prefix('attendances')->group(function () {
        Route::get('/', 'Tenant\AttendanceController@index')->name('human-resources.attendances.index');
        Route::post('/', 'Tenant\AttendanceController@store')->name('human-resources.attendances.store');
        Route::get('/data', 'Tenant\AttendanceController@getAttendances')->name('human-resources.attendances.data');
        Route::get('/{id}', 'Tenant\AttendanceController@show')->name('human-resources.attendances.show');
        Route::put('/{id}', 'Tenant\AttendanceController@update')->name('human-resources.attendances.update');
        Route::delete('/{id}', 'Tenant\AttendanceController@destroy')->name('human-resources.attendances.destroy');
        Route::post('/quick-entry', 'Tenant\AttendanceController@quickEntry')->name('human-resources.attendances.quick-entry');
        Route::post('/quick-departure', 'Tenant\AttendanceController@quickDeparture')->name('human-resources.attendances.quick-departure');
    });

    // Payments routes
    Route::prefix('payments')->group(function () {
        Route::get('/', 'Tenant\PaymentController@index')->name('human-resources.payments.index');
        Route::get('/create', 'Tenant\PaymentController@create')->name('human-resources.payments.create');
        Route::post('/', 'Tenant\PaymentController@store')->name('human-resources.payments.store');
        Route::get('/data', 'Tenant\PaymentController@getPayments')->name('human-resources.payments.data');
        Route::get('/summary', 'Tenant\PaymentController@getPaymentSummary')->name('human-resources.payments.summary');
        Route::get('/months', 'Tenant\PaymentController@getMonths')->name('human-resources.payments.months');
        Route::get('/years', 'Tenant\PaymentController@getYears')->name('human-resources.payments.years');
        Route::get('/{id}', 'Tenant\PaymentController@show')->name('human-resources.payments.show');
        Route::get('/{id}/edit', 'Tenant\PaymentController@edit')->name('human-resources.payments.edit');
        Route::put('/{id}', 'Tenant\PaymentController@update')->name('human-resources.payments.update');
        Route::delete('/{id}', 'Tenant\PaymentController@destroy')->name('human-resources.payments.destroy');
    });
});
