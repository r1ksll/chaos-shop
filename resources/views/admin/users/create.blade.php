@extends('layouts.app')

@section('title', 'Добавление пользователя')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Добавление нового пользователя</h1>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Имя пользователя *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Телефон</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Имя</label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Фамилия</label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Дата рождения</label>
                <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Пароль *</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Подтверждение пароля *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            
            <div class="col-md-12 mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_admin" class="form-check-input" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                    <label class="form-check-label">Администратор</label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-dark">Сохранить</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection