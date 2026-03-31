<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\DisasterCategoryController;
use App\Http\Controllers\Api\DisasterNewsController;
use App\Http\Controllers\Api\DisasterReportController;
use App\Http\Controllers\Api\EarlyWarningController;
use App\Http\Controllers\Api\FieldAssignmentController;
use App\Http\Controllers\Api\ImportantNumberController;
use App\Http\Controllers\Api\SakuBookController;
use App\Http\Controllers\Api\SubdistrictController;
use App\Http\Controllers\Api\VillageController;
use App\Http\Controllers\Api\DisasterIdentificationController;
use App\Http\Controllers\Api\LogisticsItemController;
use App\Http\Controllers\Api\LogisticTransactionController;
use App\Http\Controllers\Api\PostDisasterReportController;
use App\Http\Controllers\Api\PostDisasterSectorController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\DamageIndicatorController;
use App\Http\Controllers\Api\PostDisasterDamageDetailController;
use App\Http\Controllers\Api\PostDisasterAssessmentController;
use App\Http\Controllers\Api\OtpController;

use App\Models\ImportantNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// OTP Routes (WhatsApp Verification via WAHA) - Require authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/otp/send', [OtpController::class, 'sendOtp']);
    Route::post('/otp/verify', [OtpController::class, 'verifyOtp']);
    Route::get('/otp/check-number', [OtpController::class, 'checkNumber']);
    Route::get('/otp/check-waha-status', [OtpController::class, 'checkWahaStatus']);
});

// Admin/Support routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/otp/set-static', [OtpController::class, 'setStaticOtp']); // Set custom static OTP
    Route::get('/otp/get-otp', [OtpController::class, 'getOtp']); // Get OTP for user (emergency support)
});

