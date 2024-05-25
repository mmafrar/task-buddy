<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\BugController;

Auth::routes();

Route::get('/', function () { return view('welcome'); });

Route::get('/dashboard/stories', [StoryController::class, 'showList'])->name('list-stories');
Route::get('/dashboard/stories/create', [StoryController::class, 'showCreate'])->name('create-story');
Route::post('/dashboard/stories', [StoryController::class, 'doCreate']);
Route::get('/dashboard/stories/{id}/update', [StoryController::class, 'showUpdate'])->name('update-story');
Route::put('/dashboard/stories/{id}', [StoryController::class, 'doUpdate']);
Route::get('/dashboard/stories/{id}/delete', [StoryController::class, 'showDelete'])->name('delete-story');
Route::delete('/dashboard/stories/{id}', [StoryController::class, 'doDelete']);

Route::prefix('dashboard')->group(function () {
  Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('bugs/{id}/delete', [BugController::class, 'delete']);
  Route::resources([
    'bugs' => BugController::class,
  ]);
});
