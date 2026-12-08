<?php
session_start();

include 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    exit;
}
$avatar = basename($_GET['avatar'] ?? '');

if ($avatar === '' || !is_file(__DIR__ . '/img/avatars/' . $avatar)) {
    http_response_code(400);
    exit;
}
$user_id = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE Users SET avatar = ? WHERE user_id = ?");
$stmt -> bind_param("si", $avatar, $user_id);
$stmt->execute();
$stmt->close();
$conn->close();

$_SESSION['avatar'] = $avatar;





$src = htmlspecialchars('img/avatars/' . $avatar, ENT_QUOTES);
echo "<img class='profile-avatar' src='$src' title='Change Avatar' alt='Avatar'>";
// if(isset($_GET['avatar'])) {
//     $avatarImage = $_GET['avatar'];

//     setcookie("selected_avatar", $avatarImage, time() + (86400 * 70), "/" );
//     echo "<img onclick='showModalImages()' title='Change Avatar' src='db_images/". $avatarImage . "' alt='Avatar Image' width='120px'>";
// }

?>
