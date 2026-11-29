<?php
if(isset($_GET['avatar'])) {
    $avatarImage = $_GET['avatar'];

    setcookie("selected_avatar", $avatarImage, time() + (86400 * 70), "/" );
    echo "<img onclick='showModalImages()' title='Change Avatar' src='db_images/". $avatarImage . "' alt='Avatar Image' width='120px'>";
}

?>