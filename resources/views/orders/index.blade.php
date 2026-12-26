@extends('layouts.app')

@section('title', 'Мои заказы')

@section('content')
    <h1 class="mb-4">Мои заказы</h1>

    @if ($orders->isEmpty())
        <div class="alert alert-info">
            У вас пока нет заказов. <a href="{{ route('catalog') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Дата</th>
                        <th>Позиций</th>
                        <th>Статус</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td><span class="badge bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></td>
                            <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-dark btn-sm">Подробнее</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection