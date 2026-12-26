@extends('layouts.app')

@section('content')
    <section class="hero mb-5">
        <h1>مونة البيت الفلسطيني في مكان واحد</h1>
        <p class="fs-5 mt-3 mb-4">زيت وزعتر ومفتول ودبس من سلفيت وجنين والخليل وغزة. نكتب لك مصدر كل منتج وحجمه وسعره قبل أن تختار.</p>
        <a href="{{ route('products.index') }}" class="btn btn-zaatar btn-lg">تصفح المنتجات</a>
    </section>
@endsection
