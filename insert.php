<?php
include("connect.php");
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
   <h1 class="text-center text-blue-600 pt-5 font-bold font-serif text-2xl">Insert the data </h1>
    <div class ='h-[80%] w-[50%] mt-5 p-10 m-auto bg-gray-300 shadow-md shadow-gray-600 rounded-md text-center'>
    <form  action=<?php echo $_SERVER["PHP_SELF"] ?> method = "post">
    <label for="" class="text-xl font-bold">Name</label>   
    <input type="text" name = "name" class="border p-1.5 m-4 rounded-md"><br>
       <label for="" class="text-xl font-bold">Address</label> <input type="text" name = "address" class="border p-1.5 m-4 rounded-md"><br>
       <!-- <label for="">phone_Number</label> <input type="number" name = "phone_number" class="border"> -->
       <label for="" class="text-xl font-bold">salary</label> <input type="number" name = "salary" class="border p-1.5 m-4 rounded-md"><br>
       <label for="" class="text-xl font-bold">Bonus</label> <input type="number" name = "bonus" class="border p-1.5 m-4 rounded-md"><br>
        <button class="bg-blue-600 text-white p-3 w-22 hover:cursor-pointer rounded-md">save</button>
    </form></div>
        <?php
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $name = $_POST["name"];
        $address = $_POST["address"];
        // $phone_number = $_POST["phone_number"];
        $salary = $_POST["salary"];
        $bonus = $_POST["bonus"];

        $sql ="INSERT INTO employee(name, address,salary,bonus) VALUES('$name','$address','$salary;' ,'$bonus')";
      $connection->query($sql);}  
    
    ?>
</body>
</html>