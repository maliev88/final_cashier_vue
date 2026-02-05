### Bitrix

файлы классов загрузить в папку /local/php_interface/include/classes/

# init.php

```
spl_autoload_register(function ($className) {
    if (strstr($className, '\\'))
        $className = str_replace('\\', '/', $className);

    if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/classes/' . $className . '.php'))
        include_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/classes/' . $className . '.php';
});
```
