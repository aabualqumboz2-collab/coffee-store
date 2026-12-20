<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> القهوة المختصة - الرئيسية متجر</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>مرحباً بكم في متجر القهوة المختصة</h1>
    <nav style="margin-bottom: 20px;">
        <a href="{{ route('home') }}">الرئيسية</a> |
        <a href="{{ route('products.index') }}">المنتجات</a> |
        <a href="{{ route('about') }}">من نحن</a> |
        <a href="{{ route('contact') }}">تواصل معنا</a> |
        <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
    </nav>
    <p>نقدم لكم أجود أنواع القهوة المختصة المحمصة بعناية.</p>
</body>
</html>
