# План структуры MVP — оптовый каталог (Laravel 11 + Filament)

## A) Структура папок/файлов

```
jobykz/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── CategoryResource.php
│   │   │   ├── ProductResource.php
│   │   │   ├── OrderResource.php
│   │   │   └── Settings/
│   │   │       └── CompanySettings.php (или SettingsPage)
│   │   └── Pages/ (при необходимости)
│   ├── Http/Controllers/
│   │   ├── CartController.php
│   │   ├── CatalogController.php
│   │   ├── CheckoutController.php
│   │   ├── HomeController.php
│   │   ├── OrderController.php (success, invoice PDF)
│   │   └── ProductController.php
│   ├── Mail/
│   │   ├── OrderConfirmationToCustomer.php
│   │   └── OrderNotificationToAdmin.php
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── Product.php
│   ├── Services/
│   │   ├── CartService.php
│   │   ├── OrderService.php
│   │   ├── PdfInvoiceService.php
│   │   └── OrderNotificationService.php (email + задел под Telegram/WhatsApp)
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   │   ├── create_categories_table
│   │   ├── create_products_table
│   │   ├── create_orders_table
│   │   ├── create_order_items_table
│   │   └── create_settings_table (или filament_settings)
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── ProductSeeder.php
│       └── DatabaseSeeder.php
├── public/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── home.blade.php
│   │   ├── catalog/
│   │   │   └── index.blade.php
│   │   ├── product/
│   │   │   └── show.blade.php
│   │   ├── cart/
│   │   │   └── index.blade.php
│   │   ├── checkout/
│   │   │   └── index.blade.php
│   │   ├── order/
│   │   │   └── success.blade.php
│   │   └── pdf/
│   │       └── invoice.blade.php
│   └── css/
│       └── app.css (Tailwind)
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── README.md
```

## Маршруты

- GET / — HomeController@index
- GET /catalog — CatalogController@index
- GET /product/{slug} — ProductController@show
- GET /cart — CartController@index
- POST /cart/add — CartController@add
- POST /cart/update — CartController@update
- POST /cart/remove — CartController@remove
- GET /checkout — CheckoutController@index
- POST /checkout — CheckoutController@store
- GET /order/success — OrderController@success
- GET /order/{order}/invoice.pdf — OrderController@invoice (PDF)

Админка Filament: /admin (Categories, Products, Orders, Settings).
