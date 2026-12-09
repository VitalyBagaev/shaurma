<!DOCTYPE html>
<html lang="ru">
<x-head :title="$product->name . ' - Мир шаурмы'" />
<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <div class="card shadow-sm">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="{{ asset($product->photo) }}" class="img-fluid rounded-start product-detail-img w-100"
                        alt="{{ $product->name }}">
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4">
                        <h1 class="h2 fw-bold">{{ $product->name }}</h1>
                        @if ($product->categorie)
                            <p class="text-muted">Категория: {{ $product->categorie->name }}</p>
                        @endif
                        <p class="display-6 fw-bold mb-1">{{ $product->price }} ₽</p>
                        <p class="text-muted mb-4">В наличии: {{ $product->counts }} шт.</p>

                        <div class="d-flex flex-wrap gap-2">
                            @if (Auth::user() && Auth::user()->role != 'admin')
                                <form action="{{ Route('addProductToCart', $product->id) }}" method="post">
                                    @csrf
                                    <input type="hidden" name="orderOperation" value="plus">
                                    <button type="submit" class="btn btn-success btn-lg">В корзину</button>
                                </form>
                            @endif
                            <a href="{{ Route('catalog') }}" class="btn btn-outline-dark btn-lg">Вернуться в каталог</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>
</html>
