<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (DB::table('categories')->exists() || DB::table('products')->exists()) {
                return;
            }
            $data = json_decode(file_get_contents(__DIR__.'/catalog.json'), true, flags: JSON_THROW_ON_ERROR);
            $ids = [];
            foreach ($data['categories'] as $category) {
                $id = $category['id'];
                unset($category['id']);
                $ids[$id] = DB::table('categories')->insertGetId($category);
            }
            foreach ($data['products'] as $product) {
                unset($product['id']);
                $product['category_id'] = $ids[$product['category_id']];
                DB::table('products')->insert($product);
            }
        });
    }
}
