<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminTagController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\ReviewerController;
use App\Http\Controllers\WriterController;


Route::get('/', [PagesController::class, 'showWelcome'])->name('welcome');

Route::get('/articles', [PagesController::class, 'showArticles'])->name('articles');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/articoli', [ArticleController::class, 'index'])->name('articoli.index');

Route::get('/contattaci', [ContactController::class, 'showContacts'])->name('contacts');
Route::post('/contattaci', [ContactController::class, 'contactsSend'])->name('contacts.send');

Route::view('/lavora-con-noi', 'job-apply')->name('job.apply.form');
Route::post('/lavora-con-noi', [JobApplicationController::class, 'store'])->name('job.apply');

Route::get('/chisiamo', [PagesController::class, 'chiSiamo'])->name('chi_siamo');

Route::get('/guidaphp/{id}', [PagesController::class, 'giudaPhp'])->name('guidaphp');

Route::get('/alessandro/{id}', [PagesController::class, 'alessandro'])->name('alessandro');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/articoli/crea', [ArticleController::class, 'create'])->name('articoli.create');
    Route::post('/articoli', [ArticleController::class, 'store'])->name('articoli.store');
    Route::get('/articoli/{id}/modifica', [ArticleController::class, 'edit'])->name('articoli.edit');
    Route::put('/articoli/{id}', [ArticleController::class, 'update'])->name('articoli.update');
    Route::delete('/articoli/{id}', [ArticleController::class, 'destroy'])->name('articoli.destroy');
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
    Route::post('/admin/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');
    Route::post('/admin/fact-check/{id}', [AdminController::class, 'toggleFactCheck'])->name('admin.factcheck');
    Route::post('/admin/resolve-report/{id}', [AdminController::class, 'resolveReport'])->name('admin.resolve');
    Route::post('/admin/job-applications/{id}/role', [AdminController::class, 'assignJobRole'])->name('admin.job-applications.assign-role');
    Route::delete('/admin/job-applications/{id}', [AdminController::class, 'rejectJobApplication'])->name('admin.job-applications.reject');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/admin/categories/{id}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::post('/admin/tags', [AdminTagController::class, 'store'])->name('admin.tags.store');
    Route::put('/admin/tags/{id}', [AdminTagController::class, 'update'])->name('admin.tags.update');
    Route::delete('/admin/tags/{id}', [AdminTagController::class, 'destroy'])->name('admin.tags.destroy');
    Route::get('/reviewer', [ReviewerController::class, 'dashboard'])->name('reviewer.dashboard');
    Route::get('/writer', [WriterController::class, 'dashboard'])->name('writer.dashboard');
});


Route::get('/articoli/{id}', [ArticleController::class, 'show'])->name('articoli.show');