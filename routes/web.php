<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CoopInquiriesController;


// Homepage + Content Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/board', [HomeController::class, 'board'])->name('board');
Route::get('/fedcis', [HomeController::class, 'fedcis'])->name('fedcis');
Route::get('/scm', [HomeController::class, 'scm'])->name('scm');
Route::get('/members', [HomeController::class, 'members'])->name('members');
Route::get('/cmm', [HomeController::class, 'cmm'])->name('cmm');
Route::get('/ws', [HomeController::class, 'ws'])->name('ws');

//chapters routes
Route::get('/mmgecc', [HomeController::class, 'mmgecc'])->name('member.mmgecc');
Route::get('/bohol', [HomeController::class, 'bohol'])->name('member.bohol');
Route::get('/rodiagan', [HomeController::class, 'rodiagan'])->name('member.rodiagan');
Route::get('/smmg', [HomeController::class, 'smmg'])->name('member.smmg');
Route::get('/aklan', [HomeController::class, 'aklan'])->name('member.aklan');
Route::get('/mcdc', [HomeController::class, 'mcdc'])->name('member.mcdc');
Route::get('/bmmg', [HomeController::class, 'bmmg'])->name('member.bmmg');
Route::get('/specialty', [HomeController::class, 'specialty'])->name('member.specialty');
Route::get('/bislig', [HomeController::class, 'bislig'])->name('member.bislig');
Route::get('/camsur', [HomeController::class, 'camsur'])->name('member.camsur');
Route::get('/metrodocs', [HomeController::class, 'metrodocs'])->name('member.metrodocs');
Route::get('/mission', [HomeController::class, 'mission'])->name('member.mission');
Route::get('/qatar', [HomeController::class, 'qatar'])->name('member.qatar');
Route::get('/qmmg', [HomeController::class, 'qmmg'])->name('member.qmmg');
Route::get('/pmmg', [HomeController::class, 'pmmg'])->name('member.pmmg');
Route::get('/mmmg', [HomeController::class, 'mmmg'])->name('member.mmmg');
Route::get('/zmmg', [HomeController::class, 'zmmg'])->name('member.zmmg');
Route::get('/cmmg', [HomeController::class, 'cmmg'])->name('member.cmmg');
Route::get('/tagum', [HomeController::class, 'tagum'])->name('member.tagum');
Route::get('/dipolog', [HomeController::class, 'dipolog'])->name('member.dipolog');
Route::get('/bupharco', [HomeController::class, 'bupharco'])->name('member.bupharco');
Route::get('/albay', [HomeController::class, 'albay'])->name('member.albay');
Route::get('/pangasinan', [HomeController::class, 'pangasinan'])->name('member.pangasinan');



//Software routes
Route::get('/magis', [HomeController::class, 'magis'])->name('app.magis');
Route::get('/hrms', [HomeController::class, 'hrms'])->name('app.hrms');
Route::get('/sihay', [HomeController::class, 'sihay'])->name('app.sihay');
Route::get('/ekunsulta', [HomeController::class, 'ekunsulta'])->name('app.ekunsulta');
Route::get('/emr', [HomeController::class, 'emr'])->name('app.epr');

//SCM routes
Route::get('/products',[HomeController::class, 'products'] )->name('scm.products');

//Coop Inquiry
use App\Http\Controllers\CoopInquiryController;
Route::post('/coop-inquiries', [CoopInquiryController::class, 'store'])->name('store.coopin');


// Account-related pages
Route::get('/register', [AccountController::class, 'register'])->name('register');
Route::post('/send-feedback', [HomeController::class, 'sendFeedback'])->name('feedback.send');
//about
Route::get('/about', function () {
    return view('pages.about');
})->name('about');
    //board
    Route::get('/board', function () {
        return view('pages.board.board');
    })->name('board');
    //fedcis
    Route::get('/fedcis', function () {
        return view('pages.fedcis.fedcis');
    })->name('fedcis');
    //scm
     Route::get('/scm', function () {
        return view('pages.scm.scm');
    })->name('scm');
    //members
     Route::get('/members', function () {
        return view('pages.members.members');
    })->name('members');


Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

require __DIR__.'/auth.php';
