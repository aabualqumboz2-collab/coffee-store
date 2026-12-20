<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - متجر القهوة المختصة</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>لوحة تحكم الإدارة</h1>

    <nav style="margin-bottom: 20px;">
        <a href="{{ route('home') }}">العودة للمتجر</a> |
        <a href="{{ route('products.index') }}">عرض المنتجات</a>
    </nav>

    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 5px; max-width: 400px; background: #f9f9f9;">
        <h3>إحصائيات المتجر</h3>
        <p><strong>إجمالي عدد المنتجات:</strong> {{ $totalProducts }}</p>
    </div>
</body>
</html>
