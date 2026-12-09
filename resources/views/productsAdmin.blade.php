<!DOCTYPE html>
<html lang="ru">
<x-head title="Управление товарами - Мир шаурмы" />

<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold border-bottom pb-2 mb-4">Управление товарами</h1>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ Route('addProduct') }}" class="btn btn-dark">Добавить товар</a>
            <a href="{{ Route('addCategory') }}" class="btn btn-outline-dark">Добавить категорию</a>
        </div>

        <h2 class="h4 fw-bold mb-3">Категории</h2>
        <div class="card shadow-sm mb-5">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Название</th>
                            <th style="min-width: 220px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ Route('editCategory', $category->id) }}"
                                            class="btn btn-outline-dark btn-sm">Редактировать</a>
                                        <form action="{{ Route('deleteCategory', $category->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-muted">Категорий пока нет</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <h2 class="h4 fw-bold mb-3">Товары</h2>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Фото</th>
                            <th>Наименование</th>
                            <th>Количество</th>
                            <th>Категория</th>
                            <th>Цена</th>
                            <th style="min-width: 220px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <img src="{{ asset($product->photo) }}" class="rounded admin-product-img"
                                        alt="{{ $product->name }}">
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->counts }}</td>
                                <td>{{ $product->categorie?->name ?? '—' }}</td>
                                <td>{{ $product->price }} ₽</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ Route('editProduct', $product->id) }}"
                                            class="btn btn-outline-dark btn-sm">Редактировать</a>
                                        <form action="{{ Route('deleteProduct', $product->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted">Товаров пока нет</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>

</html>
