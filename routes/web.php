<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TreatmentController;

Auth::routes();

Route::group(['middleware' => 'auth'], function(){
    // Going to dashboard check whether user verified or not
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    // verify user by admin control
    Route::get('/verify-user/{id}', [HomeController::class, 'verifyUser'])->name('verify.user');
    // automatic client number
    Route::get('/patient', [PatientController::class, 'latest'])->name('latest');
    // inserting patient to db
    Route::post('/patient', [PatientController::class, 'store'])->name('patientRegister');
    // routing the inserted patient to patient-view
    Route::get('/patient-view/{client_no}', [PatientController::class, 'patshow']);
    // redirect back if user return to patient history
    Route::get('/patient-view/{client_treatment_no}', [TreatmentController::class, 'redirectTreatment'])->name('patient-view');
    // edit patient
    Route::put('/patient-view/{client_no}', [PatientController::class, 'editPerson'])->name('edit.patient');
    // inserting treament to db
    Route::post('/patient-view/{client_no}', [TreatmentController::class, 'store'])->name('treatmentReg');
    // Edit Treatment View
    Route::get('/edit-treatment/{treatment_id}', [TreatmentController::class, 'viewTreatment'])->name('edit-treatment');
    // Edit Treatment
    Route::put('/edit-treatment/{treatment_id}', [TreatmentController::class, 'editTreatment'])->name('edit.treatment');
    // Showing Record
    Route::match(['get', 'post'], '/record', [PatientController::class, 'search'])->name('search');
    // going to report
    Route::match(['get', 'post'], '/report', [ReportController::class, 'show'])->name('dateSearch');
    // Insert Tally
    Route::post('/record-tally', [ReportController::class, 'insertTally'])->name('tally');
    // Insert Reactive
    Route::post('/record-reactive', [ReportController::class, 'insertReactive'])->name('reactive');
    // Export
    Route::get('/export-tally-csv', [ReportController::class, 'exportTallyToCSV'])->name('export.tally.csv');
    // Show Patient in the establishment
    Route::get('/establishment', [ReportController::class, 'viewPatient'])->name('viewPatient');
    // Group Routes
    Route::match(['get', 'post'], '/group', [HomeController::class, 'groupsearch'])->name('groupsearch');

});

Route::group(['middleware' => 'guest'], function(){
    Route::get('/', function () {
        return view('auth/login');
    })->middleware('redirect.if.authenticated');
});