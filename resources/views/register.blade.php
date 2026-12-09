<!DOCTYPE html>
<html lang="ru">
<x-head title="Регистрация - Мир шаурмы" />
<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-5 flex-grow-1">
        <div class="card mx-auto" style="max-width: 480px;">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <img src="{{ asset('storage/logo/logo.jpg') }}" alt="Мир шаурмы" class="auth-logo">
                </div>
                <h1 class="h3 fw-bold text-center mb-4">Регистрация</h1>

                <form action="{{ Route('register') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" id="login" class="form-control"
                            name="login" placeholder="Логин" value="{{ old('login') }}">
                        @error('login')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" id="password" class="form-control"
                            name="password" placeholder="Пароль">
                        @error('password')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fullname" class="form-label">ФИО</label>
                        <input type="text" id="fullname" class="form-control"
                            name="fullname" placeholder="ФИО" value="{{ old('fullname') }}">
                        @error('fullname')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="text" id="phone" class="form-control"
                            name="phone" placeholder="Телефон" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" class="form-control"
                            name="email" placeholder="Email" value="{{ old('email') }}">
                        @error('email')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100 mb-3">Зарегистрироваться</button>
                </form>

                <p class="text-center text-muted mb-0">
                    Уже есть аккаунт?
                    <a href="{{ Route('authPage') }}">Войти</a>
                </p>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>
</html>
