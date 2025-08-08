<?php
    include "../db.php";

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM todos WHERE id = '$id'";

        mysqli_query($conn, $sql);
    }

    header("Location: ../index.php");
    exit();
?>