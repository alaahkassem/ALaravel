<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/', fn() => view('welcome'));


Route::get('/getallschools', [SchoolController::class, 'getAllData']);
Route::post('/addnewschool', [SchoolController::class, 'AddNewSchool']);
Route::delete('/deleteschool/{id}',[SchoolController::class, 'deleteSchool']);
Route::patch('/updateSchool/{id}',[SchoolController::class, 'updateSchool']);