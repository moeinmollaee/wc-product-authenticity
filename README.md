# WC Product Authenticity

[English](#english) · [فارسی](#فارسی)

---

## English

A lightweight WooCommerce plugin that adds an **authenticity badge** (Original / Non-original) on the single product page.

**Author:** [Moein Mollaee](https://moeinmollaee.com)  
**License:** GPL-2.0-or-later

### Features

- Adds a **Product authenticity** select field in the product editor under **Product data → General** (after pricing).
- Options: **Original product** (green badge) and **Non-original product** (red badge).
- If nothing is selected, no badge is shown on the frontend.
- Badge appears after the short description on the **single product** page only (no shop/archive markup).
- Works with Simple products and Variable parent products (one setting for the whole product).
- Fully bilingual: English source strings + Persian (`fa_IR`) translations that follow the WordPress locale.

### Requirements

- WordPress 6.0+
- PHP 7.4+
- WooCommerce (active)

### Installation

1. Download or clone this repository.
2. Upload the `wc-product-authenticity` folder to `wp-content/plugins/`.
3. Activate **WC Product Authenticity** in **Plugins**.
4. Edit a product → **General** → set **Product authenticity** → update.

### Usage

| Admin choice            | Frontend badge              |
|-------------------------|-----------------------------|
| Original product        | Green “Original product”    |
| Non-original product    | Red “Non-original product”  |
| (empty / not selected)  | Nothing shown               |

### Development

- Text domain: `wc-product-authenticity`
- Domain path: `/languages`
- Rebuild Persian `.mo` (optional): `php bin/build-mo.php`

### Privacy

This plugin stores only a product meta key (`_product_authenticity`) with values `original` or `non_original`. It does not send data off-site and does not collect personal information.

---

## فارسی

افزونه سبک ووکامرس برای نمایش **برچسب اصالت کالا** (اصل / غیراصل) در صفحه تک‌محصول.

**نویسنده:** [معین ملایی](https://moeinmollaee.com)  
**مجوز:** GPL-2.0-or-later

### امکانات

- افزودن فیلد **اصالت کالا** در ویرایش محصول، تب **اطلاعات محصول → همگانی** (بعد از تنظیمات قیمت).
- گزینه‌ها: **کالای اصل** (برچسب سبز) و **کالای غیراصل** (برچسب قرمز).
- اگر گزینه‌ای انتخاب نشود، در فرانت چیزی نمایش داده نمی‌شود.
- برچسب فقط در **صفحه تک‌محصول** و بعد از توضیحات کوتاه نمایش داده می‌شود (بدون نمایش در آرشیو/لیست).
- برای محصول ساده و محصول متغیر (مقدار روی محصول پدر) یک تنظیم کافی است.
- دو زبانه: رشته‌های انگلیسی در کد + ترجمه فارسی (`fa_IR`) مطابق زبان وردپرس.

### پیش‌نیازها

- وردپرس ۶.۰ یا بالاتر
- PHP ۷.۴ یا بالاتر
- ووکامرس فعال

### نصب

1. این مخزن را دانلود یا کلون کنید.
2. پوشه `wc-product-authenticity` را در `wp-content/plugins/` قرار دهید.
3. از بخش **افزونه‌ها**، **WC Product Authenticity** را فعال کنید.
4. محصول را ویرایش کنید → **همگانی** → **اصالت کالا** را تنظیم کنید → به‌روزرسانی.

### نحوه استفاده

| انتخاب در پیشخوان     | نمایش در فروشگاه      |
|------------------------|------------------------|
| کالای اصل              | برچسب سبز              |
| کالای غیراصل           | برچسب قرمز             |
| (خالی / انتخاب نشده)   | بدون برچسب             |

### توسعه

- Text Domain: `wc-product-authenticity`
- مسیر ترجمه‌ها: `/languages`
- ساخت مجدد فایل `.mo` فارسی (اختیاری): `php bin/build-mo.php`

### حریم خصوصی

این افزونه فقط یک متای محصول (`_product_authenticity`) با مقادیر `original` یا `non_original` ذخیره می‌کند. داده‌ای به بیرون ارسال نمی‌شود و اطلاعات شخصی جمع‌آوری نمی‌شود.
