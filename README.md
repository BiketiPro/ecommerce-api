🛒 E-Commerce API (Laravel)

A fully functional RESTful e-commerce backend built with Laravel.
This project implements real-world e-commerce logic including authentication, product management, cart system, and order checkout.

🚀 Features
🔐 Authentication
User registration & login
Token-based authentication using Laravel Sanctum
📦 Product Management
Create, update, delete products
Categories support
Stock management

🛒 Cart System
User-based cart
Add/remove items
Quantity updates
Stock validation
Cart total calculation

🧾 Checkout System
Convert cart to order
Store order items
Deduct product stock
Clear cart after checkout

🧱 Tech Stack
Laravel 13
PHP 8.3
SQLite (can be switched to MySQL)
Laravel Sanctum (API authentication)

⚙️ Installation
git clone https://github.com/BiketiPro/ecommerce-api.git
cd ecommerce-api
composer install
cp .env.example .env
php artisan key:generate
🗄️ Database Setup
php artisan migrate

(Optional: seed data)

▶️ Run Server
php artisan serve
🔑 API Authentication

Use Bearer Token in headers:

Authorization: Bearer YOUR_TOKEN
Accept: application/json
📌 Main API Endpoints

Auth
POST /api/register
POST /api/login
POST /api/logout

Categories & Products
/api/categories
/api/products

Cart
POST /api/cart/add
GET /api/cart
DELETE /api/cart/item/{id}

Checkout
POST /api/checkout

🧪 Example Flow

Register/Login
Create category & product
Add product to cart
View cart
Checkout → creates order

📈 Future Improvements

Order history endpoint
Payment integration (M-Pesa)
Order status tracking
Admin dashboard
Product image uploads
👨‍💻 Author

Developed by [Teddy Biketi]
