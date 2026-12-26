@extends('layouts.app')

@section('title', 'Изменение категории')

@section('content')
    <h1 class="mb-4">Панель администратора</h1>

    @include('admin._nav')

    <h4 class="mb-3">Изменение категории</h4>

    <div class="row">
        <div class="col-lg-6">
            @include('admin.categories._form', [
                'action' => route('admin.categories.update', $category),
                'method' => 'PUT',
            ])
        </div>
    </div>
@endsection