<?php
$src = 'd:/Server/htdocs/buyora/resources/views/brands';
$dst = 'd:/Server/htdocs/buyora/resources/views/tags';

if (!is_dir($dst)) {
    mkdir($dst, 0777, true);
}

$files = glob($src . '/*.blade.php');

foreach ($files as $file) {
    $content = file_get_contents($file);
    $content = str_replace(
        ['Brand', 'brand', 'Brand Name', 'brand name', 'image'],
        ['Tag', 'tag', 'Tag Name', 'tag name', 'slug'],
        $content
    );
    // Replace toggle-featured since tags don't have featured
    $content = preg_replace('/<th[^>]*>Featured<\/th>/', '', $content);
    $content = preg_replace('/\{data: \'is_featured\', name: \'is_featured\', orderable: false, searchable: false\},/', '', $content);

    file_put_contents($dst . '/' . basename($file), $content);
}
echo "Done";
