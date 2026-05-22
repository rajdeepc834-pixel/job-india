<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AIController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/signin',[UserController::class,'signin']);
Route::post('/register', [UserController::class, 'register']);

Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->middleware(['auth', 'role:user']);

Route::get('/recruiter/dashboard',[UserController::class,'recruiterdashboard'])->middleware(['auth', 'role:recruiter']);
// LOGIN PAGE
Route::view('/login', 'login');

// LOGIN SUBMIT
Route::post('/loginsubmit', [UserController::class, 'login']);
Route::get('/logout', [UserController::class, 'logout']);
Route::get('/myresumes',[UserController::class,'myResumes'])->middleware(['auth','role:user']);
Route::post('/upload-resume',[UserController::class,'uploadResume']);
Route::delete('/resume/{id}', [ResumeController::class, 'deleteResume'])
->middleware(['auth','role:user']);
Route::get('/post-job', [UserController::class, 'showJobForm'])
->middleware(['auth','role:recruiter']);
Route::post('/post-job', [UserController::class, 'storeJob'])
->middleware(['auth','role:recruiter']);
Route::get('/jobs',[UserController::class,'jobs']);
Route::post('/apply-job', [UserController::class, 'applyJob'])->middleware('auth');
Route::get('/applicant', [UserController::class, 'showApplicants']);
Route::post('/applicant/accept/{id}', [UserController::class, 'acceptApplicant']);
Route::post('/applicant/reject/{id}', [UserController::class, 'rejectApplicant']);
Route::get('/matches', [UserController::class, 'matches'])->middleware('auth');
Route::post('/round1/pass/{id}', [UserController::class,'passRound1']);
Route::post('/round1/fail/{id}', [UserController::class,'failRound1']);

Route::post('/round2/pass/{id}', [UserController::class,'passRound2']);
Route::post('/round2/fail/{id}', [UserController::class,'failRound2']);
Route::post('/applicant/meeting/{id}', [UserController::class, 'addMeetingLink']);
// Route::get('/mock-interview', function () {
//     return view('mock-form');
// });

// Route::post('/mock-interview', [AIController::class, 'mockInterview']);
Route::get('/mock-interview', [UserController::class, 'mockInterview']);
Route::post('/mock-interview/upload', [UserController::class, 'processMockInterview']);
Route::post('/mock-interview/chat', [UserController::class, 'chatAI']);
Route::get('/dashboard', [UserController::class, 'dashboard']) ->middleware(['auth', 'role:user']);