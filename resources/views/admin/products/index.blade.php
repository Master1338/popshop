@extends('layouts.app')

@section('title', 'Товары')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Товары</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-dark">Добавить товар</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Остаток</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            @if ($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt=""
                                     style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                            @else
                                <span class="text-muted small">нет</span>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ number_format($product->price, 0, ',', ' ') }} ₽</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if ($product->is_active)
                                <span class="badge bg-success">Активен</span>
                            @else
                                <span class="badge bg-secondary">Скрыт</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="btn btn-outline-secondary btn-sm">Изменить</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  class="d-inline" onsubmit="return confirm('Удалить товар?')">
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
@endsection