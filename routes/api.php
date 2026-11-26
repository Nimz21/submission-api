<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SubmissionController;

Route::post('/submissions', [SubmissionController::class, 'store']);
Route::get('/forms/{form_id}/submissions', [SubmissionController::class, 'index']);