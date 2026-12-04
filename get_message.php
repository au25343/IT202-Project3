<?php
require 'db.php';

header('Content-Type: application/json');

$username = trim($_GET['username'] ?? '');

if ($username === '') {
    echo json_encode([
        "success" => false,
        "message" => ""
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT message FROM chat_users WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($message);

if ($stmt->fetch()) {
    echo json_encode([
        "success" => true,
        "message" => $message ?? ''
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "User not found."
    ]);
}

$stmt->close();
$conn->close();
