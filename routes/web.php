<?php

use App\Http\Controllers\BlogControlller;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerServiceControlller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider, and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Landing page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/send-quotation-request', [HomeController::class, 'quotation'])->name('contact.send-quotation-request');

Route::get('/lang/change', [Controller::class, 'language'])->name('change-language');
Route::get('/theme/change', [Controller::class, 'theme'])->name('change-theme');

Route::get('/quroosh', [Controller::class, 'quroosh'])->name('quroosh');

Route::get('/career', [Controller::class, 'career'])->name('career');
Route::get('/login', [Controller::class, 'login'])->name('login');
Route::get('/career/{id}', [Controller::class, 'career_details'])->name('career.details');
Route::post('/career-search', [Controller::class, 'search'])->name('career.search');
Route::post('/career-login', [Controller::class, 'career_login'])->name('career.career_login');
Route::post('/career-register', [Controller::class, 'career_register'])->name('career.career_register');
Route::get('/career-logout', [Controller::class, 'career_logout'])->name('career.career_logout');
Route::get('/career-dashboard', [Controller::class, 'career_dashboard'])->name('career.career_dashboard');
Route::get('/career-myresume', [Controller::class, 'career_myresume'])->name('career.career_myresume');
Route::post('/career-change-resume', [Controller::class, 'change_resume'])->name('career.change_resume');
Route::get('/career-editprofile', [Controller::class, 'career_editprofile'])->name('career.career_editprofile');
Route::get('/career-applyjob/{id}', [Controller::class, 'career_applyjob'])->name('career.applyjob');
Route::post('/career-change-pic', [Controller::class, 'change_pic'])->name('career.change_pic');
Route::post('/career-change-password', [Controller::class, 'change_password'])->name('career.change_password');
Route::post('/career-change-profile', [Controller::class, 'change_profile'])->name('career.change_profile');
Route::get('/career-add-job', [Controller::class, 'career_add_job'])->name('career.career_add_job');
Route::get('/career-manage-job', [Controller::class, 'career_manage_job'])->name('career.career_manage_job');
Route::get('/career-manage-applications', [Controller::class, 'career_manage_applications'])->name('career.career_manage_applications');

Route::get('/contact-us', [ContactUsController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactUsController::class, 'send'])->name('contact.send');

Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/service/{slug}', [ServicesController::class, 'details'])->name('service.details');

Route::get('/products', [ProductsController::class, 'index'])->name('products');
Route::get('/product/{slug}', [ProductsController::class, 'details'])->name('product.details');

Route::get('/pricing/{slug}', [CheckoutController::class, 'details'])->name('pricing.details');

Route::get('/customer-service', [CustomerServiceControlller::class, 'index'])->name('customer.service');
Route::post('/customer-service', [CustomerServiceControlller::class, 'send'])->name('customer.service.send');

Route::get('/blog', [BlogControlller::class, 'index'])->name('blog.all');
Route::get('/blog/{slug}/details', [BlogControlller::class, 'details'])->name('blog.details');

Route::get('/page/{slug}', [PageController::class, 'index'])->name('page.details');;

Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');
Route::post('/partner', [PartnerController::class, 'send'])->name('partner.send');

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
