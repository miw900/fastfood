<?php

use App\Http\Controllers\Blog_controller;
use App\Http\Controllers\menu_controller;
use App\Http\Controllers\order_controller;
use App\Http\Controllers\AuthController;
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

Route::get('/', function () {return view('index');})->name('home');
Route::get('/lokasi', function () {return view('contact');})->name('lokasi');


Route::get('/blog',[Blog_controller::class,'index'])->name('blog');
Route::get('/single/{id}',[Blog_controller::class,'show'])->name('single');
Route::get('/menu',[order_controller::class,'index'])->name('menu');

Route::post('/xendit/callback', [order_controller::class, 'XenditCallback'])
    ->withoutMiddleware('auth')  // Pastikan middleware auth diabaikan
    ->withoutMiddleware('web')   // Jika ada middleware web yang aktif
    ->name('xendit.callback');


// Grouping route dengan middleware auth
Route::middleware(['auth','role:admin'])->group(function () {
    // admin users
    Route::get('/users', [AuthController::class, 'index'])->name('admin.users');
    
    Route::get('/edituser/{id}', [AuthController::class, 'edit'])->name('admin.edituser');
    Route::put('/updateuser/{id}', [AuthController::class, 'update'])->name('admin.updateuser');
    Route::delete('/deleteuser/{id}', [AuthController::class, 'destroy'])->name('admin.deleteuser');
    
    
    // admin order
    Route::get('/orders', [order_controller::class, 'adminorder'])->name('admin.admin');
    Route::get('/orders/{id}', [order_controller::class, 'showorder'])->name('admin.order');
    Route::delete('/orders/{id}', [order_controller::class, 'destroy'])->name('orders.destroy');

    // admin menu
    Route::get('/menus', [menu_controller::class, 'index'])->name('admin.menuadmin');
    Route::get('/menus/create', [menu_controller::class, 'create'])->name('admin.createmenu'); 
    Route::post('/storemenu', [menu_controller::class, 'store'])->name('admin.storemenu');
    Route::get('/editmenus/{id}', [menu_controller::class, 'edit'])->name('admin.editmenu');
    Route::put('/updatemenus/{id}', [menu_controller::class, 'update'])->name('admin.updatemenu');
    Route::delete('/deletemenu/{id}', [menu_controller::class, 'destroy'])->name('admin.deletemenu');

    // admin blog
    Route::get('/blogadmin', [Blog_controller::class, 'indexadmin'])->name('admin.blogadmin');
    Route::get('/blogadmin/create', [Blog_controller::class, 'create'])->name('admin.createblog');
    Route::post('/storeblog', [Blog_controller::class, 'store'])->name('admin.storeblog');
    Route::get('/editblog/{id}', [Blog_controller::class, 'edit'])->name('admin.editblog');
    Route::put('/updateblog/{id}', [Blog_controller::class, 'update'])->name('admin.updateblog');
    Route::delete('/deleteblog/{id}', [Blog_controller::class, 'destroy'])->name('admin.deleteblog');

    
});

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::resource('/menu', MenuController::class);
//     Route::resource('/orders', OrderController::class);
//     Route::resource('/blogs', BlogController::class);
// });

Route::middleware(['auth', 'role:content_creator'])->group(function () {
        // admin blog
    Route::get('/blogcontent', [Blog_controller::class, 'indexadmin'])->name('content.blogcontent');
    Route::get('/blogcontent/create', [Blog_controller::class, 'create'])->name('content.createblog');
    Route::post('/storeblogcontent', [Blog_controller::class, 'store'])->name('content.storeblog');
    Route::get('/editblogcontent/{id}', [Blog_controller::class, 'edit'])->name('content.editblog');
    Route::put('/updateblogcontent/{id}', [Blog_controller::class, 'update'])->name('content.updateblog');
    Route::delete('/deleteblogcontent/{id}', [Blog_controller::class, 'destroy'])->name('content.deleteblog');
});


//login
// Hanya Guest
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Route::get('/', function () {return view('index');})->name('home');
    // Route::get('/lokasi', function () {return view('contact');})->name('lokasi');


    // Route::get('/blog',[Blog_controller::class,'index'])->name('blog');
    // Route::get('/single/{id}',[Blog_controller::class,'show'])->name('single');
    // Route::get('/menu',[order_controller::class,'index'])->name('menu');
    Route::post('/menu/add', [order_controller::class, 'add'])->name('menu.add'); 
    Route::post('/menu/remove', [order_controller::class, 'remove'])->name('menu.remove');
    Route::post('/menu/confirm', [order_controller::class, 'confirm'])->name('menu.confirm');

    Route::post('/xendit/callback', [order_controller::class, 'xenditCallback']);
    Route::get('/nota/{external_id}', [order_controller::class, 'generateNota'])->name('nota');
    Route::get('/pembayaran/{id}', [order_controller::class, 'showPaymentPage'])->name('pembayaran');
    Route::get('/pembayaranss/{external_id}', [order_controller::class, 'afterPaymentPage'])->name('pembayaran.success');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


