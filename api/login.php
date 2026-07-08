<?php
include("../config/db.php");

$matricula = $_POST['matricula'];
$password = $_POST['password'];

$sql = "SELECT * FROM credenciales WHERE matricula='$matricula'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password_hash'])) {
        echo json_encode(["status" => "ok"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
} else {
    echo json_encode(["status" => "no_existe"]);
}
?>