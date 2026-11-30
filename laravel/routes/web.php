<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
    return view('mails.index');
    });

    Route::get('/mail/sent', [MailController::class, 'sent'])->name('mail.sent');
    Route::resource('address', AddressController::class);
    Route::resource('attachment', AttachmentController::class);
    Route::resource('mail', MailController::class);
    
});

