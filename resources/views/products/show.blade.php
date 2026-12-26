@extends('layouts.app')

@section('title', $product['name'] . ' | مونة')

@section('content')
    <div class="text-narrow">
        <h1>{{ $product['name'] }}</h1>
        <p class="fs-5 mt-3">{{ $product['description'] }}</p>

        <table class="table mt-4">
            <tbody>
                <tr>
                    <th scope="row">رقم المنتج</th>
                    <td>{{ $product['id'] }}</td>
                </tr>
                <tr>
                    <th scope="row">التصنيف</th>
                    <td>{{ $product['category'] }}</td>
                </tr>
                <tr>
                    <th scope="row">السعر</th>
                    <td>
                        {{ $product['price'] }} شيكل
                        @if ($product['price'] < 50)
                            <span class="badge badge-offer ms-2">عرض خاص</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th scope="row">الحجم</th>
                    <td>{{ $product['size'] }}</td>
                </tr>
                <tr>
                    <th scope="row">المصدر</th>
                    <td>{{ $product['origin'] }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('products.index') }}" class="btn btn-zaatar mt-3">رجوع إلى المنتجات</a>
    </div>
@endsection
