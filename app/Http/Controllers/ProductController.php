<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    /**
     * اسم التصنيف في الرابط => الاسم المعروض.
     */
    public const CATEGORIES = [
        'oils' => 'زيوت',
        'spices' => 'بهارات',
        'grains' => 'حبوب',
        'sweets' => 'حلويات',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('products.index', [
            'products' => $this->products(),
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * عرض منتجات تصنيف واحد.
     */
    public function category(string $name)
    {
        $products = array_filter(
            $this->products(),
            fn ($product) => $product['category'] === self::CATEGORIES[$name]
        );

        return view('products.index', [
            'products' => $products,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        foreach ($this->products() as $product) {
            if ((string) $product['id'] === $id) {
                return view('products.show', ['product' => $product]);
            }
        }

        abort(404);
    }

    /**
     * بيانات المنتجات (بدل قاعدة البيانات).
     */
    private function products(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'زيت زيتون بكر',
                'category' => 'زيوت',
                'price' => 85,
                'size' => 'لتر واحد',
                'origin' => 'سلفيت',
                'description' => 'عصرة أولى على البارد من زيتون بلدي، طعمه حاد قليلًا في أول الموسم ويهدأ مع الوقت.',
            ],
            [
                'id' => 2,
                'name' => 'زعتر بلدي مطحون',
                'category' => 'بهارات',
                'price' => 30,
                'size' => '500 غرام',
                'origin' => 'جنين',
                'description' => 'ورق زعتر مجفف مع سمسم محمص وسماق وملح، بدون قمح أو إضافات.',
            ],
            [
                'id' => 3,
                'name' => 'دقة غزاوية',
                'category' => 'بهارات',
                'price' => 22,
                'size' => '400 غرام',
                'origin' => 'غزة',
                'description' => 'قمح محمص مطحون مع الكزبرة والشبت والسماق، تؤكل مع الخبز وزيت الزيتون.',
            ],
            [
                'id' => 4,
                'name' => 'مفتول مجفف',
                'category' => 'حبوب',
                'price' => 38,
                'size' => 'كيلو واحد',
                'origin' => 'الخليل',
                'description' => 'مفتول يدوي من القمح والبرغل، يطبخ على البخار ويقدم مع اليخنة والحمص.',
            ],
            [
                'id' => 5,
                'name' => 'فريكة خضراء',
                'category' => 'حبوب',
                'price' => 28,
                'size' => 'كيلو واحد',
                'origin' => 'جنين',
                'description' => 'قمح أخضر محمص على النار ومجروش، بنكهة مدخنة تناسب الشوربة والدجاج المحشي.',
            ],
            [
                'id' => 6,
                'name' => 'طحينة حمراء',
                'category' => 'زيوت',
                'price' => 50,
                'size' => '800 غرام',
                'origin' => 'غزة',
                'description' => 'سمسم محمص تحميصًا طويلًا يعطيها لونها الغامق، وهي أساس السماقية والسلطة الغزاوية.',
            ],
            [
                'id' => 7,
                'name' => 'دبس عنب',
                'category' => 'حلويات',
                'price' => 55,
                'size' => '700 غرام',
                'origin' => 'الخليل',
                'description' => 'عصير عنب مطبوخ ببطء حتى يتكثف، بدون سكر مضاف.',
            ],
            [
                'id' => 8,
                'name' => 'ملبن بالجوز',
                'category' => 'حلويات',
                'price' => 45,
                'size' => '500 غرام',
                'origin' => 'الخليل',
                'description' => 'رقائق عنب مجففة محشوة بالجوز، تحفظ في مكان جاف بعيدًا عن الشمس.',
            ],
        ];
    }
}
