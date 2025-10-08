<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;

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

//index
Route::get('/', function () {
    return view('index');
})->name('index');


// ADMINPANEL
Route::get('/Admin', function () {
    return view('AdminPanel/index');  
})->name('admin');

Route::get('/AdminLogin', function () {
    return view('AdminPanel/AdminLogin');  
})->name('AdminLogin');

Route::get('/AddItem', function () {
    return view('AdminPanel/AddItem');  
})->name('AddItem');

Route::get('/EditItem', function () {
    return view('AdminPanel/EditItem');  
})->name('EditItem');



Route::get('/ViewItems', [AdminController::class, 'view'])->name('items.view');
Route::post('/AddItems', [AdminController::class, 'additem'])->name('AddItems');
Route::get('products/{id}/edit', [AdminController::class, 'edit'])->name('items.edit');
Route::put('products/{id}', [AdminController::class, 'update'])->name('items.update');
Route::delete('/items/{id}', [AdminController::class, 'destroy'])->name('items.destroy');
Route::post('/Index', [AdminController::class, 'Login'])->name('Login');
Route::get('/viewOrderData', [AdminController::class, 'viewOrderData'])->name('viewOrderData');
Route::get('/admin/orders/{id}', [AdminController::class, 'SubOrder'])->name('SubOrder');




//Contact
Route::post('/contact', [ContactController::class, 'storeContactData'])->name('contact.store');
Route::post('/subscribe', [ContactController::class, 'subscribe'])->name('subscribe');

//Order
Route::get('/order/index', [OrderController::class, 'index'])->name('order.index');
Route::get('/AddToCart', [OrderController::class, 'AddToCart'])->name('AddToCart');


Route::get('/orderPay', function () {
    return view('Order/orderPay');  
})->name('order.pay');

Route::post('/store-Morder', [OrderController::class, 'storeMorder']);













