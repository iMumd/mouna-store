@extends('layouts.app')

@section('title', 'تواصل معنا | مونة')

@section('content')
    <div class="text-narrow">
        <h1 class="mb-4">تواصل معنا</h1>
        <p>للسؤال عن منتج أو كمية كبيرة، راسلنا واذكر اسم المنتج والحجم المطلوب.</p>
        <dl class="row mt-4">
            <dt class="col-sm-4">البريد الإلكتروني</dt>
            <dd class="col-sm-8"><a href="mailto:info@example.com">info@example.com</a></dd>
            <dt class="col-sm-4">أوقات الرد</dt>
            <dd class="col-sm-8">السبت إلى الخميس، من 9 صباحًا حتى 5 مساءً</dd>
        </dl>
        <p>قد تجد إجابتك أسرع في صفحة <a href="{{ route('faq') }}">الأسئلة الشائعة</a>.</p>
    </div>
@endsection
