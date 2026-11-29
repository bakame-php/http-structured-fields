<?php

$directory = __DIR__.'/../vendor/httpwg/structured-field-tests';

if (is_dir($directory.'/.git')) {
    passthru(sprintf(
        'git -C %s pull --ff-only origin main',
        escapeshellarg($directory)
    ));

    exit;
}

passthru(sprintf(
    'git clone --depth 1 --branch master %s %s',
    escapeshellarg('https://github.com/httpwg/structured-field-tests.git'),
    escapeshellarg($directory)
));
