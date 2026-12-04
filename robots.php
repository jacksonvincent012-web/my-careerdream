<?php
header('Content-Type: text/plain; charset=utf-8');
require 'config.php';
$base = rtrim(BASE_URL, '/');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /school/\n";
echo "Disallow: /uploads/\n";
echo "Disallow: /lib/\n";
echo "Disallow: /submit.php\n";
echo "Disallow: /combo_advisor.php\n";
echo "\n";
echo "Sitemap: $base/sitemap.xml\n";
