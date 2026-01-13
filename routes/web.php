

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

// API để gửi thông báo
Route::post('/send-notification', [NotificationController::class, 'send']);

// API để hứng thông báo (SSE)
Route::get('/notifications/stream/{userId}', [NotificationController::class, 'stream']);
