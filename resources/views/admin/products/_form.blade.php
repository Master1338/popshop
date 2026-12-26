<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="mb-3">
        <label for="category_id" class="form-label">Категория</label>
        <select id="category_id" name="category_id"
                class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">— выберите категорию —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Название</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror @error('slug') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="price" class="form-label">Цена, ₽</label>
            <input type="number" id="price" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price ?? '') }}"
                   class="form-control @error('price') is-invalid @enderror" required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="stock" class="form-label">Остаток на складе, шт.</label>
            <input type="number" id="stock" name="stock" min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   class="form-control @error('stock') is-invalid @enderror" required>
            @error('stock')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Изображение (jpg, png, webp, до 2 МБ)</label>
        @if (isset($product) && $product->imageUrl())
            <div class="mb-2">
                <img src="{{ $product->imageUrl() }}" alt="" style="height: 100px;" class="rounded border">
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
               @checked(old('is_active', $product->is_active ?? true))>
        <label class="form-check-label" for="is_active">Показывать в каталоге</label>
    </div>

    <button type="submit" class="btn btn-dark">Сохранить</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Отмена</a>
</form>