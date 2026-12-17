<?php

$url = "https://example.com/test.php";
$content = file_get_contents($url);

if ($content !== false) {
    file_put_contents("test.php", $content);
    echo "File downloaded successfully";
} else {
    echo "Download failed";
}

?>