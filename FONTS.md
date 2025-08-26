# فونت‌های سیستم

## فونت وزیر (Vazir)

این سیستم از فونت **Vazirmatn** استفاده می‌کند که یک فونت فارسی مدرن و زیبا است.

### ویژگی‌های فونت:

- ✅ **پشتیبانی کامل از فارسی**: تمام حروف فارسی به درستی نمایش داده می‌شوند
- ✅ **وزن‌های مختلف**: از 100 تا 900 (Thin تا Black)
- ✅ **بهینه‌سازی شده**: برای نمایش بهتر متن فارسی
- ✅ **RTL Support**: پشتیبانی کامل از راست به چپ
- ✅ **Google Fonts**: بارگذاری سریع از CDN گوگل

### کلاس‌های CSS موجود:

```css
.font-thin { font-weight: 100; }
.font-extralight { font-weight: 200; }
.font-light { font-weight: 300; }
.font-normal { font-weight: 400; }
.font-medium { font-weight: 500; }
.font-semibold { font-weight: 600; }
.font-bold { font-weight: 700; }
.font-extrabold { font-weight: 800; }
.font-black { font-weight: 900; }
```

### فایل‌های CSS:

1. **`public/css/vazir-font.css`**: تنظیمات اصلی فونت
2. **`public/css/persian-styles.css`**: بهبودهای اضافی برای متن فارسی

### نحوه استفاده:

فونت به صورت خودکار روی تمام عناصر اعمال می‌شود. برای استفاده از وزن‌های مختلف:

```html
<h1 class="font-bold">عنوان با فونت Bold</h1>
<p class="font-light">متن با فونت Light</p>
<div class="font-medium">متن با فونت Medium</div>
```

### بهبودهای اعمال شده:

- ✅ **Text Rendering**: بهبود کیفیت نمایش متن
- ✅ **RTL Support**: پشتیبانی کامل از راست به چپ
- ✅ **Form Elements**: بهبود نمایش فرم‌ها
- ✅ **Bootstrap RTL**: سازگاری با Bootstrap RTL
- ✅ **Responsive**: سازگار با تمام دستگاه‌ها
