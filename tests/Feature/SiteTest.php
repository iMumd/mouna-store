<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public static function pages(): array
    {
        return [['home'], ['about'], ['contact'], ['faq'], ['products.index']];
    }

    #[DataProvider('pages')]
    public function test_page_opens_and_marks_only_its_nav_link(string $name): void
    {
        $response = $this->get(route($name))->assertOk();

        $this->assertSame(1, substr_count($response->getContent(), 'nav-link active'));
        $response->assertSee('href="'.route($name).'" class="nav-link active"', false);
        $response->assertSee(date('Y'));
    }

    public function test_index_numbers_all_products_and_badges_cheap_ones(): void
    {
        $response = $this->get(route('products.index'));
        $html = $response->getContent();

        $this->assertSame(8, substr_count($html, 'class="product-number"'));
        $this->assertSame(1, substr_count($html, 'is-first'));
        // السعر 50 بالضبط لا يأخذ الشارة
        $this->assertSame(5, substr_count($html, 'badge-offer'));
        $response->assertSee(route('products.show', 8));
    }

    public function test_show_displays_every_field(): void
    {
        $this->get(route('products.show', 3))
            ->assertOk()
            ->assertSee(['دقة غزاوية', 'بهارات', '22 شيكل', '400 غرام', 'غزة', 'قمح محمص مطحون'])
            ->assertSee(route('products.index'));
    }

    public static function missingUrls(): array
    {
        return [['/products/999'], ['/products/3abc'], ['/products/category/unknown'], ['/no/such/page']];
    }

    #[DataProvider('missingUrls')]
    public function test_missing_urls_show_the_styled_404_page(string $url): void
    {
        $this->get($url)
            ->assertNotFound()
            ->assertSee('الصفحة غير موجودة')
            ->assertSee('navbar');
    }

    public function test_category_shows_only_its_products(): void
    {
        $this->get(route('products.category', 'grains'))
            ->assertOk()
            ->assertSee(['مفتول مجفف', 'فريكة خضراء'])
            ->assertDontSee('دبس عنب');
    }

    public function test_empty_list_shows_a_message(): void
    {
        $this->view('products.index', ['products' => [], 'categories' => []])
            ->assertSee('لا يوجد عناصر حاليًا');
    }
}
