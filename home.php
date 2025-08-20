<?php
include("connect.php");
if($_SERVER["REQUEST_METHOD"] ==="POST"){
    $name = $_POST['name']
    $address = $_POST['address']
    $phone_number = $_POST['phone_number']
    $salary = $_POST['salary']
    $bonus = $_POST['bonus'];

    $query = "INSERT INTO employee (name,address,salary,bonus) VALUES('$name','$address','$salary','$bonus'";  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./src/output.css">
</head>
<body>
    <form action="">
        <input type="text">
    </form>
</body>
</html>