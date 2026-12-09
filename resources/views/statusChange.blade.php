<!DOCTYPE html>
<html lang="en">
<x-head/>
<body class="bg-light d-flex flex-column min-vh-100">
    <x-header />

    <main class="container py-4 flex-grow-1">
        <h1 class="h3 fw-bold page-title">Причина отмены заказа №{{ $order->id }}</h1>

        <div class="card mx-auto" style="max-width: 640px;">
            <div class="card-body p-4">
                <form action="{{ Route('cancellReason', $order->id) }}" method="post">
                    @csrf
                    <div class="mb-4">
                        <label for="reason" class="form-label">Причина</label>
                        <textarea id="reason" class="form-control"
                            name="reason" rows="4"
                            placeholder="Укажите причину отмены заказа">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="alert alert-danger mt-2 mb-0 py-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-danger w-100">Отправить причину</button>
                </form>
            </div>
        </div>
    </main>

    <x-footer />
    <x-script />
</body>
</html>
