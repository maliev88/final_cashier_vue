<?php
declare(strict_types=1);
/**
 * Файл загрузки переменных окружения и базовых настроек
 */

// Подключаем автозагрузчик
if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/local/vendor/autoload.php')) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/local/vendor/autoload.php';
    
    // Загружаем переменные окружения из .env файла, если он существует
    if (class_exists('\Dotenv\Dotenv') && file_exists($_SERVER['DOCUMENT_ROOT'] . '/.env')) {
        // Используем createUnsafeMutable, чтобы переменные были доступны через getenv()
        $dotenv = \Dotenv\Dotenv::createUnsafeMutable($_SERVER['DOCUMENT_ROOT']);
        $dotenv->load();
    }
}

// Подключаем пролог Битрикса
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
