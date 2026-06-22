<?php
require_once __DIR__ . '/config/config.php';

header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /config/\n";
echo "Disallow: /backups/\n";
echo "Disallow: /scratch/\n";
echo "Disallow: /import_database.php\n";
echo "\n";
echo "Sitemap: " . seoPathUrl('sitemap.xml') . "\n";
