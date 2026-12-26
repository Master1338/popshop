@extends('layouts.app')

@section('title', 'Новый товар')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <h4 class="mb-3">Новый товар</h4>

    <div class="row">
        <div class="col-lg-7">
            @include('admin.products._form', ['action' => route('admin.products.store')])
        </div>
    </div>
@endsection