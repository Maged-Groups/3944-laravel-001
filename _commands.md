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

## Database Migrations commands
### Create a migration -> create a table
```bash
php artisan make:migration create_posts
```
### Run pending migrations
```bash
php artisan migrate
```
### Undo last **batch**
```bash
php artisan migrate:rollback
```
### Undo specific steps
```bash
php artisan migrate:rollback --step=4
```
### Rollback then migrate in one command
```bash
php artisan migrate:refresh
```
### Drop all tables and run the migration from start
```bash
php artisan migrate:fresh
```


## List all routes
```bash
php artisan route:list
php artisan r:l

# API routes only
php artisan r:l --path=api
```

## Make models
```bash
php artisan make:model Post
php artisan make:model Post -m
php artisan make:model Post -c
php artisan make:model Post -cr
php artisan make:model Post -mcr

# All 8 classes with api resource controller
php artisan make:model PostStatus -a --api
```