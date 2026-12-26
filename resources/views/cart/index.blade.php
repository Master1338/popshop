@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1 class="mb-4">Корзина</h1>

    @if ($items->isEmpty())
        <div class="alert alert-info">
            Корзина пуста. <a href="{{ route('catalog') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle bg-white">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th style="width: 180px">Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item['product']->name }}</td>
                            <td>{{ number_format($item['product']->price, 0, ',', ' ') }} ₽</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                           min="0" max="{{ $item['product']->stock }}"
                                           class="form-control form-control-sm">
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">OK</button>
                                </form>
                            </td>
                            <td>{{ number_format($item['subtotal'], 0, ',', ' ') }} ₽</td>
                            <td>
                                <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</h4>
            <a href="{{ route('orders.create') }}" class="btn btn-success">Оформить заказ</a>
        </div>
    @endif
@endsection