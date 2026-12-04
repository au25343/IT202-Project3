<?php
require 'db.php';

header('Content-Type: application/json');

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$message = trim($_POST['message'] ?? '');

if ($username === '' || $password === '' || $message === '') {
    echo json_encode([
        "success" => false,
        "message" => "Please complete all required fields."
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT password FROM chat_users WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($storedPassword);

$found = $stmt->fetch();
$stmt->close();

if (!$found || !hash_equals($storedPassword, hash('sha256', $password))) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid username or password."
    ]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE chat_users SET message = ? WHERE username = ?"
);

$stmt->bind_param("ss", $message, $username);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Message sent successfully!"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Unable to send message."
    ]);
}

$stmt->close();
$conn->close();
