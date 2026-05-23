<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleContoller;
use App\Http\Controllers\UserContorller;
use FontLib\Table\Type\name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierTransactionController;
use App\Models\SupplierTransaction;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/', function () {
   return view('FrontEnd.Dashboard.dashIndex');
})->middleware(['auth', 'verified'])->name('dashboard.index');


Route::get('/dashboardOnly', function () {
   return view('FrontEnd.Dashboard.dashboard');
})->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::middleware(['auth', 'verified'])->group(function(){
route::get('/user-logout',[UserContorller::class, 'logout'])->name('user-logout');

//Roles Route Start  here----------
route::get('/roles',[RoleContoller::class,'index'])->middleware('permission:view-role-list|role-menu')->name('role.index');
route::get('/roles-create',[RoleContoller::class,'createPermissions'])->name('role.Permissions');
route::get('/roles-create',[RoleContoller::class,'create'])->middleware('permission:create-role')->name('role.create');
route::POST('/roles-store',[RoleContoller::class,'store'])->middleware('permission:create-role')->name('roles.store');
route::get('/roles-edit/{id}',[RoleContoller::class,'edit'])->middleware('permission:edit-role-permissions')->name('roles.edit');
route::PUT('/roles-update/{id}',[RoleContoller::class,'update'])->middleware('permission:edit-role-permissions')->name('roles.update');
route::get('/roles-destroy/{id}',[RoleContoller::class,'destroy'])->middleware('permission:delete-role')->name('roles.delete');

//user conrtoller are start fron here----------

route::get('/Users',[UserContorller::class,'index'])->name('users.index');
route::get('/Users-create',[UserContorller::class,'create'])->name('users.create');
route::post('/Users-store',[UserContorller::class,'store'])->name('users.store');
route::get('/Users-edit/{id}',[UserContorller::class,'edit'])->name('users.edit');
route::put('/Users-update/{id}',[UserContorller::class,'update'])->name('users.update');
Route::get('/Users-destroy/{id}', [UserContorller::class,'destroy'])->name('user.destroy');

//Product Route Start  here----------

Route::get('/Category-index',[CategoryController::class,'CategoryIndex'])->name('Category.index');
Route::get('/Category-create',[CategoryController::class,'CategoryCreate'])->name('Category.Create');
Route::put('/Category-store',[CategoryController::class,'CategoryStore'])->name('Category.store');
Route::get('/Category-edit/{id}',[CategoryController::class,'CategoryEdit'])->name('Category.edit');
Route::put('/Category-update/{id}',[CategoryController::class,'CategoryUpdate'])->name('Category.update');
Route::get('/Category-destroy/{id}',[CategoryController::class,'CategoryDelete'])->name('Category.destroy');


Route::get('/Product-index',[ProductController::class,'index'])->name('product.index');
Route::get('/Product-create',[ProductController::class,'create'])->name('product.create');
Route::post('/Product-store',[ProductController::class,'store'])->name('product.store');
Route::get('/Product-edit/{id}',[ProductController::class,'edit'])->name('product.edit');
Route::put('/Product-update/{id}',[ProductController::class,'update'])->name('product.update');
Route::get('/Product-destroy/{id}',[ProductController::class,'destroy'])->name('product.destroy');

// Customer Route Start here
Route::get('/Customer-index',[CustomerController::class,'index'])->name('Customer.index');
Route::get('/Customer-create',[CustomerController::class,'create'])->name('Customer.create');
Route::post('/Customer-store',[CustomerController::class,'store'])->name('Customer.store');
Route::get('/Customer-edit/{id}',[CustomerController::class,'edit'])->name('Customer.edit');
Route::PUT('/Customer/{id}',[CustomerController::class,'update'])->name('Customer.update');
// Route::put('/customer-update/{id}',[CustomerController::class,'update'])->name('Customer.update');
Route::get('/Customer-delete/{id}',[CustomerController::class,'distroy'])->name('Customer.delete');
Route::resource('employees', EmployeeController::class);
Route::resource('suppliers', SupplierController::class);
// SupploierTransactions Route Start here
// Route::resource('supplier-transactions', SupplierTransactionController::class);

Route::get('/Supplier-Transaction-index',[SupplierTransactionController::class,'index'])->name('SupplierTransaction.index');
Route::get('/Supplier-Transaction-create',[SupplierTransactionController::class,'create'])->name('SupplierTransaction.create');
Route::post('/Supplier-Transaction-store',[SupplierTransactionController::class,'store'])->name('supplierPayments.store');
// Route::get('/Supplier-Transaction-edit/{id}',[SupplierTransactionController::class,'SupplierTransactionEdit'])->name('SupplierTransaction.edit');
// Route::PUT('/Supplier-Transaction-update/{id}',[SupplierTransactionController::class,'SupplierTransactionUpdate'])->name('SupplierTransaction.update');
// Route::get('/Supplier-Transaction-delete/{id}',[SupplierTransactionController::class,'SupplierTransactionDistroy'])->name('SupplierTransaction.delete');

});


// Group Route Sample
// Route::middleware(['auth', 'verified'])->group(function(){

// });


require __DIR__.'/auth.php';
