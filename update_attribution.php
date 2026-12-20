<?php
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__));
$search = ['Appan Technology Pvt. Ltd. | techappan@gmail.com', 'Appan Technology Pvt. Ltd.', 'techappan@gmail.com', 'Appan Pharmacy Management System'];
$replace = ['Appan Technology Pvt. Ltd. | techappan@gmail.com', 'Appan Technology Pvt. Ltd.', 'techappan@gmail.com', 'Appan Pharmacy Management System'];

foreach ($files as $file) {
    if ($file->isFile() && in_array($file->getExtension(), ['php', 'md', 'css', 'js', 'sql'])) {
        $content = file_get_contents($file->getPathname());
        $newContent = str_replace($search, $replace, $content);
        if ($content !== $newContent) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated: " . $file->getFilename() . "\n";
        }
    }
}
