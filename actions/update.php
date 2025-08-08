<?php
session_start();
include "../db.php";

if (!isset($_GET["id"])) {
    header("Location: ../index.php");
    exit;
}

$todo_id = intval($_GET["id"]);
$user_id = $_SESSION["user_id"];

// Get the current status of the todo
$sql = "SELECT completed FROM todos WHERE id = $todo_id AND user_id = $user_id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) === 1) {
    $todo = mysqli_fetch_assoc($result);
    $new_status = $todo["completed"] ? 0 : 1;

    // Update status
    $update_sql = "UPDATE todos SET completed = $new_status WHERE id = $todo_id AND user_id = $user_id";
    mysqli_query($conn, $update_sql);
}

// Redirect back to home
header("Location: ../index.php");
exit();
