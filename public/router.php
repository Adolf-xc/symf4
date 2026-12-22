<?php

// Маршрутизатор для встроенного веб-сервера PHP (php -S).
//
// 1. Если запрошен существующий статический файл (CSS, изображение),
//    возвращаем false — встроенный сервер отдаст его сам.
// 2. Все остальные запросы передаём во фронт-контроллер public/index.php.

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    if (is_string($path) && $path !== '/' && is_file(__DIR__ . $path)) {
        return false;
    }
}

// Symfony Runtime загружает файл из SCRIPT_FILENAME, поэтому подменяем его на index.php
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';

require __DIR__ . '/index.php';
