@extends('layouts.app')

@section('title', 'Категории')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Категории</h4>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">Добавить категорию</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Название</th>
                    <th>Адресное имя</th>
                    <th>Товаров</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn btn-outline-secondary btn-sm">Изменить</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                  class="d-inline" onsubmit="return confirm('Удалить категорию?')">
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