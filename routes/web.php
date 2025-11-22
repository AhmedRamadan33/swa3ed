<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\surveyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [SiteController::class, 'home']);


Route::get('/about', [SiteController::class, 'about']);
Route::get('/administrative-structure', [SiteController::class, 'administrativeStructures']);

Route::get('/institutionalists', [SiteController::class, 'institutionalists']);
Route::get('/managers', [SiteController::class, 'managers']);

Route::get('/send-message', [SiteController::class, 'sendMessage']);

Route::get('/news', [SiteController::class, 'allNews']);
Route::get('/news/{id}', [SiteController::class, 'news']);


Route::get('/evidences/{id}', [SiteController::class, 'evidences']);
Route::get('/electronic_services/{id}', [SiteController::class, 'electronic_services']);
Route::get('/volunteers/{id}', [SiteController::class, 'volunteers']);
Route::get('/offices/{id}', [SiteController::class, 'offices']);
Route::get('/episode_guides/{id}', [SiteController::class, 'episode_guides']);
Route::get('/governances/{id}', [SiteController::class, 'governance']);
Route::get('/projects/{id}', [SiteController::class, 'projects']);

Route::get('/evidences/files/{id}', [SiteController::class, 'evidences_files']);
Route::get('/electronic_services/files/{id}', [SiteController::class, 'electronic_services_files']);
Route::get('/volunteers/files/{id}', [SiteController::class, 'volunteers_files']);
Route::get('/offices/files/{id}', [SiteController::class, 'offices_files']);
Route::get('/episode_guides/files/{id}', [SiteController::class, 'episode_guides_files']);
Route::get('/governances/files/{id}', [SiteController::class, 'governance_files']);
Route::get('/projects/files/{id}', [SiteController::class, 'projects_files']);

Route::get('/get-statistics', [SiteController::class, 'getStatistics'])->name('getStatistics');


Route::post('/job/apply', [SiteController::class, 'applyJob'])->name('job.apply');
Route::post('/survey/store/', [SiteController::class, 'survey'])->name('survey.store');
