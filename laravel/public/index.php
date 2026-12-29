<?php

/**
 * Titik masuk HTTP Laravel. Semua request web diarahkan ke aplikasi melalui berkas ini.
 */


define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
(require __DIR__.'/../bootstrap/app.php')->handleRequest(Illuminate\Http\Request::capture());
