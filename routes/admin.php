<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\Panel\LinkPanelController;
use App\Http\Controllers\Panel\PackagesController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\PaymentNotifyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Panel\PaneLoginController;

$adminPath = config('site.panel_path', 'admin');
$routeName = config('site.route_name', 'admin');

Route::prefix($adminPath)->name($routeName . '.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', [PaneLoginController::class, 'index'])->name('login');
        Route::post('login', [PaneLoginController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth')->group(function () {
        // linkler
        Route::resource('links', LinkPanelController::class);
        Route::get('links/{link}/delete', [LinkPanelController::class, 'delete'])->name('links.delete');

        // üyeler
        Route::resource('users', UserController::class);
        Route::get('users/{user}/delete', [UserController::class, 'delete'])->name('users.delete');

        //paketler
        Route::resource('packages', PackagesController::class);
        Route::post('packages/delete', [PackagesController::class, 'delete'])->name('packages.delete');

        //gelen ödemeler
        Route::resource('payments', PaymentNotifyController::class);
        Route::post('payments/delete', [PaymentNotifyController::class, 'delete'])->name('payments.delete');
    });
});
