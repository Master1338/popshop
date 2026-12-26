@extends('layouts.app')

@section('title', 'Заказ №' . $order->id)

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <h4 class="mb-3">Заказ №{{ $order->id }}</h4>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <p class="mb-2"><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    <p class="mb-2"><strong>Аккаунт:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
                    <p class="mb-2"><strong>Получатель:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-2"><strong>Телефон:</strong> {{ $order->phone }}</p>
                    <p class="mb-2"><strong>Адрес:</strong> {{ $order->address }}</p>
                    @if ($order->comment)
                        <p class="mb-2"><strong>Комментарий:</strong> {{ $order->comment }}</p>
                    @endif
                    <p class="mb-0"><strong>Оплата:</strong> при получении</p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Статус:</strong>
                        <span class="badge bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span>
                    </p>

                    @if ($order->status === 'cancelled')
                        <div class="alert alert-secondary mb-0">Отменённый заказ изменить нельзя.</div>
                    @else
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select">
                                @foreach (\App\Models\Order::STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-dark">Сохранить</button>
                        </form>
                        <div class="form-text">При отмене заказа товары вернутся на склад.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <table class="table bg-white align-middle">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Кол-во</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <h4 class="text-end">Итого: {{ number_format($order->total, 0, ',', ' ') }} ₽</h4>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark">К списку заказов</a>
        </div>
    </div>
@endsection