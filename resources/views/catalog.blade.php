@extends('layouts.app')

@section('title', 'PopShop — каталог')

@section('content')
    <h1 class="mb-4">Каталог товаров</h1>

    <form method="GET" action="{{ route('catalog') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Поиск по названию и описанию">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Все категории</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="new" @selected($sort === 'new')>Сначала новые</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Сначала дешёвые</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Сначала дорогие</option>
                <option value="name" @selected($sort === 'name')>По названию</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-fill">Найти</button>
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">Сброс</a>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="alert alert-info">По вашему запросу ничего не найдено.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($products as $product)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <a href="{{ route('products.show', $product) }}">
                            @if ($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" class="card-img-top" alt="{{ $product->name }}"
                                     style="height: 220px; object-fit: cover;">
                            @else
                                <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted"
                                     style="height: 220px;">Нет фото</div>
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary align-self-start mb-2">{{ $product->category->name }}</span>
                            <h5 class="card-title">
                                <a href="{{ route('products.show', $product) }}"
                                   class="text-decoration-none text-dark">{{ $product->name }}</a>
                            </h5>
                            <p class="card-text text-muted">{{ $product->description }}</p>

                            <div class="mt-auto">
                                <p class="fs-5 fw-bold mb-1">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                                @if ($product->stock > 0)
                                    <span class="text-success">В наличии: {{ $product->stock }} шт.</span>
                                @else
                                    <span class="text-danger">Нет в наличии</span>
                                @endif

                                <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-dark w-100" @disabled($product->stock < 1)>
                                        В корзину
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
@endsection