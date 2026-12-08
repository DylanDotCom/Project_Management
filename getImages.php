<?php

include 'db_connect.php';
    $sql = "SELECT image_path  FROM CartoonSearch";
    $result = $conn->query($sql);

$cartoonImages = [];
while ($row = $result->fetch_assoc()) {
    $cartoonImages[] = $row['image_path'];
}

            $conn->close();

echo json_encode($cartoonImages);

?>
