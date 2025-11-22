<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard\AboutController;
use App\Http\Controllers\Dashboard\AdministrativeStructureController;
use App\Http\Controllers\Dashboard\AuthenticationController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\ElectronicServiceController;
use App\Http\Controllers\Dashboard\EpisodeGuideController;
use App\Http\Controllers\Dashboard\EvidenceController;
use App\Http\Controllers\Dashboard\FileController;
use App\Http\Controllers\Dashboard\GovernanceController;
use App\Http\Controllers\Dashboard\Home\InformationController;
use App\Http\Controllers\Dashboard\Home\NewsController;
use App\Http\Controllers\Dashboard\Home\OurServiceController;
use App\Http\Controllers\Dashboard\Home\SayController;
use App\Http\Controllers\Dashboard\Home\SliderController;
use App\Http\Controllers\Dashboard\Home\VideoController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\InstitutionalistController;
use App\Http\Controllers\Dashboard\LangController;
use App\Http\Controllers\Dashboard\ManagerController;
use App\Http\Controllers\Dashboard\OfficeController;
use App\Http\Controllers\Dashboard\OurParntersController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\VolunteerController;
use App\Models\ElectronicService;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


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
// date_default_timezone_set(Setting::first()->time_zone);

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ], function(){

        Route::group(['prefix' => 'dashboard'], function(){
            Route::get('/login', [AuthenticationController::class, 'loginView'])->name('adminlogin')->middleware('guest:user');
            Route::post('/login', [AuthenticationController::class, 'login'])->middleware('guest:user');

            Route::post('/summernote_upload_image', [Controller::class, 'summernote_upload_image'])->name('summernote_upload_image');
        
            Route::group(['middleware' => 'auth:user'], function () {
                Route::get('/', [HomeController::class, 'index']);
                Route::get('/logout', [AuthenticationController::class, 'logout']);

                Route::group(['prefix' => 'files'],function(){
                    Route::get('/', [FileController::class, 'index']);
                    Route::get('/create', [FileController::class, 'create']);
                    Route::post('/create', [FileController::class, 'store']);
                    Route::get('{id}/edit', [FileController::class, 'edit']);
                    Route::post('{id}/edit', [FileController::class, 'update']);
                    Route::get('{id}/destroy', [FileController::class, 'destroy']);
                });
        
                Route::group(['prefix' => 'users'],function(){
                    Route::get('/', [UserController::class, 'index'])->name('dashboard.users.index');
                    Route::get('/create', [UserController::class, 'create']);
                    Route::post('/create', [UserController::class, 'store']);
                    Route::get('{id}/edit', [UserController::class, 'edit']);
                    Route::post('{id}/edit', [UserController::class, 'update']);
                    Route::get('{id}/destroy', [UserController::class, 'destroy']);
                    Route::get('{id}/activity-logs', [UserController::class, 'activity_logs']);
                });

                Route::group(['prefix' => 'home'],function(){
                    Route::group(['prefix' => 'sliders'],function(){
                        Route::get('/', [SliderController::class, 'index']);
                        Route::get('/create', [SliderController::class, 'create']);
                        Route::post('/create', [SliderController::class, 'store']);
                        Route::get('{id}/edit', [SliderController::class, 'edit']);
                        Route::post('{id}/edit', [SliderController::class, 'update']);
                        Route::get('{id}/destroy', [SliderController::class, 'destroy']);
                    });
                    Route::group(['prefix' => 'informations'],function(){
                        Route::get('edit', [InformationController::class, 'edit']);
                        Route::post('edit', [InformationController::class, 'update']);
                    });

                    Route::group(['prefix' => 'videos'],function(){
                        Route::get('/', [VideoController::class, 'index']);
                        Route::get('/create', [VideoController::class, 'create']);
                        Route::post('/create', [VideoController::class, 'store']);
                        Route::get('{id}/edit', [VideoController::class, 'edit']);
                        Route::post('{id}/edit', [VideoController::class, 'update']);
                        Route::get('{id}/destroy', [VideoController::class, 'destroy']);
                    });

                    Route::group(['prefix' => 'news'],function(){
                        Route::get('/', [NewsController::class, 'index']);
                        Route::get('/create', [NewsController::class, 'create']);
                        Route::post('/create', [NewsController::class, 'store']);
                        Route::get('{id}/edit', [NewsController::class, 'edit']);
                        Route::post('{id}/edit', [NewsController::class, 'update']);
                        Route::get('{id}/destroy', [NewsController::class, 'destroy']);
                    });

                    Route::group(['prefix' => 'says'],function(){
                        Route::get('/', [SayController::class, 'index']);
                        Route::get('/create', [SayController::class, 'create']);
                        Route::post('/create', [SayController::class, 'store']);
                        Route::get('{id}/edit', [SayController::class, 'edit']);
                        Route::post('{id}/edit', [SayController::class, 'update']);
                        Route::get('{id}/destroy', [SayController::class, 'destroy']);
                    });

                    Route::group(['prefix' => 'our-services'],function(){
                        Route::get('/', [OurServiceController::class, 'index']);
                        Route::get('/create', [OurServiceController::class, 'create']);
                        Route::post('/create', [OurServiceController::class, 'store']);
                        Route::get('{id}/edit', [OurServiceController::class, 'edit']);
                        Route::post('{id}/edit', [OurServiceController::class, 'update']);
                        Route::get('{id}/destroy', [OurServiceController::class, 'destroy']);
                    });
                    Route::group(['prefix' => 'our-partners'],function(){
                        Route::get('/', [OurParntersController::class, 'index']);
                        Route::get('/create', [OurParntersController::class, 'create']);
                        Route::post('/create', [OurParntersController::class, 'store']);
                        Route::get('{id}/edit', [OurParntersController::class, 'edit']);
                        Route::post('{id}/edit', [OurParntersController::class, 'update']);
                        Route::get('{id}/destroy', [OurParntersController::class, 'destroy']);
                    });
                    
                });
                
                Route::group(['prefix' => 'projects'],function(){
                    Route::get('/', [ProjectController::class, 'index']);
                    Route::get('/create', [ProjectController::class, 'create']);
                    Route::post('/create', [ProjectController::class, 'store']);
                    Route::get('{id}/edit', [ProjectController::class, 'edit']);
                    Route::post('{id}/edit', [ProjectController::class, 'update']);
                    Route::get('{id}/destroy', [ProjectController::class, 'destroy']);
                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [ProjectController::class, 'indexFile']);
                        Route::get('/create', [ProjectController::class, 'createFile']);
                        Route::post('/create', [ProjectController::class, 'storeFile']);
                        Route::get('{id}/edit', [ProjectController::class, 'editFile']);
                        Route::post('{id}/edit', [ProjectController::class, 'updateFile']);
                        Route::get('{id}/destroy', [ProjectController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'evidences'],function(){
                    Route::get('/', [EvidenceController::class, 'index']);
                    Route::get('/create', [EvidenceController::class, 'create']);
                    Route::post('/create', [EvidenceController::class, 'store']);
                    Route::get('{id}/edit', [EvidenceController::class, 'edit']);
                    Route::post('{id}/edit', [EvidenceController::class, 'update']);
                    Route::get('{id}/destroy', [EvidenceController::class, 'destroy']);
                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [EvidenceController::class, 'indexFile']);
                        Route::get('/create', [EvidenceController::class, 'createFile']);
                        Route::post('/create', [EvidenceController::class, 'storeFile']);
                        Route::get('{id}/edit', [EvidenceController::class, 'editFile']);
                        Route::post('{id}/edit', [EvidenceController::class, 'updateFile']);
                        Route::get('{id}/destroy', [EvidenceController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'electronic-services'],function(){
                    Route::get('/', [ElectronicServiceController::class, 'index']);
                    Route::get('/create', [ElectronicServiceController::class, 'create']);
                    Route::post('/create', [ElectronicServiceController::class, 'store']);
                    Route::get('{id}/edit', [ElectronicServiceController::class, 'edit']);
                    Route::post('{id}/edit', [ElectronicServiceController::class, 'update']);
                    Route::get('{id}/destroy', [ElectronicServiceController::class, 'destroy']);

                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [ElectronicServiceController::class, 'indexFile']);
                        Route::get('/create', [ElectronicServiceController::class, 'createFile']);
                        Route::post('/create', [ElectronicServiceController::class, 'storeFile']);
                        Route::get('{id}/edit', [ElectronicServiceController::class, 'editFile']);
                        Route::post('{id}/edit', [ElectronicServiceController::class, 'updateFile']);
                        Route::get('{id}/destroy', [ElectronicServiceController::class, 'destroyFile']);
                    });

                    Route::group(['prefix' => 'surveys'],function(){
                        Route::get('/', [ElectronicServiceController::class, 'indexPoll'])->name('indexPoll');
                        Route::get('/show/{id}', [ElectronicServiceController::class, 'showPoll'])->name('showPoll');
                    });

                    Route::group(['prefix' => 'job'],function(){
                        Route::get('/', [ElectronicServiceController::class, 'indexJob'])->name('indexJob');
                    });
                });

                Route::group(['prefix' => 'volunteers'],function(){
                    Route::get('/', [VolunteerController::class, 'index']);
                    Route::get('/create', [VolunteerController::class, 'create']);
                    Route::post('/create', [VolunteerController::class, 'store']);
                    Route::get('{id}/edit', [VolunteerController::class, 'edit']);
                    Route::post('{id}/edit', [VolunteerController::class, 'update']);
                    Route::get('{id}/destroy', [VolunteerController::class, 'destroy']);
                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [VolunteerController::class, 'indexFile']);
                        Route::get('/create', [VolunteerController::class, 'createFile']);
                        Route::post('/create', [VolunteerController::class, 'storeFile']);
                        Route::get('{id}/edit', [VolunteerController::class, 'editFile']);
                        Route::post('{id}/edit', [VolunteerController::class, 'updateFile']);
                        Route::get('{id}/destroy', [VolunteerController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'episodeGuides'],function(){
                    Route::get('/', [EpisodeGuideController::class, 'index']);
                    Route::get('/create', [EpisodeGuideController::class, 'create']);
                    Route::post('/create', [EpisodeGuideController::class, 'store']);
                    Route::get('{id}/edit', [EpisodeGuideController::class, 'edit']);
                    Route::post('{id}/edit', [EpisodeGuideController::class, 'update']);
                    Route::get('{id}/destroy', [EpisodeGuideController::class, 'destroy']);
                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [EpisodeGuideController::class, 'indexFile']);
                        Route::get('/create', [EpisodeGuideController::class, 'createFile']);
                        Route::post('/create', [EpisodeGuideController::class, 'storeFile']);
                        Route::get('{id}/edit', [EpisodeGuideController::class, 'editFile']);
                        Route::post('{id}/edit', [EpisodeGuideController::class, 'updateFile']);
                        Route::get('{id}/destroy', [EpisodeGuideController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'governances'],function(){
                    Route::get('/', [GovernanceController::class, 'index']);
                    Route::get('/create', [GovernanceController::class, 'create']);
                    Route::post('/create', [GovernanceController::class, 'store']);
                    Route::get('{id}/edit', [GovernanceController::class, 'edit']);
                    Route::post('{id}/edit', [GovernanceController::class, 'update']);
                    Route::get('{id}/destroy', [GovernanceController::class, 'destroy']);

                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [GovernanceController::class, 'indexFile']);
                        Route::get('/create', [GovernanceController::class, 'createFile']);
                        Route::post('/create', [GovernanceController::class, 'storeFile']);
                        Route::get('{id}/edit', [GovernanceController::class, 'editFile']);
                        Route::post('{id}/edit', [GovernanceController::class, 'updateFile']);
                        Route::get('{id}/destroy', [GovernanceController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'offices'],function(){
                    Route::get('/', [OfficeController::class, 'index']);
                    Route::get('/create', [OfficeController::class, 'create']);
                    Route::post('/create', [OfficeController::class, 'store']);
                    Route::get('{id}/edit', [OfficeController::class, 'edit']);
                    Route::post('{id}/edit', [OfficeController::class, 'update']);
                    Route::get('{id}/destroy', [OfficeController::class, 'destroy']);
                    Route::group(['prefix' => 'files'],function(){
                        Route::get('/', [OfficeController::class, 'indexFile']);
                        Route::get('/create', [OfficeController::class, 'createFile']);
                        Route::post('/create', [OfficeController::class, 'storeFile']);
                        Route::get('{id}/edit', [OfficeController::class, 'editFile']);
                        Route::post('{id}/edit', [OfficeController::class, 'updateFile']);
                        Route::get('{id}/destroy', [OfficeController::class, 'destroyFile']);
                    });
                });

                Route::group(['prefix' => 'about'],function(){
                    Route::get('edit', [AboutController::class, 'edit']);
                    Route::post('edit', [AboutController::class, 'update']);

                    Route::group(['prefix' => 'institutionalists'],function(){
                        Route::get('/', [InstitutionalistController::class, 'index']);
                        Route::get('/create', [InstitutionalistController::class, 'create']);
                        Route::post('/create', [InstitutionalistController::class, 'store']);
                        Route::get('{id}/edit', [InstitutionalistController::class, 'edit']);
                        Route::post('{id}/edit', [InstitutionalistController::class, 'update']);
                        Route::get('{id}/destroy', [InstitutionalistController::class, 'destroy']);
                    });

                    Route::group(['prefix' => 'administrativeStructures'],function(){
                        Route::get('/', [AdministrativeStructureController::class, 'index']);
                        Route::get('/create', [AdministrativeStructureController::class, 'create']);
                        Route::post('/create', [AdministrativeStructureController::class, 'store']);
                        Route::get('{id}/edit', [AdministrativeStructureController::class, 'edit']);
                        Route::post('{id}/edit', [AdministrativeStructureController::class, 'update']);
                        Route::get('{id}/destroy', [AdministrativeStructureController::class, 'destroy']);
                    });

                    Route::group(['prefix' => 'managers'],function(){
                        Route::get('/', [ManagerController::class, 'index']);
                        Route::get('/create', [ManagerController::class, 'create']);
                        Route::post('/create', [ManagerController::class, 'store']);
                        Route::get('{id}/edit', [ManagerController::class, 'edit']);
                        Route::post('{id}/edit', [ManagerController::class, 'update']);
                        Route::get('{id}/destroy', [ManagerController::class, 'destroy']);
                    });
                    
                });
            
                Route::group(['prefix' => 'roles'],function(){
                    Route::get('/', [RoleController::class, 'index']);
                    Route::get('/create', [RoleController::class, 'create']);
                    Route::post('/create', [RoleController::class, 'store']);
                    Route::get('{id}/edit', [RoleController::class, 'edit']);
                    Route::post('{id}/edit', [RoleController::class, 'update']);
                    Route::get('{id}/destroy', [RoleController::class, 'destroy']);
                });

                Route::group(['prefix' => 'categories'],function(){
                    Route::get('/', [CategoryController::class, 'index']);
                    Route::get('/create', [CategoryController::class, 'create']);
                    Route::post('/create', [CategoryController::class, 'store']);
                    Route::get('{id}/edit', [CategoryController::class, 'edit']);
                    Route::post('{id}/edit', [CategoryController::class, 'update']);
                    Route::get('{id}/destroy', [CategoryController::class, 'destroy']);
                });

                Route::group(['prefix' => 'contacts'],function(){
                    Route::get('/', [ContactController::class, 'index']);
                    Route::get('{id}/destroy', [ContactController::class, 'destroy']);
                });
                

                Route::group(['prefix' => 'settings'],function(){
                    Route::get('/edit', [SettingController::class, 'edit']);
                    Route::post('/edit', [SettingController::class, 'update']);
                });

                Route::group(['prefix' => 'langs'],function(){
                    Route::get('/edit', [LangController::class, 'edit']);
                    Route::post('/edit', [LangController::class, 'update']);
                });

                Route::get('/profile', [ProfileController::class, 'edit']);
                Route::post('/profile', [ProfileController::class, 'update']);
                Route::post('/update_image', [ProfileController::class, 'update_image'])->name('admin.upload.image');
            });
        });
});