@extends('layouts.app')

@section('title', 'Изменение товара')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <h4 class="mb-3">Изменение товара</h4>

    <div class="row">
        <div class="col-lg-7">
            @include('admin.products._form', [
                'action' => route('admin.products.update', $product),
                'method' => 'PUT',
            ])
        </div>
    </div>
@endsection