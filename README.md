# CHAOS - Интернет-магазин одежды

![CHAOS Logo](https://via.placeholder.com/400x100/000000/FFFFFF?text=CHAOS)

Магазин одежды премиум-класса на Laravel 11 с Bootstrap 5.

## 🚀 Быстрый старт

### Требования
- PHP 8.1+
- MySQL 5.7+ или MariaDB
- Composer 2.0+
- Git

### Установка за 5 минут

```bash

git clone https://github.com/ваш_логин/chaos-shop.git
cd chaos-shop


composer install


copy .env.example .env
php artisan key:generate



mysql -u root -p -e "CREATE DATABASE chaos_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"


mysql -u root -p chaos_shop < database/schema.sql


php artisan serve