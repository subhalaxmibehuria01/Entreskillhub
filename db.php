<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "entre-skill-hub"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>