// Auth Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register/user', [AuthController::class, 'userRegister']);
Route::post('/register/admin', [AuthController::class, 'adminRegister']);
Route::post('/register/tim', [AuthController::class, 'timRegister']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/userUpdate', [AuthController::class, 'updateUser'])->middleware('auth:sanctum');
Route::post('/update-fcm', [AuthController::class, 'updateFcmId'])->middleware('auth:sanctum');
Route::patch('/update-latlong', [AuthController::class, 'updateLatLong'])->middleware('auth:sanctum');
Route::get('/users/leader', [AuthController::class, 'getUserByLeader'])->middleware('auth:sanctum');
Route::get('/users/member', [AuthController::class, 'getUserByMember'])->middleware('auth:sanctum');
Route::delete('/user', [AuthController::class, 'deleteUser'])->middleware('auth:sanctum');

//Subdistrict
Route::apiResource('/subdistrict', SubdistrictController::class);
Route::apiResource('/villages', VillageController::class)->names('api.villages');
//Banner
Route::apiResource('/banners', BannerController::class)->names('api.banners')->middleware('auth:sanctum');
//Saku Book
Route::get('/saku-book', [SakuBookController::class, 'getSakuBookByUser'])->middleware('auth:sanctum');
//important number
Route::apiResource('/contacts', ImportantNumberController::class)->middleware('auth:sanctum');
//Disaster Category
Route::apiResource('/categories', DisasterCategoryController::class)->middleware('auth:sanctum');
//Disaster News
Route::get('/disaster-news/latest', [DisasterNewsController::class, 'getLatestNews'])->middleware('auth:sanctum');
Route::get('/disaster-news/all', [DisasterNewsController::class, 'getAllNews'])->middleware('auth:sanctum');
//Early Waring
Route::get('/early-warning/latest', [EarlyWarningController::class, 'getLatestWarning'])->middleware('auth:sanctum');
Route::get('/early-warning/all', [EarlyWarningController::class, 'getAllWarning'])->middleware('auth:sanctum');

///NEW UPDATE API ROUTES BELOW
//Disaster Report
Route::middleware('auth:sanctum')->group(function () {
    // Routes for user role (already present)
    Route::post('/disaster-report', [DisasterReportController::class, 'createReport']);
    Route::get('/disaster-report/history', [DisasterReportController::class, 'reportHistory']);
    Route::get('/disaster-report/detail/{reportId}', [DisasterReportController::class, 'reportDetail']);
    Route::get('/disaster-report/status/{reportId}', [DisasterReportController::class, 'checkReportStatus']);

    // Get all disaster reports (admin & tim)
    Route::get('/disaster-reports/all', [DisasterReportController::class, 'getAllDisasterReports']);

    // Routes for tim role
    Route::post('/tim/disaster-report', [DisasterReportController::class, 'createReportByTim']);
    Route::match(['put', 'post'], '/tim/disaster-report/{reportId}', [DisasterReportController::class, 'updateDisasterReportByTim']);
    Route::delete('/tim/disaster-report/{reportId}', [DisasterReportController::class, 'deleteDisasterReportByTim']);

    // Routes for admin role
    Route::post('/admin/disaster-report', [DisasterReportController::class, 'createReportByAdmin']);
    Route::match(['put', 'post'], '/admin/disaster-report/{reportId}', [DisasterReportController::class, 'updateDisasterReportByAdmin']);
    Route::delete('/admin/disaster-report/{reportId}', [DisasterReportController::class, 'deleteDisasterReportByAdmin']);
    Route::get('admin/reports/sent', [DisasterReportController::class, 'getReportsBySentStatus']);
    Route::get('admin/reports/in-progress', [DisasterReportController::class, 'getReportsByProgressStatus']);
    Route::get('admin/reports/finish', [DisasterReportController::class, 'getReportsByStatus']);
    Route::get('admin/reports/accepted', [DisasterReportController::class, 'getReportsByAcceptedStatus']);
    Route::put('admin/reports/{reportId}/status', [DisasterReportController::class, 'updateReportStatus']);
    Route::get('/disaster-report/detail-admin/{reportId}', [DisasterReportController::class, 'reportDetailAdmin']);

});

//Field Assignment
Route::middleware('auth:sanctum')->group(function () {
    // FOR ADMIN ROLE
    Route::get('/field-assignments', [FieldAssignmentController::class, 'index']); // Get all field assignments
    Route::post('/field-assignments', [FieldAssignmentController::class, 'store']); // Create new field assignment
    Route::get('/field-assignments/{id}', [FieldAssignmentController::class, 'show']); // Get field assignment details by ID
    Route::patch('/field-assignments/{id}', [FieldAssignmentController::class, 'updateForAdmin']);
    Route::delete('/field-assignments/{id}', [FieldAssignmentController::class, 'destroy']);

    // FOR TEAM ROLE
    Route::get('/field-assignments/team/process', [FieldAssignmentController::class, 'getByTeam']); // Get field assignments by logged-in user as team member/leader
    Route::get('/field-assignments/team/history', [FieldAssignmentController::class, 'getHistory']); // Get history of finished assignments by logged-in user
    Route::put('/field-assignments/{id}', [FieldAssignmentController::class, 'update']); // Update status and description of assignment
    Route::get('field-assignments/statistics', [FieldAssignmentController::class, 'getStatistics']);
});

//Disaster Identifications (Tim & Admin)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/identifications', [DisasterIdentificationController::class, 'index']);
    Route::get('/identifications/{id}', [DisasterIdentificationController::class, 'show']);
    Route::post('/identifications', [DisasterIdentificationController::class, 'store']);
    Route::put('/identifications/{id}', [DisasterIdentificationController::class, 'update']);
    Route::delete('/identifications/{id}', [DisasterIdentificationController::class, 'destroy']);
});

//Para Korban Bencana (Tim & Admin) - Korban Bencana per KK
Route::middleware('auth:sanctum')->group(function () {
    // Get all victims for an identification
    Route::get('/identifications/{identificationId}/victims', [App\Http\Controllers\Api\DisasterVictimController::class, 'index']);

    // Create new victim for an identification
    Route::post('/identifications/{identificationId}/victims', [App\Http\Controllers\Api\DisasterVictimController::class, 'store']);

    // Get single victim detail
    Route::get('/victims/{victimId}', [App\Http\Controllers\Api\DisasterVictimController::class, 'show']);

    // Update victim
    Route::put('/victims/{victimId}', [App\Http\Controllers\Api\DisasterVictimController::class, 'update']);

    // Delete victim
    Route::delete('/victims/{victimId}', [App\Http\Controllers\Api\DisasterVictimController::class, 'destroy']);
});

//Logistics Items (Admin can CRUD, Tim & Admin can view)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logistics/items', [LogisticsItemController::class, 'index']);
    Route::get('/logistics/items/{id}', [LogisticsItemController::class, 'show']);
    Route::get('/logistics/items/{id}/transactions', [LogisticsItemController::class, 'transactions']);
    Route::post('/logistics/items', [LogisticsItemController::class, 'store']); // Admin only
    Route::put('/logistics/items/{id}', [LogisticsItemController::class, 'update']); // Admin only
    Route::delete('/logistics/items/{id}', [LogisticsItemController::class, 'destroy']); // Admin only
});

