# Laravel Redis Demo

This project demonstrates Redis caching implementation in Laravel with performance benchmarking.

## Installation of PHP-Redis Extension

### Update package list
```bash
sudo apt update
```

### Install PHP Redis extension
```bash
sudo apt install php-redis
```

### Restart Apache2
```bash
sudo systemctl restart apache2
```

## Verification

### Check if Redis extension is loaded
```bash
php -m | grep redis
```

### Or check in Apache PHP configuration
```bash
php -i | grep -i redis
```

### You can also create a phpinfo file to verify
```bash
echo "<?php phpinfo(); ?>"
```
Then visit `http://your-server/info.php` in browser and search for "redis"

## Install Redis on Ubuntu

```bash
sudo apt update
sudo apt install redis-server
```

## Configure Redis to run as a service

### Edit the Redis configuration:
```bash
sudo nano /etc/redis/redis.conf
```

Find the line `supervised no` and change it to:
```
supervised systemd
```

### Restart Redis service
```bash
sudo systemctl restart redis.service
sudo systemctl status redis.service
```

## Test Redis installation
```bash
redis-cli ping
```
Expected output: `PONG`

## Laravel Redis Setup

### Update your .env file:

```env
CACHE_STORE=redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel-redis-demo
DB_USERNAME=root
DB_PASSWORD=admin
```

### Clear config cache
```bash
php artisan config:clear
php artisan cache:clear
```

## Database Setup

### Create migration
```bash
php artisan make:migration create_products_table
```

### Create Product Model
```bash
php artisan make:model Product
```

### Create a Seeder to populate data
```bash
php artisan make:seeder ProductSeeder
```

### Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed --class=ProductSeeder
```

## Create Application Services

### Create a ProductService
File: `app/Services/ProductService.php`

### Create BenchmarkController
```bash
php artisan make:controller BenchmarkController
```

### Add routes
File: `routes/web.php`

## Testing & Benchmarking

### Start Laravel server
```bash
php artisan serve
```

### Test the endpoints

- Without cache: `http://localhost:8000/benchmark/without-cache`
- With cache: `http://localhost:8000/benchmark/with-cache`
- Compare performance: `http://localhost:8000/benchmark/compare`
- Clear cache (POST): `http://localhost:8000/benchmark/clear-cache`

### Create a Blade view for visual dashboard
File: `resources/views/benchmark.blade.php`

## Features

- Redis caching integration
- Performance benchmarking dashboard
- Cache vs. No-cache comparison
- Visual performance metrics

## License

This is a demo project for educational purposes.
