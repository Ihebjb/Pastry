# Pastry Shop MVC (PHP 8)

A clean PHP 8 MVC application for an artisanal pastry shop with roles: Administrator, Preparer, and Client. Features include product catalog, shopping cart, orders with multiple items, role-based dashboards, admin back office, and password reset via email token.

## Features

### 🎨 **Professional Templates**
- **Back Office**: StartBootstrap SB Admin 2 template (MIT License) - Modern admin dashboard with sidebar navigation
- **Front Office**: StartBootstrap Shop Homepage template (MIT License) - Beautiful e-commerce design with hero sections and product grids
- **Responsive Design**: Both templates are fully responsive and mobile-friendly

### 🏷️ **Category Management**
- Full CRUD operations for product categories
- Category images with upload support
- Sortable categories with drag-and-drop ordering
- Category-based product filtering
- Active/inactive status management

### 📸 **Image Upload System**
- Product image uploads (JPG, PNG, GIF, WebP)
- Category image uploads
- Automatic image deletion when products/categories are removed
- Organized upload directory structure

### 🔐 **Advanced Authentication**
- Password reset via email tokens
- Role-based access control (Admin, Preparer, Client)
- Session management with security features

## Requirements
- PHP >= 8.0
- MySQL 5.7+/MariaDB 10.3+
- Composer
- Web server (Apache with mod_rewrite) or PHP built-in server

## Setup
1. Install dependencies (for autoload only):
```bash
composer install
```

2. Configure database in `config/config.php`.

3. Create schema and seed data:
```sql
source database/schema.sql;
```

4. Set your base URL in `config/config.php` as `APP_URL`.

5. Create upload directories (if not exists):
```bash
mkdir -p public/uploads/products
mkdir -p public/uploads/categories
```

6. Serve the app from the `public/` directory:
- Apache: ensure `public/.htaccess` is active
- PHP server: `php -S localhost:8000 -t public`

## Default Users
- Admin: `admin@pastryshop.com` / `password`
- Preparer: `preparer@pastryshop.com` / `password`
- Client: `client@pastryshop.com` / `password`

Note: The seed passwords use the PHP default bcrypt hash (`password`).

## Roles & Capabilities

### 👑 **Administrator**
- Manage users (clients, preparers)
- Manage product categories with images
- Manage products with image uploads
- View and manage all orders
- Generate reports and analytics
- System settings and configuration

### 👨‍🍳 **Preparer**
- View pending/in_preparation orders
- Update order preparation statuses
- Access to order management tools

### 🛒 **Client**
- Browse product catalog by categories
- Add products to shopping cart
- Complete checkout process
- View order status and history
- Manage personal profile

## Tech Overview
- **MVC Architecture**: Strict separation with `core/Controller`, `core/Model`, `core/Router`, `core/Database` (PDO)
- **Templates**: Professional free templates integrated with custom layouts
- **Views**: Organized in `app/views` with front/back office layouts
- **Routing**: Clean URLs defined in `public/index.php`
- **Authentication**: Sessions with password hashing (`password_hash` and `password_verify`)
- **Password Reset**: Token-based system with email simulation
- **Image Management**: Secure file uploads with validation

## Security Features
- Prepared statements via PDO
- Role-based access control in controllers
- Server-side validation
- Secure file upload handling
- CSRF protection through session validation

## Database Schema
- **users**: User accounts with roles
- **categories**: Product categories with images and ordering
- **products**: Products linked to categories with image support
- **orders**: Customer orders with status tracking
- **order_items**: Individual items within orders
- **password_resets**: Password reset tokens

## Useful URLs

### Public Pages
- `/` - Home page with featured products
- `/catalog` - Product catalog with category filtering
- `/about` - About us page
- `/contact` - Contact form

### Authentication
- `/auth/login` - User login
- `/auth/register` - User registration
- `/auth/forgot` - Password reset request
- `/auth/reset-password?token=...` - Password reset

### Shopping
- `/cart` - Shopping cart
- `/checkout` - Checkout process
- `/orders` - Order history (clients) / All orders (staff)

### Admin Panel
- `/dashboard` - Role-based dashboard
- `/categories` - Category management
- `/products` - Product management
- `/admin/users` - User management
- `/admin/orders` - Order management
- `/admin/reports` - Analytics and reports
- `/admin/settings` - System settings

## Development
- **Autoload**: PSR-4 namespaces `App\` (app/) and `Core\` (core/)
- **New Routes**: Add in `public/index.php`
- **New Views**: Create under `app/views`
- **New Models**: Extend `Core\Model` base class
- **New Controllers**: Extend `Core\Controller` base class

## Template Integration
The application uses two professional free templates:

1. **SB Admin 2** (Back Office): Modern admin dashboard with sidebar navigation, perfect for administrative tasks
2. **Shop Homepage** (Front Office): Beautiful e-commerce design with hero sections, product grids, and shopping features

Both templates are fully integrated with the MVC architecture and maintain consistent styling across the application.

## License
MIT