//Logistic Transactions (Admin & Tim can create, update, delete)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logistics/transactions', [LogisticTransactionController::class, 'index']);
    Route::get('/logistics/transactions/{id}', [LogisticTransactionController::class, 'show']);
    Route::post('/logistics/transactions', [LogisticTransactionController::class, 'store']);
    Route::put('/logistics/transactions/{id}', [LogisticTransactionController::class, 'update']);
    Route::delete('/logistics/transactions/{id}', [LogisticTransactionController::class, 'destroy']);
});

//Post Disaster Reports (Tim & Admin)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/post-disaster-reports', [PostDisasterReportController::class, 'index']);
    Route::get('/post-disaster-reports/without-assessments', [PostDisasterReportController::class, 'withoutAssessments']);
    Route::get('/post-disaster-reports/{id}', [PostDisasterReportController::class, 'show']);
    Route::post('/post-disaster-reports', [PostDisasterReportController::class, 'store']);
    Route::put('/post-disaster-reports/{id}', [PostDisasterReportController::class, 'update']);
    Route::delete('/post-disaster-reports/{id}', [PostDisasterReportController::class, 'destroy']);
});

//Dependent Dropdowns for Post Disaster (Sectors, Subsectors, Facilities, Infrastructures)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/sectors', [PostDisasterSectorController::class, 'sectors']);
    Route::get('/sectors/{id}/subsectors', [PostDisasterSectorController::class, 'subsectors']);
    Route::get('/subsectors/{id}/facilities', [PostDisasterSectorController::class, 'facilities']);
    Route::get('/facilities/{id}/infrastructures', [PostDisasterSectorController::class, 'infrastructures']);
});

//Admin Dashboard Metrics
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/metrics', [AdminDashboardController::class, 'metrics']); // Admin only
});

//Damage Indicators (Tim & Admin - Read Only)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/damage-indicators', [DamageIndicatorController::class, 'index']);
    Route::get('/damage-indicators/grouped/by-sector', [DamageIndicatorController::class, 'getBySectorGrouped']);
    Route::get('/damage-indicators/{indicatorId}/sub-indicators', [DamageIndicatorController::class, 'getSubIndicators']);
    Route::get('/damage-indicators/{id}', [DamageIndicatorController::class, 'show']);
});

//Post Disaster Damage Details (Tim & Admin - CRUD)
Route::middleware('auth:sanctum')->group(function () {
    // Get all damage details for a report
    Route::get('/post-disaster-reports/{reportId}/damage-details', [PostDisasterDamageDetailController::class, 'index']);

    // Create new damage detail for a report
    Route::post('/post-disaster-reports/{reportId}/damage-details', [PostDisasterDamageDetailController::class, 'store']);

    // Get single damage detail
    Route::get('/damage-details/{id}', [PostDisasterDamageDetailController::class, 'show']);

    // Update damage detail
    Route::put('/damage-details/{id}', [PostDisasterDamageDetailController::class, 'update']);

    // Delete damage detail
    Route::delete('/damage-details/{id}', [PostDisasterDamageDetailController::class, 'destroy']);
});

//Post Disaster Assessments (Tim & Admin - CRUD)
Route::middleware('auth:sanctum')->group(function () {
    // Get assessment form structure with indicators and sub-indicators
    // GET /api/post-disaster-reports/{id}/assessment-form
    Route::get('/post-disaster-reports/{id}/assessment-form', [PostDisasterAssessmentController::class, 'assessmentForm']);

    // Get list or detailed assessments (by report_id query param)
    // GET /api/post-disaster-assessments (list all)
    // GET /api/post-disaster-assessments?report_id=1 (detail by report)
    Route::get('/post-disaster-assessments', [PostDisasterAssessmentController::class, 'index']);

    // Get all assessments by report ID
    // GET /api/post-disaster-assessments/{reportId}
    // Parameter: reportId is the post_disaster_report_id (NOT assessment_id)
    Route::get('/post-disaster-assessments/{reportId}', [PostDisasterAssessmentController::class, 'show']);

    // Bulk store/update assessments for a report
    // POST /api/post-disaster-assessments
    Route::post('/post-disaster-assessments', [PostDisasterAssessmentController::class, 'store']);

    // Update single assessment
    // PUT /api/post-disaster-assessments/{id}
    Route::put('/post-disaster-assessments/{postDisasterAssessment}', [PostDisasterAssessmentController::class, 'update']);

    // Delete all assessments for a report
    // DELETE /api/post-disaster-assessments/{reportId}
    // Parameter: reportId is the post_disaster_report_id (NOT assessment_id)
    // This will delete ALL assessments related to the specified report
    Route::delete('/post-disaster-assessments/{reportId}', [PostDisasterAssessmentController::class, 'destroy']);
});
