<?php
require 'db.php';

header('Content-Type: application/json');

$result = $conn->query(
    "SELECT username FROM chat_users ORDER BY username"
);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Unable to retrieve users."]);
    exit;
}

$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row['username'];
}

echo json_encode($users);

$conn->close();
