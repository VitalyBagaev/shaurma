<!DOCTYPE html>
<html lang="ru">
<x-head />

<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold border-bottom pb-2 mb-4">
            @isset($product->id)
                Редактирование товара
            @else
                Добавление товара
            @endisset
        </h1>

        <div class="card shadow-sm mx-auto" style="max-width: 640px;">
            <div class="card-body p-4">
                <form action="{{ isset($product->id) ? Route('updateProduct', $product->id) : Route('storeProduct') }}"
                    method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Название товара</label>
                        <input type="text" id="name" class="form-control" name="name" placeholder="Имя товара"
                            @isset($product->id) value="{{ $product->name }} @endisset">
                        @error('name')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="categorie_id" class="form-label">Категория товара</label>
                        <select name="categorie_id" id="categorie_id" class="form-select">
                            @foreach ($category as $categor)
                                <option value="{{ $categor->id }}" @isset($product->id)
                                value="{{ $product->category }} @endisset">
                                    {{ $categor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="counts" class="form-label">Количество</label>
                        <input type="text" id="counts" class="form-control" name="counts"
                            placeholder="Количество товара" @isset($product->id)
                            value="{{ $product->counts }} @endisset">
                        @error('counts')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Цена</label>
                        <input type="text" id="price" class="form-control" name="price" placeholder="Цена товара"
                            @isset($product->id) value="{{ $product->price }} @endisset">
                        @error('price')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label">Фото товара</label>
                        <input type="file" id="photo" class="form-control" name="photo">
                        @error('photo')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                        @isset($product)
                            <img src="{{ asset($product->photo) }}" alt="">
                        @endisset
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        @isset($product->id)
                            Сохранить изменения
                        @else
                            Добавить товар
                        @endisset
                    </button>
                </form>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>

</html>