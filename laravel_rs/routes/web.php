<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::group([
    'namespace' => 'App\Http\Controllers',
], function () {
    Route::get('/login', 'AuthController@login')->name('login');
    Route::post('/login', 'AuthController@authenticate')->name('login.post');
});



Route::group([
    'namespace' => 'App\Http\Controllers',
    'middleware' => ['auth']
], function () {

    Route::get('/', function () {
        return redirect('/hospitals');
    });

    // hospital routes
    Route::get('/hospitals', 'HospitalController@index')->name('hospitals.index');
    Route::post('/hospitals', 'HospitalController@store')->name('hospitals.store');
    Route::get('/hospitals/{id}', 'HospitalController@edit')->name('hospitals.edit'); 
    Route::put('/hospitals/{id}', 'HospitalController@update')->name('hospitals.update');
    Route::delete('/hospitals/{id}', 'HospitalController@destroy')->name('hospitals.destroy');
    Route::get('/ajax/hospitals', 'HospitalController@ajaxHospital')->name('hospitals.ajax');

    // patient routes
    Route::get('/patients', 'PatientController@index')->name('patients.index');
    Route::post('/patients', 'PatientController@store')->name('patients.store');
    Route::get('/patients/{id}', 'PatientController@edit')->name('patients.edit'); 
    Route::put('/patients/{id}', 'PatientController@update')->name('patients.update');
    Route::delete('/patients/{id}', 'PatientController@destroy')->name('patients.destroy');
    Route::get('/ajax/patients', 'PatientController@ajaxPatient')->name('patients.ajax');

    Route::post('/logout', 'AuthController@logout')->name('logout');
});