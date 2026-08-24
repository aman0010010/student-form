<?php

include "db.php";

if (!isset($_GET["id"])) {

    header("Location: students.php");
    exit();

}

$id = intval($_GET["id"]);


$sql = "DELETE FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


if (mysqli_stmt_execute($stmt)) {

    header("Location: students.php?deleted=1");
    exit();

}


header("Location: students.php");

?>