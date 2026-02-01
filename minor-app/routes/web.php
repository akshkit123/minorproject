<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\User1Controller;
use App\Models\User;
use App\Models\User1;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Route;


Route::get('/',[User1Controller::class,"home"]);

Route::middleware(['adminauth'])->group(function () {
    Route::get('/admin', [User1Controller::class,'admin']);
    Route::resource("/category", CategoryController::class);
    Route::resource("/event", EventController::class);
    Route::get('/users', [User1Controller::class,'getalluser']);
});

Route::get("/about",function(){
    return view('about');
});

Route::get("/contact",function(){
    return view('contact');
});

Route::post("/contact", [User1Controller::class, 'contactSubmit'])->name('contact.submit');

Route::get('/events',[EventController::class,'event']);

Route::get('/register',[User1Controller::class,'index']);

Route::post('/register_user', [User1Controller::class, 'register'])->name('register');

Route::get("/detail/{_id}",[User1Controller::class,'detail']);

Route::get('/login',[User1Controller::class,"index1"]);

Route::post('/login_user',[User1Controller::class,"login"]);

Route::middleware(['userauth'])->group(function () {
    Route::get('/cart',[CartController::class,'getCartItem']);
    Route::post('/update-quantity', [CartController::class, 'updateQuantity']);
    Route::get('/confirm',[CartController::class,'confirm']);
    Route::get('/remove/{id}',[CartController::class,'removeCart']);
    Route::get('/addcart/{id}',[CartController::class,'addtocart']);
    Route::get('/orders',[CartController::class,'orders']);
});
Route::get("/bycat/{id}", [EventController::class,"eventBycat"]);
Route::post('/search',[User1Controller::class,'search']);

Route::get('/logout', function () {
    session()->flush();  // Clears all session data
    return redirect('/');
});

Route::get('/events/category/{category}', [EventController::class, 'eventBycat']);
