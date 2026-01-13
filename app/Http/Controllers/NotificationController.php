<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis; // Cầu nối tới Redis
use Symfony\Component\HttpFoundation\StreamedResponse; // Để làm SSE

class NotificationController extends Controller
{
    // API Gửi: Lưu vào DB và phát loa qua Redis
    public function send(Request $request)
    {
        $notif = Notification::create([
            'user_id' => $request->user_id,
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        // Phát tin nhắn vào kênh Redis: notification_user_1
        Redis::publish('notification_user_' . $request->user_id, json_encode($notif, JSON_UNESCAPED_UNICODE));

        return response()->json(['message' => 'Đã gửi thành công!']);
    }

    // API Nhận: Treo kết nối và nghe ngóng từ Redis
    public function stream($userId)
    {
        return new StreamedResponse(function () use ($userId) {
            // Lắng nghe kênh từ Redis
            Redis::subscribe(['notification_user_' . $userId], function ($message) {
                // Đẩy dữ liệu ra client theo chuẩn SSE
                echo "data: " . $message . "\n\n";

                if (ob_get_level() > 0) ob_flush();
                flush();
            });
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);
    }
}
