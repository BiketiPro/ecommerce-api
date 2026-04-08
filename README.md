🛒 E-commerce API (Laravel)
📌 Overview

This is a RESTful e-commerce backend API built with Laravel.
It supports user authentication, product management, cart functionality, order processing, and admin features.

🚀 Features
🔐 Authentication
User registration & login
Token-based authentication (Sanctum)
Logout functionality
🛍️ Products & Categories
CRUD for products
Product categories
Stock management
🛒 Cart System
Add to cart
View cart
Remove items
Cart total calculation
📦 Orders
Create order from cart
Store order items
Order history (user-specific)
Single order view
👨‍💼 Admin Features
View all orders
Update order status (pending, paid, shipped, delivered)
Role-based access control (admin middleware)
📊 Dashboard
Total orders
Total revenue
Order status breakdown
📦 Inventory Management
Automatic stock reduction after checkout
Low stock alerts for admin
💳 Payments
M-Pesa STK Push integration (in progress)
⚙️ Tech Stack
Laravel
SQLite (development)
Sanctum (authentication)
REST API
📡 API Endpoints (Sample)
Auth
POST /api/register
POST /api/login
POST /api/logout
Products
GET /api/products
POST /api/products
Cart
GET /api/cart
POST /api/cart/add
Orders
GET /api/orders
GET /api/orders/{id}
Admin
GET /api/admin/orders
POST /api/orders/{id}/status
GET /api/admin/dashboard
GET /api/admin/low-stock
🔐 Admin Access

To make a user admin:

php artisan tinker
$user = App\Models\User::find(4);
$user->is_admin = true;
$user->save();
📌 Future Improvements
Complete M-Pesa integration
Email/SMS notifications
Frontend (React/Vue)
Advanced analytics
👨‍💻 Author
Teddy Biketi
