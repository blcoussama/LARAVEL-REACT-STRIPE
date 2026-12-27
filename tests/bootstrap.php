<?php

require __DIR__.'/../vendor/autoload.php';

// Clé jetable, générée à chaque exécution : aucune clé n'est stockée dans le dépôt.
$key = 'base64:'.base64_encode(random_bytes(32));
$_ENV['APP_KEY'] = $_SERVER['APP_KEY'] = $key;
putenv("APP_KEY={$key}");
