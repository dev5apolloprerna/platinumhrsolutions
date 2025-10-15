<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RazorpayPaymentController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\SalaryRangeController;
use App\Http\Controllers\Admin\IndustryController;
use App\Http\Controllers\Admin\FunctionController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SubServiceController;
use App\Http\Controllers\Admin\JobsController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\CompanyController;

use App\Http\Controllers\User\UserLoginController;
use App\Http\Controllers\User\UserHomeController;
use App\Http\Controllers\User\UserJobController;
use App\Http\Controllers\User\AppliedJobController;
use App\Http\Controllers\User\BucketController;


use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\ContactusController;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

// Route::fallback(function () {
//     return response()->view('errors.404', [], 404);
// });


Route::get('/login', function () {
    return redirect()->route('login');
});


Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Profile Routes
Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'getProfile'])->name('detail');
    Route::get('/edit', [HomeController::class, 'EditProfile'])->name('EditProfile');
    Route::post('/update', [HomeController::class, 'updateProfile'])->name('update');
    Route::post('/change-password', [HomeController::class, 'changePassword'])->name('change-password');
});

Route::get('logout', [LoginController::class, 'logout'])->name('logout');

// Roles
Route::resource('roles', App\Http\Controllers\RolesController::class);

// Permissions
Route::resource('permissions', App\Http\Controllers\PermissionsController::class);

//User Master
Route::prefix('admin')->name('user.')->middleware('auth')->group(function () {
    Route::any('user', [EmployeeController::class,'index'])->name('index');
    Route::get('user/create/', [EmployeeController::class, 'create'])->name('create');
    Route::post('user/store', [EmployeeController::class, 'store'])->name('store');
    Route::get('user/edit/{id?}', [EmployeeController::class, 'edit'])->name('edit');
    Route::post('user/update/{id?}', [EmployeeController::class, 'update'])->name('update');
    Route::delete('user/delete', [EmployeeController::class, 'delete'])->name('destroy');
    Route::get('user/changepassword/{id?}', [EmployeeController::class, 'changepassword'])->name('changepassword');
    Route::post('user/updatepassword/{id?}', [EmployeeController::class, 'updatepassword'])->name('updatepassword');
    Route::get('user/editStatus/{id?}', [EmployeeController::class, 'editStatus'])->name('editStatus');

});

//Education Master
Route::prefix('admin')->name('education.')->middleware('auth')->group(function () {
    Route::get('/education/index', [EducationController::class, 'index'])->name('index');
    Route::post('/education/store', [EducationController::class, 'store'])->name('store');
    Route::get('/education/edit/{id?}', [EducationController::class, 'editview'])->name('edit');
    Route::post('/education/update/{id?}', [EducationController::class, 'update'])->name('update');
    Route::delete('/education/delete', [EducationController::class, 'delete'])->name('delete');

    Route::get('education/validate', [EducationController::class, 'validatename'])->name('validatename');
    Route::get('education/Edit/validate', [EducationController::class, 'validateeditname'])->name('validateeditname');

});
//experience Master
Route::prefix('admin')->name('experience.')->middleware('auth')->group(function () {
    Route::get('/experience/index', [ExperienceController::class, 'index'])->name('index');
    Route::post('/experience/store', [ExperienceController::class, 'store'])->name('store');
    Route::get('/experience/edit/{id?}', [ExperienceController::class, 'editview'])->name('edit');
    Route::post('/experience/update/{id?}', [ExperienceController::class, 'update'])->name('update');
    Route::delete('/experience/delete', [ExperienceController::class, 'delete'])->name('delete');

    Route::get('experience/validate', [ExperienceController::class, 'validatename'])->name('validatename');
    Route::get('experience/Edit/validate', [ExperienceController::class, 'validateeditname'])->name('validateeditname');
    Route::get('experience/validateno', [ExperienceController::class, 'validateno'])->name('validateno');
    Route::get('experience/Edit/validateno', [ExperienceController::class, 'validateeditno'])->name('validateeditno');

});

