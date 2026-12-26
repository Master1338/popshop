@extends('layouts.app')

@section('title', 'Заказ №' . $order->id)

@section('content')
    <h1 class="mb-4">Заказ №{{ $order->id }}</h1>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="mb-2"><strong>Статус:</strong> <span class="badge bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></p>
                    <p class="mb-2"><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    <p class="mb-2"><strong>Получатель:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-2"><strong>Телефон:</strong> {{ $order->phone }}</p>
                    <p class="mb-2"><strong>Адрес:</strong> {{ $order->address }}</p>
                    @if ($order->comment)
                        <p class="mb-2"><strong>Комментарий:</strong> {{ $order->comment }}</p>
                    @endif
                    <p class="mb-0"><strong>Оплата:</strong> при получении</p>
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
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">К списку заказов</a>
            <a href="{{ route('catalog') }}" class="btn btn-dark">Продолжить покупки</a>
        </div>
    </div>
@endsection