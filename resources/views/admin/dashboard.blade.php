@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <div class="col">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Товаров</div>
                <div class="fs-2 fw-bold">{{ $productsCount }}</div>
            </div></div>
        </div>
        <div class="col">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Категорий</div>
                <div class="fs-2 fw-bold">{{ $categoriesCount }}</div>
            </div></div>
        </div>
        <div class="col">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Заказов всего</div>
                <div class="fs-2 fw-bold">{{ $ordersCount }}</div>
            </div></div>
        </div>
        <div class="col">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Новых заказов</div>
                <div class="fs-2 fw-bold">{{ $newOrdersCount }}</div>
            </div></div>
        </div>
        <div class="col">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted">Пользователей</div>
                <div class="fs-2 fw-bold">{{ $usersCount }}</div>
            </div></div>
        </div>
    </div>
@endsection