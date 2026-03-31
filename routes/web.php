<?php

use App\Http\Controllers\BannerController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisasterCategoryController;
use App\Http\Controllers\DisasterNewsController;
use App\Http\Controllers\DisasterReportController;
use App\Http\Controllers\DisasterReportExportController;
use App\Http\Controllers\EarlyWarningController;
use App\Http\Controllers\FieldAssignmentController;
use App\Http\Controllers\ImportantNumberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SakuBookController;
use App\Http\Controllers\SubdistrictController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VillageController;
use App\Http\Controllers\ExportControllers\DisasterIdentificationExportController;
use App\Http\Controllers\ExportControllers\LogisticsItemExportController;
use App\Http\Controllers\ExportControllers\PostDisasterReportExportController;
use App\Http\Controllers\ExportControllers\PostDisasterAssessmentExportController;
use App\Http\Controllers\ExportControllers\LogisticTransactionExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   return redirect('/admin');
});

// Disaster Report Export Routes
Route::middleware(['auth'])->prefix('disaster-reports/export')->name('disaster-reports.export.')->group(function () {
    Route::get('/excel', [DisasterReportExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [DisasterReportExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [DisasterReportExportController::class, 'exportWord'])->name('word');
});

// Disaster Identification Export Routes
Route::middleware(['auth'])->prefix('identifications/export')->name('identifications.export.')->group(function () {
    Route::get('/excel', [DisasterIdentificationExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [DisasterIdentificationExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [DisasterIdentificationExportController::class, 'exportWord'])->name('word');
});

// Logistics Items Export Routes
Route::middleware(['auth'])->prefix('logistics-items/export')->name('logistics-items.export.')->group(function () {
    Route::get('/excel', [LogisticsItemExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [LogisticsItemExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [LogisticsItemExportController::class, 'exportWord'])->name('word');
});

// Post-Disaster Reports Export Routes
Route::middleware(['auth'])->prefix('post-disaster-reports/export')->name('post-disaster-reports.export.')->group(function () {
    Route::get('/excel', [PostDisasterReportExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [PostDisasterReportExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [PostDisasterReportExportController::class, 'exportWord'])->name('word');
});

// Post-Disaster Assessments Export Routes
Route::middleware(['auth'])->prefix('assessments/export')->name('export.assessments.')->group(function () {
    Route::get('/excel', [PostDisasterAssessmentExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [PostDisasterAssessmentExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [PostDisasterAssessmentExportController::class, 'exportWord'])->name('word');
});

// Logistic Transactions Export Routes
Route::middleware(['auth'])->prefix('logistic-transactions/export')->name('logistic-transactions.export.')->group(function () {
    Route::get('/excel', [LogisticTransactionExportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [LogisticTransactionExportController::class, 'exportPdf'])->name('pdf');
    Route::get('/word', [LogisticTransactionExportController::class, 'exportWord'])->name('word');
});

// Route::get('/', function () {
//     return view('pages.auth.auth-login', ['type_menu' => '']);
// })->middleware('guest');

// Route::middleware(['auth'])->group(function () {
//     Route::get('home', [DashboardController::class, 'index'])->name('home');

//     Route::get('dashboard', [DashboardController::class, 'index'])->name('app.dashboard');
//     Route::resource('user', UserController::class);
//     Route::get('subdistricts/{subdistrict}/villages', [SubdistrictController::class, 'getVillages'])->name('subdistrict.villages');
//     Route::resource('subdistricts', SubdistrictController::class);
//     Route::resource('villages', VillageController::class);
//     Route::resource('banners', BannerController::class);
//     Route::resource('important-number', ImportantNumberController::class);
//     Route::resource('disaster-news', DisasterNewsController::class);
//     Route::resource('saku-book', SakuBookController::class);
//     Route::resource('disaster-categories', DisasterCategoryController::class);
//     Route::resource('early-warning', EarlyWarningController::class);
//     Route::resource('disaster-reports', DisasterReportController::class);
//     Route::resource('field-assignments', FieldAssignmentController::class);
//     Route::resource('profile', ProfileController::class);
//     Route::resource('company-profiles', CompanyProfileController::class);
// });
