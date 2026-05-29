# Donut Delight Ordering System

## Project Title and Description
Donut Delight Ordering System is a responsive Laravel-based website for browsing donut products, adding items to cart, placing orders, and managing products and orders in an admin panel.

## Website Concept and Purpose
The concept is an online donut shop. Its purpose is to demonstrate web development skills required in the midterm exam: responsive design, organized code, Bootstrap layout, Laravel routing/controllers/views, JavaScript-ready UI behavior, and working interactive features.

## Tools and Technologies Used
- Laravel
- PHP
- Blade
- HTML5
- CSS / Bootstrap 5
- JavaScript via Bootstrap bundle
- MySQL
- Laravel Sanctum API authentication
- Flutter with Provider state management
- Git / Bitbucket

## Developed Pages and Features
- Home page with hero section and featured products
- Products page with search and category filter
- Product details page
- Cart page with quantity update, remove, and clear cart
- Checkout page with customer form
- Order success page
- About page
- Account page with recent orders
- Admin product CRUD
- Admin order status management
- REST API authentication: `POST /api/login`, `POST /api/register`, `POST /api/logout`, `GET /api/profile`
- REST API CRUD: `/api/products` and `/api/orders`
- Flutter mobile client in `donut_flutter` with Login, Dashboard, Product List, Create/Edit Product Form, and Settings/Profile screens
- Logical and physical ERD in `docs/ERD.md`

## Repository Link
Add your Bitbucket repository link here before submission.

## Screenshots of Developed Pages
Add screenshots here before final submission:
1. Home page
2. Products page
3. Cart page
4. Checkout page
5. Admin products page
6. Admin orders page

## Setup Instructions
1. Run `composer install`
2. Update `.env` with your MySQL database credentials
3. Run `php artisan key:generate`
4. Run `php artisan migrate:fresh --seed`
5. Run `php artisan serve`
6. From `donut_flutter`, run `flutter pub get`
7. Run the Flutter app with `flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api` for Android emulator or `http://127.0.0.1:8000/api` for desktop

## Notes for Rubric Alignment
This system was prepared to align with the PDF rubric by focusing on:
- semantic and organized page structure
- clean Bootstrap styling
- responsiveness on mobile and desktop
- working navigation and functionality
- maintainable Laravel project organization
