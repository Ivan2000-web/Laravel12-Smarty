<?php

use Illuminate\Support\Facades\Route;
use Smarty\Smarty;

Route::get('/', function (Smarty $smarty) {

    $smarty->assign('name', 'Ivan');

    return response(
        $smarty->fetch('home.tpl')
    );

});