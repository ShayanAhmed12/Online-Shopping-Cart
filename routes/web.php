<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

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


Auth::routes();


Route::get("/",[FrontController::class,'index'])->name('index');
Route::get("home",[FrontController::class,'index'])->name('home');
Route::get("shop",[FrontController::class,'shop'])->name('shop');
Route::get("search",[FrontController::class,'search'])->name('search');
Route::get("view-category/{id}",[FrontController::class,'viewcategory'])->name('viewcategory');
Route::get("view-product/{categoryid}/{productid}",[FrontController::class,'viewproduct'])->name('viewproduct');



Route::prefix('user')->middleware('auth')->group(function () {

    Route::get("dashboard",[UserController::class,'dashboard'])->name('userdashboard');
    Route::get("userorders",[UserController::class,'userorders'])->name('userorders');
    Route::post("userorders_payment",[UserController::class,'userorders_payment'])->name('userorders_payment');
    Route::get("userorderdetails/{id}",[UserController::class,'userorderdetails'])->name('userorderdetails');
    Route::post("saveuserorderdetails/{id}",[UserController::class,'saveuserorderdetails'])->name('saveuserorderdetails');

    Route::post("addtocart/{id}",[FrontController::class,'addtocart'])->name('addtocart');
    Route::get("cart",[FrontController::class,'cart'])->name('cart');
    Route::get("deletecart/{id}",[FrontController::class,'deletecart'])->name('deletecart');

    Route::get("checkout",[FrontController::class,'checkout'])->name('checkout');
    Route::post("Savecheckout",[FrontController::class,'Savecheckout'])->name('Savecheckout');
    Route::get("payment",[FrontController::class,'payment'])->name('payment');
    Route::post("Savepayment",[FrontController::class,'Savepayment'])->name('Savepayment');

});



Route::prefix('admin')->middleware(['auth','isAdmin'])->group(function(){ 

Route::get("dashboard",[AdminController::class,'dashboard'])->name('admindashboard');

Route::get("AllProducts",[AdminController::class,'AllProducts'])->name('AllProducts');
Route::get("AddProducts",[AdminController::class,'AddProducts'])->name('AddProducts');
Route::post("SaveProducts",[AdminController::class,'SaveProducts'])->name('SaveProducts');
Route::get("DeleteProducts/{id}",[AdminController::class,'DeleteProducts'])->name('DeleteProducts');
Route::get("EditProducts/{id}",[AdminController::class,'EditProducts'])->name('EditProducts');
Route::post("UpdateProducts/{id}",[AdminController::class,'UpdateProducts'])->name('UpdateProducts');



Route::get("AllCategory",[AdminController::class,'AllCategory'])->name('AllCategory');
Route::get("AddCategory",[AdminController::class,'AddCategory'])->name('AddCategory');
Route::post("SaveCategory",[AdminController::class,'SaveCategory'])->name('SaveCategory');
Route::get("DeleteCategory/{id}",[AdminController::class,'DeleteCategory'])->name('DeleteCategory');
Route::get("EditCategory/{id}",[AdminController::class,'EditCategory'])->name('EditCategory');
Route::post("UpdateCategory/{id}",[AdminController::class,'UpdateCategory'])->name('UpdateCategory');


Route::get("AllUsers",[AdminController::class,'AllUsers'])->name('AllUsers');
Route::get("EditUsers/{id}",[AdminController::class,'EditUsers'])->name('EditUsers');
Route::post("UpdateUsers/{id}",[AdminController::class,'UpdateUsers'])->name('UpdateUsers');


Route::get("AllOrders",[AdminController::class,'AllOrders'])->name('AllOrders');
Route::get("PendingOrders",[AdminController::class,'PendingOrders'])->name('PendingOrders');
Route::get("CompleteOrders",[AdminController::class,'CompleteOrders'])->name('CompleteOrders');
Route::get("DetailOrders/{id}",[AdminController::class,'DetailOrders'])->name('DetailOrders');
Route::get("UpdateOrders/{id}",[AdminController::class,'UpdateOrders'])->name('UpdateOrders');
Route::post("SaveUpdatedOrders/{id}",[AdminController::class,'SaveUpdatedOrders'])->name('SaveUpdatedOrders');

});


Route::prefix('employee')->middleware(['auth', 'isEmployee'])->group(function () {


Route::get("dashboard",[EmployeeController::class,'dashboard'])->name('employeedashboard');
Route::get("EmployeeAllOrders",[EmployeeController::class,'EmployeeAllOrders'])->name('EmployeeAllOrders');
Route::get("EmployeePendingOrders",[EmployeeController::class,'EmployeePendingOrders'])->name('EmployeePendingOrders');
Route::get("EmployeeCompleteOrders",[EmployeeController::class,'EmployeeCompleteOrders'])->name('EmployeeCompleteOrders');
Route::get("EmployeeDetailOrders/{id}",[EmployeeController::class,'EmployeeDetailOrders'])->name('EmployeeDetailOrders');
Route::get("EmployeeUpdateOrders/{id}",[EmployeeController::class,'EmployeeUpdateOrders'])->name('EmployeeUpdateOrders');
Route::post("EmployeeSaveUpdatedOrders/{id}",[EmployeeController::class,'EmployeeSaveUpdatedOrders'])->name('EmployeeSaveUpdatedOrders');

 });







