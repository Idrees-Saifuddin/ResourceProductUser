# Laravel MVC Demo Project

## Overview

This project is a simple demonstration of the **MVC architecture using Laravel**.
It was created to explain core Laravel concepts such as routing, controllers, models, views, authentication middleware, and resourceful CRUD operations.

The project implements two main modules:

* **Users Management**
* **Products Management**

Each module demonstrates how Laravel handles **CRUD operations using resource controllers and Blade views**.

---

# Tech Stack

* PHP
* Laravel
* MySQL
* Blade Template Engine
* Tailwind CSS

---

# Requirements

Make sure the following are installed on your system:

* PHP >= 8.1
* Composer
* MySQL
* Node.js & NPM

---

# Installation Guide

## 1. Clone the Repository

```bash
git clone <repository-url>
cd laravel-mvc-demo
```

---

## 2. Install Dependencies

```bash
composer install
```

---

## 3. Copy Environment File

```bash
cp .env.example .env
```

---

## 4. Configure Database

Update your `.env` file:

```env
DB_DATABASE=laravel_demo
DB_USERNAME=root
DB_PASSWORD=
```

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 6. Run Database Migrations

```bash
php artisan migrate
```

---

## 7. Run Database Seeders (Optional)

```bash
php artisan db:seed
```

---

## 8. Install Frontend Dependencies

```bash
npm install
```

---

## 9. Compile Frontend Assets

```bash
npm run dev
```

---

## 10. Run the Application

```bash
php artisan serve
```

Visit:

```
http://127.0.0.1:8000
```

---

# Features Implemented

## Authentication

Authentication is implemented using Laravel's built-in authentication scaffolding.

Authenticated users can:

* Login
* Register
* Manage their own products

---

# Modules

## Users Module

Demonstrates:

* Listing users
* Creating users
* Editing users
* Deleting users

---

## Products Module

Products are linked with authenticated users.

Features:

* Create product
* Edit product
* Delete product
* View user-specific products

Each product contains:

* Name
* Brand
* Category
* Description
* User ID

---

# Concepts Demonstrated

## 1. MVC Architecture

### Model

Represents database tables and handles data logic.

Example:

```
App\Models\Product
```

---

### View

Responsible for UI using Blade templates.

Example:

```
resources/views/products/index.blade.php
```

---

### Controller

Handles business logic and communicates between models and views.

Example:

```
App\Http\Controllers\ProductController
```

---

# Resource Controllers

Laravel provides **resource controllers** to simplify CRUD operations.

Example:

```php
Route::resource('products', ProductController::class);
```

This automatically generates routes for:

| Method | Route               | Purpose          |
| ------ | ------------------- | ---------------- |
| GET    | /products           | List Products    |
| GET    | /products/create    | Show Create Form |
| POST   | /products           | Store Product    |
| GET    | /products/{id}/edit | Edit Form        |
| PUT    | /products/{id}      | Update Product   |
| DELETE | /products/{id}      | Delete Product   |

---

# Middleware Usage

Routes are protected using authentication middleware.

Example:

```php
Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});
```

This ensures only logged-in users can access product routes.

---

# Validation

Laravel request validation is used before storing or updating data.

Example:

```php
$request->validate([
    'name' => 'required',
    'brand' => 'required',
    'category' => 'required',
    'description' => 'required'
]);
```

---

# Database Relationships

Each product belongs to a user.

Example:

```
User → hasMany → Products
Product → belongsTo → User
```

This allows users to manage their own products.

---

# Key Laravel Concepts Covered

* MVC Architecture
* Resource Routing
* Authentication Middleware
* Request Validation
* Blade Templates
* Eloquent ORM
* CRUD Operations

---

# Project Structure Overview

```
app
 └── Http
     └── Controllers
         ├── Controller.php
         ├── ProductController.php
         └── UserController.php

app
 └── Models
     ├── Product.php
     └── User.php

resources
 └── views
     ├── products
     └── users
```

---

# What This Project Teaches

This project demonstrates how to:

* Build a CRUD system using Laravel
* Implement MVC architecture
* Use resourceful controllers
* Protect routes with middleware
* Validate user input
* Connect models with authenticated users
* Structure a Laravel project properly

---

# Future Improvements

Possible improvements include:

* Role based access control
* API implementation
* Pagination
* Product image uploads
* REST API with Laravel Sanctum
* Unit & Feature testing

---

# Conclusion

This project provides a simple but practical demonstration of building an MVC-based CRUD application using Laravel. It highlights how Laravel simplifies application development with built-in tools for routing, authentication, database management, and templating.
