<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ Route('catalog') }}">
            <img src="{{ asset('storage/logo/logo.jpg') }}" alt="Логотип">
            <span>Мир шаурмы</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Навигация">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route('catalog') }}">Каталог</a>
                </li>

                @auth
                    @if (Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route('admin') }}">Админ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route('productsAdmin') }}">Товары</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route('user') }}">Личный кабинет</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ Route('logout') }}">Выйти</a>
                    </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ Route('authPage') }}">Вход</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-dark ms-lg-2" href="{{ Route('registerPage') }}">Регистрация</a>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>