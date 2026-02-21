````markdown
# Laravel 12 + Smarty Setup Guide

Этот проект демонстрирует, как подключить **Smarty** (шаблонизатор) к **Laravel 12**.

---

## 📦 Установка Smarty

1. Перейдите в корень проекта:

```bash
cd C:/xampp/htdocs/shop
````

2. Установите Smarty через Composer:

```bash
composer require smarty/smarty
```

---

## 📁 Структура папок для Smarty

Создайте следующие папки в проекте:

### 1️⃣ Шаблоны и конфиги (resources)

```
resources/smarty/templates      # .tpl файлы
resources/smarty/configs        # конфиги Smarty (если нужны)
```

Пример шаблона:

`resources/smarty/templates/home.tpl`

```smarty
<h1>Smarty работает!</h1>
<p>Привет {$name}</p>
```

### 2️⃣ Компиляция и кэш (storage)

```
storage/smarty/templates_c
storage/smarty/cache
```

⚠️ Очень важно, чтобы `templates_c` и `cache` лежали в `storage`.

---

## 📄 Создание Smarty Service Provider

Создайте провайдер:

```bash
php artisan make:provider SmartyServiceProvider
```

Файл: `app/Providers/SmartyServiceProvider.php`

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Smarty\Smarty;

class SmartyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Smarty::class, function () {

            $smarty = new Smarty();

            // Папки шаблонов, компиляции, кэша и конфигов
            $smarty->setTemplateDir(resource_path('smarty/templates'));
            $smarty->setCompileDir(storage_path('smarty/templates_c'));
            $smarty->setCacheDir(storage_path('smarty/cache'));
            $smarty->setConfigDir(resource_path('smarty/configs'));

            $smarty->caching = false;

            return $smarty;
        });
    }
}
```

---

## ⚡ Регистрация провайдера в Laravel 12

Откройте `bootstrap/providers.php` и добавьте:

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\SmartyServiceProvider::class,
];
```

> В Laravel 12 больше не нужно редактировать `config/app.php`.

---

## 📄 Настройка маршрута для теста

В `routes/web.php` добавьте:

```php
use Smarty\Smarty;

Route::get('/', function (Smarty $smarty) {

    $smarty->assign('name', 'Ivan');

    return response(
        $smarty->fetch('home.tpl')
    );

});
```

---

## 🧹 Очистка кэша

После настройки выполните:

```bash
php artisan optimize:clear
composer dump-autoload
```

---

## 🚀 Запуск проекта

```bash
php artisan serve
```

Откройте в браузере:

```
http://127.0.0.1:8000
```

Вы должны увидеть:

```
Smarty работает!
Привет Ivan
```

---

## ✅ Итоговая структура проекта

```
shop
 ├── app
 ├── bootstrap
 ├── resources
 │    └── smarty
 │         ├── templates
 │         │     └── home.tpl
 │         └── configs
 ├── storage
 │    └── smarty
 │         ├── templates_c
 │         └── cache
 ├── routes
 ├── vendor
 └── ...
```

---

Теперь вы готовы использовать **Smarty** в проекте Laravel 12!
