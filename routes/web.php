<?php

use App\Http\Controllers\AidBeneficiaryController;
use App\Http\Controllers\AidController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\Auth\BeneficiaryAuthController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BeneficiaryFamilyController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\StatisticController;
use Illuminate\Support\Facades\Route;

Route::get('/create_user',[App\Http\Controllers\Auth\UserAuthController::class, 'showCreateForm'])->name('showCraeteForm');
Route::post('/craete', [App\Http\Controllers\Auth\UserAuthController::class, 'craete'])->name('craete');


Route::get('/login',[App\Http\Controllers\Auth\UserAuthController::class, 'showLoginForm'])->name('showLoginForm');
Route::post('/login', [App\Http\Controllers\Auth\UserAuthController::class, 'login'])->name('login');



Route::get("/create_account_beneficiaery",[BeneficiaryAuthController::class,"createAccount"])->name("create_account_beneficiaery");
Route::post("/store_account_beneficiaery",[BeneficiaryAuthController::class,"storeAccount"])->name("store_account_beneficiaery");
Route::get("/login_beneficiary",[BeneficiaryAuthController::class,"showLoginForm"])->name("showLoginFormBeneficiary");
Route::post('/login_beneficiary', [BeneficiaryAuthController::class, 'login'])->name('login_beneficiary');





Route::get("/",function(){
    return view("welcome");
});

Route::group(["middleware" => "auth:web"], function () {

 Route::get('/dashboard', function () {
    return view('parent_layout');
})->name('dashboard');

Route::resource("areas",AreaController::class);
Route::resource("aid",AidController::class);
Route::get("/beneficiary_index",[BeneficiaryController::class,"index"])->name("beneficiary_index");
Route::get("/beneficiary_acvtie",[BeneficiaryController::class,"beneficairy_active"])->name("beneficiary_index_active");
Route::get("/beneficiary_inacvtie",[BeneficiaryController::class,"beneficairy_inactive"])->name("beneficiary_index_inactive");
Route::post("/get_beneficiary_by_filter",[BeneficiaryController::class,"get_beneficiary_by_filter"])->name("get_beneficiary_by_filter");
Route::get("/beneficiary_accept_request/{beneficiary}",[BeneficiaryController::class,"accept_request"])->name("beneficiary_accept_request");
Route::get("/show_beneficiary_family/{beneficiary}",[BeneficiaryController::class,"show"])->name("show_beneficiary_family");
Route::get("/export_data/{beneficiary}",[BeneficiaryController::class,"export_data"])->name("export_data");
Route::post("/logout", [App\Http\Controllers\Auth\UserAuthController::class, 'logout'])->name('logout');
Route::get("/statistic_page",[StatisticController::class,"statistic_page"])->name("statistic_page");

Route::post("/assigned_aid",[AidBeneficiaryController::class,"assigned_aid"])->name("assigned_aid");
Route::get("/beneficiaries_of_aid/{aid}",[AidBeneficiaryController::class,"show"])->name("beneficiaries_of_aid");
Route::post("/approval",[AidBeneficiaryController::class,"approval"])->name("approval");
Route::post("/rejection",[AidBeneficiaryController::class,"rejection"])->name("rejection");

});


Route::group(["middleware"=>"auth:beneficiary"],function(){

    Route::post("/logout_beneficiary",[BeneficiaryAuthController::class,"logout_beneficiary"])->name("logout_beneficiary");
    Route::get("/add_member_form",[BeneficiaryFamilyController::class,"create"])->name("add_member_form");
    Route::post("/store_member",[BeneficiaryFamilyController::class,"store"])->name("store_member");
    Route::get("/beneficiary_family_index",[BeneficiaryFamilyController::class,"index"])->name("beneficiary_family_index");
    Route::get("/home_page",[BeneficiaryController::class,"getHomePage"])->name("home_page");



});
