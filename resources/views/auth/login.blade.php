<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | CHAOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #f8f9fa;
        }
        
        .chaos-logo {
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 3px;
            text-decoration: none;
            color: #000;
        }
        
        .login-card {
            border-radius: 0;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .form-control-chaos {
            border-radius: 0;
            border: 1px solid #000;
            padding: 12px 15px;
            font-size: 16px;
        }
        
        .form-control-chaos:focus {
            border-color: #000;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
        
        .btn-chaos-dark {
            border-radius: 0;
            background: #000;
            color: white;
            padding: 12px;
            font-size: 16px;
            font-weight: 500;
            border: 1px solid #000;
        }
        
        .btn-chaos-dark:hover {
            background: #333;
            border-color: #333;
        }
        
        .btn-chaos-outline {
            border-radius: 0;
            background: white;
            color: #000;
            padding: 12px;
            font-size: 16px;
            font-weight: 500;
            border: 1px solid #000;
        }
        
        .btn-chaos-outline:hover {
            background: #000;
            color: white;
        }
        
        .link-chaos {
            color: #000;
            text-decoration: none;
            font-weight: 500;
        }
        
        .link-chaos:hover {
            text-decoration: underline;
        }
        
        .form-label-chaos {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .remember-me {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="text-center mb-4">
                    <a href="/" class="chaos-logo">CHAOS</a>
                </div>
                
               
                <div class="text-center mb-4">
                    <h1 class="h2 mb-3">ВХОД В АККАУНТ</h1>
                </div>
                
               
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="login-card mb-4">
                        <div class="card-body p-4">
                           
                            <div class="mb-4">
                                <label for="email" class="form-label-chaos">E-MAIL *</label>
                                <input type="email" 
                                       class="form-control form-control-chaos @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required
                                       placeholder="your@email.com"
                                       autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="password" class="form-label-chaos">ПАРОЛЬ *</label>
                                <input type="password" 
                                       class="form-control form-control-chaos @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required
                                       placeholder="Введите ваш пароль">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                           
                            <div class="mb-4 remember-me">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="remember" 
                                           name="remember" 
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Запомнить меня
                                    </label>
                                </div>
                            </div>
                            
                           
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-chaos-dark">
                                    ВОЙТИ
                                </button>
                            </div>
                            
                            
                            <div class="text-center">
                                <p class="mb-0">ЕЩЕ НЕТ АККАУНТА? <a href="{{ route('register') }}" class="link-chaos fw-bold">ЗАРЕГИСТРИРОВАТЬСЯ</a></p>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                </form>
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>