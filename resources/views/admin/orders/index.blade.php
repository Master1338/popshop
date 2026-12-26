@extends('layouts.app')

@section('title', 'Заказы')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Заказы</h4>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select w-auto">
                <option value="">Все статусы</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-dark">Показать</button>
        </form>
    </div>

    @if ($orders->isEmpty())
        <div class="alert alert-info">Заказов не найдено.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Дата</th>
                        <th>Получатель</th>
                        <th>Телефон</th>
                        <th>Позиций</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                            <td><span class="badge bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn btn-outline-dark btn-sm">Открыть</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection