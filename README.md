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
# 1. Клонирование репозитория
git clone https://github.com/ваш_логин/chaos-shop.git
cd chaos-shop

# 2. Установка зависимостей
composer install

# 3. Настройка окружения
copy .env.example .env
php artisan key:generate

# 4. Настройте файл .env (указать данные БД)

# 5. Создание базы данных
mysql -u root -p -e "CREATE DATABASE chaos_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Импорт структуры БД
mysql -u root -p chaos_shop < database/schema.sql

# 7. Запуск сервера
php artisan serve