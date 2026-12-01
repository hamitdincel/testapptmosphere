<?php

declare(strict_types=1);

define('APP_DIR', __DIR__);
define('ROOT_DIR', dirname(__DIR__));
define('PUBLIC_DIR', ROOT_DIR . '/public');
define('STORAGE_DIR', ROOT_DIR . '/storage');

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Istanbul');

require APP_DIR . '/helpers.php';
require APP_DIR . '/seo.php';
require APP_DIR . '/contact.php';
