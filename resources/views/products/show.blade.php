<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $product['name'] }} - متجر القهوة المختصة</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>{{ $product['name'] }}</h1>

    <nav style="margin-bottom: 20px;">
        <a href="{{ route('home') }}">الرئيسية</a> |
        <a href="{{ route('products.index') }}">المنتجات</a> |
        <a href="{{ route('about') }}">من نحن</a> |
        <a href="{{ route('contact') }}">تواصل معنا</a> |
        <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
    </nav>

    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; max-width: 500px;">
        <p><strong>التصنيف:</strong> {{ $product['category'] }}</p>
        <p><strong>السعر:</strong> {{ $product['price'] }} ريال</p>
        <p><strong>الوصف:</strong> {{ $product['description'] }}</p>
        <br>
        <a href="{{ route('products.index') }}">العودة إلى قائمة المنتجات</a>
    </div>
</body>
</html>
