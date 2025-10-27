<?php
/**
 * Dynamic Sitemap Generator for Bright Future School Management System
 * Generates XML sitemap with current timestamps and dynamic content
 */

// Set content type
header('Content-Type: application/xml; charset=utf-8');

// Get base URL (you can modify this to get from config)
$baseUrl = 'https://www.brightfuturesms.com'; // Updated with actual domain

// Get current date
$currentDate = date('Y-m-d');

// Define pages with their priorities and change frequencies
$pages = [
    [
        'url' => $baseUrl . '/',
        'lastmod' => $currentDate,
        'changefreq' => 'weekly',
        'priority' => '1.0'
    ],
    [
        'url' => $baseUrl . '/index.php',
        'lastmod' => $currentDate,
        'changefreq' => 'weekly',
        'priority' => '1.0'
    ],
    [
        'url' => $baseUrl . '/about.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.8'
    ],
    [
        'url' => $baseUrl . '/features.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.9'
    ],
    [
        'url' => $baseUrl . '/pricing.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.9'
    ],
    [
        'url' => $baseUrl . '/contact.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.7'
    ],
    [
        'url' => $baseUrl . '/login.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.6'
    ],
    [
        'url' => $baseUrl . '/privacy.php',
        'lastmod' => $currentDate,
        'changefreq' => 'yearly',
        'priority' => '0.3'
    ],
    [
        'url' => $baseUrl . '/terms.php',
        'lastmod' => $currentDate,
        'changefreq' => 'yearly',
        'priority' => '0.3'
    ],
    [
        'url' => $baseUrl . '/support.php',
        'lastmod' => $currentDate,
        'changefreq' => 'weekly',
        'priority' => '0.6'
    ],
    [
        'url' => $baseUrl . '/forgotPassword.php',
        'lastmod' => $currentDate,
        'changefreq' => 'yearly',
        'priority' => '0.2'
    ],
    [
        'url' => $baseUrl . '/register-school.php',
        'lastmod' => $currentDate,
        'changefreq' => 'monthly',
        'priority' => '0.5'
    ]
];

// Start XML output
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
echo '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9' . "\n";
echo '        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n\n";

// Output each page
foreach ($pages as $page) {
    echo "    <url>\n";
    echo "        <loc>" . htmlspecialchars($page['url']) . "</loc>\n";
    echo "        <lastmod>" . $page['lastmod'] . "</lastmod>\n";
    echo "        <changefreq>" . $page['changefreq'] . "</changefreq>\n";
    echo "        <priority>" . $page['priority'] . "</priority>\n";
    echo "    </url>\n\n";
}

// Close XML
echo "</urlset>";
?>
