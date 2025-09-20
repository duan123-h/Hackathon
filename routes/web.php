<?php

use App\Http\Controllers\Admin\AdminAuthorController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminEpisodeController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminSliderController;
use App\Http\Controllers\Admin\AdminPublisherController;
use App\Http\Controllers\Admin\AdminLanguageController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\UpdatedataaiController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\SearchDocumentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\FavoriteDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PurchasehistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Models\Movie;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::get('/movie/{alias}/{id}',[MovieController::class,'detail']);
// Route::get('/episode/{alias}/{id}',[MovieController::class,'episode']);
// Route::get('/api/episode/{id}',[MovieController::class,'stream']);
Route::get('',[HomeController::class,'index']);
//admin
Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'checklogin']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::group(['prefix'=>'admin','middleware'=>'adminauth'],function(){
    Route::get('/menu/isactive/{menu}',[AdminMenuController::class,'isactive']);
    Route::get('/slider/isactive/{slider}',[AdminSliderController::class,'isactive']);
    Route::get('/document/isactive/{document}',[AdminDocumentController::class,'isactive']);
    Route::get('/document/pending/',[AdminDocumentController::class,'indexapproved']);
    Route::get('/document/preview/{document}',[AdminDocumentController::class,'preview']);
    Route::get('/document/approve/{document}',[AdminDocumentController::class,'approve']);
    Route::get('/document/reject/{document}',[AdminDocumentController::class,'reject']);
    Route::resources([
        'author'=>AdminAuthorController::class,
        'category'=>AdminCategoryController::class,
        'publisher'=>AdminPublisherController::class,
        'menu'=>AdminMenuController::class,
        'blog'=>AdminBlogController::class,
        'slider'=>AdminSliderController::class,
        'language'=>AdminLanguageController::class,
        'document'=>AdminDocumentController::class,
        'user'=> AdminUserController::class,
        'updatedataai'=> UpdatedataaiController::class,
        'contact'=> AdminContactController::class
    ]);
});
Route::get('/',[HomeController::class,'index']);
Route::get('/login',[AuthController::class,'login'])->name("login");
Route::post('/login',[AuthController::class,'checklogin']);
Route::get('/logout',[AuthController::class,'logout'])->name("logout");
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register', [AuthController::class, 'handleRegister'])->name('auth.register.post');
Route::get('/updateaccount',[ProfileController::class,'updateaccount'])->middleware('userauth');
Route::post('/update-avatar', [ProfileController::class, 'updateAvatar'])->middleware('userauth')->name('update.avatar');
Route::post('/updateaccount', [ProfileController::class, 'update'])->middleware('userauth')->name('profile.update');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
// Route::get('/register',[AuthController::class,'index']);
Route::post('/document/comment',[DocumentController::class,'comment'])->middleware('userauth');
Route::post('/document/delete-preview', [DocumentController::class, 'deletePreview'])->name('document.deletePreview');
Route::get('/document/preview/{document}', [DocumentController::class, 'preview']);
Route::get('/document/mydocument/',[DocumentController::class,'mydocument'])->middleware('userauth');
Route::get('/document/uploaddocument/',[DocumentController::class,'create'])->middleware('userauth');
Route::get('/document/download/{document}', [DocumentController::class, 'download'])->middleware('userauth')->name('document.download');
Route::post('/document/store',[DocumentController::class,'store'])->middleware('userauth');
Route::get('/document/DocumentPurchase/{document}', [DocumentController::class, 'DocumentPurchase'])->middleware('userauth');
Route::get('/document/{alias}/{document}',[DocumentController::class,'detail']);
Route::resource('favoritedocument', FavoriteDocumentController::class)->middleware('userauth');
Route::get('/about/',[AboutController::class,'index']);
Route::get('/contact/',[ContactController::class,'index']);
Route::post('/contact/store',[ContactController::class,'store']);
// Route::get('/document/{slug}/{id}', [DocumentController::class, 'show'])->name('document.show');
Route::post('/document/viewed/{id}', [DocumentController::class, 'increaseView'])->name('document.viewed');
Route::get('/SearchDocument', [SearchDocumentController::class, 'search'])->name('SearchDocument');
Route::resource('purchasehistory', PurchasehistoryController::class)->middleware('userauth');



