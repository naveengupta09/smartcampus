<?php
require_once __DIR__ . '/config/config.php';

function sitemapXmlEscape($value) {
    return htmlspecialchars((string)$value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function sitemapAddUrl(&$urls, $loc, $priority = '0.7', $changefreq = 'monthly', $lastmod = null) {
    $urls[] = [
        'loc' => $loc,
        'priority' => $priority,
        'changefreq' => $changefreq,
        'lastmod' => $lastmod ?: date('Y-m-d'),
    ];
}

$urls = [];
$publicPages = [
    '' => ['1.0', 'weekly', 'index.php'],
    'about' => ['0.8', 'monthly', 'about.php'],
    'board' => ['0.7', 'monthly', 'board.php'],
    'academic' => ['0.8', 'monthly', 'academic.php'],
    'courses' => ['0.9', 'weekly', 'courses.php'],
    'facilities' => ['0.7', 'monthly', 'facilities.php'],
    'iiqa' => ['0.7', 'monthly', 'iiqa.php'],
    'gallery' => ['0.6', 'monthly', 'gallery.php'],
    'notices' => ['0.8', 'daily', 'notices.php'],
    'grievance' => ['0.5', 'monthly', 'grievance.php'],
    'contact' => ['0.7', 'monthly', 'contact.php'],
];

foreach ($publicPages as $path => $meta) {
    $filePath = BASE_PATH . '/' . $meta[2];
    $lastmod = is_file($filePath) ? date('Y-m-d', filemtime($filePath)) : date('Y-m-d');
    sitemapAddUrl($urls, seoPathUrl($path), $meta[0], $meta[1], $lastmod);
}

try {
    $stmt = $pdo->query("SELECT `code`, `updated_at`, `created_at` FROM `professional_programs` ORDER BY `order` ASC, `name` ASC");
    foreach ($stmt->fetchAll() as $programRow) {
        $programCode = strtolower(trim((string)$programRow['code']));
        if ($programCode === '') {
            continue;
        }
        $lastmodSource = $programRow['updated_at'] ?: ($programRow['created_at'] ?: null);
        $lastmod = $lastmodSource ? date('Y-m-d', strtotime($lastmodSource)) : date('Y-m-d');
        sitemapAddUrl($urls, seoPathUrl($programCode), '0.9', 'weekly', $lastmod);
    }
} catch (Exception $e) {
    foreach (['bca', 'bba', 'mca', 'mba'] as $programCode) {
        sitemapAddUrl($urls, seoPathUrl($programCode), '0.9', 'weekly');
    }
}

header('Content-Type: application/xml; charset=UTF-8');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $urlItem): ?>
    <url>
        <loc><?php echo sitemapXmlEscape($urlItem['loc']); ?></loc>
        <lastmod><?php echo sitemapXmlEscape($urlItem['lastmod']); ?></lastmod>
        <changefreq><?php echo sitemapXmlEscape($urlItem['changefreq']); ?></changefreq>
        <priority><?php echo sitemapXmlEscape($urlItem['priority']); ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
