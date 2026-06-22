<?php
$index = file_get_contents('index.php');
$script = file_get_contents('js/script.js');

if (strpos($index, 'prev-arrow') !== false || strpos($index, 'next-arrow') !== false) {
    echo "Found slider references in index.php\n";
    // Search for JavaScript slide logic inside index.php
    $lines = explode("\n", $index);
    foreach ($lines as $i => $line) {
        if (strpos($line, 'prev-arrow') !== false || strpos($line, 'next-arrow') !== false || strpos($line, 'slides-container') !== false) {
            echo "Line " . ($i + 1) . ": " . trim($line) . "\n";
        }
    }
}

if (strpos($script, 'prev-arrow') !== false || strpos($script, 'next-arrow') !== false) {
    echo "Found slider references in js/script.js\n";
    $lines = explode("\n", $script);
    foreach ($lines as $i => $line) {
        if (strpos($line, 'prev-arrow') !== false || strpos($line, 'next-arrow') !== false || strpos($line, 'slide') !== false) {
            echo "Line " . ($i + 1) . ": " . trim($line) . "\n";
        }
    }
}
