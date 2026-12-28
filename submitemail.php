<?php
header("Refresh: 3; url=http://agb24249195.stu.local/contact.html");
$host="localhost";
$username="agb24249195_hi";
$password="juicewrld999";
$dbname="agb24249195_hi";

$conn = mysqli_connect($host, $username, $password, $dbname);

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());    
}
$firstname = $_POST["firstname"];
$surname = $_POST["surname"];
$email = $_POST["email"];
$sql = "INSERT INTO contacts (firstname, surname, email) VALUES ('$firstname', '$surname', '$email')";
if (empty($firstname) && empty($surname) && empty($email)){
    echo 'Please correct fields';
    return false;
}

if ($conn->query($sql) === TRUE) {
    echo "New record created sucessfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close;

?>