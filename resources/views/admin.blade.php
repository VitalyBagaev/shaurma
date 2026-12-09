<!DOCTYPE html>
<html lang="en">
<x-head title="Панель администратора - Мир шаурмы" />
<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold page-title">Панель администратора</h1>

        <form action="" method="get" id="formSort" class="d-flex flex-wrap gap-2 mb-4">
            <input type="radio" class="btn-check" name="btnradio" value="" id="filterAll" autocomplete="off"
                @if (!request()->filled('btnradio')) checked @endif>
            <label class="btn btn-outline-dark" for="filterAll">Всё</label>

            <input type="radio" class="btn-check" name="btnradio" value="status;new" id="filterNew" autocomplete="off"
                @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'status;new' ? 'checked' : '' }} @endisset>
            <label class="btn btn-outline-dark" for="filterNew">Новые</label>

            <input type="radio" class="btn-check" name="btnradio" value="status;work" id="filterWork" autocomplete="off"
                @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'status;work' ? 'checked' : '' }} @endisset>
            <label class="btn btn-outline-dark" for="filterWork">В работе</label>

            <input type="radio" class="btn-check" name="btnradio" value="status;success" id="filterSuccess" autocomplete="off"
                @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'status;success' ? 'checked' : '' }} @endisset>
            <label class="btn btn-outline-dark" for="filterSuccess">Выполнен</label>

            <input type="radio" class="btn-check" name="btnradio" value="status;cancelled" id="filterCancelled" autocomplete="off"
                @isset($_GET['btnradio']) {{ $_GET['btnradio'] == 'status;cancelled' ? 'checked' : '' }} @endisset>
            <label class="btn btn-outline-dark" for="filterCancelled">Отменённые</label>
        </form>

        <h2 class="h4 fw-bold mb-3">Заказы</h2>
        <div class="table-responsive card">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Номер</th>
                        <th>Создан</th>
                        <th>Изменён</th>
                        <th>Количество товаров</th>
                        <th>Статус</th>
                        <th>Оплата</th>
                        <th>ФИО</th>
                        <th>Адрес</th>
                        <th>Телефон</th>
                        <th>Дата и время доставки</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->created_at }}</td>
                            <td>{{ $order->updated_at }}</td>
                            <td>{{ $order->orderdetails->sum('counts') }} шт.</td>
                            <td style="min-width: 180px;">
                                @if ($order->status == 'new')
                                    <span class="badge text-bg-primary">Новый</span>
                                @elseif ($order->status == 'work')
                                    <span class="badge text-bg-warning">В работе</span>
                                @elseif ($order->status == 'success')
                                    <span class="badge text-bg-success">Выполнен</span>
                                @else
                                    <span class="badge text-bg-danger">Отменён</span>
                                    @if ($order->cancellReason)
                                        <div class="text-muted small mt-1">Причина: {{ $order->cancellReason->reason }}</div>
                                    @endif
                                @endif
                                <form action="{{ route('statusUpdate', $order->id) }}" method="post" class="mt-2">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm mb-2">
                                        <option value="new" @selected($order->status == 'new')>Новый</option>
                                        <option value="work" @selected($order->status == 'work')>В работе</option>
                                        <option value="success" @selected($order->status == 'success')>Выполнен</option>
                                        <option value="cancelled" @selected($order->status == 'cancelled')>Отменён</option>
                                    </select>
                                    @error('status')
                                        <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                                    @enderror
                                    <button type="submit" class="btn btn-dark btn-sm w-100">Поменять статус</button>
                                </form>
                            </td>
                            <td>{{ $order->payment == 'card' ? 'Картой' : 'Наличными' }}</td>
                            <td>{{ $order->user->fullname }}</td>
                            <td>{{ $order->address }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>
</html>
