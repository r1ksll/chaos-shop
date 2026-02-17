<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CHAOS - Интернет-магазин одежды</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            padding-top: 70px; /* Отступ для фиксированной шапки */
        }
        
        /* Фиксированная шапка */
        .header-fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            z-index: 1000;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        
        /* Логотип */
        .logo-chaos {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 2px;
            text-decoration: none;
            color: #000;
            margin: 0;
        }
        
        /* Кнопки навигации */
        .nav-btn {
            color: #000;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 12px;
            margin-left: 5px;
            white-space: nowrap;
        }
        
        .nav-btn:hover {
            opacity: 0.7;
        }
        
        /* Бейджи для счетчиков */
        .nav-badge {
            font-size: 10px;
            padding: 2px 5px;
            position: absolute;
            top: -5px;
            right: -5px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    @include('partials.header')
    
    <!-- Main Content -->
    <main class="container mt-4">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('partials.footer')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @stack('scripts')
</body>
</html>