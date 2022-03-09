<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', function () {
    return view('login');     
});

Route::get('/', 'PendudukController@welcome')->name('welcome');

//PENDUDUK ROUTE
Route::get('/penduduk', 'PendudukController@index')->name('penduduk');
Route::get('/penduduk_detail_{id}', 'PendudukController@detail');
Route::get('/penduduk_edit_{id}', 'PendudukController@edit');
Route::post('/penduduk/store','PendudukController@store');
Route::post('/penduduk/update/{id}', 'PendudukController@update');
Route::get('/penduduk/hapus/{id}', 'PendudukController@hapus');

//KK ROUTE
Route::get('/kk', 'KkController@index')->name('kk');
Route::get('/kk_detail_{id}', 'KkController@detail');
Route::get('/kk_edit_{id}', 'KkController@edit');
Route::post('/kk/store','KkController@store');
Route::post('/kk/update/{id}', 'KkController@update');
Route::get('/kk/hapus/{id}', 'KkController@hapus');

//RT ROUTE
Route::get('/rt', 'RtController@index')->name('kk');
Route::get('/rt_detail_{id}', 'RtController@detail');
Route::get('/rt_edit_{id}', 'RtController@edit');
Route::post('/rt/store','RtController@store');
Route::post('/rt/update/{id}', 'RtController@update');
Route::get('/rt/hapus/{id}', 'RtController@hapus');

//Individu ROUTE
Route::get('/individu', 'IndividuController@index')->name('kk');
Route::get('/individu_detail_{id}', 'IndividuController@detail');
Route::get('/individu_edit_{id}', 'IndividuController@edit');
Route::post('/individu/store','IndividuController@store');
Route::post('/individu/update/{id}', 'IndividuController@update');
Route::get('/individu/hapus/{id}', 'IndividuController@hapus');

Route::get('/peta', 'PetaController@index')->name('kk');
Route::get('/peta_detail_{id}', 'PetaController@detail');
Route::get('/peta_edit_{id}', 'PetaController@edit');
Route::post('/peta/store','PetaController@store');
Route::post('/peta/update/{id}', 'PetaController@update');
Route::get('/peta/hapus/{id}', 'PetaController@hapus');



