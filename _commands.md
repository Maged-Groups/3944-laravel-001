# Laravel Commands

## Install Laravel installer (one time)
```bash
composer global require laravel/installer
```

## Create new App
```bash
laravel new
```

## Run the app
```bash
php artisan serve
# OR
php artisan ser
```

## Install Sanctum API
```bash
php artisan install:api
```

## Create a new controller
```bash
# Empty Controller (no methods)
php artisan make:controller OrderController

# With Resource Controller methods (7 methods)
php artisan make:controller OrderController -r

# With API Resource Controller methods (5 methods)
php artisan make:controller OrderController -r --api
```