//salary range Master
Route::prefix('admin')->name('salary_range.')->middleware('auth')->group(function () {
    Route::get('/salary_range/index', [SalaryRangeController::class, 'index'])->name('index');
    Route::post('/salary_range/store', [SalaryRangeController::class, 'store'])->name('store');
    Route::get('/salary_range/edit/{id?}', [SalaryRangeController::class, 'editview'])->name('edit');
    Route::post('/salary_range/update/{id?}', [SalaryRangeController::class, 'update'])->name('update');
    Route::delete('/salary_range/delete', [SalaryRangeController::class, 'delete'])->name('delete');

    Route::get('salary_range/validate', [SalaryRangeController::class, 'validatename'])->name('validatename');
    Route::get('salary_range/Edit/validate', [SalaryRangeController::class, 'validateeditname'])->name('validateeditname');
    Route::get('salary_range/validateno', [SalaryRangeController::class, 'validateno'])->name('validateno');
    Route::get('salary_range/Edit/validateno', [SalaryRangeController::class, 'validateeditno'])->name('validateeditno');

});

//Industries Master
Route::prefix('admin')->name('industry.')->middleware('auth')->group(function () {
    Route::get('/industry/index', [IndustryController::class, 'index'])->name('index');
    Route::post('/industry/store', [IndustryController::class, 'store'])->name('store');
    Route::get('/industry/edit/{id?}', [IndustryController::class, 'editview'])->name('edit');
    Route::post('/industry/update/{id?}', [IndustryController::class, 'update'])->name('update');
    Route::delete('/industry/delete', [IndustryController::class, 'delete'])->name('delete');

    Route::get('industry/validate', [IndustryController::class, 'validatename'])->name('validatename');
    Route::get('industry/Edit/validate', [IndustryController::class, 'validateeditname'])->name('validateeditname');
    Route::get('industry/validateno', [IndustryController::class, 'validateno'])->name('validateno');
    Route::get('industry/Edit/validateno', [IndustryController::class, 'validateeditno'])->name('validateeditno');

});

//Functions Master
Route::prefix('admin')->name('function.')->middleware('auth')->group(function () {
    Route::get('/function/index', [FunctionController::class, 'index'])->name('index');
    Route::post('/function/store', [FunctionController::class, 'store'])->name('store');
    Route::get('/function/edit/{id?}', [FunctionController::class, 'editview'])->name('edit');
    Route::post('/function/update/{id?}', [FunctionController::class, 'update'])->name('update');
    Route::delete('/function/delete', [FunctionController::class, 'delete'])->name('delete');

    Route::get('function/validate', [FunctionController::class, 'validatename'])->name('validatename');
    Route::get('function/Edit/validate', [FunctionController::class, 'validateeditname'])->name('validateeditname');
    Route::get('function/validateno', [FunctionController::class, 'validateno'])->name('validateno');
    Route::get('function/Edit/validateno', [FunctionController::class, 'validateeditno'])->name('validateeditno');

});

//City Master
Route::prefix('admin')->name('city.')->middleware('auth')->group(function () 
{

    Route::any('city', [CityController::class,'index'])->name('index');
    Route::get('city/create/', [CityController::class, 'create'])->name('create');
    Route::post('city/store', [CityController::class, 'store'])->name('store');
    Route::get('city/edit/{id?}', [CityController::class, 'edit'])->name('edit');
    Route::post('city/update/{id?}', [CityController::class, 'update'])->name('update');
    Route::delete('city/delete', [CityController::class, 'delete'])->name('destroy');

});

//Company Master
Route::prefix('admin')->name('company.')->middleware('auth')->group(function () 
{

    Route::get('company', [CompanyController::class,'index'])->name('index');
    Route::get('company/create/', [CompanyController::class, 'create'])->name('create');
    Route::post('company/store', [CompanyController::class, 'store'])->name('store');
    Route::delete('company/delete', [CompanyController::class, 'delete'])->name('destroy');

});

