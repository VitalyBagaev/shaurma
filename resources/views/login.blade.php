<!DOCTYPE html>
<html lang="en">
<x-head title="Вход - Мир шаурмы" />
<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-5 flex-grow-1">
        <div class="card mx-auto" style="max-width: 420px;">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <img src="{{ asset('storage/logo/logo.jpg') }}" alt="Мир шаурмы" class="auth-logo">
                </div>
                <h1 class="h3 fw-bold text-center mb-4">Вход</h1>

                <form action="{{ Route('auth') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" id="login" class="form-control"
                            name="login" placeholder="Логин" value="{{ old('login') }}" >
                        @error('login')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" id="password" class="form-control"
                            name="password" placeholder="Пароль" >
                        @error('password')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-dark w-100 mb-3">Войти</button>
                </form>

                <p class="text-center text-muted mb-0">
                    Нет аккаунта?
                    <a href="{{ Route('registerPage') }}">Зарегистрироваться</a>
                </p>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>
</html>
