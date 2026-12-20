<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>من نحن - متجر القهوة المختصة</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>من نحن</h1>
    <nav style="margin-bottom: 20px;">
        <a href="{{ route('home') }}">الرئيسية</a> |
        <a href="{{ route('products.index') }}">المنتجات</a> |
        <a href="{{ route('about') }}">من نحن</a> |
        <a href="{{ route('contact') }}">تواصل معنا</a> |
        <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
    </nav>
    <p>نحن متجر متخصص في تحميص وتقديم أجود أنواع حبوب القهوة من مختلف أنحاء العالم.</p>
</body>
</html>
