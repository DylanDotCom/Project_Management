<?php
session_start();

include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Please log in to save cartoons.");
}

if(!isset($_POST['cartoon_id'], $_POST['saved'])){
    http_response_code(400);
    exit("Missing data");
}

$user_id =(int) $_SESSION["user_id"];
$cartoon_id = (int) $_POST['cartoon_id'];

if($_POST['saved'] === '1'){
    $stmt = $conn->prepare("INSERT IGNORE INTO CartoonSaved (user_id, cartoon_id) VALUES (?, ?)");
}else{
    $stmt = $conn->prepare("DELETE FROM CartoonSaved WHERE user_id = ? AND cartoon_id = ?");
}
$stmt->bind_param("ii", $user_id, $cartoon_id);

if(!$stmt->execute()){
    error_log("saveFunction SQL error: " . $stmt->error); //will go to the php error log, not for the user
    http_response_code(500);
    exit("Could not save to the capsule");
}
$stmt->close();
// echo "Logged-in user ID: " . $user_id;

// if (isset($_POST['cartoon_id']) && isset($_POST['saved'])) {
//           $cartoon_id = (int) $_POST['cartoon_id'];
//           if ($_POST['saved'] == '1') {
//                $stmt = $conn->prepare(
//                "INSERT IGNORE INTO CartoonSaved (user_id, cartoon_id) VALUES (?, ?)"
//                 );

//           $stmt ->bind_param("ii", $user_id, $cartoon_id);
//           var_dump($user_id);
// var_dump($cartoon_id);

//           $stmt -> execute();   
          
// if ($stmt->execute()) {

//     echo "Execute successful! ";

//     echo "Rows inserted: " . $stmt->affected_rows;

// } else {

//     echo "SQL ERROR: " . $stmt->error;
// }

//           echo "Cartoon saved";
//     } else {
//         $stmt = $conn->prepare(
//             "DELETE FROM CartoonSaved WHERE user_id = ? AND cartoon_id = ?"
//         );

//         $stmt ->bind_param("ii", $cartoon_id, $user_id);
//         $stmt -> execute();

//         echo "Cartoon Removed";
//     }

//     $stmt->close();

// }

$conn->close();
echo "OK";
?>
