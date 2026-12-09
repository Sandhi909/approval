<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RevocationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ApprovalRequestController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentArchiveController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrinterProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrPrintController;
use App\Http\Controllers\QrTemplateController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::get('/verify/{token}', [VerificationController::class, 'show'])
    ->middleware('throttle:90,1')
    ->name('verification.show');
Route::get('/v/{token}', [VerificationController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{6,64}')
    ->middleware('throttle:90,1')
    ->name('verification.short');
Route::get('/verify/{token}/qr.png', [VerificationController::class, 'qr'])
    ->middleware('throttle:30,1')
    ->name('verification.qr');
Route::get('/verify/{token}/qr/download/{format}', [VerificationController::class, 'qrDownload'])
    ->whereIn('format', ['png', 'jpg'])
    ->middleware('throttle:30,1')
    ->name('verification.qr.download');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAll'])->name('notifications.read-all');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/requests', [ApprovalRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [ApprovalRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ApprovalRequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{approvalRequest}', [ApprovalRequestController::class, 'show'])->name('requests.show');
    Route::get('/requests/{approvalRequest}/cetak-qr', [QrPrintController::class, 'edit'])->name('requests.print-qr');
    Route::get('/requests/{approvalRequest}/cetak-qr/pdf', [QrPrintController::class, 'pdf'])->name('requests.print-qr.pdf');
    Route::get('/requests/{approvalRequest}/edit', [ApprovalRequestController::class, 'edit'])->name('requests.edit');
    Route::put('/requests/{approvalRequest}', [ApprovalRequestController::class, 'update'])->name('requests.update');
    Route::post('/requests/{approvalRequest}/submit', [ApprovalRequestController::class, 'submit'])->name('requests.submit');
    Route::post('/requests/{approvalRequest}/cancel', [ApprovalRequestController::class, 'cancel'])->name('requests.cancel');
    Route::get('/requests/{approvalRequest}/attachments/{attachment}', [ApprovalRequestController::class, 'attachment'])->name('requests.attachments.show');
    Route::delete('/requests/{approvalRequest}/attachments/{attachment}', [ApprovalRequestController::class, 'deleteAttachment'])->name('requests.attachments.destroy');

    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals/{approvalRequest}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approvals/{approvalRequest}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');

    Route::get('/approved-documents', [DocumentArchiveController::class, 'approved'])->name('documents.approved');
    Route::get('/rejected-documents', [DocumentArchiveController::class, 'rejected'])->name('documents.rejected');

    // QR Template Management
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('qr-templates', QrTemplateController::class)->except(['show']);
        Route::post('qr-templates/{qrTemplate}/activate', [QrTemplateController::class, 'setActive'])->name('qr-templates.activate');
        Route::post('qr-templates/{qrTemplate}/positions', [QrTemplateController::class, 'updatePositions'])->name('qr-templates.update-positions');
        Route::get('qr-templates/{qrTemplate}/preview', [QrTemplateController::class, 'preview'])->name('qr-templates.preview');

        // Printer Profile Management
        Route::resource('printer-profiles', PrinterProfileController::class)->except(['show']);
        Route::post('printer-profiles/{printerProfile}/set-default', [PrinterProfileController::class, 'setDefault'])->name('printer-profiles.set-default');
        Route::get('printer-profiles/{printerProfile}/test-print', [PrinterProfileController::class, 'testPrint'])->name('printer-profiles.test-print');
        Route::get('printer-profiles/{printerProfile}/test-pdf', [PrinterProfileController::class, 'generateTestPdf'])->name('printer-profiles.test-pdf');
        Route::get('printer-profiles/{printerProfile}/calibration-pdf', [PrinterProfileController::class, 'generateCalibrationPdf'])->name('printer-profiles.calibration-pdf');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');

        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
        Route::post('/organization/departments', [OrganizationController::class, 'storeDepartment'])->name('organization.departments.store');
        Route::put('/organization/departments/{department}', [OrganizationController::class, 'updateDepartment'])->name('organization.departments.update');
        Route::post('/organization/departments/{department}/toggle', [OrganizationController::class, 'toggleDepartment'])->name('organization.departments.toggle');
        Route::post('/organization/positions', [OrganizationController::class, 'storePosition'])->name('organization.positions.store');
        Route::put('/organization/positions/{position}', [OrganizationController::class, 'updatePosition'])->name('organization.positions.update');
        Route::post('/organization/positions/{position}/toggle', [OrganizationController::class, 'togglePosition'])->name('organization.positions.toggle');

        Route::post('/requests/{approvalRequest}/revoke', [RevocationController::class, 'store'])->name('requests.revoke');
    });
});
