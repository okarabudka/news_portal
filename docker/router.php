<?php

// The built-in server has no mod_rewrite: serve existing files, send everything else to index.php as .htaccess does.
if (is_file(dirname(__DIR__) . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require dirname(__DIR__) . '/index.php';
