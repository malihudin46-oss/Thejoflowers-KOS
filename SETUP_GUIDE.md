# Thejoflowers - Korean Florist E-commerce Setup Guide

## Overview

This guide will help you set up Thejoflowers, a comprehensive Korean-themed florist e-commerce application built with Laravel 11 + Vue 3 + Inertia.js.

## Prerequisites

- PHP 8.2 or higher
- Node.js 18 or higher
- MySQL 8.0 or higher
- Composer
- NPM or Yarn
- Git

## Installation Steps

### 1. Clone the Repository
```bash
git clone <repository-url>
cd thejoflowers
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node.js Dependencies
```bash
npm install
```

### 4. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure Database
Edit your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thejoflowers
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run Database Migrations
```bash
php artisan migrate
```

### 7. Seed Database (Optional)
```bash
php artisan db:seed
```

### 8. Create Storage Links
```bash
php artisan storage:link
```

### 9. Compile Frontend Assets
```bash
npm run build
```

### 10. Start Development Server
```bash
# For Laravel
php artisan serve

# For Vite (in another terminal)
npm run dev
```

## Environment Variables Configuration

### Required Variables
```env
# Application
APP_NAME="Thejoflowers - Korean Florist"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thejoflowers
DB_USERNAME=root
DB_PASSWORD=

# Midtrans Payment Gateway
MIDTRANS_SERVER_KEY=your_midtrans_server_key
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_MERCHANT_ID=your_midtrans_merchant_id
MIDTRANS_ENVIRONMENT=sandbox

# RajaOngkir Shipping API
RAJAONGKIR_API_KEY=your_rajaongkir_api_key
RAJAONGKIR_ACCOUNT_TYPE=starter
RAJAONGKIR_ORIGIN_CITY=your_city_id

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your_mail_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls

# File Upload
FILESYSTEM_DISK=public
```

## Key Features Implemented

### ✅ Frontend
- **Vue 3** with Composition API
- **Inertia.js** for SPA-like experience
- **Tailwind CSS** with Korean aesthetic color scheme
- **Alpine.js** for interactive components
- **Responsive Design** optimized for mobile and desktop
- **Multi-language Support** (Indonesian/English)

### ✅ Backend
- **Laravel 11** with modern architecture
- **Eloquent Models** with UUID primary keys
- **Database Migrations** for complete e-commerce schema
- **Service Classes** for payment and shipping integration
- **Middleware** for language handling

### ✅ E-commerce Features
- **Product Management** with categories and images
- **Shopping Cart** with session support
- **Order Processing** with status tracking
- **Customer Management** with addresses
- **Payment Integration** with Midtrans Snap
- **Shipping Integration** with RajaOngkir

### ✅ User Experience
- **Authentication** system
- **User Profiles** with order history
- **Admin Dashboard** (planned)
- **Language Switcher** with real-time translation
- **Search Functionality** for products
- **Responsive Navigation** with mobile menu

## Color Scheme

The application uses a Korean-inspired aesthetic with these colors:
- Sky Blue: `#A7D8F0`
- Cloud Blue: `#D7ECFA`
- Sunshine Yellow: `#F7D74C`
- Pastel Green: `#B7D8A8`
- Warm Beige: `#F3E8D3`
- Coral Peach: `#F6B6A5`
- Soft Brown: `#A97C50`

## File Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Web/
│   │   └── Middleware/
│   │       └── SetLocale.php
│   ├── Models/
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── Customer.php
│   │   └── ...
│   ├── Services/
│   │   ├── MidtransService.php
│   │   └── RajaOngkirService.php
│   └── Traits/
│       └── HasUuid.php
├── resources/
│   ├── js/
│   │   ├── Components/
│   │   ├── Layouts/
│   │   └── Pages/
│   └── css/
├── database/
│   └── migrations/
├── lang/
│   ├── id/
│   └── en/
└── storage/
    └── app/public/
```

## API Integrations

### Midtrans Payment Gateway
- **Sandbox Environment**: For testing
- **Production Environment**: For live transactions
- **Webhook Support**: For payment notifications
- **Multiple Payment Methods**: Credit cards, e-wallets, bank transfers

### RajaOngkir Shipping API
- **Domestic Shipping**: JNE, TIKI, POS, etc.
- **Real-time Rates**: Calculate shipping costs
- **Tracking Integration**: Track package delivery
- **City/Coverage**: Complete Indonesian coverage

## Development Guidelines

### Code Style
- Follow PSR-12 for PHP
- Use Vue 3 Composition API
- Implement Tailwind CSS classes
- Write meaningful comments and documentation

### Testing
- Write unit tests for models and services
- Create feature tests for controllers
- Test user authentication and authorization
- Validate API integrations

### Security
- Validate all user inputs
- Sanitize database queries
- Implement CSRF protection
- Use HTTPS in production
- Store API keys securely

## Deployment

### Production Checklist
1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Configure production database
3. Set up SSL certificate
4. Configure cron jobs for scheduled tasks
5. Set up file backups
6. Monitor application logs
7. Test payment gateway in production

### Recommended Hosting
- **Shared Hosting**: DigitalOcean, Linode, Vultr
- **Managed Hosting**: Laravel Forge, Vapor
- **Cloud**: AWS, Google Cloud, Azure

## Support

For questions or support:
1. Check the documentation files in `/documentation/`
2. Review the code comments
3. Check Laravel and Vue.js official documentation
4. Contact the development team

## License

This project is licensed under the MIT License. See LICENSE file for details.

---

**Happy Coding with Thejoflowers! 🌸**