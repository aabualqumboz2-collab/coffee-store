<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>المنتجات - متجر القهوة المختصة</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>منتجاتنا</h1>

    <nav style="margin-bottom: 20px;">
        <a href="{{ route('home') }}">الرئيسية</a> |
        <a href="{{ route('products.index') }}">المنتجات</a> |
        <a href="{{ route('about') }}">من نحن</a> |
        <a href="{{ route('contact') }}">تواصل معنا</a> |
        <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
    </nav>

    <div style="margin-bottom: 20px;">
        <strong>تصفية حسب التصنيف:</strong>
        <a href="{{ route('products.index') }}">الكل</a> |
        <a href="{{ route('products.category', 'espresso') }}">إسبريسو</a> |
        <a href="{{ route('products.category', 'filter') }}">فلتر</a> |
        <a href="{{ route('products.category', 'beans') }}">حبوب قهوة</a>
    </div>

    @if(count($products) > 0)
        @foreach($products as $product)
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px; max-width: 500px;">
                <h3>{{ $product['name'] }}</h3>
                <p><strong>السعر:</strong> {{ $product['price'] }} ريال</p>
                <a href="{{ route('products.show', $product['id']) }}">عرض التفاصيل</a>
            </div>
        @endforeach
    @else
        <p>لا توجد منتجات في هذا التصنيف حالياً.</p>
    @endif
</body>
</html>
