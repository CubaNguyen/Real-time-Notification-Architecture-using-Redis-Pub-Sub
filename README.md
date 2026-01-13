# Real-time Notification System (Laravel + Redis + SSE)

Hệ thống thông báo thời gian thực được xây dựng bằng Laravel, tối ưu hóa hiệu suất bằng Redis Pub/Sub và truyền tải dữ liệu qua Server-Sent Events (SSE).

## 🚀 Kiến trúc hệ thống

Dự án sử dụng mô hình **Publisher/Subscriber**:

1. **Producer**: API gửi thông báo lưu dữ liệu vào MySQL và bắn tin nhắn vào Redis Channel.
2. **Message Broker**: Redis tiếp nhận và điều phối tin nhắn ngay lập tức.
3. **Consumer**: Một luồng kết nối SSE (Server-Sent Events) duy trì giữa Server và Client, tự động đẩy dữ liệu từ Redis đến người dùng mà không cần Refresh trang.

## 🛠 Tech Stack

-   **Backend**: PHP 8.x, Laravel 11
-   **Real-time**: Redis (Pub/Sub mechanism)
-   **Database**: MySQL (Persistence storage)
-   **Communication Protocol**: SSE (Server-Sent Events)

## ⚙️ Cấu hình hệ thống (.env)

Đảm bảo các thông số sau trong file `.env` để kết nối đồng bộ:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=notification_db
DB_USERNAME=root
DB_PASSWORD=

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
BROADCAST_DRIVER=redis
```

Tôi xin lỗi vì sự chậm trễ và cách trình bày chưa liền mạch khiến bạn bực mình. Dưới đây là toàn bộ nội dung file README.md hoàn chỉnh và file docker-compose.yml để bạn "chốt hạ" dự án này một cách đẳng cấp nhất.

1. Toàn bộ nội dung file README.md
   Bạn copy toàn bộ phần dưới đây và dán vào file README.md ở thư mục gốc:

Markdown

# Real-time Notification System (Laravel + Redis + SSE)

Hệ thống thông báo thời gian thực được xây dựng bằng Laravel, tối ưu hóa hiệu suất bằng Redis Pub/Sub và truyền tải dữ liệu qua Server-Sent Events (SSE).

## 🚀 Kiến trúc hệ thống

Dự án sử dụng mô hình **Publisher/Subscriber**:

1. **Producer**: API gửi thông báo lưu dữ liệu vào MySQL và bắn tin nhắn vào Redis Channel.
2. **Message Broker**: Redis tiếp nhận và điều phối tin nhắn ngay lập tức.
3. **Consumer**: Một luồng kết nối SSE (Server-Sent Events) duy trì giữa Server và Client, tự động đẩy dữ liệu từ Redis đến người dùng mà không cần Refresh trang.

## 🛠 Tech Stack

-   **Backend**: PHP 8.x, Laravel 11
-   **Real-time**: Redis (Pub/Sub mechanism)
-   **Database**: MySQL (Persistence storage)
-   **Communication Protocol**: SSE (Server-Sent Events)

## ⚙️ Cấu hình hệ thống (.env)

Đảm bảo các thông số sau trong file `.env` để kết nối đồng bộ:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=notification_db
DB_USERNAME=root
DB_PASSWORD=

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
BROADCAST_DRIVER=redis

## 📦 Hướng dẫn vận hành (Manual Setup)
Cài đặt thư viện:

Bash

composer install
composer require predis/predis
Khởi chạy môi trường:

Chạy Redis (Docker): docker run -p 6379:6379 -d redis

Migration: php artisan migrate

Chạy đa luồng để test (Windows):

Terminal 1 (Hứng tin): php artisan serve --port=8000

Terminal 2 (Gửi tin): php artisan serve --port=8001

## 🐳 Docker Compose Setup (Chạy 1 lệnh duy nhất)
Nếu máy đã cài Docker Compose, chỉ cần:

Bash

docker-compose up -d
🧪 Cách Test (Real-time Demo)
Bước 1 (Hứng tin): Mở trình duyệt: http://127.0.0.1:8000/notifications/stream/1

Bước 2 (Gửi tin): Dùng Postman gửi POST tới http://127.0.0.1:8001/send-notification

Body JSON: {"user_id": 1, "title": "Test", "content": "Hello Real-time!"}
```
