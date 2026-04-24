<?php
include 'config.php';

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $token = bin2hex(random_bytes(50));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $stmt = $conn->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE email=?");
    $stmt->bind_param("sss", $token, $expiry, $email);
    $stmt->execute();

    $link = "http://localhost/reset-password.php?token=$token";

    // Simulate email
    echo "Reset Link: <a href='$link'>$link</a>";

} else {
    echo "Email not found!";
}
?>