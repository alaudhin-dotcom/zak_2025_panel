<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\chat\ChatController;
use App\Http\Controllers\events\EventController;
use App\Http\Controllers\form\FormEntriesController;
use Illuminate\Support\Facades\Broadcast;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::middleware('auth:sanctum')->post('/send-message', [ChatController::class, 'sendMessage']);
// Route::middleware('auth:sanctum')->get('/get-messages/{receiverId}', [ChatController::class, 'getMessages']);
// Route::middleware('auth:sanctum')->post('/mark-seen', [ChatController::class, 'markAsSeen']);

Route::get('/get_event_status', [EventController::class, 'eventStatus'])->name('getEventStatus');
Route::post('/save_event_status', [EventController::class, 'saveStatus'])->name('saveEventStatus');
Route::post('/delete_event_status', [EventController::class, 'deleteStatus'])->name('deleteEventStatus');
Route::post('/delete_event', [EventController::class, 'deleteEvent'])->name('deleteEvent');

Route::middleware([
    EnsureFrontendRequestsAreStateful::class,
    'auth:sanctum',
])
    ->group(function () {
        Route::post('/send-message', [ChatController::class, 'sendMessage']);
        Route::get('/get-messages/{receiverId}', [ChatController::class, 'getMessages']);
        Route::post('/mark-seen', [ChatController::class, 'markAsSeen']);
    });

// Broadcast::routes(['middleware' => ['auth:sanctum']]);

Route::post('/check-email', [FormEntriesController::class, 'checkEmail'])->name('check-email');
Route::post('/save_user_details', [FormEntriesController::class, 'saveDetails'])->name('save_user_details');
Route::post('/auto_save', [FormEntriesController::class, 'fieldOnBlurSave'])->name('auto_save');
Route::post('/final_save_details', [FormEntriesController::class, 'FinalSaveDetails'])->name('final_save_details');
