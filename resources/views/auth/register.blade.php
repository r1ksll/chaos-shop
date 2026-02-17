<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | CHAOS</title>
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
        
        .register-card {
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
        
        .form-check-input:checked {
            background-color: #000;
            border-color: #000;
        }
        
        .form-check-input:focus {
            border-color: #000;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
        
        .vpn-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            border-radius: 0;
            font-size: 14px;
            margin-bottom: 20px;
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
        
        .divider {
            border-top: 1px solid #dee2e6;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="text-center mb-4">
                    <a href="/" class="chaos-logo">CHAOS</a>
                </div>
                
                
                <div class="text-center mb-4">
                    <h1 class="h2 mb-3">РЕГИСТРАЦИЯ</h1>
                    
                </div>
                
                
                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    
                    <div class="register-card mb-4">
                        <div class="card-body p-4">
                            
                            <div class="mb-4">
                                <label for="phone" class="form-label-chaos">ТЕЛЕФОН *</label>
                                <input type="tel" 
                                       class="form-control form-control-chaos @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone') }}" 
                                       required
                                       placeholder="+7 (___) ___-__-__">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="email" class="form-label-chaos">E-MAIL *</label>
                                <input type="email" 
                                       class="form-control form-control-chaos @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required
                                       placeholder="your@email.com">
                                <small class="text-muted">Укажите верный e-mail</small>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="last_name" class="form-label-chaos">ФАМИЛИЯ *</label>
                                <input type="text" 
                                       class="form-control form-control-chaos @error('last_name') is-invalid @enderror" 
                                       id="last_name" 
                                       name="last_name" 
                                       value="{{ old('last_name') }}" 
                                       required
                                       placeholder="Иванов">
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="first_name" class="form-label-chaos">ИМЯ *</label>
                                <input type="text" 
                                       class="form-control form-control-chaos @error('first_name') is-invalid @enderror" 
                                       id="first_name" 
                                       name="first_name" 
                                       value="{{ old('first_name') }}" 
                                       required
                                       placeholder="Иван">
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="name" class="form-label-chaos">ИМЯ ПОЛЬЗОВАТЕЛЯ *</label>
                                <input type="text" 
                                       class="form-control form-control-chaos @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required
                                       placeholder="ivanov">
                                <small class="text-muted">Для входа в систему</small>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="birth_date" class="form-label-chaos">ДАТА РОЖДЕНИЯ</label>
                                <input type="date" 
                                       class="form-control form-control-chaos @error('birth_date') is-invalid @enderror" 
                                       id="birth_date" 
                                       name="birth_date" 
                                       value="{{ old('birth_date') }}">
                                @error('birth_date')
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
                                       placeholder="Минимум 8 символов">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label-chaos">ПОДТВЕРДИТЕ ПАРОЛЬ *</label>
                                <input type="password" 
                                       class="form-control form-control-chaos" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       placeholder="Повторите пароль">
                            </div>
                            
                           
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input @error('privacy_policy') is-invalid @enderror" 
                                           type="checkbox" 
                                           id="privacy_policy" 
                                           name="privacy_policy" 
                                           value="1" 
                                           {{ old('privacy_policy') ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label" for="privacy_policy">
                                        Я принимаю условия <a href="#" class="link-chaos">политики конфиденциальности</a>
                                    </label>
                                    @error('privacy_policy')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-chaos-dark">
                                    ЗАРЕГИСТРИРОВАТЬСЯ
                                </button>
                            </div>
                            
                            
                            <div class="text-center">
                                <p class="mb-0">УЖЕ ЕСТЬ АККАУНТ? <a href="{{ route('login') }}" class="link-chaos fw-bold">ВОЙТИ</a></p>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                </form>
            </div>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    
    <script>
        document.getElementById('phone').addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            e.target.value = '+7' + (x[2] ? ' (' + x[2] : '') + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
        });
        
        
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Пароли не совпадают!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Пароль должен содержать минимум 8 символов!');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>