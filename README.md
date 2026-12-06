# SHOPNOVA — Laravel 12 Multi-Category E-Commerce Platform

**Tagline:** *Everything You Love, All in One Place.*

SHOPNOVA is a complete, production-oriented multi-category e-commerce application built on **Laravel 12**, **PHP 8.2+**, **MySQL 8 / SQLite**, **Tailwind CSS v4**, **Alpine.js**, **Swiper.js**, **Chart.js**, **Lucide Icons**, **Razorpay**, and **Cash on Delivery (COD)**.

---

## Key Features

- **Customer Storefront (`/`)**: Announcement bar, sticky header with autocomplete search, hierarchical category mega menu, Swiper hero slider, shop-by-category grid, trending products, flash sale countdown timer, featured/best-seller/new-arrival/recommended sections, brand showcase, verified customer reviews, newsletter signup, Instagram-style gallery, and footer.
- **Catalog & Filtering (`/shop`)**: Multi-facet filtering (keyword/SKU, category, brand, price range, minimum rating, in-stock toggle), sorting, pagination, grid/list view switcher, recently viewed products, product detail gallery, size/color variants, and JSON-LD Schema (`Organization`, `Product`).
- **Cart, Coupons & Indian Checkout**: Guest session cart with automatic merge on login, server-side `bcmath` subtotal/discount/GST/shipping/COD calculations, coupon validation (percentage/fixed, min cart, max discount, per-customer limits), PIN-code shipping serviceability.
- **Razorpay & Cash on Delivery**: Server-side Razorpay order creation, HMAC-SHA256 signature verification, CSRF-exempt webhook endpoint (`/webhooks/razorpay`) with signature & idempotency protection, COD eligibility & fee handling, and admin refund support.
- **Customer Dashboard (`/account`)**: Overview metrics, profile & password update, Indian address book, order history, shipment tracking (`/orders/{order}/track`), order cancellation with automatic stock release, return requests, wishlist with move-to-cart, and GST Tax Invoice PDF download.
- **Admin Dashboard (`/admin`)**: Role-based access control (`Super Admin`, `Store Manager`, `Content Editor`), real database analytics & Chart.js sales trends, Products CRUD + Image Manager + CSV Import/Export, Hierarchical Categories CRUD, Brands CRUD, Inventory low-stock monitor, Orders/Shipments/Payments/Returns/Refunds, Coupons, Customers, Banners, Reviews moderation, Blogs, CMS Pages, Contact Messages, Subscribers, Staff & Roles, Settings, and Audit Logs.

---

## Demo Accounts (Seeded)

| Role | Email | Password | Login URL |
|---|---|---|---|
| Super Admin | `admin@shopnova.in` | `Admin@1234` | `/admin/login` |
| Store Manager | `manager@shopnova.in` | `Manager@1234` | `/admin/login` |
| Customer | `customer@shopnova.in` | `Customer@1234` | `/login` |

Sample Coupon Codes: `NOVA10` (10% off above ₹1,499), `WELCOME500` (₹500 off above ₹3,999).

---

## Local Setup

```bash
composer install
npm ci
npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Run automated tests:

```bash
php artisan test
```

---

## Production Deployment Checklist

1. Configure `.env` with `APP_ENV=production`, `APP_DEBUG=false`, MySQL 8 credentials (`DB_CONNECTION=mysql`), live `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`, and SMTP mail credentials.
2. Run production optimization commands:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   php artisan migrate --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
3. **Queue Worker** (Supervisor / systemd):
   ```bash
   php artisan queue:work --sleep=3 --tries=3 --max-time=3600
   ```
4. **Laravel Scheduler** (Cron):
   ```cron
   * * * * * cd /var/www/shopnova && php artisan schedule:run >> /dev/null 2>&1
   ```
5. **Security & Backups**: Serve exclusively over HTTPS/TLS (Nginx + Let's Encrypt), restrict public webroot to `public/`, configure daily `mysqldump` + `storage/app/public` backups, and set log rotation.
