<?php

/**
 * Checks the files: every browse definition and browsefields.xml is well-formed XML.
 *
 * Usage: php bin/check.php
 */

declare(strict_types=1);

libxml_use_internal_errors(true);

$root = dirname(__DIR__);
$files = glob($root . '/*.xml') ?: [];
$problems = [];

if (!is_file($root . '/browsefields.xml')) {
    $problems[] = 'browsefields.xml: missing';
}

foreach ($files as $file) {
    if (!(new DOMDocument())->loadXML((string) file_get_contents($file))) {
        $error = libxml_get_last_error();
        $problems[] = sprintf('%s: invalid XML, %s', basename($file), trim($error->message ?? 'unknown error'));
        libxml_clear_errors();
    }
}

foreach ($problems as $problem) {
    echo $problem, PHP_EOL;
}

echo sprintf('%d file(s) checked, %d problem(s).', count($files), count($problems)), PHP_EOL;

exit($problems === [] ? 0 : 1);
