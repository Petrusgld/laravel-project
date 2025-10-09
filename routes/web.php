<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;

Route::get('/profile', [ProfilController::class, 'profile']);
Route::get('/kontak', [KontakController::class, 'kontak'],);
Route::get('/student', [StudentController::class, 'index'],);
Route::get('/home', [HomeController::class, 'index'] );
Route::resource('guardians', GuardianController::class);
Route::resource('classrooms', ClassroomController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('subjects', SubjectController::class);

