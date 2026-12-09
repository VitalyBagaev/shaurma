<div class="col">
    <div class="card h-100 shadow-sm">
        <a href="{{ Route('productCard', $product->id) }}">
            <img src="{{ asset($product->photo) }}" class="card-img-top card-img-top-cover" alt="{{ $product->name }}">
        </a>
        <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $product->name }}</h5>
            @if ($product->categorie)
                <p class="card-text text-muted small mb-2">Категория: {{ $product->categorie->name }}</p>
            @endif
            <p class="fs-5 fw-bold mb-1">{{ $product->price }} ₽</p>
            <p class="text-muted small mb-3">В наличии: {{ $product->counts }} шт.</p>
            <div class="d-grid gap-2 mt-auto">
                <a href="{{ Route('productCard', $product->id) }}" class="btn btn-outline-dark">Подробнее</a>
                @auth
                    @if (Auth::user()->role != 'admin')
                        <form action="{{ Route('addProductToCart', $product->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="orderOperation" value="plus">
                            <button type="submit" class="btn btn-success w-100">В корзину</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
