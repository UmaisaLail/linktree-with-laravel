<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function(){
    Route::get('/', 'login')->name('login');
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'registerUser')->name('registerUser');;
    Route::post('/login', 'loginUser')->name('loginUser');;
    Route::get('/logout', 'logout')->name('logout');
    Route::post('/check-username', 'checkUsername')->name('check.username');
});
Route::controller(SocialController::class)->group(function () {
    Route::get('/login/google', 'redirectToGoggle')->name('login.google');
    Route::get('/login/google/callback', 'handleGoggleCallback')->name('login.google.callback');
    Route::get('/login/github', 'redirectToGithub')->name('login.github');
    Route::get('/login/github/callback', 'handleGithubCallback')->name('login.github.callback');
});
Route::group(['middleware' => ['auth']], function () {

//    profile link
    Route::get('/addProfile', [ProfileController::class, 'addProfilePage'])->name('profile');
    Route::put('/saveProfile/{id}', [ProfileController::class, 'saveProfile'])->name('profile.save');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/profile', [ProfileController::class, 'profileView'])->name('profile.admin.view');
    Route::get('/admin/edit/', [ProfileController::class, 'editProfile'])->name('profile.edit');


//    links
    Route::get('/links', [LinkController::class, 'index'])->name('links');
    Route::get('/addLink', [LinkController::class, 'create'])->name('addLink');
    Route::post('/storeLink', [LinkController::class, 'store'])->name('storeLink');
    Route::get('/editLink/{id}', [LinkController::class, 'edit'])->name('editLink');
    Route::put('/updateLink/{id}', [LinkController::class, 'update'])->name('updateLink');
    Route::get('/deleteLink/{id}', [LinkController::class, 'destroy'])->name('destroy.link');

//    templates
    Route::get('/templates', [ProfileController::class, 'templates'])->name('templates');
    Route::post('/templates/update', [ProfileController::class, 'updateTemplate'])->name('template.update');

});
    Route::get('/{username}', [ProfileController::class, 'profile'])->name('profile.view');
Route::view('/profile', 'profile.view');



