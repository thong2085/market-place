# MadeByViet - Marketplace Handmade Việt Nam

## 🎨 Tổng quan dự án

MadeByViet là một marketplace dành riêng cho sản phẩm handmade, decor, quà tặng thủ công tại Việt Nam. Nơi kết nối người thợ thủ công và người yêu handmade.

## 🏗️ Kiến trúc hệ thống

- **Backend**: Laravel 9 + MySQL
- **Frontend**: Next.js 15 + Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Sanctum (JWT)
- **Real-time Chat**: Socket.io
- **File Storage**: Laravel Storage

## 📁 Cấu trúc dự án

```
market-place/
├── backend/          # Laravel API
├── frontend/         # Next.js App
├── database/         # Database migrations & seeds
└── docs/            # Documentation
```

## 🚀 Cài đặt và chạy dự án

### Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### Frontend (Next.js)

```bash
cd frontend
npm install
npm run dev
```

## 👥 Các nhóm người dùng

- **Buyer**: Người mua sản phẩm handmade
- **Maker**: Người bán/thợ thủ công
- **Admin**: Quản lý hệ thống

## 💰 Mô hình kinh doanh

- Phí hoa hồng: 3-5% mỗi đơn hàng
- Gói Premium Shop
- Quảng cáo banner
- Workshop trả phí

## 🔧 Tính năng chính

- Đăng ký/đăng nhập đa vai trò
- Quản lý shop và sản phẩm
- Giỏ hàng và thanh toán
- Chat realtime
- Quản lý đơn hàng
- Admin dashboard
