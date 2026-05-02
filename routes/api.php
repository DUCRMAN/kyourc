<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/getkyourc','Api\KyourcController@index');

Route::get('/import-ppe','Api\KyourcController@import_ppe');

Route::post('/upload-ppe','Api\KyourcController@upload_ppe');

Route::post('/clientLBC','Api\KyourcController@client_lbc');

Route::post('/clientLBCK','Api\KyourcController@client_lbck');

Route::post('/inputLBC','Api\KyourcController@input_lbc');

Route::get('/getalerte','Api\KyourcController@get_alerte');

Route::get('/post-kyourc','Api\KyourcController@post_kyourc');

Route::post('/StatLBC','Api\KyourcController@stat_lbc');

Route::get('/getphoto','Api\KyourcController@get_photo');

