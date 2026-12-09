<!DOCTYPE html>
<html lang="en">
<x-head :title="(isset($category->id) ? 'Редактирование' : 'Добавление') . ' категории'" />

<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold border-bottom pb-2 mb-4">
            @isset($category->id)
                Редактирование категории
            @else
                Добавление категории
            @endisset
        </h1>

        <div class="card shadow-sm mx-auto" style="max-width: 480px;">
            <div class="card-body p-4">
                <form
                    action="{{ isset($category->id) ? route('updateCategory', $category->id) : route('categoryStore') }}"
                    method="post">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="form-label">Название категории</label>
                        <input type="text" id="name" class="form-control" name="name" placeholder="Название"
                            @isset($category->id) value="{{ $category->name }} @else {{value(old('content'))}} @endisset">
                        @error('name')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        @isset($category->id)
                            Сохранить изменения
                        @else
                            Добавить категорию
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