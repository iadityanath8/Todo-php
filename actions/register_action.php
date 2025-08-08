<?php 
    include "../db.php";

    if ($_SERVER['REQUEST_METHOD'] === "POST") {
        $username = mysqli_real_escape_string($conn,$_POST["username"]);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: ../login.php");
        }else {
            echo "Registration Failed". mysqli_error($conn);
        }
    }
?>