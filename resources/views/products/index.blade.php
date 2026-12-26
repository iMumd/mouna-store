@extends('layouts.app')

@section('title', 'المنتجات | مونة')

@section('content')
    <h1 class="mb-4">المنتجات</h1>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('products.index') }}" @class(['btn', 'btn-zaatar' => request()->routeIs('products.index'), 'btn-outline-zaatar' => ! request()->routeIs('products.index')])>الكل</a>
        @foreach ($categories as $slug => $label)
            <a href="{{ route('products.category', $slug) }}" @class(['btn', 'btn-zaatar' => request()->route('name') === $slug, 'btn-outline-zaatar' => request()->route('name') !== $slug])>{{ $label }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div @class(['card h-100 product-card', 'is-first' => $loop->first])>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="product-number">{{ $loop->iteration }}</span>
                            <div class="d-flex gap-2">
                                @if ($loop->first)
                                    <span class="badge badge-note">اختيارنا الأول</span>
                                @elseif ($loop->last)
                                    <span class="badge badge-note">أضيف أخيرًا</span>
                                @endif

                                @if ($product['price'] < 50)
                                    <span class="badge badge-offer">عرض خاص</span>
                                @endif
                            </div>
                        </div>
                        <h2 class="h5">{{ $product['name'] }}</h2>
                        <p class="text-secondary mb-3">{{ $product['category'] }}، {{ $product['size'] }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price">{{ $product['price'] }} شيكل</span>
                            <a href="{{ route('products.show', $product['id']) }}" class="btn btn-outline-zaatar">التفاصيل</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary mb-0">لا يوجد عناصر حاليًا</div>
            </div>
        @endforelse
    </div>
@endsection
