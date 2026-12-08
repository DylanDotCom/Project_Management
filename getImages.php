<?php
header ('Content-Type: application/json');

include 'db_connect.php';

$dir    = __DIR__ . '/img/avatars/';
$allowed = ['jpg', 'jpeg', 'gif', 'webp', 'svg', 'png'];
$avatars = [];

foreach(scandir($dir) ?: [] as $file){
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if(is_file($dir . $file) && in_array($ext, $allowed)){
        $avatars[] = $file;
    }
}
echo json_encode($avatars);

?>
