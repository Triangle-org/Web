<p align="center"><a href="https://www.localzet.com" target="_blank">
  <img src="https://static.zorin.space/media/logos/LocalzetGroup.png" width="400">
</a></p>

<p align="center">
  <a href="https://packagist.org/packages/triangle/web">
  <img src="https://img.shields.io/packagist/dt/triangle/web?label=%D0%A1%D0%BA%D0%B0%D1%87%D0%B8%D0%B2%D0%B0%D0%BD%D0%B8%D1%8F" alt="Скачивания">
</a>
  <a href="https://github.com/Triangle-org/Web">
  <img src="https://img.shields.io/github/commit-activity/t/Triangle-org/Web?label=%D0%9A%D0%BE%D0%BC%D0%BC%D0%B8%D1%82%D1%8B" alt="Коммиты">
</a>
  <a href="https://packagist.org/packages/triangle/web">
  <img src="https://img.shields.io/packagist/v/triangle/web?label=%D0%92%D0%B5%D1%80%D1%81%D0%B8%D1%8F" alt="Версия">
</a>
  <a href="https://packagist.org/packages/triangle/web">
  <img src="https://img.shields.io/packagist/dependency-v/triangle/web/php?label=PHP" alt="Версия PHP">
</a>
  <a href="https://github.com/Triangle-org/Web">
  <img src="https://img.shields.io/github/license/Triangle-org/Web?label=%D0%9B%D0%B8%D1%86%D0%B5%D0%BD%D0%B7%D0%B8%D1%8F" alt="Лицензия">
</a>
</p>

# Triangle Web

Triangle Web is a PHP application starter built on Triangle Engine and Localzet Server. It includes an HTTP route example and a lightweight MVC application layout.

## Requirements

- PHP 8.4.1 or later and Composer;
- Triangle Engine 9, HTTP Engine 3, and Console 2;
- Localzet Server 7, pulled in by Triangle Engine 9.

Install the locked dependencies and start the application:

```sh
composer install
php master start
```

The starter route is available at `http://127.0.0.1:8000/hello/{name}`. Run its loopback smoke test with `composer test`. Application classes under `app/` use the `app\` namespace. Configuration reads typed environment values through `triangle_env()` so Laravel helper collisions do not change boolean and numeric types.

## Triangle Web — шаблон приложения

Triangle Web — PHP-шаблон приложения на Triangle Engine и Localzet Server. В него входят пример HTTP-маршрута и базовая структура MVC-приложения.

### Требования

- PHP 8.4.1 или новее и Composer;
- Triangle Engine 9, HTTP Engine 3 и Console 2;
- Localzet Server 7, который подключается через Triangle Engine 9.

Установите зависимости и запустите приложение:

```sh
composer install
php master start
```

Стартовый маршрут доступен по адресу `http://127.0.0.1:8000/hello/{name}`. HTTP smoke test на loopback запускается командой `composer test`. Классы приложения в `app/` используют namespace `app\`. Конфигурация читает типизированные переменные через `triangle_env()`, чтобы глобальные helper-функции Laravel не меняли типы чисел и логических значений.

## License

Project-authored code is licensed under AGPL-3.0-or-later; see [LICENSE](LICENSE) and [NOTICE](NOTICE) for preserved attributions and third-party license boundaries. Bundled themes, fonts, libraries, and generated assets retain their own license terms.
