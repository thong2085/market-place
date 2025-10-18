# Hướng dẫn Setup Dự án MadeByViet

## 🎯 Tổng quan

MadeByViet là một marketplace dành riêng cho sản phẩm handmade Việt Nam, được xây dựng với Laravel backend và Next.js frontend.

## 🏗️ Kiến trúc

- **Backend**: Laravel 12 + MySQL + Sanctum
- **Frontend**: Next.js 15 + Tailwind CSS + TypeScript
- **Database**: MySQL
- **Authentication**: Laravel Sanctum (JWT)

## 📋 Yêu cầu hệ thống

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- npm/yarn

## 🚀 Cài đặt và chạy

### 1. Backend (Laravel)

```bash
cd backend

# Cài đặt dependencies
composer install

# Cấu hình environment
cp .env.example .env
php artisan key:generate

# Cấu hình database trong .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=madebyviet
DB_USERNAME=root
DB_PASSWORD=

# Chạy migrations
php artisan migrate

# Chạy server
php artisan serve
```

Backend sẽ chạy tại: `http://localhost:8000`

### 2. Frontend (Next.js)

```bash
cd frontend

# Cài đặt dependencies
npm install

# Tạo file .env.local
echo "NEXT_PUBLIC_API_URL=http://localhost:8000/api" > .env.local

# Chạy development server
npm run dev
```

Frontend sẽ chạy tại: `http://localhost:3000`

## 📁 Cấu trúc dự án

```
market-place/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   └── Models/
│   ├── database/migrations/
│   └── routes/api.php
├── frontend/                # Next.js App
│   ├── src/
│   │   ├── app/
│   │   ├── context/
│   │   └── lib/
│   └── package.json
└── README.md
```

## 🔐 API Endpoints

### Authentication

- `POST /api/auth/register` - Đăng ký
- `POST /api/auth/login` - Đăng nhập
- `POST /api/auth/logout` - Đăng xuất
- `GET /api/auth/user` - Lấy thông tin user

### Protected Routes (cần authentication)

- `GET /api/products` - Danh sách sản phẩm
- `POST /api/products` - Tạo sản phẩm
- `GET /api/orders` - Danh sách đơn hàng
- `POST /api/orders` - Tạo đơn hàng
- `GET /api/shops` - Danh sách shop
- `POST /api/shops` - Tạo shop

## 🗄️ Database Schema

### Bảng chính:

- `users` - Người dùng (buyer, seller, admin)
- `shops` - Cửa hàng
- `categories` - Danh mục sản phẩm
- `products` - Sản phẩm
- `orders` - Đơn hàng
- `order_items` - Chi tiết đơn hàng
- `messages` - Tin nhắn chat

## 🎨 Tính năng chính

### 👥 Người dùng

- **Buyer**: Duyệt sản phẩm, mua hàng, chat
- **Seller**: Tạo shop, đăng sản phẩm, quản lý đơn hàng
- **Admin**: Quản lý hệ thống, duyệt nội dung

### 🛍️ Tính năng

- Đăng ký/đăng nhập đa vai trò
- Quản lý shop và sản phẩm
- Giỏ hàng và thanh toán
- Chat realtime
- Quản lý đơn hàng
- Admin dashboard

## 🔧 Development

### Chạy migrations

```bash
cd backend
php artisan migrate
```

### Chạy seeders (nếu có)

```bash
cd backend
php artisan db:seed
```

### Build production

```bash
cd frontend
npm run build
```

## 📝 Ghi chú

- Đảm bảo MySQL đang chạy trước khi chạy migrations
- Cấu hình CORS đã được setup để frontend có thể gọi API
- Sanctum đã được cấu hình cho authentication
- Frontend sử dụng TypeScript và Tailwind CSS

## 🐛 Troubleshooting

### Lỗi CORS

- Kiểm tra cấu hình trong `backend/config/cors.php`
- Đảm bảo frontend URL được thêm vào `allowed_origins`

### Lỗi Database

- Kiểm tra kết nối database trong `.env`
- Chạy `php artisan migrate:fresh` để reset database

### Lỗi Authentication

- Kiểm tra Sanctum configuration
- Đảm bảo token được gửi đúng format trong header