//jobs Master
Route::prefix('admin')->name('jobs.')->middleware('auth')->group(function () {
    Route::any('jobs/', [JobsController::class,'index'])->name('index');
    Route::get('jobs/create/', [JobsController::class, 'create'])->name('create');
    Route::post('jobs/store', [JobsController::class, 'store'])->name('store');
    Route::get('jobs/edit/{id?}', [JobsController::class, 'edit'])->name('edit');
    Route::post('jobs/update/{id?}', [JobsController::class, 'update'])->name('update');
    Route::get('jobs/get-cities/{state_id}', [JobsController::class, 'getCities']);
    Route::get('jobs/applied-jobs/{id?}', [JobsController::class, 'appliedJob'])->name('appliedJob');
    Route::delete('jobs/delete', [JobsController::class, 'delete'])->name('destroy');
    Route::any('jobs/search-candidate', [JobsController::class, 'searchcandidate'])->name('searchcandidate');

});

//state
Route::prefix('admin')->name('state.')->middleware('auth')->group(function () {
    Route::any('state', [StateController::class,'index'])->name('index');
    Route::get('state/create/', [StateController::class, 'create'])->name('create');
    Route::post('state/store', [StateController::class, 'store'])->name('store');
    Route::get('state/edit/{id?}', [StateController::class, 'edit'])->name('edit');
    Route::post('state/update/{id?}', [StateController::class, 'update'])->name('update');
    Route::delete('state/delete', [StateController::class, 'delete'])->name('destroy');

});

//service
Route::prefix('admin')->name('service.')->middleware('auth')->group(function () {
    Route::any('service', [ServiceController::class,'index'])->name('index');
    Route::get('service/create/', [ServiceController::class, 'create'])->name('create');
    Route::post('service/store', [ServiceController::class, 'store'])->name('store');
    Route::get('service/edit/{id?}', [ServiceController::class, 'edit'])->name('edit');
    Route::post('service/update/{id?}', [ServiceController::class, 'update'])->name('update');
    Route::delete('service/delete', [ServiceController::class, 'delete'])->name('destroy');

});

Route::prefix('admin')->name('subservice.')->middleware('auth')->group(function () {
    Route::any('service/subservice/{id?}', [SubServiceController::class, 'index'])->name('index');
    Route::post('subservice/store', [SubServiceController::class, 'substore'])->name('substore');
    Route::get('service/subservice/edit/{id?}', [SubServiceController::class, 'edit'])->name('edit');
    Route::post('subservice/update/{id?}', [SubServiceController::class, 'update'])->name('update');
    Route::delete('subservice/delete', [SubServiceController::class, 'delete'])->name('destroy');

});

//inquiry
Route::prefix('admin')->name('Inquiry.')->middleware('auth')->group(function () {
        Route::get('Inquiry/index', [InquiryController::class, 'index'])->name('index');
        Route::delete('/Inquiry-delete', [InquiryController::class, 'delete'])->name('delete');
        Route::get('Inquiry/view/{id?}', [InquiryController::class, 'view'])->name('view');
});

//pages data
Route::prefix('admin')->name('pages.')->middleware('auth')->group(function () {
    Route::get('/pages/index', [PagesController::class, 'index'])->name('index');
    Route::get('/pages/edit/{id?}', [PagesController::class, 'edit'])->name('edit');
    Route::post('/pages/update', [PagesController::class, 'update'])->name('update');
});

//==============================================user Login====================================================

Route::get('user/login', [UserLoginController::class, 'loginform'])->name('user_login');
Route::post('user/login', [UserLoginController::class, 'login'])->name('userLogin');

//Forgot-Password Page
 Route::post('user/Forgotpassword', [UserHomeController::class, 'PasswordForgot'])->name('password_forgot');

//New-Password Page
Route::get('user/New-Password/{token?}', [UserHomeController::class, 'newpassword'])->name('newpassword');
Route::post('user/New-Password', [UserHomeController::class, 'newpasswordsubmit'])->name('newpasswordsubmit');
Route::get('user/home', [UserHomeController::class, 'index'])->name('userhome');
Route::get('user/today-jobs', [UserHomeController::class, 'todayJob'])->name('userTodayJob');
Route::get('user/logout', [UserLoginController::class, 'logout'])->name('userlogout');


