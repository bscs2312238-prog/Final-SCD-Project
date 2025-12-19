# Laundry Shop - Laravel E-Commerce Application

A comprehensive, full-featured laundry service e-commerce platform built with Laravel. This application provides a complete solution for managing laundry services, products, orders, and customer interactions with a modern, responsive design.

## 📋 Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Prerequisites](#prerequisites)
- [Setup Instructions](#setup-instructions)
- [Usage Guide](#usage-guide)
- [API Documentation](#api-documentation)
- [Project Structure](#project-structure)
- [Default Credentials](#default-credentials)
- [Troubleshooting](#troubleshooting)

## 🎯 Project Overview

Laundry Shop is a complete e-commerce solution designed for laundry service businesses. The application features:

- **Customer-facing frontend** for browsing services and placing orders
- **Admin dashboard** for managing products, orders, and business operations
- **RESTful API** for programmatic access to all modules
- **Role-based access control** ensuring security and proper authorization
- **Responsive design** that works seamlessly on desktop, tablet, and mobile devices

### Key Modules

1. **Products/Services Management** - Complete CRUD operations for laundry services
2. **Orders Management** - Track and manage customer orders through their lifecycle
3. **Categories** - Organize services into logical categories
4. **Shopping Cart** - Session-based cart system for customers
5. **Search Functionality** - Real-time AJAX search by name and category
6. **User Authentication** - Secure login system with admin/customer roles

## ✨ Features

### Customer Features
- ✅ Browse products and services
- ✅ Search products by name or category (AJAX)
- ✅ Add items to shopping cart
- ✅ View cart and update quantities
- ✅ Checkout and place orders
- ✅ View order history
- ✅ Responsive design for all devices

### Admin Features
- ✅ Admin dashboard with statistics
- ✅ Full CRUD operations for products
- ✅ Image upload with preview
- ✅ Manage orders (view, update status, delete)
- ✅ View customer information
- ✅ Protected admin routes
- ✅ Real-time updates reflected on frontend

### Technical Features
- ✅ RESTful API for all modules
- ✅ Role-based access control
- ✅ Image validation and storage
- ✅ Session-based cart system
- ✅ Database migrations and seeders
- ✅ MVC architecture
- ✅ Responsive CSS with modern design

## 🛠 Technology Stack

- **Backend:** Laravel 12.x
- **Database:** MySQL
- **Frontend:** Blade Templates, CSS3, JavaScript
- **Icons:** Font Awesome 6.4.0
- **PHP Version:** 8.2+

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** 8.2 or higher
- **Composer** (PHP dependency manager)
- **MySQL** (via XAMPP, WAMP, or standalone)
- **Web Server** (Apache/Nginx) or use Laravel's built-in server
- **Git** (optional, for version control)

## 🚀 Setup Instructions

### Step 1: Clone or Download the Project

If using Git:
```bash
git clone <repository-url>
cd Laravel_projectt
```

Or extract the project to your web server directory (e.g., `C:\xamp\htdocs\Laravel_projectt`)

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

1. Create a `.env` file in the project root (copy from `.env.example` if available, or create new):

```env
APP_NAME="Laundry Shop"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mylaundryshop
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database
```

2. Generate application key:
```bash
php artisan key:generate
```

### Step 4: Create Database

1. Start MySQL (via XAMPP or your MySQL service)
2. Create an empty database named `mylaundryshop`:

```sql
CREATE DATABASE mylaundryshop;
```

### Step 5: Run Migrations

Create all necessary database tables:

```bash
php artisan migrate
```

This will create:
- `users` table (with `is_admin` field)
- `categories` table
- `products` table
- `orders` table
- `sessions` table
- `cache` table
- `jobs` table

### Step 6: Seed Database

Populate the database with initial data:

```bash
php artisan db:seed
```

This creates:
- Admin user account
- Test customer account
- Service categories
- Sample products with images

### Step 7: Start Development Server

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

### Step 8: Verify Installation

1. Open your browser and navigate to `http://localhost:8000`
2. You should see the homepage with the hero section
3. Try logging in with admin credentials (see [Default Credentials](#default-credentials))

## 📖 Usage Guide

### For Customers

#### Browsing Products
1. Navigate to the **Products** page from the main menu
2. Browse all available laundry services
3. Use the search bar in the header to find specific services
4. Click on any product to view detailed information

#### Using Search
- Type at least 2 characters in the search bar
- Results appear instantly in a dropdown
- Search filters by product name and category
- Click any result to view the product

#### Shopping Cart
1. Click **"Add to Cart"** on any product
2. View your cart by clicking the cart icon in the header
3. Update quantities or remove items
4. Click **"Proceed to Checkout"** when ready

#### Placing an Order
1. Fill in your contact information in the checkout modal
2. Review order summary
3. Click **"Place Order"**
4. Your order will be saved and cart will be cleared

### For Administrators

#### Accessing Admin Panel
1. Login with admin credentials (see [Default Credentials](#default-credentials))
2. Click the **"Admin Panel"** button in the header
3. You'll see the dashboard with statistics

#### Managing Products

**Adding a Product:**
1. Go to Admin Dashboard → Click **"Add Product"** or navigate to Products → **"Add New Product"**
2. Fill in product details:
   - Name, Description, Price
   - Select Category
   - Set Stock quantity
   - Upload product image (optional)
   - Set Active status
3. Click **"Create Product"**

**Editing a Product:**
1. Go to Products page
2. Click **"Edit"** on any product
3. Update information
4. Upload new image if needed (old image will be replaced)
5. Click **"Update Product"**

**Deleting a Product:**
1. Go to Products page
2. Click **"Delete"** on any product
3. Confirm deletion
4. Product and its image will be permanently removed

#### Managing Orders

**Viewing Orders:**
1. Go to Admin Dashboard → **"Manage Orders"**
2. View all orders with status, customer info, and totals
3. Click **"View"** to see order details

**Updating Order Status:**
1. Open an order
2. Select new status (Pending, Processing, Completed, Cancelled)
3. Add notes if needed
4. Click **"Update Order"**

**Deleting Orders:**
1. From orders list, click **"Delete"**
2. Confirm deletion

#### Admin Dashboard Features
- **Statistics Cards:** Total products, orders, pending orders, categories
- **Recent Orders:** Quick view of latest orders
- **Quick Actions:** Fast access to common tasks

### Image Management

- **Supported Formats:** JPEG, PNG, JPG, GIF, WEBP
- **Maximum Size:** 2MB
- **Storage Location:** `public/images/`
- **Preview:** Available before saving
- **Existing Images:** All preserved in `public/images/` folder

## 🔌 API Documentation

The application includes a complete RESTful API for all modules. See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for detailed API documentation.

### Quick API Overview

**Base URL:** `http://localhost:8000/api`

**Available Endpoints:**

- **Products API:** `/api/products`
  - `GET /api/products` - List all products
  - `GET /api/products/{id}` - Get single product
  - `POST /api/products` - Create product (Admin)
  - `PUT /api/products/{id}` - Update product (Admin)
  - `DELETE /api/products/{id}` - Delete product (Admin)

- **Categories API:** `/api/categories`
  - `GET /api/categories` - List all categories
  - `GET /api/categories/{id}` - Get category with products

- **Orders API:** `/api/orders` (Admin only)
  - `GET /api/orders` - List all orders
  - `GET /api/orders/{id}` - Get single order
  - `PUT /api/orders/{id}` - Update order
  - `DELETE /api/orders/{id}` - Delete order

All API responses are in JSON format. See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for complete details, examples, and authentication requirements.

## 📁 Project Structure

```
Laravel_projectt/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Api/            # API controllers
│   │   │   └── ...             # Other controllers
│   │   └── Middleware/         # Custom middleware
│   └── Models/                 # Eloquent models
├── bootstrap/                  # Application bootstrap
├── config/                     # Configuration files
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── public/
│   ├── css/                    # Stylesheets
│   ├── images/                 # Product images
│   └── index.php               # Entry point
├── resources/
│   └── views/                  # Blade templates
│       ├── admin/              # Admin views
│       ├── auth/               # Authentication views
│       ├── layouts/            # Layout templates
│       └── partials/           # Reusable components
├── routes/
│   ├── web.php                 # Web routes
│   └── api.php                 # API routes
├── storage/                    # Storage directory
└── vendor/                     # Composer dependencies
```

## 🔐 Default Credentials

### Admin Account
- **Email:** `admin@laundryshop.com`
- **Password:** `admin123`
- **Access:** Full admin panel, product management, order management

### Test Customer Account
- **Email:** `customer@test.com`
- **Password:** `password123`
- **Access:** Browse products, add to cart, place orders

**⚠️ Important:** Change these passwords in production!

## 🐛 Troubleshooting

### Database Connection Issues
- Ensure MySQL is running
- Verify database credentials in `.env`
- Check database name matches exactly: `mylaundryshop`
- Try: `php artisan config:clear`

### Images Not Displaying
- Check `public/images/` folder exists
- Verify file permissions (readable)
- Clear browser cache
- Check image file names match database records

### Admin Panel Not Accessible
- Ensure you're logged in as admin
- Check `is_admin` field is set to `1` in database
- Verify middleware is registered in `bootstrap/app.php`

### API Not Working
- Check API routes are registered in `bootstrap/app.php`
- Verify authentication for protected endpoints
- Use proper headers: `Accept: application/json`
- Check API documentation for correct endpoints

### Migration Errors
- Drop and recreate database if needed
- Run: `php artisan migrate:fresh --seed`
- Check MySQL version compatibility

### Session Issues
- Run: `php artisan config:clear`
- Run: `php artisan cache:clear`
- Check `SESSION_DRIVER` in `.env`

## 📝 Additional Notes

- All existing product images are preserved in `public/images/`
- Customers can only view products (no edit/delete access)
- Admin changes reflect immediately on the frontend
- Search requires minimum 2 characters
- Orders are created when customers checkout
- Image uploads are validated for type and size

## 🎓 Academic Submission

This project is ready for final academic submission with:
- ✅ Complete functionality
- ✅ Proper MVC architecture
- ✅ Database design and migrations
- ✅ API implementation
- ✅ Documentation
- ✅ Error handling
- ✅ Responsive design

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👥 Support

For issues or questions:
- Check the troubleshooting section
- Review API documentation
- Check Laravel documentation: https://laravel.com/docs

---

**Built with ❤️ using Laravel**
