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

            // где лежат .tpl файлы
            $smarty->setTemplateDir(resource_path('smarty/templates'));

            // куда компилируются php-файлы
            $smarty->setCompileDir(storage_path('smarty/templates_c'));

            // кэш
            $smarty->setCacheDir(storage_path('smarty/cache'));

            // конфиги (можно не использовать)
            $smarty->setConfigDir(resource_path('smarty/configs'));

            $smarty->caching = false;

            return $smarty;
        });
    }
}