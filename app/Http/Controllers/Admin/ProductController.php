<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private array $messages = [
        'required' => 'Поле «:attribute» обязательно для заполнения.',
        'max' => 'Значение поля «:attribute» слишком большое.',
        'numeric' => 'Поле «:attribute» должно быть числом.',
        'integer' => 'Поле «:attribute» должно быть целым числом.',
        'min' => 'Значение поля «:attribute» не может быть меньше :min.',
        'exists' => 'Выберите существующую категорию.',
        'image' => 'Загруженный файл должен быть изображением.',
        'mimes' => 'Допустимые форматы изображения: jpg, png, webp.',
        'image.max' => 'Размер изображения не должен превышать 2 МБ.',
        'slug.required' => 'Введите корректное название товара.',
        'slug.unique' => 'Товар с таким названием уже существует.',
    ];

    private array $attributes = [
        'category_id' => 'Категория',
        'name' => 'Название',
        'description' => 'Описание',
        'price' => 'Цена',
        'stock' => 'Остаток',
        'image' => 'Изображение',
    ];

    private function rules(?Product $product = null): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', Rule::unique('products', 'slug')->ignore($product?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index()
    {
        $products = Product::with('category')->orderBy('id')->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate($this->rules(), $this->messages, $this->attributes);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар создан.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate($this->rules($product), $this->messages, $this->attributes);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удалён.');
    }
}