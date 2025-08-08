<?php
session_start();
include "../db.php";


$title = trim($_POST['title']);
$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO todos (title, user_id, completed) VALUES (?, ?, 0)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $title, $user_id);

if (mysqli_stmt_execute($stmt)) {
    $id = mysqli_insert_id($conn);
    echo json_encode([
        "success" => true,
        "task" => [
            "id" => $id,
            "title" => htmlspecialchars($title),
            "completed" => 0
        ]
    ]);
} else {
    echo json_encode(["success" => false, "message" => "DB error"]);
}
