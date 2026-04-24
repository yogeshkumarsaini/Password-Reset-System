<?php
include 'config.php';

$token = $_POST['token'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=? AND token_expiry > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, token_expiry=NULL WHERE reset_token=?");
    $stmt->bind_param("ss", $password, $token);
    $stmt->execute();

    echo "Password updated successfully!";
} else {
    echo "Invalid or expired token!";
}
?>