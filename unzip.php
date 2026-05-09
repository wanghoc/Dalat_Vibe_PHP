<?php
$zip = new ZipArchive;
$res = $zip->open('dalatvibe_theme.zip');
if ($res === TRUE) {
    $zip->extractTo('wp/wp-content/themes/');
    $zip->close();
    echo 'unzipped_success';
} else {
    echo 'failed ' . $res;
}
?>
