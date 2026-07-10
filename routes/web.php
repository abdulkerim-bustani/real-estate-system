<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\UserAuthController;


Route::get('/', function () {
    return redirect()->route('properties.index');
});

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');// عرض جميع العقارات

Route::get('/messages', [PropertyController::class, 'messages'])->name('messages.index');
Route::delete('/messages/{id}', [PropertyController::class, 'deleteMessage'])
    ->name('messages.destroy');

Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');// عرض نموذج إنشاء عقار جديد
Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');// حفظ العقار الجديد في قاعدة البيانات

Route::get('/properties/{id}/edit', [PropertyController::class, 'edit'])->name('properties.edit');// عرض نموذج تعديل العقار
Route::put('/properties/{id}', [PropertyController::class, 'update'])->name('properties.update');// تحديث العقار في قاعدة البيانات
Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->name('properties.destroy');// حذف العقار من قاعدة البيانات

Route::delete('/property-images/{id}', [PropertyController::class, 'deleteImage'])
    ->name('property.images.destroy');

Route::post('/properties/{id}/messages', [PropertyController::class, 'storeMessage'])->name('properties.messages.store');
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');// عرض تفاصيل العقار

Route::get('/admin/dashboard', [PropertyController::class, 'dashboard'])
    ->name('admin.dashboard');

Route::get('/admin/properties', [PropertyController::class, 'adminProperties'])
    ->name('admin.properties');

Route::get('/register', [UserAuthController::class, 'showRegister'])->name('user.register');
Route::post('/register', [UserAuthController::class, 'register'])->name('user.register.submit');

Route::get('/login', [UserAuthController::class, 'showLogin'])->name('user.login');
Route::post('/login', [UserAuthController::class, 'login'])->name('user.login.submit');

Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');