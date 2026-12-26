@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <h1 class="mb-4">Оформление заказа</h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="customer_name" class="form-label">Имя получателя</label>
                    <input type="text" id="customer_name" name="customer_name"
                           value="{{ old('customer_name', auth()->user()->name) }}"
                           class="form-control @error('customer_name') is-invalid @enderror" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="+7 900 123-45-67" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Адрес доставки</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                           class="form-control @error('address') is-invalid @enderror" required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="comment" class="form-label">Комментарий к заказу (необязательно)</label>
                    <textarea id="comment" name="comment" rows="3"
                              class="form-control @error('comment') is-invalid @enderror">{{ old('comment') }}</textarea>
                    @error('comment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-secondary">Способ оплаты: оплата при получении.</div>

                <button type="submit" class="btn btn-success">Подтвердить заказ</button>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Назад в корзину</a>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Ваш заказ</h5>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach ($items as $item)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                                <span>{{ number_format($item['subtotal'], 0, ',', ' ') }} ₽</span>
                            </li>
                        @endforeach
                    </ul>
                    <h5 class="mb-0">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</h5>
                </div>
            </div>
        </div>
    </div>
@endsection