<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "dinaz_cafe";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $number = $_POST['`number`'];
    $table_number = $_POST['table_number'];
    $name = $_POST['name'];
    $order = $_POST['order'];

    // Insert data into database
    $sql = "INSERT INTO dinazcafe (`number`, table_number, name, `order`)
    VALUES ('$number', '$table_number', '$name', '$order')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>alert('Checkout complete');</script>";

        echo "<script>window.setTimeout(function(){ window.location.href = 'index.html'; }, 1000);</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
?>