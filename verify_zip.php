<?php
$z = new ZipArchive();
$r = $z->open('appanpharmacy-web-v1.0.0.zip');
if ($r !== true) { die("Cannot open zip: $r\n"); }
$c = $z->numFiles;
echo "Number of entries: $c\n\n";
for ($i = 0; $i < $c; $i++) {
    $e = $z->getNameIndex($i);
    echo "$e\n";
}
$z->close();
echo "\nDone.\n";
