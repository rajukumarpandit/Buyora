<?php
$content = file_get_contents('storage/logs/laravel-2026-07-26.log');
$errors = explode('local.ERROR:', $content);
$lastError = array_pop($errors);
echo substr($lastError, 0, 1000);
