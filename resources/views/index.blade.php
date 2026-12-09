<!DOCTYPE html>
<html lang="en">
<x-head title="Каталог - Мир шаурмы" />

<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold page-title">Каталог</h1>

        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h6 text-uppercase text-muted mb-3">Сортировка</h2>
                        <form action="" method="get" id="formSort" class="d-grid gap-2 mb-4">
                            <input type="radio" class="btn-check" name="btnradio" value="created_at;desc" id="sort1"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'created_at;desc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort1">Новизне с начала</label>

                            <input type="radio" class="btn-check" name="btnradio" value="created_at;asc" id="sort2"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'created_at;asc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort2">Новизне с конца</label>

                            <input type="radio" class="btn-check" name="btnradio" value="name;asc" id="sort3"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'name;asc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort3">Названию с начала</label>

                            <input type="radio" class="btn-check" name="btnradio" value="name;desc" id="sort4"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'name;desc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort4">Названию с конца</label>

                            <input type="radio" class="btn-check" name="btnradio" value="price;asc" id="sort5"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'price;asc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort5">Цене с меньшей</label>

                            <input type="radio" class="btn-check" name="btnradio" value="price;desc" id="sort6"
                                autocomplete="off" @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'price;desc' ? 'checked' : '' }} @endisset>
                            <label class="btn btn-outline-dark" for="sort6">Цене с большей</label>
                        </form>

                        <h2 class="h6 text-uppercase text-muted mb-3">Категории</h2>
                        <div class="d-grid gap-2">
                            <a href="{{ Route('catalog') }}" class="btn btn-outline-secondary">Всё</a>
                            @foreach ($categories as $categorie)
                                <a href="{{ Route('filtration', $categorie->id) }}" class="btn btn-outline-secondary">
                                    {{ $categorie->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
                    @forelse ($products as $product)
                        <x-product_card :product="$product" />
                    @empty
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">Товары не найдены.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>

</html>