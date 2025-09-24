<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\SpecializationController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UtilsController;

Route::middleware(['dashboard.no.auth'])->group(function () {
    Route::get('/', [UserController::class,'indexPage']);
    Route::get('/login', [UserController::class,'loginUI'])->name('login');
    Route::post('/login', [UserController::class,'login']);
});

Route::group(['prefix' => 'dashboard','middleware' => 'dashboard.auth'], function () {
    Route::get('/utils/forms', [UtilsController::class,'index']);
    Route::get('/', [DashboardController::class,'index']);

    /*=== UTILITIES === */
    
    Route::get('/shop', [DashboardController::class,'shop']);
    Route::get('/shop/products/list', [ProductController::class,'index']);

    Route::get('/shop', [DashboardController::class,'shop']);
    Route::get('/shop/categories/list', [CategoryController::class,'index']);
    Route::get('/shop/categories/create', [CategoryController::class,'create']);
    Route::post('/shop/categories/create', [CategoryController::class,'store']);
    
    Route::get('/patients', [DashboardController::class,'patients']);
    Route::get('/patients/create', [PatientController::class,'create']);
    Route::post('/patients/create', [PatientController::class,'store']);
    Route::get('/patients/list', [PatientController::class,'index']);
    Route::get('/patients/{id}/edit', [PatientController::class,'edit']);
    Route::put('/patients/{id}/edit', [PatientController::class,'update']);

    Route::get('/utilities', [DashboardController::class,'utilities']);

    Route::get('/utilities/types/create', [TypeController::class,'create']);
    Route::get('/utilities/types/list', [TypeController::class,'index']);
    Route::post('/utilities/types/create', [TypeController::class,'store']);
    Route::get('/utilities/types/{id}/edit', [TypeController::class,'edit']);
    Route::put('/utilities/types/{id}/edit', [TypeController::class,'update']);

    Route::get('/utilities/procedures/create', [ProcedureController::class,'create']);
    Route::get('/utilities/procedures/list', [ProcedureController::class,'index']);
    Route::post('/utilities/procedures/create', [ProcedureController::class,'store']);
    Route::get('/utilities/procedures/{id}/edit', [ProcedureController::class,'edit']);
    Route::put('/utilities/procedures/{id}/edit', [ProcedureController::class,'update']);

    Route::get('/utilities/specializations/create', [SpecializationController::class,'create']);
    Route::get('/utilities/specializations/list', [SpecializationController::class,'index']);
    Route::post('/utilities/specializations/create', [SpecializationController::class,'store']);
    Route::get('/utilities/specializations/{id}/edit', [SpecializationController::class,'edit']);
    Route::put('/utilities/specializations/{id}/edit', [SpecializationController::class,'update']);

    Route::get('/utilities/slots/list', [SlotController::class,'index'])->name('admin.slots.list');
    Route::get('/utilities/slots/{procedureId}/list/{slotId}', [SlotController::class,'show'])->name('admin.slots.show');
    Route::get('/utilities/slots/{id}/list', [SlotController::class,'slots']);
    Route::get('/utilities/slots/{procedureId}/list/{slotId}/edit', [SlotController::class,'edit']);
    Route::put('/utilities/slots/{procedureId}/list/{slotId}/edit', [SlotController::class,'update']);
    Route::get('/utilities/slots/create', [SlotController::class,'create'])->name('admin.slots.create');
    Route::post('/utilities/slots/create', [SlotController::class,'store']);

    Route::get('users', [DashboardController::class,'users'])->name('dashboard.users');
    Route::get('users/create', [UserController::class,'create'])->name('admin.users.create');
    Route::post('users/create', [UserController::class,'store']);
    Route::get('users/list', [UserController::class,'index'])->name('dashboard.users.list');
    Route::get('users/{id}/edit', [UserController::class,'edit'])->name('dashboard.users.edit');
    Route::put('users/{id}/edit', [UserController::class,'update'])->name('dashboard.users.update');
    Route::post('/users/{id}/reset', [UserController::class,'reset'])->name('dashboard.users.reset');

    Route::get('booking', [DashboardController::class,'booking'])->name('dashboard.booking');

    Route::get('booking/{id}', [BookingController::class,'routing'])->name('dashboard.booking.routing');
    Route::get('booking/{id}/new', [BookingController::class,'create'])->name('dashboard.booking.create');
    Route::post('booking/{id}/new', [BookingController::class,'store']);
    Route::get('booking/{typeId}/edit/{bookId}', [BookingController::class,'edit']);
    Route::put('booking/{typeId}/edit/{bookId}', [BookingController::class,'update']);
    Route::get('booking/{typeId}/view/{bookId}', [BookingController::class,'show']);

    Route::get('/doctors', [DashboardController::class,'doctors']);
    Route::get('/doctors/create', [DoctorController::class,'create']);
    Route::post('/doctors/create', [DoctorController::class,'store']);
    Route::get('/doctors/list', [DoctorController::class,'index']);
    Route::get('/doctors/{id}/edit', [DoctorController::class,'edit']);
    Route::put('/doctors/{id}/edit', [DoctorController::class,'update']);
    Route::get('/doctors/{id}/view', [DoctorController::class,'show']);

    Route::get('/queue', [DashboardController::class,'queue']);
    
    Route::post('/logout', [UserController::class,'logout']);
    Route::get('/changepw', [UserController::class,'changepw'])->name('dashboard.changepw');
    Route::post('change-pw', [UserController::class,'storeChange']);

    Route::get('/my-account', [UserController::class,'myAccount'])->name('dashboard.myaccount');

});