@extends('layouts.app')

@section('title', 'الصفحة غير موجودة | مونة')

@section('content')
    <div class="text-center py-5">
        <div class="error-code">404</div>
        <h1 class="mt-3">الصفحة غير موجودة</h1>
        <p class="mb-4">ربما تغير الرابط أو كُتب بشكل خاطئ.</p>
        <a href="{{ route('home') }}" class="btn btn-zaatar">العودة للرئيسية</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-zaatar">تصفح المنتجات</a>
    </div>
@endsection
