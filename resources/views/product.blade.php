@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('catalog', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                     class="img-fluid rounded shadow-sm w-100" style="max-height: 480px; object-fit: contain; background: #fff;">
            @else
                <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted rounded"
                     style="height: 360px;">Нет фото</div>
            @endif
        </div>

        <div class="col-md-6">
            <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
            <h1 class="h2 mb-3">{{ $product->name }}</h1>

            <p class="fs-3 fw-bold mb-2">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>

            @if ($product->stock > 0)
                <p class="text-success">В наличии: {{ $product->stock }} шт.</p>
            @else
                <p class="text-danger">Нет в наличии</p>
            @endif

            <p>{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-dark btn-lg" @disabled($product->stock < 1)>В корзину</button>
                <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-lg">Назад в каталог</a>
            </form>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h4 class="mt-5 mb-3">Другие товары категории</h4>
        <div class="row row-cols-1 row-cols-md-3 g-3">
            @foreach ($related as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">
                                <a href="{{ route('products.show', $item) }}"
                                   class="text-decoration-none text-dark">{{ $item->name }}</a>
                            </h6>
                            <p class="mb-0 fw-bold">{{ number_format($item->price, 0, ',', ' ') }} ₽</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection