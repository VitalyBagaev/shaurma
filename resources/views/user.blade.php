<!DOCTYPE html>
<html lang="ru">
<x-head title="Личный кабинет - Мир шаурмы" />

<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold page-title">Личный кабинет</h1>

        <h2 class="h4 fw-bold mb-3">Корзина</h2>
        @forelse ($carts as $cart)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center g-3">
                        <div class="col-auto">
                            <a href="{{ Route('productCard', $cart->product->id) }}">
                                <img src="{{ asset($cart->product->photo) }}" class="rounded cart-thumb"
                                    alt="{{ $cart->product->name }}">
                            </a>
                        </div>
                        <div class="col">
                            <h5 class="mb-1">{{ $cart->product->name }}</h5>
                            <p class="text-muted small mb-2">{{ $cart->product->price }} ₽ за шт.</p>
                            <div class="d-flex align-items-center gap-2">
                                <form action="{{ Route('addProductToCart', $cart->product->id) }}" method="post">
                                    @csrf
                                    <input type="hidden" name="orderOperation" value="minus">
                                    <button type="submit" class="btn btn-outline-dark btn-sm">-</button>
                                </form>
                                <span class="fw-semibold">{{ $cart->counts }}</span>
                                <form action="{{ Route('addProductToCart', $cart->product->id) }}" method="post">
                                    @csrf
                                    <input type="hidden" name="orderOperation" value="plus">
                                    <button type="submit" class="btn btn-outline-dark btn-sm">+</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-auto text-end">
                            <div class="fw-bold fs-5">{{ $cart->product->price * $cart->counts }} ₽</div>
                            <form action="{{ Route('deleteProductFromCart', $cart->id) }}" method="post" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-secondary border-0">Ваша корзина пуста.</div>
        @endforelse

        @if ($carts->isNotEmpty())
            @php
                $cartTotal = $carts->sum(fn($cart) => $cart->product->price * $cart->counts);
            @endphp
            <div class="d-flex justify-content-between align-items-center fs-4 fw-bold border-top pt-3 mb-4">
                <span>Итого:</span>
                <span>{{ $cartTotal }} ₽</span>
            </div>
        @endif

        <div class="card mb-5">
            <div class="card-body">
                <h2 class="h4 fw-bold mb-4">Оформление заказа</h2>
                @error('error')
                    <div class="alert alert-danger mb-3 py-2">{{ $message }}</div>
                @enderror
                <form action="{{ Route('placeAnOrder') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="address" class="form-label">Адрес</label>
                        <input type="text" id="address" class="form-control" name="address" placeholder="Адрес"
                            value="{{ old('address') }}">
                        @error('address')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="text" id="phone" class="form-control" name="phone" placeholder="Телефон"
                            value="{{ old('phone', Auth::user()->phone) }}">
                        @error('phone')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Желаемая дата доставки</label>
                        <input type="date" id="date" class="form-control" name="date"
                            value="{{ old('date') }}">
                        @error('date')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="payment" class="form-label">Тип оплаты</label>
                        <select name="payment" id="payment" class="form-select">
                            <option value="card" @selected(old('payment', 'card') == 'card')>Картой</option>
                            <option value="cache" @selected(old('payment') == 'cache')>Наличными</option>
                        </select>
                        @error('payment')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-dark btn-lg w-100" @disabled($carts->isEmpty())>Оформить заказ</button>
                </form>
            </div>
        </div>

        <h2 class="h4 fw-bold mb-3">Мои заказы</h2>
        @if ($orders->isEmpty())
            <div class="alert alert-secondary border-0">Заказов пока нет.</div>
        @else
            <div class="table-responsive card">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Номер</th>
                            <th>Количество товаров</th>
                            <th>Статус</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>{{ $order->orderdetails->sum('counts') }} шт.</td>
                                <td>
                                    @if ($order->status == 'new')
                                        <span class="badge text-bg-primary">Новый</span>
                                    @elseif ($order->status == 'work')
                                        <span class="badge text-bg-warning">В работе</span>
                                    @elseif ($order->status == 'success')
                                        <span class="badge text-bg-success">Выполнен</span>
                                    @else
                                        <span class="badge text-bg-danger">Отменён</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($order->status == 'new')
                                        <form action="{{ Route('deleteOrder', $order->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                Удалить
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>

    <x-footer />
    <x-script />
</body>

</html>