Route::prefix('user')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/userprofile', [UserHomeController::class, 'getProfile'])->name('user-detail');
    Route::get('/edit', [UserHomeController::class, 'EditProfile'])->name('EditProfile');
    Route::post('/update', [UserHomeController::class, 'updateProfile'])->name('update');
    Route::any('/changePassword', [UserHomeController::class, 'changePassword'])->name('userchangepassword');
});

Route::prefix('user')->name('user-job.')->middleware('auth')->group(function () {
    Route::any('user-job/', [UserJobController::class,'index'])->name('index');
    Route::get('user-job/create/', [UserJobController::class, 'create'])->name('create');
    Route::post('user-job/store', [UserJobController::class, 'store'])->name('store');
    Route::get('user-job/edit/{id?}', [UserJobController::class, 'edit'])->name('edit');
    Route::post('user-job/update/{id?}', [UserJobController::class, 'update'])->name('update');
    Route::get('user-job/appliedJob/{id?}', [UserJobController::class, 'appliedJob'])->name('appliedJob');
    Route::delete('user-job/delete', [UserJobController::class, 'delete'])->name('destroy');
    Route::get('user-job/get-cities/{state_id}', [UserJobController::class, 'getCities']);

});

Route::prefix('user')->name('applied-job.')->middleware('auth')->group(function () {
    Route::any('applied-job/', [AppliedJobController::class,'index'])->name('index');
    Route::get('applied-job/create/', [AppliedJobController::class, 'create'])->name('create');
    Route::post('applied-job/store', [AppliedJobController::class, 'store'])->name('store');
    Route::get('applied-job/edit/{id?}', [AppliedJobController::class, 'edit'])->name('edit');  
    Route::post('applied-job/update/{id?}', [AppliedJobController::class, 'update'])->name('update');
    Route::delete('applied-job/delete', [AppliedJobController::class, 'delete'])->name('destroy');
    Route::get('applied-job/get-cities/{state_id}', [AppliedJobController::class, 'getCities']);


});
Route::prefix('user')->name('bucket.')->middleware('auth')->group(function () {
    Route::post('/add-member', [BucketController::class, 'addMember'])->name('addMember');
    Route::get('/bucketList', [BucketController::class, 'bucketList'])->name('bucketList');
    Route::delete('bucket/delete', [BucketController::class, 'deleteBucket'])->name('deleteBucket');
    Route::post('bucket/clear', [BucketController::class, 'clearBucket'])->name('clearBucket');
    Route::get('bucket/export-candidate', [BucketController::class, 'exportCandidate'])->name('exportCandidate');

});



/*=============================front route===============================*/
Route::any('/', [FrontController::class, 'index'])->name('FrontIndex');
Route::get('/about-us', [FrontController::class, 'about'])->name('FrontAboutus');
Route::get('/contact-us', [FrontController::class, 'contact'])->name('FrontContact');
Route::any('/search-job', [FrontController::class, 'SearchJob'])->name('FrontSearchJob');
Route::get('/job-detail/{id?}', [FrontController::class, 'jobDetail'])->name('FrontJobDetail');

Route::get('/apply-for-job/{id?}', [FrontController::class, 'applyForJob'])->name('FrontapplyForJob');
Route::get('/apply-forJob', [FrontController::class, 'directapplyForJob'])->name('FrontDirectapply');

Route::post('/submitCV/', [FrontController::class, 'submitCV'])->name('submitCV');
Route::get('/get-cities/{state_id}', [FrontController::class, 'getCities'])->name('FrontgetCities');
Route::get('/service/{id?}', [FrontController::class, 'service'])->name('FrontService');
Route::post('/contact-us-submit', [ContactusController::class, 'contactstore'])->name('FrontContactstore');
Route::get('/thank-you', [FrontController::class, 'thankyou'])->name('thankyou');
Route::get('/contactus-thank-you', [ContactusController::class, 'contactusthankyou'])->name('contactusthankyou');
