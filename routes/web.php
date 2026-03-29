<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImmunizationController;
use App\Http\Controllers\MaternalRecordController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SmsLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VitalSignController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Appointment routes
Route::middleware('auth')->group(function () {
    Route::get('appointments/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::get('appointments/available-slots', [AppointmentController::class, 'availableSlots'])->name('appointments.available-slots');
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    Route::resource('appointments', AppointmentController::class);
});

// Patient management routes
Route::middleware('auth')->group(function () {
    Route::resource('patients', PatientController::class);
    Route::post('patients/{patient}/immunizations', [ImmunizationController::class, 'store'])->name('patients.immunizations.store');
    Route::delete('patients/{patient}/immunizations/{immunization}', [ImmunizationController::class, 'destroy'])->name('patients.immunizations.destroy');
    Route::post('patients/{patient}/vital-signs', [VitalSignController::class, 'store'])->name('patients.vital-signs.store');
    Route::post('patients/{patient}/maternal-records', [MaternalRecordController::class, 'store'])->name('patients.maternal-records.store');
    Route::put('patients/{patient}/maternal-records/{maternalRecord}', [MaternalRecordController::class, 'update'])->name('patients.maternal-records.update');
});

// Medical Records routes
Route::middleware('auth')->group(function () {
    Route::get('medical-records', [MedicalRecordController::class, 'allRecords'])->name('medical-records.index');
    Route::get('patients/{patient}/records', [MedicalRecordController::class, 'index'])->name('records.index');
    Route::get('patients/{patient}/records/create', [MedicalRecordController::class, 'create'])->name('records.create');
    Route::post('patients/{patient}/records', [MedicalRecordController::class, 'store'])->name('records.store');
    Route::get('records/{record}', [MedicalRecordController::class, 'show'])->name('records.show');
    Route::get('records/{record}/edit', [MedicalRecordController::class, 'edit'])->name('records.edit');
    Route::put('records/{record}', [MedicalRecordController::class, 'update'])->name('records.update');
    Route::get('records/{record}/print', [MedicalRecordController::class, 'print'])->name('records.print');
});

// Analytics & Reports routes
Route::middleware('auth')->group(function () {
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/morbidity', [ReportController::class, 'morbidity'])->name('reports.morbidity');
    Route::get('reports/immunization', [ReportController::class, 'immunization'])->name('reports.immunization');
    Route::get('reports/maternal', [ReportController::class, 'maternal'])->name('reports.maternal');
    Route::get('reports/demographics', [ReportController::class, 'demographics'])->name('reports.demographics');
    Route::get('reports/appointment-summary', [ReportController::class, 'appointmentSummary'])->name('reports.appointment-summary');
    Route::get('reports/export/{type}', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
});

// SMS Log routes
Route::middleware('auth')->group(function () {
    Route::get('sms-logs', [SmsLogController::class, 'index'])->name('sms-logs.index');
    Route::get('sms-logs/{smsLog}', [SmsLogController::class, 'show'])->name('sms-logs.show');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
});

require __DIR__.'/auth.php';
