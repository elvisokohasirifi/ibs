<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\Base.
// Routes you generate using Backpack\Generators will be placed here.
//Route::get(config('backpack.base.route_prefix') . '/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'dashboard'])->name('backpack.dashboard');

Route::group([
    'prefix'     => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace'  => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::get('user/upload', 'UserCrudController@showUploadForm');
    Route::post('user/upload', 'UserCrudController@handleUpload');
    Route::crud('user', 'UserCrudController');
    Route::crud('module', 'ModuleCrudController');
    Route::crud('course-material', 'CourseMaterialCrudController');
    Route::get('grade/upload', 'GradeCrudController@showUploadForm');
    Route::post('grade/upload', 'GradeCrudController@handleUpload');
    Route::crud('grade', 'GradeCrudController');
    Route::crud('announcement', 'AnnouncementCrudController');
}); // this should be the absolute last line of this file