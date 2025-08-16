<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipFeeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Member registration and management
    Route::resource('members', MemberController::class);
    
    // Membership fees
    Route::resource('membership-fees', MembershipFeeController::class);
    
    // Announcements - accessible to all, creation restricted by gates
    Route::resource('announcements', \App\Http\Controllers\AnnouncementController::class);
    
    // Events - accessible to all, creation restricted by gates
    Route::resource('events', \App\Http\Controllers\EventController::class);
    
    // Notifications - user specific
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Financial Reports - restricted by gates
    Route::resource('financial-reports', \App\Http\Controllers\FinancialReportController::class);
    Route::get('/financial-reports-generate', [\App\Http\Controllers\FinancialReportController::class, 'generateMonthlyReport'])->name('financial-reports.generate');
    
    // Mail Center - admin only
    Route::get('/mails', [\App\Http\Controllers\MailController::class, 'index'])->name('mails.index');
    Route::get('/mails/compose', [\App\Http\Controllers\MailController::class, 'compose'])->name('mails.compose');
    Route::post('/mails/send', [\App\Http\Controllers\MailController::class, 'send'])->name('mails.send');
    
    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/members', [AdminController::class, 'members'])->name('members');
        Route::get('/members/export', [AdminController::class, 'exportMembers'])->name('export-members');
        Route::get('/payments/export', [AdminController::class, 'exportPayments'])->name('export-payments');
        Route::post('/members/bulk-status-update', [AdminController::class, 'bulkStatusUpdate'])->name('bulk-status-update');
        Route::post('/members/bulk-email', [AdminController::class, 'bulkEmail'])->name('bulk-email');
        Route::get('/fees', [AdminController::class, 'fees'])->name('fees');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        
        // Member approval routes
        Route::get('/members/pending', [\App\Http\Controllers\Admin\MemberApprovalController::class, 'index'])->name('members.pending');
        Route::get('/members/pending/{member}', [\App\Http\Controllers\Admin\MemberApprovalController::class, 'show'])->name('members.show');
        Route::patch('/members/pending/{member}/approve', [\App\Http\Controllers\Admin\MemberApprovalController::class, 'approve'])->name('members.approve');
        Route::patch('/members/pending/{member}/reject', [\App\Http\Controllers\Admin\MemberApprovalController::class, 'reject'])->name('members.reject');
    });
});

require __DIR__.'/auth.php';
