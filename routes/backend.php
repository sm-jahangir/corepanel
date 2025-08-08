<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ModualController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginSecurityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| backend Routes
|--------------------------------------------------------------------------
|
| Here is where you can register backend routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "backend" middleware group. Now create something great!
|
*/


Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::post('/chart', [HomeController::class, 'chart'])->name('get.chart.data');

Route::get('notification', [HomeController::class, 'notification']);

Route::resource('roles', RoleController::class);
Route::resource('users', UserController::class);
Route::resource('permission', PermissionController::class);
Route::resource('modules', ModualController::class);



Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::post('/role/{id}', [RoleController::class, 'assignPermission'])->name('roles_permit');



Route::get('profile', [UserController::class, 'profile'])->name('profile');

Route::post('edit-profile', [UserController::class, 'editprofile'])->name('update.profile');







Route::get('setting/email-setting', [SettingController::class, 'getmail'])->name('settings.getmail');
Route::post('setting/email-settings_store', [SettingController::class, 'saveEmailSettings'])->name('settings.emails');

Route::get('setting/datetime', [SettingController::class, 'getdate'])->name('datetime');
Route::post('setting/datetime-settings_store', [SettingController::class, 'saveSystemSettings'])->name('settings.datetime');

Route::get('setting/logo', [SettingController::class, 'getlogo'])->name('getlogo');
Route::post('setting/logo_store', [SettingController::class, 'store'])->name('settings.logo');
Route::resource('settings', SettingController::class);

Route::get('test-mail', [SettingController::class, 'testMail'])->name('test.mail');
Route::post('test-mail', [SettingController::class, 'testSendMail'])->name('test.send.mail');




Route::get('language/change-language/{lang}', [LanguageController::class, 'changeLanquage'])->name('change.language');
Route::get('language/manage-language/{lang}', [LanguageController::class, 'manageLanguage'])->name('manage.language');
Route::post('language/store-language-data/{lang}', [LanguageController::class, 'storeLanguageData'])->name('store.language.data');
Route::get('language/create-language', [LanguageController::class, 'createLanguage'])->name('create.language');
Route::post('language/store-language', [LanguageController::class, 'storeLanguage'])->name('store.language');
Route::delete('language/lang/{lang}', [LanguageController::class, 'destroyLang'])->name('language.destroy');
Route::get('language', [LanguageController::class, 'index'])->name('language.index');








Route::group(['prefix' => '2fa'], function () {
    Route::get('/', [UserController::class, 'profile'])->name('2fa');
    Route::post('/generateSecret', [LoginSecurityController::class, 'generate2faSecret'])->name('generate2faSecret');
    Route::post('/enable2fa', [LoginSecurityController::class, 'enable2fa'])->name('enable2fa');
    Route::post('/disable2fa', [LoginSecurityController::class, 'disable2fa'])->name('disable2fa');

    // 2fa middleware
    Route::post('/2faVerify', function () {
        return redirect(URL()->previous());
    })->name('2faVerify');
});
