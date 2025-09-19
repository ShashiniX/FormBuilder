<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SubmissionController;

Route::middleware('api')->group(function () {
    // Forms
    Route::get('forms', [FormController::class,'index']);
    Route::post('forms', [FormController::class,'store']);
    Route::get('forms/{form}', [FormController::class,'show']);
    Route::put('forms/{form}', [FormController::class,'update']);
    Route::delete('forms/{form}', [FormController::class,'destroy']);
    Route::get('forms/{form}/preview', [FormController::class,'preview']); // optional

    // Submissions
    Route::post('forms/{form}/submit', [SubmissionController::class,'store']);
    Route::get('forms/{form}/submissions', [SubmissionController::class,'index']);
    Route::get('forms/{form}/submissions/{submission}', [SubmissionController::class,'show']);
});
