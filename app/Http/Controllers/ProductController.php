<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
        [
            'id' => 1,
            'name' => 'إسبريسو إثيوبي',
            'category' => 'espresso',
            'price' => 15,
            'description' => 'قهوة إسبريسو غنية بإيحاءات الفواكه والشوكولاتة الداكنة'
        ],
        [
            'id' => 2,
            'name' => 'فلتر كولومبي V60',
            'category' => 'filter',
            'price' => 18,
            'description' => 'قهوة مقطرة متوازنة مع حمضية لطيفة ونكهة الكراميل'
        ],
        [
            'id' => 3,
            'name' => 'حبوب بن برازيلي (250 جم)',
            'category' => 'beans',
            'price' => 45,
            'description' => 'حبوب قهوة محمصة طازجة بنكهة المكسرات والشوكولاتة'
        ],
    ];

    public function index()
    {
        return view('products.index', ['products' => $this->products]);
    }

    public function show(string $id)
    {
        $product = collect($this->products)->firstWhere('id', (int)$id);

        if (!$product) {
            abort(404);
        }

        return view('products.show', ['product' => $product]);
    }

    public function byCategory(string $name)
    {
        $filtered = collect($this->products)->where('category', $name)->values()->all();

        return view('products.index', ['products' => $filtered]);
    }

    public function dashboard()
    {
        return view('admin.dashboard', ['products' => $this->products]);
    }
}
