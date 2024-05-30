<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\BugController;

Auth::routes();

Route::get('/', function () { return view('welcome'); });

Route::prefix('dashboard')->group(function () {
  Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('stories/{id}/delete', [StoryController::class, 'delete']);
  Route::get('bugs/{id}/delete', [BugController::class, 'delete']);
  Route::resources([
    'stories' => StoryController::class,
    'bugs' => BugController::class,
  ]);
});
