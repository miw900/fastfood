<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\order_controller;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

//pembayaran

Route::post('/bayar/{id}', [order_controller::class, 'bayar'])->name('bayar');
Route::post('/xendit/callback', [order_controller::class, 'xenditCallback']) ->withoutMiddleware('auth')
->withoutMiddleware('web')  // Jika masih terpengaruh middleware web
->name('xendit.callback');;
Route::delete('/pembayaran/{id}/batal', [order_controller::class, 'batal'])->name('pembayaran.batal');
